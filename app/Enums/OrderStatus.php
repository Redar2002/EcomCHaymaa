<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::Confirmed => 'Confirmée',
            self::Shipped => 'Expédiée',
            self::Delivered => 'Livrée',
            self::Cancelled => 'Annulée',
        };
    }

    /** Couleur du badge (voir le composant x-badge). */
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Confirmed => 'blue',
            self::Shipped => 'violet',
            self::Delivered => 'green',
            self::Cancelled => 'red',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Pending => 'Nous avons bien reçu votre commande.',
            self::Confirmed => 'Votre commande est confirmée et en préparation.',
            self::Shipped => 'Votre colis est en route.',
            self::Delivered => 'Votre commande a été livrée. Bon confort !',
            self::Cancelled => 'Cette commande a été annulée.',
        };
    }

    /** @return array<int, self> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::Shipped, self::Cancelled],
            self::Shipped => [self::Delivered, self::Cancelled],
            self::Delivered, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return $this->allowedTransitions() === [];
    }

    /** Étapes de la frise de suivi (hors annulation). @return array<int, self> */
    public static function timeline(): array
    {
        return [self::Pending, self::Confirmed, self::Shipped, self::Delivered];
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $s) => [$s->value => $s->label()])->all();
    }
}
