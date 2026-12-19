<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function create(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ], [
            'email.required' => __('pages.password.email_required'),
            'email.email' => __('pages.password.email_invalid'),
            'password.required' => __('pages.password.password_required'),
            'password.confirmed' => __('pages.password.password_confirmed'),
        ]);

        $resetUser = null;

        $status = Password::reset(
            [
                'email' => strtolower(trim($validated['email'])),
                'password' => $validated['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $validated['token'],
            ],
            function (User $user, string $password) use (&$resetUser): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
                $resetUser = $user;
            }
        );

        if ($status !== Password::PASSWORD_RESET || ! $resetUser instanceof User) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', __('pages.password.invalid'));
        }

        Auth::login($resetUser);
        $request->session()->regenerate();

        $redirect = $resetUser->role === UserRole::ADMIN
            ? redirect()->route('admin.dashboard')
            : redirect()->route('welcome');

        return $redirect->with('success', __('pages.password.reset_done'));
    }
}
