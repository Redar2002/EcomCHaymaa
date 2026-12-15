<?php

namespace App\Support;

/**
 * Génère des visuels SVG « placeholder » aux couleurs de la marque
 * (dégradé doux + silhouette du vêtement + nom du produit).
 */
class PlaceholderImage
{
    /** Palettes [fond haut, fond bas, silhouette]. */
    public const PALETTES = [
        ['#FDE7DC', '#F9C9B4', '#E8622A'],
        ['#FCE4EA', '#F2A6B8', '#C9577A'],
        ['#FBF4EC', '#EFD9C3', '#B07A52'],
        ['#EAF1F7', '#C9DBEA', '#4F7CA3'],
        ['#EEF3EA', '#CFE0C3', '#5E8A4B'],
        ['#F3ECF7', '#D9C6E8', '#7E5AA6'],
        ['#FFF4D9', '#F8DC9C', '#C98A12'],
    ];

    public static function make(string $title, string $shape = 'pyjama', int $variant = 0, int $width = 800, int $height = 1000): string
    {
        [$top, $bottom, $ink] = self::PALETTES[abs($variant) % count(self::PALETTES)];
        $title = htmlspecialchars(mb_strimwidth($title, 0, 34, '…'), ENT_XML1);
        $path = self::shape($shape);
        $id = 'g'.substr(md5($title.$variant.$shape), 0, 6);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 800 1000" role="img" aria-label="{$title}">
  <defs>
    <linearGradient id="{$id}" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$top}"/>
      <stop offset="1" stop-color="{$bottom}"/>
    </linearGradient>
  </defs>
  <rect width="800" height="1000" fill="url(#{$id})"/>
  <circle cx="660" cy="140" r="120" fill="#ffffff" opacity=".35"/>
  <circle cx="120" cy="880" r="160" fill="#ffffff" opacity=".25"/>
  <g transform="translate(400 470)" fill="{$ink}" fill-opacity=".85" stroke="#ffffff" stroke-opacity=".6" stroke-width="6" stroke-linejoin="round">
    {$path}
  </g>
  <text x="400" y="900" text-anchor="middle" font-family="Poppins, Helvetica, Arial, sans-serif" font-size="40" font-weight="600" fill="{$ink}">{$title}</text>
  <text x="400" y="950" text-anchor="middle" font-family="Inter, Helvetica, Arial, sans-serif" font-size="24" letter-spacing="6" fill="{$ink}" opacity=".7">BZ HOMEWEAR</text>
</svg>
SVG;
    }

    private static function shape(string $shape): string
    {
        return match ($shape) {
            // Haut + pantalon de pyjama
            'pyjama' => '<path d="M-150 -300 L-60 -330 Q0 -290 60 -330 L150 -300 L230 -170 L160 -130 L120 -190 L120 -40 L-120 -40 L-120 -190 L-160 -130 L-230 -170 Z"/>'
                .'<path d="M-120 -10 L120 -10 L140 300 L30 300 L0 80 L-30 300 L-140 300 Z"/>',
            // Ensemble loungewear (sweat + jogging)
            'lounge' => '<path d="M-160 -310 L-50 -330 Q0 -300 50 -330 L160 -310 L240 -120 L170 -100 L130 -200 L130 -30 Q0 -10 -130 -30 L-130 -200 L-170 -100 L-240 -120 Z"/>'
                .'<path d="M-125 0 L125 0 L150 290 Q100 310 40 290 L0 90 L-40 290 Q-100 310 -150 290 Z"/>',
            // Chemise / robe de nuit
            'nightdress' => '<path d="M-70 -340 L-40 -340 L0 -280 L40 -340 L70 -340 L90 -200 Q200 100 230 320 L-230 320 Q-200 100 -90 -200 Z"/>',
            // Peignoir
            'robe' => '<path d="M-170 -320 L-50 -340 L0 -180 L50 -340 L170 -320 L260 -60 L190 -30 L150 -140 L170 320 L-170 320 L-150 -140 L-190 -30 L-260 -60 Z"/>'
                .'<path d="M-160 20 L160 20 L160 60 L-160 60 Z" fill="#ffffff" fill-opacity=".55" stroke="none"/>',
            // Chaussons
            'slippers' => '<path d="M-260 120 Q-270 -40 -170 -60 Q-60 -70 -40 60 Q-30 200 -150 210 Q-250 210 -260 120 Z"/>'
                .'<path d="M40 70 Q30 -90 130 -110 Q240 -120 260 10 Q270 150 150 160 Q50 160 40 70 Z"/>',
            // Accessoires (masque de nuit + bougie/tasse)
            default => '<path d="M-250 -120 Q-250 -220 -120 -220 Q0 -170 120 -220 Q250 -220 250 -120 Q250 -20 120 -30 Q0 -80 -120 -30 Q-250 -20 -250 -120 Z"/>'
                .'<path d="M-110 60 L110 60 L95 300 L-95 300 Z"/><path d="M110 110 Q190 110 190 180 Q190 250 100 250" fill="none"/>',
        };
    }
}
