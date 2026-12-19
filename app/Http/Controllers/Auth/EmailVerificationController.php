<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmailVerificationController extends Controller
{
    /**
     * Mark the signed-in account's email as verified.
     */
    public function verify(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = $request->user();

        abort_unless(hash_equals((string) $user->getKey(), $id), 403);
        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', 'verification-verified');
    }

    /**
     * Send another verification link to the account email.
     */
    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return back()->with('status', 'verification-already');
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $e) {
            Log::warning('Verification mail failed.', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('status', 'verification-mail-failed');
        }

        return back()->with('status', 'verification-link-sent');
    }
}
