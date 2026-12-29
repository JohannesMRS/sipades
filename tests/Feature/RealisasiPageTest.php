<?php

namespace Tests\Feature;

use App\Models\BudgetActivity;
use App\Models\BudgetField;
use App\Models\BudgetYear;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RealisasiPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_summary_and_fields_are_rendered_by_the_server(): void
    {
        $year = $this->createYear(2026);
        $this->createActivity($year, 'Operasional <b>Kantor</b>', 1, 600000000, 400000000, 'Sedang Berjalan');
        $this->createActivity($year, 'Jalan Usaha Tani', 2, 400000000, 281000000, 'Selesai');

        $this->get('/realisasi-anggaran')->assertOk()
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertSee('<h1>Realisasi Anggaran</h1>', false)
            ->assertSee('Operasional &lt;b&gt;Kantor&lt;/b&gt;', false)
            ->assertDontSee('<b>Kantor</b>', false)
            ->assertSee('href="'.e(route('realisasi', ['tahun' => 2026, 'bidang' => 2])).'#kegiatan"', false)
            ->assertSeeTextInOrder([
                'Persentase Realisasi 2026', '68,1%',
                'Total Anggaran', "Rp\u{00A0}1.000.000.000",
                'Total Realisasi', "Rp\u{00A0}681.000.000",
                'Sisa Anggaran', "Rp\u{00A0}319.000.000",
                'Data diperbarui',
                'Anggaran dan Realisasi per Bidang', 'Bidang 1', '66,7%', 'Bidang 2', '70,3%',
                'Rincian Realisasi per Kegiatan',
            ]);
    }

    public function test_activities_can_be_filtered_from_the_address(): void
    {
        $year = $this->createYear(2026);
        $this->createActivity($year, 'Operasional Kantor', 1, 100, 50, 'Sedang Berjalan');
        $this->createActivity($year, 'Jalan Usaha Tani', 2, 100, 100, 'Selesai');
        $this->createActivity($year, 'Jalan Lingkungan', 2, 100, 0, 'Belum Dimulai');

        $this->assertSame(['Jalan Usaha Tani', 'Jalan Lingkungan'], $this->activitiesAt('?q=JALAN'));
        $this->assertSame(['Operasional Kantor'], $this->activitiesAt('?bidang=1'));
        $this->assertSame(['Jalan Usaha Tani'], $this->activitiesAt('?q=jalan&bidang=2&status=Selesai'));
        $this->assertCount(3, $this->activitiesAt('?q[]=x&bidang=99&status=Asal&halaman=abc'));

        $this->get('/realisasi-anggaran')->assertDontSeeText('Hapus filter');
        $this->get('/realisasi-anggaran?q=tidakada')->assertOk()
            ->assertSee('value="tidakada"', false)
            ->assertSeeText('Hapus filter')
            ->assertSeeText('Tidak ada kegiatan yang cocok dengan filter.');
    }

    public function test_activities_are_paginated_and_links_keep_the_filter(): void
    {
        $year = $this->createYear(2026);
        foreach (range(1, 12) as $number) {
            $this->createActivity($year, "Kegiatan {$number}", 1, 100, 50, 'Selesai');
        }

        $this->assertCount(10, $this->activitiesAt(''));
        $this->assertSame(['Kegiatan 11', 'Kegiatan 12'], $this->activitiesAt('?halaman=2'));
        $this->assertSame(['Kegiatan 11', 'Kegiatan 12'], $this->activitiesAt('?halaman=99'));

        $this->get('/realisasi-anggaran?bidang=1')
            ->assertSeeText('Menampilkan 1–10 dari 12 kegiatan')
            ->assertSee(e(route('realisasi', ['tahun' => 2026, 'bidang' => 1, 'halaman' => 2])).'#kegiatan', false);
    }

    public function test_excel_download_contains_every_filtered_activity(): void
    {
        $year = $this->createYear(2026);
        foreach (range(1, 11) as $number) {
            $this->createActivity($year, "Kegiatan \"{$number}\"", 1, 300, 200, 'Selesai');
        }
        $this->createActivity($year, 'Bidang lain', 2, 300, 200, 'Selesai');

        $response = $this->get('/realisasi-anggaran?bidang=1&unduh=excel')->assertOk()
            ->assertDownload('laporan-realisasi-anggaran-2026.csv');
        $content = $response->streamedContent();

        $this->assertStringStartsWith("\u{FEFF}sep=;\n\"No\";\"Nama Kegiatan\";\"Bidang\"", $content);
        $this->assertStringContainsString('"11";"Kegiatan ""11""";"Bidang 1";"300";"200";"100";"66.7";"Selesai"', $content);
        $this->assertStringNotContainsString('Bidang lain', $content);
    }

    public function test_official_report_is_linked_only_for_the_year_that_has_one(): void
    {
        $this->createYear(2025);
        BudgetYear::query()->where('year', 2025)->update(['report_pdf' => 'laporan/2025.pdf']);
        $this->createYear(2026);

        $this->get('/realisasi-anggaran')->assertOk()->assertDontSeeText('Unduh Laporan Resmi (PDF)');
        $this->get('/realisasi-anggaran?tahun=2025')->assertOk()
            ->assertSee('/storage/laporan/2025.pdf', false)
            ->assertSeeText('Unduh Laporan Resmi (PDF)');
    }

    public function test_page_without_budget_year_explains_that_data_is_missing(): void
    {
        foreach (['', '?unduh=excel'] as $query) {
            $this->get('/realisasi-anggaran'.$query)->assertOk()
                ->assertSeeText('Data anggaran belum tersedia.')
                ->assertDontSee('<select', false);
        }
    }

    /** @return array<int, string> */
    private function activitiesAt(string $query): array
    {
        return $this->get('/realisasi-anggaran'.$query)->assertOk()->viewData('activities')->pluck('name')->all();
    }

    private function createYear(int $year): BudgetYear
    {
        foreach ([1, 2] as $code) {
            BudgetField::query()->firstOrCreate(['code' => $code], ['name' => "Bidang {$code}"]);
        }

        return BudgetYear::query()->create(['year' => $year, 'is_active' => true]);
    }

    private function createActivity(BudgetYear $year, string $name, int $field, int $budget, int $realized, string $status): void
    {
        BudgetActivity::query()->create([
            'budget_year_id' => $year->id,
            'budget_field_id' => BudgetField::query()->where('code', $field)->value('id'),
            'name' => $name,
            'budget_amount' => $budget,
            'realized_amount' => $realized,
            'status' => $status,
        ]);
    }
}
