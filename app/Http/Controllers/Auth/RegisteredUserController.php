<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Throwable;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);
        $user->setRole(UserRole::USER);
        $user->save();

        Auth::login($user);

        $sent = true;

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $e) {
            $sent = false;
            Log::warning('Verification mail failed.', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $this->redirectByRole($user)->with(
            'success',
            $sent ? __('pages.verify.registered') : __('pages.verify.registered_mail_failed'),
        );
    }

    /**
     * Redirect user based on their assigned role.
     */
    protected function redirectByRole(User $user): RedirectResponse
    {
        if ($user->role === UserRole::ADMIN) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('welcome');
    }
}
