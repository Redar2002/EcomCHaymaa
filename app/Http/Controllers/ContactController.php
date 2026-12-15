<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.contact', ['formToken' => ContactRequest::token()]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $message = ContactMessage::create([
            ...$request->safe()->only(['name', 'email', 'phone', 'subject', 'message']),
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to(config('shop.contact_inbox'))->send(new ContactMessageReceived($message));
        } catch (Throwable $e) {
            // Le message reste consultable dans l'administration.
            Log::error('Échec du transfert du message de contact', ['id' => $message->id, 'error' => $e->getMessage()]);
        }

        return redirect()->route('contact')->with('success', 'Merci ! Votre message a bien été envoyé. Nous vous répondons au plus vite.');
    }
}
