<?php

namespace App\Services;

use App\Mail\NewOrderAdmin;
use App\Mail\OrderConfirmed;
use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Envoi des e-mails liés aux commandes. Aucun envoi n'est bloquant :
 * les erreurs SMTP sont journalisées et la commande est toujours conservée.
 */
class OrderNotifier
{
    /**
     * Envoie la confirmation au client, une seule fois.
     * Anti-doublon : réservation atomique de `confirmation_sent_at`
     * (UPDATE … WHERE confirmation_sent_at IS NULL). Seul le processus qui
     * obtient la réservation envoie l'e-mail ; en cas d'échec, la réservation
     * est libérée pour permettre une relance.
     */
    public function sendConfirmation(Order $order): bool
    {
        $reserved = Order::query()
            ->whereKey($order->id)
            ->whereNull('confirmation_sent_at')
            ->update([
                'confirmation_sent_at' => now(),
                'confirmation_attempts' => DB::raw('confirmation_attempts + 1'),
            ]);

        if ($reserved === 0) {
            return false; // Déjà envoyée (ou en cours d'envoi par un autre processus).
        }

        try {
            Mail::to($order->email, $order->customer_name)->send(new OrderConfirmed($order->fresh(['items'])));
        } catch (Throwable $e) {
            Order::query()->whereKey($order->id)->update([
                'confirmation_sent_at' => null,
                'confirmation_error' => Str::limit($e->getMessage(), 1000),
            ]);
            Log::error('Échec de l\'envoi de la confirmation de commande', [
                'order' => $order->number,
                'error' => $e->getMessage(),
            ]);
            $order->refresh();

            return false;
        }

        Order::query()->whereKey($order->id)->update(['confirmation_error' => null]);
        $order->refresh();

        return true;
    }

    /** Renvoi manuel (bouton admin / commande artisan) : ignore l'anti-doublon. */
    public function resendConfirmation(Order $order): bool
    {
        try {
            Mail::to($order->email, $order->customer_name)->send(new OrderConfirmed($order->fresh(['items'])));
        } catch (Throwable $e) {
            Order::query()->whereKey($order->id)->update(['confirmation_error' => Str::limit($e->getMessage(), 1000)]);
            Log::error('Échec du renvoi de la confirmation de commande', [
                'order' => $order->number,
                'error' => $e->getMessage(),
            ]);

            return false;
        }

        Order::query()->whereKey($order->id)->update([
            'confirmation_sent_at' => now(),
            'confirmation_error' => null,
            'confirmation_attempts' => DB::raw('confirmation_attempts + 1'),
        ]);
        $order->refresh();

        return true;
    }

    /** Relance des confirmations en attente (scheduler toutes les 15 min). */
    public function retryPendingConfirmations(): array
    {
        $sent = 0;
        $failed = 0;

        Order::query()
            ->awaitingConfirmationEmail()
            ->where('created_at', '<=', now()->subMinute())
            ->orderBy('id')
            ->each(function (Order $order) use (&$sent, &$failed) {
                $this->sendConfirmation($order) ? $sent++ : $failed++;
            });

        return ['sent' => $sent, 'failed' => $failed];
    }

    public function notifyStatusChange(Order $order): bool
    {
        return $this->safeSend($order->email, new OrderStatusUpdated($order->fresh(['items'])), $order, 'changement de statut');
    }

    public function notifyAdmin(Order $order): bool
    {
        $email = config('shop.admin_email');
        if (blank($email)) {
            return false;
        }

        return $this->safeSend($email, new NewOrderAdmin($order->fresh(['items'])), $order, 'alerte admin');
    }

    private function safeSend(string $to, $mailable, Order $order, string $context): bool
    {
        try {
            Mail::to($to)->send($mailable);

            return true;
        } catch (Throwable $e) {
            Log::error("Échec de l'e-mail ({$context})", ['order' => $order->number, 'error' => $e->getMessage()]);

            return false;
        }
    }
}
