<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Room;
use App\Models\User;
use App\Rules\AcceptableProfilePicture;
use App\Services\PortalNotifier;
use App\Services\RoomRegistrationGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectHomeFor(Auth::user());
        }

        return view('auth.login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendForgotPassword(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'regex:/^\d{10}$/'],
        ]);

        $phone = $validated['phone'];

        $user = User::query()->where('phone', $phone)->first();

        if (! $user) {
            return back()->withErrors(['phone' => 'No account is registered with this phone number.'])->onlyInput('phone');
        }

        $demoPassword = 'BL'.Str::upper(Str::random(4)).'!'.random_int(10, 99);

        $user->password = $demoPassword;
        $user->must_reset_password = true;
        $user->save();

        Log::info('Block L demo SMS password', [
            'phone' => $phone,
            'user' => $user->name,
            'demo_password' => $demoPassword,
        ]);

        return redirect()->route('login')
            ->with('status', "A temporary password was sent to {$phone}. Use it to sign in, then you will be asked to choose a new password.")
            ->with('demo_password_hint', config('app.debug') ? $demoPassword : null);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));
        $password = $validated['password'];

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if (Hash::needsRehash($user->password)) {
            $user->password = $password;
            $user->save();
        }

        if ($user->must_reset_password) {
            return redirect()->route('password.force.show');
        }

        if ($user->isAdmin()) {
            return redirect()
                ->intended(route('admin.dashboard'))
                ->with('prompt_push', true);
        }

        return match ($user->approval_status) {
            'approved' => redirect()
                ->intended(route('dashboard'))
                ->with('prompt_push', true),
            'pending' => redirect()->route('pending-approval'),
            'rejected' => $this->denyPortalAccess($request, 'Your registration was not approved. Please contact the Block L administrator.'),
            'deactivated' => $this->denyPortalAccess($request, 'Your account has been deactivated. Contact the administrator to restore access.'),
            default => $this->denyPortalAccess($request, 'Your account cannot access the portal. Contact the administrator.'),
        };
    }

    protected function denyPortalAccess(Request $request, string $message): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors(['email' => $message])->onlyInput('email');
    }

    protected function redirectHomeFor(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return match ($user->approval_status) {
            'approved' => redirect()->route('dashboard'),
            'pending' => redirect()->route('pending-approval'),
            default => redirect()->route('login'),
        };
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectHomeFor(Auth::user());
        }

        $rooms = Room::query()->with(['users' => fn ($q) => $q->where('role', 'resident')->whereIn('approval_status', ['pending', 'approved'])])
            ->orderBy('number')
            ->get();

        return view('auth.register', compact('rooms'));
    }

    public function register(Request $request, RoomRegistrationGuard $guard, PortalNotifier $notifier)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:120'],
            'second_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^\d{10}$/', 'unique:users,phone'],
            'room_id' => ['required', Rule::exists('rooms', 'id')],
            'password' => ['required', 'confirmed', Password::defaults()],
            'profile_picture' => ['required', 'file', 'max:20480', new AcceptableProfilePicture('required')],
        ]);

        $fullName = trim($validated['first_name'].' '.$validated['second_name']);
        $email = strtolower(trim($validated['email']));

        $room = Room::findOrFail($validated['room_id']);
        if (! $guard->canRegisterForRoom($room)) {
            $names = $room->registeredMemberNames();

            return back()->withInput()->withErrors([
                'room_id' => $names
                    ? "This room already has 2 members ({$names}). Choose another room or contact the administrator."
                    : 'This room already has the maximum of 2 members.',
            ]);
        }

        $user = User::create([
            'name' => $fullName,
            'email' => $email,
            'phone' => $validated['phone'],
            'room_id' => $validated['room_id'],
            'password' => $validated['password'],
            'profile_picture' => null,
            'role' => 'resident',
            'approval_status' => 'pending',
        ]);

        try {
            $user->syncAvatarFromUpload($request->file('profile_picture'));
        } catch (\InvalidArgumentException $e) {
            $user->delete();

            return back()
                ->withInput()
                ->withErrors(['profile_picture' => $e->getMessage()]);
        } catch (\Throwable $e) {
            report($e);
            $user->delete();

            return back()
                ->withInput()
                ->withErrors([
                    'profile_picture' => 'Could not save your photo. Try saving the image as JPG, then upload again.',
                ]);
        }

        ActivityLog::record('registration', "{$user->name} registered for {$room->label}", $user);
        $notifier->notifyAdmins(
            'New registration',
            "{$user->name} is awaiting approval.",
            route('admin.registrations')
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pending-approval')->with('registered', true);
    }

    public function pendingApproval()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->isApproved()) {
            return $this->redirectHomeFor(Auth::user());
        }

        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.pending');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have signed out. See you again soon.');
    }
}
