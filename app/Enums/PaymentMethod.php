<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CashOnDelivery = 'cod';
    case Card = 'card';

    public function label(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Paiement à la livraison',
            self::Card => 'Carte bancaire',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Vous réglez en espèces au livreur à la réception de votre colis.',
            self::Card => 'Paiement sécurisé par carte bancaire.',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'orange',
            self::Card => 'blue',
        };
    }
}
