<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DokumenPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_without_documents_offers_other_pages_instead_of_a_filter(): void
    {
        $this->createDocument('Draf', 2026, ['is_published' => false]);

        foreach (['', '?q=apa'] as $query) {
            $this->get('/dokumen-publik'.$query)->assertOk()
                ->assertDontSee('fonts.googleapis.com', false)
                ->assertSee('<h1>Dokumen Publik</h1>', false)
                ->assertSeeText('Belum Ada Dokumen')
                ->assertSee('href="'.route('pembangunan').'"', false)
                ->assertDontSeeText('Draf')
                ->assertDontSee('<select', false);
        }
    }

    public function test_documents_are_listed_from_the_newest_year(): void
    {
        $old = $this->createDocument('Laporan <b>Lama</b>', 2024, ['category' => 'Laporan Keuangan', 'description' => 'Laporan satu tahun']);
        $this->createDocument('Peraturan Baru', 2026);

        $this->get('/dokumen-publik')->assertOk()
            ->assertSee('Laporan &lt;b&gt;Lama&lt;/b&gt;', false)
            ->assertSee('href="'.route('dokumen.download', $old).'"', false)
            ->assertSeeTextInOrder(['2026', 'Peraturan Baru', 'Peraturan Desa', 'Unduh Dokumen', '2024', 'Laporan Keuangan', 'Laporan satu tahun'])
            ->assertDontSeeText('Hapus filter');
    }

    public function test_filter_values_stay_in_the_form_and_invalid_ones_are_ignored(): void
    {
        $this->createDocument('Peraturan Baru', 2026);
        $this->createDocument('Peraturan Lama', 2024);

        $this->get('/dokumen-publik?q=PERATURAN&year=2024')->assertOk()
            ->assertSee('value="PERATURAN"', false)
            ->assertSee('<option value="2024" selected>2024</option>', false)
            ->assertSeeText('Hapus filter')
            ->assertSeeText('Peraturan Lama')
            ->assertDontSeeText('Peraturan Baru');
        $this->get('/dokumen-publik?q[]=x&category[]=x&year[]=x')->assertOk()
            ->assertSeeText('Peraturan Baru')
            ->assertSeeText('Peraturan Lama');
    }

    public function test_only_published_documents_can_be_downloaded(): void
    {
        Storage::fake('public');

        $this->get(route('dokumen.download', $this->createDocument('Draf', 2026, ['is_published' => false])))->assertNotFound();
        $this->get(route('dokumen.download', $this->createDocument('Berkas Hilang', 2026)))->assertNotFound();
    }

    /** @param  array<string, mixed>  $attributes */
    private function createDocument(string $title, int $year, array $attributes = []): Dokumen
    {
        return Dokumen::query()->create([
            'title' => $title,
            'category' => 'Peraturan Desa',
            'year' => $year,
            'file' => 'dokumen-publik/tidak-ada.pdf',
            'is_published' => true,
            ...$attributes,
        ]);
    }
}
