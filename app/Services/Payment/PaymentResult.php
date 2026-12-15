<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;

/**
 * Résultat d'un paiement. Prévoit le cas d'une redirection externe
 * (ex. Stripe Checkout) via $redirectUrl.
 */
final class PaymentResult
{
    private function __construct(
        public readonly bool $successful,
        public readonly PaymentStatus $status,
        public readonly ?string $redirectUrl = null,
        public readonly ?string $reference = null,
        public readonly ?string $message = null,
    ) {}

    public static function pending(?string $reference = null, ?string $message = null): self
    {
        return new self(true, PaymentStatus::Pending, null, $reference, $message);
    }

    public static function paid(string $reference): self
    {
        return new self(true, PaymentStatus::Paid, null, $reference);
    }

    public static function redirect(string $url, ?string $reference = null): self
    {
        return new self(true, PaymentStatus::Pending, $url, $reference);
    }

    public static function failed(string $message): self
    {
        return new self(false, PaymentStatus::Failed, null, null, $message);
    }

    public function requiresRedirect(): bool
    {
        return $this->redirectUrl !== null;
    }
}
