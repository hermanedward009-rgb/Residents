<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordResetController extends Controller
{
    public function showForce()
    {
        return view('auth.force-password');
    }

    public function updateForce(Request $request)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = Auth::user();
        $user->password = $validated['password'];
        $user->must_reset_password = false;
        $user->save();

        return redirect()->route('dashboard')
            ->with('success', 'Password updated. Your account is secure.');
    }
}