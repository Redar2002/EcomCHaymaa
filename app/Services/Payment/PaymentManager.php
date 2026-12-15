<?php

namespace App\Services\Payment;

use App\Enums\PaymentMethod;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;

/**
 * Point d'entrée unique des moyens de paiement.
 * Pour ajouter Stripe : créer StripeGateway implements PaymentGateway,
 * l'enregistrer dans $gateways et activer `shop.payment_methods.card`.
 */
class PaymentManager
{
    /** @var array<string, class-string<PaymentGateway>> */
    protected array $gateways = [
        'cod' => CashOnDeliveryGateway::class,
        // 'card' => StripeGateway::class,
    ];

    public function __construct(private readonly Container $container) {}

    public function gateway(PaymentMethod $method): PaymentGateway
    {
        if (! $this->isAvailable($method)) {
            throw new InvalidArgumentException("Le moyen de paiement « {$method->label()} » n'est pas disponible.");
        }

        return $this->container->make($this->gateways[$method->value]);
    }

    public function isAvailable(PaymentMethod $method): bool
    {
        return isset($this->gateways[$method->value])
            && (bool) config('shop.payment_methods.'.$method->value, false);
    }

    /** @return array<int, PaymentMethod> */
    public function availableMethods(): array
    {
        return array_values(array_filter(PaymentMethod::cases(), fn (PaymentMethod $m) => $this->isAvailable($m)));
    }

    public function extend(PaymentMethod $method, string $gatewayClass): void
    {
        $this->gateways[$method->value] = $gatewayClass;
    }
}
