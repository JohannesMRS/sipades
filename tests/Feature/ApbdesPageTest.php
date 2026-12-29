<?php

namespace Tests\Feature;

use App\Models\BudgetActivity;
use App\Models\BudgetField;
use App\Models\BudgetFinancing;
use App\Models\BudgetIncome;
use App\Models\BudgetYear;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApbdesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_latest_year_is_rendered_by_the_server(): void
    {
        $this->createBudget(2025, 1000000000);
        $this->createBudget(2026, 1800000000);

        $this->get('/apbdes')->assertOk()
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertSee('<h1>APBDes</h1>', false)
            ->assertSee('<option value="2026" selected>2026</option>', false)
            ->assertSeeTextInOrder([
                'Pendapatan', "Rp\u{00A0}1.800.000.000", "Realisasi Rp\u{00A0}900\u{00A0}juta", '50%',
                'Belanja', "Rp\u{00A0}1.850.000.000",
                'Pembiayaan (Netto)', "Rp\u{00A0}50\u{00A0}juta",
                "Belanja lebih besar Rp\u{00A0}50\u{00A0}juta; selisihnya ditutup dari pembiayaan.",
                'Data diperbarui',
            ])
            ->assertDontSeeText("Rp\u{00A0}1.000.000.000");
    }

    public function test_year_from_the_address_is_shown_and_unknown_year_falls_back(): void
    {
        $this->createBudget(2025, 1000000000);
        $this->createBudget(2026, 1800000000);

        $this->get('/apbdes?tahun=2025')->assertOk()
            ->assertSee('<option value="2025" selected>2025</option>', false)
            ->assertSeeText("Rp\u{00A0}1.000.000.000");
        $this->get('/apbdes?tahun=1999')->assertOk()->assertSeeText("Rp\u{00A0}1.800.000.000");
        $this->get('/apbdes?tahun[]=2025')->assertOk()->assertSeeText("Rp\u{00A0}1.800.000.000");
    }

    public function test_shown_year_is_available_to_announce_after_a_change(): void
    {
        $this->createBudget(2025, 1000000000);
        $this->createBudget(2026, 1800000000);

        $this->get('/apbdes?tahun=2025')->assertOk()
            ->assertSee('role="status" data-kabar', false)
            ->assertSee('data-hasil>Data anggaran tahun 2025</p>', false);
    }

    public function test_income_is_grouped_by_source_with_the_largest_first(): void
    {
        $year = $this->createBudget(2026, 800000000, 'Dana Desa (DD)');
        $this->createIncome($year, 'Pendapatan Lain-lain', 'Bunga Bank', 20000000);
        $this->createIncome($year, 'Pendapatan Asli Desa (PADes)', 'Swadaya', 30000000);
        $this->createIncome($year, 'Pendapatan Asli Desa (PADes)', 'Hasil <b>Usaha</b>', 150000000);

        $this->get('/apbdes')->assertOk()
            ->assertSeeInOrder([
                'Pendapatan Asli Desa (PADes)', 'Hasil &lt;b&gt;Usaha&lt;/b&gt;', '15% dari pendapatan', 'Swadaya',
                'Pendapatan Transfer', 'Dana Desa (DD)', '80% dari pendapatan',
                'Pendapatan Lain-lain', 'Bunga Bank', 'Jumlah',
            ], false);
    }

    public function test_expense_fields_link_to_their_activities(): void
    {
        $this->createBudget(2026, 1800000000);

        $this->get('/apbdes')->assertOk()
            ->assertSee('href="'.e(route('realisasi', ['tahun' => 2026, 'bidang' => 1])).'#kegiatan"', false)
            ->assertSeeTextInOrder(['Rincian Belanja Desa', 'Pemerintahan', 'Jumlah Belanja']);
    }

    public function test_page_without_budget_year_explains_that_data_is_missing(): void
    {
        $this->get('/apbdes')->assertOk()
            ->assertSeeText('Data anggaran belum tersedia.')
            ->assertDontSee('<select', false);
    }

    public function test_year_without_any_rows_does_not_fail(): void
    {
        BudgetYear::query()->create(['year' => 2026, 'is_active' => true]);

        $this->get('/apbdes')->assertOk()->assertSeeText("Rp\u{00A0}0");
    }

    private function createBudget(int $year, int $income, string $source = 'Dana Desa (DD)'): BudgetYear
    {
        $budgetYear = BudgetYear::query()->create(['year' => $year, 'is_active' => true]);
        $field = BudgetField::query()->firstOrCreate(['code' => 1], ['name' => 'Pemerintahan']);
        $this->createIncome($budgetYear, 'Pendapatan Transfer', $source, $income);
        BudgetActivity::query()->create(['budget_year_id' => $budgetYear->id, 'budget_field_id' => $field->id, 'name' => 'Kegiatan Uji', 'budget_amount' => $income + 50000000, 'realized_amount' => 0, 'status' => 'Belum Dimulai']);
        BudgetFinancing::query()->create(['budget_year_id' => $budgetYear->id, 'type' => 'Penerimaan', 'name' => 'SiLPA', 'budget_amount' => 80000000, 'realized_amount' => 80000000]);
        BudgetFinancing::query()->create(['budget_year_id' => $budgetYear->id, 'type' => 'Pengeluaran', 'name' => 'Modal BUMDes', 'budget_amount' => 30000000, 'realized_amount' => 30000000]);

        return $budgetYear;
    }

    private function createIncome(BudgetYear $year, string $group, string $name, int $budget): void
    {
        BudgetIncome::query()->create(['budget_year_id' => $year->id, 'group' => $group, 'name' => $name, 'budget_amount' => $budget, 'realized_amount' => intdiv($budget, 2)]);
    }
}
