<?php

namespace App\Http\Controllers;

use App\Models\CleaningSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load(['room', 'avatar']);
        $schedules = CleaningSchedule::with('room')->orderBy('day_of_week')->get();
        $mySchedules = $user->room
            ? CleaningSchedule::where('room_id', $user->room_id)->get()
            : collect();

        return view('profile.show', compact('user', 'schedules', 'mySchedules'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'regex:/^\d{10}$/', Rule::unique('users')->ignore($user->id)],
            'status_note' => ['nullable', 'string', 'max:500'],
            'profile_picture' => ['nullable', 'file', 'max:20480'],
        ]);

        unset($validated['profile_picture']);

        $user->update($validated);

        if ($request->hasFile('profile_picture')) {
            try {
                $user->syncAvatarFromUpload($request->file('profile_picture'));
            } catch (\InvalidArgumentException $e) {
                return back()
                    ->withInput()
                    ->withErrors(['profile_picture' => $e->getMessage()]);
            } catch (\Throwable $e) {
                report($e);

                return back()
                    ->withInput()
                    ->withErrors([
                        'profile_picture' => 'Could not save your photo. Try saving the image as JPG, then upload again.',
                    ]);
            }
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'profile_picture' => ['required', 'file', 'max:20480'],
        ]);

        $user = Auth::user();

        if (! $user->canUploadProfilePhoto()) {
            return back()->withErrors([
                'profile_picture' => 'You have used all '.$user::PROFILE_PHOTO_UPLOAD_LIMIT.' profile photo uploads.',
            ]);
        }

        try {
            $user->syncAvatarFromUpload($request->file('profile_picture'));
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['profile_picture' => $e->getMessage()]);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'profile_picture' => 'Could not save your photo. Try again.',
            ]);
        }

        $user = $user->fresh(['avatar', 'room']);
        Auth::setUser($user);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profile photo updated.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->password = $validated['password'];
        $user->must_reset_password = false;
        $user->save();

        return back()->with('success', 'Your password has been updated.');
    }
}
