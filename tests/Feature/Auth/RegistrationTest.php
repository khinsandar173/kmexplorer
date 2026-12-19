<?php

use App\Models\User;
use App\Enums\UserRole;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register and are redirected to welcome page', function () {
    Notification::fake();

    $response = $this->post('/register', [
        'name' => 'QA Tester',
        'email' => 'qa@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    
    // According to our logic, USER role is assigned by default and redirects to welcome
    $user = User::where('email', 'qa@example.com')->first();
    expect($user->role)->toBe(UserRole::USER);
    
    $response->assertRedirect(route('welcome'));
    $response->assertSessionHas('success', __('pages.verify.registered'));
    Notification::assertSentTo($user, VerifyEmailNotification::class);
});

test('registration fails with invalid data', function () {
    $response = $this->post('/register', [
        'name' => '',
        'email' => 'not-an-email',
        'password' => '123',
        'password_confirmation' => '456',
    ]);

    $response->assertSessionHasErrors(['name', 'email', 'password']);
    $this->assertGuest();
});
