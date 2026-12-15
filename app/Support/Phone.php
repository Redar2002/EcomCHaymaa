<?php

namespace App\Support;

/**
 * Normalisation des numéros de téléphone marocains.
 * Formats acceptés : 06XXXXXXXX, 07XXXXXXXX, 05XXXXXXXX, +212 6XXXXXXXX, 00212 6XXXXXXXX
 * (espaces, points, tirets et parenthèses tolérés).
 */
class Phone
{
    public const PATTERN = '/^0[5-7]\d{8}$/';

    /** Retourne le format national « 06XXXXXXXX » ou null si invalide. */
    public static function normalize(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }
        $digits = preg_replace('/[\s.\-()]/', '', $phone);

        if (str_starts_with($digits, '+212')) {
            $digits = '0'.substr($digits, 4);
        } elseif (str_starts_with($digits, '00212')) {
            $digits = '0'.substr($digits, 5);
        } elseif (str_starts_with($digits, '212') && strlen($digits) === 12) {
            $digits = '0'.substr($digits, 3);
        }

        // Tolère « +212 (0)6… »
        if (str_starts_with($digits, '00') && strlen($digits) === 11) {
            $digits = substr($digits, 1);
        }

        return preg_match(self::PATTERN, $digits) ? $digits : null;
    }

    public static function isValid(?string $phone): bool
    {
        return self::normalize($phone) !== null;
    }

    /** « +2126XXXXXXXX » */
    public static function toInternational(?string $phone): ?string
    {
        $national = self::normalize($phone);

        return $national ? '+212'.substr($national, 1) : null;
    }

    /** « 06 12 34 56 78 » */
    public static function format(?string $phone): string
    {
        $national = self::normalize($phone);

        return $national ? trim(chunk_split($national, 2, ' ')) : (string) $phone;
    }
}
