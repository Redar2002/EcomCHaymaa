<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\OrderNotifier;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('orders:send-confirmations {number? : Numéro de commande (BZ-AAAAMMJJ-XXXXX) à relancer} {--force : Renvoie même si la confirmation a déjà été envoyée}')]
#[Description('Envoie (ou relance) les e-mails de confirmation de commande en attente')]
class SendOrderConfirmations extends Command
{
    public function handle(OrderNotifier $notifier): int
    {
        $number = $this->argument('number');

        if ($number) {
            $order = Order::where('number', strtoupper($number))->first();
            if (! $order) {
                $this->error("Commande {$number} introuvable.");

                return self::FAILURE;
            }

            if ($order->confirmation_sent_at && ! $this->option('force')) {
                $this->warn("La confirmation de {$order->number} a déjà été envoyée le {$order->confirmation_sent_at->format('d/m/Y H:i')}. Utilisez --force pour renvoyer.");

                return self::SUCCESS;
            }

            $ok = $order->confirmation_sent_at ? $notifier->resendConfirmation($order) : $notifier->sendConfirmation($order);
            $ok ? $this->info("Confirmation envoyée pour {$order->number}.") : $this->error("Échec de l'envoi pour {$order->number} (voir les logs).");

            return $ok ? self::SUCCESS : self::FAILURE;
        }

        $result = $notifier->retryPendingConfirmations();
        $this->info("Confirmations envoyées : {$result['sent']} — échecs : {$result['failed']}.");

        return self::SUCCESS;
    }
}
