<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

/** Forgot / reset password for portfolio owners. Super-admins (is_admin) are excluded: `'is_admin' => false` is a broker credential, so they are never found. */
class PasswordResetController extends Controller
{
    public function request()
    {
        return view('admin.auth.forgot-password');
    }

    public function email(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:150']]);

        Password::sendResetLink(['email' => $data['email'], 'is_admin' => false]);

        // Same reply whether or not the account exists (or is an admin) so the form can't be used to probe emails.
        return back()->with('status', 'If that email belongs to an account, a reset link is on its way.');
    }

    public function edit(Request $request, string $token)
    {
        return view('admin.auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset(
            ['email' => $data['email'], 'password' => $data['password'], 'password_confirmation' => $request->input('password_confirmation'), 'token' => $data['token'], 'is_admin' => false],
            fn (User $user, string $password) => $user->forceFill(['password' => $password, 'remember_token' => null])->save(),
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => 'This reset link is invalid or has expired.']);
        }

        return redirect()->route('login')->with('status', 'Password updated. You can sign in now.');
    }
}
