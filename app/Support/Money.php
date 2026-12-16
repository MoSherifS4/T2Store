<?php

namespace App\Support;

use NumberFormatter;

/**
 * Formats whole Egyptian-pound amounts exactly like the original storefront's
 * Intl.NumberFormat(locale, {style: 'currency', currency: 'EGP', maximumFractionDigits: 0}):
 *   ar => "‏٨٩٠ ج.م.‏"   en => "EGP 890"
 * The browser never formats money itself; every amount it shows comes from here.
 */
final class Money
{
    /** @var array<string, NumberFormatter> */
    private static array $formatters = [];

    public static function format(int $amount, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $intl = config("t2.locales.$locale.intl", 'ar_EG');
        $currency = config('t2.currency', 'EGP');

        if (class_exists(NumberFormatter::class)) {
            $formatter = self::$formatters[$intl] ??= self::makeFormatter($intl);
            $formatted = $formatter->formatCurrency($amount, $currency);

            if ($formatted !== false) {
                return $formatted;
            }
        }

        return self::fallback($amount, $locale);
    }

    private static function makeFormatter(string $intl): NumberFormatter
    {
        $formatter = new NumberFormatter($intl, NumberFormatter::CURRENCY);
        $formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, 0);

        return $formatter;
    }

    /** Used only when the PHP intl extension is missing. */
    private static function fallback(int $amount, string $locale): string
    {
        $sign = $amount < 0 ? '-' : '';

        if ($locale === 'ar') {
            $digits = strtr(number_format(abs($amount), 0, '', '٬'), [
                '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤',
                '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩',
            ]);

            return "\u{200F}{$sign}{$digits} ج.م.\u{200F}";
        }

        return 'EGP '.$sign.number_format(abs($amount));
    }
}
