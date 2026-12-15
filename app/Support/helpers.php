<?php

if (! function_exists('format_mad')) {
    /**
     * Formate un montant en dirhams : « 1 299,00 MAD ».
     */
    function format_mad(int|float|string|null $amount, bool $withCurrency = true): string
    {
        $formatted = number_format((float) $amount, 2, ',', ' ');
        // Espace insécable fine pour éviter les retours à la ligne au milieu d'un prix.
        $formatted = str_replace(' ', "\u{202F}", $formatted);

        return $withCurrency ? $formatted."\u{00A0}MAD" : $formatted;
    }
}
