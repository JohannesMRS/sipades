<?php

namespace App\Support;

class Rupiah
{
    /**
     * Full amount, for example "Rp 1.815.000.000". Non-breaking spaces keep an amount on one line.
     */
    public static function full(int $amount): string
    {
        return "Rp\u{00A0}".number_format($amount, 0, ',', '.');
    }

    /**
     * Short amount, for example "Rp 1,27 miliar" or "Rp 60 juta". Amounts under a million stay complete.
     */
    public static function compact(int $amount): string
    {
        $size = abs($amount);

        if ($size < 1_000_000) {
            return self::full($amount);
        }

        // Anything that would round to "1.000 juta" is written in miliar
        if ($size < 999_500_000) {
            return "Rp\u{00A0}".number_format($amount / 1_000_000, 0, ',', '.')."\u{00A0}juta";
        }

        $billions = rtrim(rtrim(number_format($amount / 1_000_000_000, 2, ',', '.'), '0'), ',');

        return "Rp\u{00A0}".$billions."\u{00A0}miliar";
    }

    /**
     * Realized share of a budget with at most one decimal, for example "68,1%".
     */
    public static function percent(int $realized, int $budget): string
    {
        $percent = $budget === 0 ? 0 : round($realized / $budget * 100, 1);

        return str_replace('.', ',', (string) $percent).'%';
    }
}
