<?php

namespace App\Support;

/**
 * Fill / seam / outline colours for the garment illustrations.
 * The fill comes from the color record; seams and edges are tuned per tone so
 * they stay visible on both light (ivory) and dark (charcoal) fabrics.
 */
final class GarmentPalette
{
    private const TONES = [
        'ivory' => ['seam' => '#A39C86', 'edge' => '#C9C3AF'],
        'sand' => ['seam' => '#86776A', 'edge' => '#A29282'],
        'olive' => ['seam' => '#4F5C3C', 'edge' => '#66744F'],
        'charcoal' => ['seam' => '#7C7B73', 'edge' => '#3A3934'],
    ];

    /** @return array{fill: string, seam: string, edge: string} */
    public static function for(string $code, string $hex): array
    {
        $tone = self::TONES[$code] ?? ['seam' => 'rgba(0,0,0,.25)', 'edge' => 'rgba(0,0,0,.15)'];

        return ['fill' => $hex, 'seam' => $tone['seam'], 'edge' => $tone['edge']];
    }

    public static function style(string $code, string $hex): string
    {
        $p = self::for($code, $hex);

        return "--garment: {$p['fill']}; --garment-seam: {$p['seam']}; --garment-edge: {$p['edge']};";
    }
}
