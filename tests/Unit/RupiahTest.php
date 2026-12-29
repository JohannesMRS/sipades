<?php

namespace Tests\Unit;

use App\Support\Rupiah;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class RupiahTest extends TestCase
{
    public function test_full_amount_uses_dots_and_does_not_break_across_lines(): void
    {
        $this->assertSame("Rp\u{00A0}1.815.000.000", Rupiah::full(1815000000));
        $this->assertSame("Rp\u{00A0}0", Rupiah::full(0));
    }

    #[TestWith([1270000000, "Rp\u{00A0}1,27\u{00A0}miliar"])]
    #[TestWith([2000000000, "Rp\u{00A0}2\u{00A0}miliar"])]
    #[TestWith([1500000000, "Rp\u{00A0}1,5\u{00A0}miliar"])]
    #[TestWith([60000000, "Rp\u{00A0}60\u{00A0}juta"])]
    #[TestWith([999999999, "Rp\u{00A0}1\u{00A0}miliar"])]
    #[TestWith([-1500000000, "Rp\u{00A0}-1,5\u{00A0}miliar"])]
    #[TestWith([250000, "Rp\u{00A0}250.000"])]
    public function test_compact_amount(int $amount, string $expected): void
    {
        $this->assertSame($expected, Rupiah::compact($amount));
    }

    #[TestWith([1273000000, 1870000000, '68,1%'])]
    #[TestWith([60, 100, '60%'])]
    #[TestWith([5, 0, '0%'])]
    public function test_percent_of_budget(int $realized, int $budget, string $expected): void
    {
        $this->assertSame($expected, Rupiah::percent($realized, $budget));
    }
}
