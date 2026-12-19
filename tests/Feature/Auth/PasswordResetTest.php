<?php

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

test('forgot password screen is myanmar when the locale is my', function () {
    $this->withSession(['locale' => 'my'])
        ->get(route('password.request'))
        ->assertOk()
        ->assertSee('စကားဝှက် ပြန်သတ်မှတ်ပါ။')
        ->assertSee('လင့်ခ်ပို့ရန်')
        ->assertDontSee('Reset your password.');
});

test('login links to the forgot password form', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee(route('password.request'), false);
});

test('a known account receives a reset email and an unknown address does not', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHas('status', __('pages.password.sent'));

    Notification::assertSentTo($user, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use ($user) {
        $mail = $notification->toMail($user);

        return str_contains($mail->actionUrl, $notification->token)
            && str_contains($mail->actionUrl, urlencode($user->email));
    });

    $this->post(route('password.email'), ['email' => 'missing@example.com'])
        ->assertSessionHas('status', __('pages.password.sent'));

    Notification::assertSentTimes(ResetPasswordNotification::class, 1);
});

test('asking again within a minute is throttled', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');
    $this->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHas('error', __('pages.password.throttled'));
});

test('a valid token sets a new password and signs the user in', function () {
    $user = User::factory()->create([
        'password' => 'old-password',
    ]);

    $token = Password::broker()->createToken($user);

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password-1',
        'password_confirmation' => 'new-password-1',
    ])->assertRedirect(route('welcome'));

    $this->assertAuthenticatedAs($user);
    expect(Hash::check('new-password-1', $user->fresh()->password))->toBeTrue();
});

test('an invalid reset token does not change the password', function () {
    $user = User::factory()->create([
        'password' => 'old-password',
    ]);

    $this->post(route('password.update'), [
        'token' => 'not-a-real-token',
        'email' => $user->email,
        'password' => 'new-password-1',
        'password_confirmation' => 'new-password-1',
    ])->assertSessionHas('error', __('pages.password.invalid'));

    $this->assertGuest();
    expect(Hash::check('old-password', $user->fresh()->password))->toBeTrue();
});
