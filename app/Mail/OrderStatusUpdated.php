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
class OrderStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Votre commande {$this->order->number} : {$this->order->status->label()}");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.status-updated',
            text: 'emails.orders.status-updated-text',
            with: ['trackingUrl' => $this->order->trackingUrl()],
        );
    }
}
