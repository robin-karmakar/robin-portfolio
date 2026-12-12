<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(ContactRequest $request): RedirectResponse|JsonResponse
    {
        $successMessage = 'Thank you! Your message has been sent.';

        // Honeypot: real visitors never see this field, so only bots fill it.
        // We pretend it worked so the bot does not try again.
        if ($request->filled('website')) {
            return $this->respond($request, true, $successMessage);
        }

        $recipient = config('portfolio.contact_recipient');
        $mailer = config('mail.default');

        // Do not pretend an email was sent when mail is not configured.
        if (! $recipient || in_array($mailer, ['log', 'array'], true)) {
            report(new \RuntimeException('Contact form: mail is not configured (check MAIL_* and CONTACT_RECIPIENT_EMAIL in .env).'));

            return $this->respond($request, false, 'Sorry, the contact form is not set up yet. Please try again later.');
        }

        try {
            Mail::to($recipient)->send(new ContactMessageMail($request->validated()));
        } catch (\Throwable $e) {
            // Details go to storage/logs/laravel.log, never to the visitor.
            report($e);

            return $this->respond($request, false, 'Sorry, your message could not be sent. Please try again in a moment.');
        }

        return $this->respond($request, true, $successMessage);
    }

    /**
     * JavaScript requests get JSON. Normal form posts get a redirect (fallback).
     */
    private function respond(Request $request, bool $ok, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $ok ? 200 : 500);
        }

        $back = redirect()->to(route('home') . '#contact');

        return $ok
            ? $back->with('success', $message)
            : $back->withInput()->with('error', $message);
    }
}