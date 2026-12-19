<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactMessageNotification;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function create(Request $request): View
    {
        if (! $request->session()->has('contact_form_at')) {
            $request->session()->put('contact_form_at', now()->timestamp);
        }

        return view('contact.create');
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        if ($this->submittedTooFast($request)) {
            return back()
                ->withInput()
                ->with('error', __('pages.contact.too_fast'));
        }

        $validated = $request->validated();

        if ($this->containsTooManyLinks($validated['message'])) {
            return back()
                ->withInput()
                ->with('error', __('pages.contact.links'));
        }

        $recentDuplicate = ContactMessage::query()
            ->where('email', $validated['email'])
            ->where('subject', $validated['subject'])
            ->where('created_at', '>=', now()->subMinutes(30))
            ->exists();

        if ($recentDuplicate) {
            return back()
                ->withInput()
                ->with('error', __('pages.contact.duplicate'));
        }

        $contactMessage = ContactMessage::query()->create($validated + [
            'is_read' => false,
        ]);

        $request->session()->forget('contact_form_at');

        try {
            Mail::to((string) config('mail.admin_address'))->send(
                new ContactMessageNotification($contactMessage)
            );
        } catch (Throwable $exception) {
            Log::error('Contact message email dispatch failed.', [
                'contact_message_id' => $contactMessage->id,
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('contact.create')
                ->with('error', __('pages.contact.mail_failed'));
        }

        return redirect()
            ->route('contact.create')
            ->with('success', __('pages.contact.sent'));
    }

    private function submittedTooFast(Request $request): bool
    {
        $started = $request->session()->get('contact_form_at');

        if (! is_numeric($started)) {
            return true;
        }

        return now()->diffInSeconds(Carbon::createFromTimestamp((int) $started), true) < 4;
    }

    private function containsTooManyLinks(string $message): bool
    {
        return preg_match_all('/https?:\/\/|www\./i', $message) > 1;
    }
}
