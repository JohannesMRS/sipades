<?php

namespace Tests\Feature;

use App\Models\Pembangunan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembangunanPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_and_their_details_are_rendered_by_the_server(): void
    {
        $project = $this->createProject('Jalan <b>Tani</b>', 'Sedang Berjalan', ['description' => 'Perbaikan jalan tani', 'image' => 'proyek/jalan.jpg']);
        $project->documentation()->create(['stage' => 'Setelah', 'date' => '2026-05-29', 'caption' => 'Jalan selesai', 'image' => 'https://example.com/setelah.jpg']);
        $project->documentation()->create(['stage' => 'Sebelum', 'date' => '2026-01-26', 'caption' => 'Jalan rusak', 'image' => 'proyek/sebelum.jpg']);

        $this->get('/informasi-pembangunan')->assertOk()
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertDontSee('<b>Tani</b>', false)
            ->assertSee('<a href="#proyek-'.$project->id.'" aria-haspopup="dialog">Jalan &lt;b&gt;Tani&lt;/b&gt;</a>', false)
            ->assertSee('<dialog id="proyek-'.$project->id.'"', false)
            ->assertSee('src="/storage/proyek/jalan.jpg"', false)
            ->assertSee('data-foto="/storage/proyek/sebelum.jpg"', false)
            ->assertSee('data-foto="https://example.com/setelah.jpg"', false)
            ->assertSeeTextInOrder([
                'Dusun Uji', "Rp\u{00A0}300.000.000", '2 Februari 2026', '29 Mei 2026', 'Progres', '75%',
                'Perbaikan jalan tani', 'Sumber dana', 'Dana Desa', 'Pelaksana', 'TPK',
                'Sebelum pembangunan', '26 Januari 2026', 'Jalan rusak',
                'Setelah pembangunan', '29 Mei 2026', 'Jalan selesai',
            ]);
    }

    public function test_projects_can_be_filtered_by_status_from_the_address(): void
    {
        $this->createProject('Proyek Berjalan', 'Sedang Berjalan');
        $this->createProject('Proyek Nanti', 'Akan Dilaksanakan');

        $this->get('/informasi-pembangunan')->assertOk()
            ->assertSeeTextInOrder(['Semua (2)', 'Selesai (0)', 'Sedang Berjalan (1)', 'Belum Dimulai (1)', 'Proyek Berjalan', 'Proyek Nanti'])
            ->assertDontSeeText('Akan Dilaksanakan');
        $this->get('/informasi-pembangunan?status=Akan+Dilaksanakan')->assertOk()
            ->assertSeeText('Semua (2)')
            ->assertSeeText('Proyek Nanti')
            ->assertSeeText('Dokumentasi belum tersedia karena proyek belum dimulai.')
            ->assertDontSeeText('Proyek Berjalan');
        $this->get('/informasi-pembangunan?status=Selesai')->assertOk()->assertSeeText('Belum ada proyek pada status ini.');
        $this->get('/informasi-pembangunan?status[]=Selesai')->assertOk()->assertSeeText('Proyek Berjalan');
    }

    public function test_latest_documentation_photo_replaces_a_missing_main_photo(): void
    {
        $project = $this->createProject('Tanpa Foto Utama', 'Sedang Berjalan');
        $this->get('/informasi-pembangunan')->assertOk()->assertDontSee('lp-proyek-foto', false);

        $project->documentation()->create(['stage' => 'Proses', 'date' => '2026-03-16', 'caption' => 'Proses', 'image' => 'proyek/baru.jpg']);
        $project->documentation()->create(['stage' => 'Sebelum', 'date' => '2026-01-26', 'caption' => 'Sebelum', 'image' => 'proyek/lama.jpg']);
        $this->get('/informasi-pembangunan')->assertOk()
            ->assertSee('<div class="lp-proyek-foto"><img src="/storage/proyek/baru.jpg"', false);
    }

    /** @param  array<string, mixed>  $attributes */
    private function createProject(string $name, string $status, array $attributes = []): Pembangunan
    {
        return Pembangunan::query()->create([
            'name' => $name,
            'location' => 'Dusun Uji',
            'category' => 'Infrastruktur',
            'budget' => 300000000,
            'start_date' => '2026-02-02',
            'end_date' => '2026-05-29',
            'status' => $status,
            'progress' => 75,
            'source' => 'Dana Desa',
            'executor' => 'TPK',
            ...$attributes,
        ]);
    }
}
