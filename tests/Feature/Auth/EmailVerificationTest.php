<?php

use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

test('registering sends a verification email to that account', function () {
    Notification::fake();

    $this->post('/register', [
        'name' => 'QA Tester',
        'email' => 'qa-verify@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('welcome'))
        ->assertSessionHas('success', __('pages.verify.registered'));

    $user = User::where('email', 'qa-verify@example.com')->first();

    expect($user->hasVerifiedEmail())->toBeFalse();

    Notification::assertSentTo($user, VerifyEmailNotification::class, function (VerifyEmailNotification $notification) use ($user) {
        $mail = $notification->toMail($user);

        return str_contains($mail->actionUrl, '/email/verify/'.$user->id.'/')
            && str_contains($mail->actionUrl, 'signature=');
    });

    Notification::assertSentTimes(VerifyEmailNotification::class, 1);
});

test('profile shows resend buttons until the email is verified', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->withSession(['locale' => 'my'])
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('အတည်ပြုမေးလ် ပြန်ပို့ရန်')
        ->assertSee('အီးမေးလ် မအတည်ပြုရသေးပါ။ လင့်ခ်ကို ဤလိပ်စာဆီ ပို့ပါတယ်။')
        ->assertSee(route('verification.send'), false)
        ->assertDontSee('Resend verification email');
});

test('the dashboard offers a resend while the account is unverified', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('user.dashboard'))
        ->assertOk()
        ->assertSee(__('pages.verify.dashboard_prompt'))
        ->assertSee(__('pages.verify.resend'));
});

test('resend posts another link to the same account', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->from(route('profile.edit'))
        ->post(route('verification.send'))
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('status', 'verification-link-sent');

    Notification::assertSentTo($user, VerifyEmailNotification::class);
});

test('a verified account is not sent another link', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('verification.send'))
        ->assertSessionHas('status', 'verification-already');

    Notification::assertNothingSent();
});

test('a signed link marks that account verified', function () {
    $user = User::factory()->unverified()->create();

    $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $user->id,
        'hash' => sha1($user->getEmailForVerification()),
    ]);

    $this->actingAs($user)
        ->get($url)
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('status', 'verification-verified');

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

test('a signed link for a different account is rejected', function () {
    $owner = User::factory()->unverified()->create();
    $other = User::factory()->unverified()->create();

    $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $owner->id,
        'hash' => sha1($owner->getEmailForVerification()),
    ]);

    $this->actingAs($other)->get($url)->assertForbidden();

    expect($owner->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('changing the email clears verification and sends a new link', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => 'moved@example.com',
        ])
        ->assertSessionHas('status', 'profile-email-pending');

    $fresh = $user->fresh();

    expect($fresh->email)->toBe('moved@example.com')
        ->and($fresh->hasVerifiedEmail())->toBeFalse();

    Notification::assertSentTo($user, VerifyEmailNotification::class, function (VerifyEmailNotification $notification) use ($fresh) {
        $mail = $notification->toMail($fresh);

        return str_contains($mail->actionUrl, sha1($fresh->email));
    });
});

test('asking for a fourth verification email in a minute is throttled', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create();

    $this->actingAs($user);

    foreach (range(1, 3) as $attempt) {
        $this->post(route('verification.send'))->assertSessionHas('status', 'verification-link-sent');
    }

    $this->post(route('verification.send'))->assertSessionHas('status', 'verification-throttled');

    Notification::assertSentTimes(VerifyEmailNotification::class, 3);
});
