<?php

namespace App\Enums;

enum Segment: string
{
    case Women = 'femme';
    case Men = 'homme';
    case Kids = 'enfant';

    public function label(): string
    {
        return match ($this) {
            self::Women => 'Femme',
            self::Men => 'Homme',
            self::Kids => 'Enfant',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $s) => [$s->value => $s->label()])->all();
    }
}
