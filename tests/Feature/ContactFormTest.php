<?php

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

function contactPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Hla Hla',
        'email' => 'hla@example.com',
        'subject' => 'Bagan question',
        'message' => 'I would like notes for a short Bagan visit.',
        'company_website' => '',
    ], $overrides);
}

function openContactForm(): void
{
    test()->get(route('contact.create'))->assertOk();
    test()->travel(5)->seconds();
}

test('the contact page follows the myanmar locale', function () {
    $this->withSession(['locale' => 'my'])
        ->get(route('contact.create'))
        ->assertOk()
        ->assertSee('နယ်စပ်ဖြတ် ခရီးကို အတူ စီစဉ်ကြပါစို့။', false)
        ->assertSee('စာပို့ရန်', false)
        ->assertDontSee('Plan a cross-border trip with us.');
});

test('a visitor can send a contact message after reading the form', function () {
    openContactForm();

    $this->post(route('contact.store'), contactPayload())
        ->assertRedirect(route('contact.create'))
        ->assertSessionHas('success');

    expect(ContactMessage::query()->count())->toBe(1);
});

test('a filled honeypot is discarded', function () {
    openContactForm();

    $this->post(route('contact.store'), contactPayload([
        'company_website' => 'https://spam.test',
    ]))
        ->assertRedirect(route('contact.create'))
        ->assertSessionHas('success');

    expect(ContactMessage::query()->count())->toBe(0);
});

test('an instant post without opening the form is rejected', function () {
    $this->post(route('contact.store'), contactPayload())
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(ContactMessage::query()->count())->toBe(0);
});

test('messages with several links are rejected', function () {
    openContactForm();

    $this->post(route('contact.store'), contactPayload([
        'message' => 'Visit https://one.test and https://two.test for deals today.',
    ]))
        ->assertSessionHas('error');

    expect(ContactMessage::query()->count())->toBe(0);
});

test('the same subject cannot be sent again within thirty minutes', function () {
    openContactForm();
    $this->post(route('contact.store'), contactPayload())->assertSessionHas('success');

    openContactForm();
    $this->post(route('contact.store'), contactPayload())
        ->assertSessionHas('error');

    expect(ContactMessage::query()->count())->toBe(1);
});

test('repeated posts from one connection are throttled', function () {
    RateLimiter::clear('contact-minute:127.0.0.1');
    RateLimiter::clear('contact-hour:127.0.0.1');

    foreach (range(1, 3) as $attempt) {
        openContactForm();
        $this->post(route('contact.store'), contactPayload([
            'subject' => 'Question '.$attempt,
            'email' => 'traveler'.$attempt.'@example.com',
        ]))->assertSessionHas('success');
    }

    openContactForm();
    $this->post(route('contact.store'), contactPayload([
        'subject' => 'Question 4',
        'email' => 'traveler4@example.com',
    ]))->assertSessionHas('error', __('pages.contact.throttled'));

    expect(ContactMessage::query()->count())->toBe(3);
});

test('an admin can delete a contact message', function () {
    $admin = \App\Models\User::factory()->admin()->create();
    $message = ContactMessage::query()->create([
        'name' => 'Test Sender',
        'email' => 'sender@example.com',
        'subject' => 'Spam or old inquiry',
        'message' => 'Please remove this inquiry.',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.contact-messages.destroy', $message))
        ->assertRedirect(route('admin.contact-messages.index'))
        ->assertSessionHas('success');

    expect(ContactMessage::query()->count())->toBe(0);
});

