<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ChatConversation;
use App\Models\User;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    public function index()
    {
        $users = User::with('room')->where('role', 'resident')->latest()->paginate(20);

        return view('admin.registrations', compact('users'));
    }

    public function approve(User $user, PortalNotifier $notifier)
    {
        if ($user->role !== 'resident') {
            abort(404);
        }

        $user->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        ActivityLog::record('user_approved', "Approved {$user->name}");
        $notifier->notifyUser($user, 'Account approved', 'Welcome to Block L Residents Portal.', route('dashboard'));

        $group = ChatConversation::where('type', 'group')->first();
        if ($group && ! $group->participants()->where('users.id', $user->id)->exists()) {
            $group->participants()->attach($user->id, ['created_at' => now(), 'updated_at' => now()]);
            Cache::forget("chat:participants:{$group->id}");
            Cache::forget("chat:group-sync:{$group->id}");
            Cache::forget("chat:member:{$group->id}:{$user->id}");
        }

        return back()->with('success', "{$user->name} approved.");
    }

    public function reject(User $user, PortalNotifier $notifier)
    {
        $user->update(['approval_status' => 'rejected']);
        ActivityLog::record('user_rejected', "Rejected {$user->name}");
        $notifier->notifyUser($user, 'Registration rejected', 'Contact the Block L administrator.');

        return back()->with('success', "{$user->name} rejected.");
    }

    public function deactivate(User $user)
    {
        $user->update(['approval_status' => 'deactivated']);
        ActivityLog::record('user_deactivated', "Deactivated {$user->name}");

        return back()->with('success', 'Account deactivated.');
    }

    public function reactivate(User $user, PortalNotifier $notifier)
    {
        $user->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);
        $notifier->notifyUser($user, 'Account reactivated', 'Your access has been restored.', route('dashboard'));

        return back()->with('success', 'Account reactivated.');
    }

    public function updateRoom(Request $request, User $user)
    {
        $validated = $request->validate(['room_id' => ['required', 'exists:rooms,id']]);

        $room = \App\Models\Room::findOrFail($validated['room_id']);
        $count = User::query()
            ->where('room_id', $room->id)
            ->where('role', 'resident')
            ->whereIn('approval_status', ['pending', 'approved'])
            ->where('id', '!=', $user->id)
            ->count();

        if ($count >= ($room->max_occupants ?? \App\Models\Room::MAX_OCCUPANTS)) {
            return back()->withErrors(['room_id' => "Room already has {$room->max_occupants} members."]);
        }

        $user->update(['room_id' => $validated['room_id']]);

        return back()->with('success', 'Room assignment updated.');
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'resident') {
            abort(404);
        }

        if ($user->id === Auth::id()) {
            return back()->withErrors(['delete' => 'You cannot delete your own account from here.']);
        }

        $name = $user->name;

        DB::transaction(function () use ($user): void {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $user->delete();
        });

        ActivityLog::record('user_deleted', "Permanently deleted resident {$name}");

        return back()->with('success', "{$name}'s account has been permanently deleted.");
    }
}