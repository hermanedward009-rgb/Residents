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
        $user = Auth::user()->load('room');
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
            'profile_picture' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('profile_picture')) {
            $validated['profile_picture'] = $request->file('profile_picture')->store('avatars', 'public');
        } else {
            unset($validated['profile_picture']);
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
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
