<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Envoi synchrone (pas de ShouldQueue) : l'appelant capture les erreurs SMTP
 * afin que l'e-mail ne bloque jamais la commande.
 */
class NewOrderAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Nouvelle commande {$this->order->number} — ".format_mad($this->order->total));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.admin-new',
            text: 'emails.orders.admin-new-text',
            with: ['trackingUrl' => $this->order->trackingUrl()],
        );
    }
}
