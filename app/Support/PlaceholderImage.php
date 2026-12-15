<?php

namespace App\Support;

/**
 * Génère des visuels SVG « placeholder » éditoriaux aux couleurs de la marque :
 * fond uni chaleureux, ombre portée douce et silhouette du vêtement.
 * À remplacer par de vraies photos depuis l'administration.
 */
class PlaceholderImage
{
    /** Palettes [fond, ton du sol / halo, vêtement, détail]. */
    public const PALETTES = [
        ['#F4EADF', '#ECC19C', '#C99A70', '#FBF7F1'],
        ['#EEF3F0', '#A9C8BE', '#7FA89B', '#FBF7F1'],
        ['#F7EFE6', '#D9AA80', '#2A2725', '#ECC19C'],
        ['#F2EDE6', '#E2DBD1', '#1E847F', '#FBF7F1'],
        ['#F6ECE1', '#ECC19C', '#E2C3A3', '#7E5737'],
        ['#EDF2EF', '#CCE0D9', '#A9C8BE', '#3F5D54'],
        ['#F5F0E9', '#E2DBD1', '#D9AA80', '#171717'],
    ];

    public static function make(string $title, string $shape = 'pyjama', int $variant = 0, int $width = 800, int $height = 1000): string
    {
        [$bg, $accent, $ink, $detail] = self::PALETTES[abs($variant) % count(self::PALETTES)];
        $label = htmlspecialchars(mb_strimwidth($title, 0, 60, '…'), ENT_XML1);
        $path = self::shape($shape, $detail);
        $vh = (int) round(800 * $height / $width);
        $cy = (int) round($vh * 0.47);
        $floor = (int) round($vh * 0.83);
        $scale = $vh < 1000 ? 0.82 : 1;

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 800 {$vh}" role="img" aria-label="{$label}">
  <rect width="800" height="{$vh}" fill="{$bg}"/>
  <circle cx="400" cy="{$cy}" r="300" fill="{$accent}" opacity=".28"/>
  <ellipse cx="400" cy="{$floor}" rx="230" ry="26" fill="#171717" opacity=".07"/>
  <g transform="translate(400 {$cy}) scale({$scale})" fill="{$ink}">
    {$path}
  </g>
  <text x="400" y="{$vh}" dy="-40" text-anchor="middle" font-family="Poppins, Helvetica, Arial, sans-serif" font-size="20" letter-spacing="8" fill="#171717" opacity=".35">BZ HOMEWEAR</text>
</svg>
SVG;
    }

    /**
     * Isole le vêtement d'un visuel généré par make() : supprime le fond, le halo, l'ombre et la signature,
     * puis recadre sur la silhouette. Sert au hero « vêtements flottants ».
     * Renvoie null si le SVG ne provient pas de ce générateur (vraie photo : on l'utilise telle quelle).
     */
    public static function isolate(string $svg): ?string
    {
        if (! str_contains($svg, 'BZ HOMEWEAR') || ! preg_match('/viewBox="0 0 800 (\d+)"/', $svg, $m)) {
            return null;
        }

        $vh = (int) $m[1];
        $cy = (int) round($vh * 0.47);
        $scale = $vh < 1000 ? 0.82 : 1;
        // Boîte englobante des silhouettes : x ∈ [-260 ; 260], y ∈ [-345 ; 325] autour du centre.
        $x = (int) round(400 - 270 * $scale);
        $y = (int) round($cy - 350 * $scale);
        $w = (int) round(540 * $scale);
        $h = (int) round(680 * $scale);

        $svg = preg_replace([
            '/<rect width="800"[^>]*\/>/',
            '/<circle cx="400"[^>]*\/>/',
            '/<ellipse cx="400"[^>]*\/>/',
            '/<text[^>]*>.*?<\/text>/s',
        ], '', $svg, 1);

        return preg_replace(
            ['/ width="\d+" height="\d+"/', '/viewBox="0 0 800 \d+"/'],
            ['', "viewBox=\"{$x} {$y} {$w} {$h}\""],
            $svg,
            1,
        );
    }

    private static function shape(string $shape, string $detail): string
    {
        $stitch = 'fill="none" stroke="'.$detail.'" stroke-width="4" stroke-dasharray="10 9" stroke-linecap="round" opacity=".8"';

        return match ($shape) {
            'pyjama' => '<path d="M-150 -300 L-60 -330 Q0 -290 60 -330 L150 -300 L230 -170 L160 -130 L120 -190 L120 -40 L-120 -40 L-120 -190 L-160 -130 L-230 -170 Z"/>'
                .'<path d="M-120 -10 L120 -10 L140 300 L30 300 L0 80 L-30 300 L-140 300 Z"/>'
                .'<path d="M0 -300 V-40" '.$stitch.'/><circle cx="0" cy="-240" r="6" fill="'.$detail.'"/><circle cx="0" cy="-170" r="6" fill="'.$detail.'"/><circle cx="0" cy="-100" r="6" fill="'.$detail.'"/>',
            'lounge' => '<path d="M-160 -310 L-50 -330 Q0 -300 50 -330 L160 -310 L240 -120 L170 -100 L130 -200 L130 -30 Q0 -10 -130 -30 L-130 -200 L-170 -100 L-240 -120 Z"/>'
                .'<path d="M-125 0 L125 0 L150 290 Q100 310 40 290 L0 90 L-40 290 Q-100 310 -150 290 Z"/>'
                .'<path d="M-130 -50 Q0 -30 130 -50" '.$stitch.'/><path d="M-120 20 H120" '.$stitch.'/>',
            'nightdress' => '<path d="M-70 -340 L-40 -340 L0 -280 L40 -340 L70 -340 L90 -200 Q200 100 230 320 L-230 320 Q-200 100 -90 -200 Z"/>'
                .'<path d="M-90 -200 Q0 -170 90 -200" '.$stitch.'/><path d="M-215 280 Q0 300 215 280" '.$stitch.'/>',
            'robe' => '<path d="M-170 -320 L-50 -340 L0 -180 L50 -340 L170 -320 L260 -60 L190 -30 L150 -140 L170 320 L-170 320 L-150 -140 L-190 -30 L-260 -60 Z"/>'
                .'<path d="M-160 20 L160 20 L160 54 L-160 54 Z" fill="'.$detail.'" opacity=".85"/><path d="M40 54 L70 170 M60 54 L110 160" stroke="'.$detail.'" stroke-width="12" stroke-linecap="round"/>'
                .'<path d="M0 -180 L-20 320" '.$stitch.'/>',
            'slippers' => '<path d="M-260 120 Q-270 -40 -170 -60 Q-60 -70 -40 60 Q-30 200 -150 210 Q-250 210 -260 120 Z"/>'
                .'<path d="M40 70 Q30 -90 130 -110 Q240 -120 260 10 Q270 150 150 160 Q50 160 40 70 Z"/>'
                .'<path d="M-230 20 Q-150 -20 -70 20" '.$stitch.'/><path d="M70 -30 Q150 -70 230 -30" '.$stitch.'/>',
            default => '<path d="M-250 -120 Q-250 -220 -120 -220 Q0 -170 120 -220 Q250 -220 250 -120 Q250 -20 120 -30 Q0 -80 -120 -30 Q-250 -20 -250 -120 Z"/>'
                .'<path d="M-110 60 L110 60 L95 300 L-95 300 Z"/><path d="M110 110 Q190 110 190 180 Q190 250 100 250" fill="none" stroke="currentColor" stroke-width="18"/>'
                .'<path d="M-230 -120 Q0 -40 230 -120" '.$stitch.'/>',
        };
    }
}
