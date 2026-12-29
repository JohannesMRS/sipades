<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\BeritaCategory;
use App\Models\BudgetActivity;
use App\Models\BudgetField;
use App\Models\BudgetYear;
use App\Models\Gallery;
use App\Models\PerangkatDesa;
use App\Models\PotensiDesa;
use App\Models\VillageSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_shows_title_and_welcome_text(): void
    {
        VillageSetting::factory()->create(['id' => 1, 'name' => 'Desa Uji']);

        $this->get('/')->assertOk()
            ->assertSeeTextInOrder(['Mengenal Desa,', 'Membangun Masa', 'Depan Bersama.', 'Selamat datang di website resmi Desa Uji'])
            ->assertSee('/images/hero-sawah-1600.webp', false);
    }

    public function test_landing_page_does_not_load_google_fonts(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertSee('Prata', false);
    }

    public function test_hero_button_opens_full_profile_only_when_it_exists(): void
    {
        $setting = VillageSetting::factory()->create(['id' => 1]);

        $this->get('/')->assertSee('<a class="lp-btn lp-btn-utama" href="#profil">Profil Desa</a>', false);

        $setting->update(['visi' => 'Visi Uji']);

        $this->get('/')->assertSee('<a class="lp-btn lp-btn-utama" href="'.route('profil-desa').'">Selengkapnya Tentang Desa</a>', false);
    }

    public function test_menu_only_links_to_sections_that_exist(): void
    {
        config(['village.potentials' => [], 'village.news' => [], 'village.officials' => []]);

        $html = $this->get('/')->assertOk()->getContent();
        preg_match_all('/href="#([a-z]+)"/', $html, $links);

        $this->assertNotEmpty($links[1]);
        foreach (array_unique($links[1]) as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        foreach (['potensi', 'pemerintahan', 'informasi'] as $id) {
            $this->assertStringNotContainsString('href="#'.$id.'"', $html);
        }
    }

    public function test_icon_only_menu_button_keeps_its_name_for_screen_readers(): void
    {
        foreach (['/', '/apbdes'] as $page) {
            $this->get($page)->assertOk()->assertSee('<button type="button" class="lp-menu" aria-label="Menu" aria-expanded="false"', false);
        }
    }

    public function test_footer_phone_and_email_are_links_on_every_page(): void
    {
        VillageSetting::factory()->create(['id' => 1, 'phone' => '0812 3456', 'email' => 'desa@example.test']);

        foreach (['/', '/apbdes'] as $page) {
            $footer = strstr($this->get($page)->assertOk()->getContent(), '<footer');

            $this->assertStringContainsString('<a href="tel:08123456">0812 3456</a>', $footer);
            $this->assertStringContainsString('<a href="mailto:desa@example.test">desa@example.test</a>', $footer);
        }
    }

    public function test_footer_keeps_student_project_note_and_public_information_links(): void
    {
        VillageSetting::factory()->create(['id' => 1, 'name' => 'Desa Uji', 'address' => 'Jalan Uji 1', 'phone' => null]);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertSame(1, preg_match('/<footer class="lp lp-footer">.*<\/footer>/s', $html, $footer));

        $this->assertStringContainsString('Ini adalah proyek mata kuliah semata, kesamaan nama, alamat, dan lain-lain merupakan ketidaksengajaan', $footer[0]);
        $this->assertStringContainsString('Jalan Uji 1', $footer[0]);
        $this->assertStringNotContainsString('—', $footer[0]);
        foreach (['apbdes', 'realisasi', 'pembangunan', 'dokumen'] as $route) {
            $this->assertStringContainsString('href="'.route($route).'"', $footer[0]);
        }
    }

    public function test_stats_without_value_are_hidden(): void
    {
        VillageSetting::factory()->create(['id' => 1, 'population' => 1650, 'hamlet_count' => null]);

        $this->get('/')->assertOk()
            ->assertSeeText('1.650')
            ->assertSeeText('Jumlah Penduduk')
            ->assertDontSee('>Dusun<', false);
    }

    public function test_vision_and_missions_are_shown_as_written(): void
    {
        VillageSetting::factory()->create(['id' => 1, 'visi' => "Visi satu\nVisi dua", 'misi' => ['Misi uji']]);

        $this->get('/')->assertOk()
            ->assertSee('<li class="lp-m" style="--i: 1">Visi dua</li>', false)
            ->assertSeeTextInOrder(['Visi', 'Visi satu', 'Visi dua', 'Misi', 'Misi uji']);
    }

    public function test_vision_section_is_hidden_when_empty(): void
    {
        VillageSetting::factory()->create(['id' => 1]);

        $this->get('/')->assertOk()->assertDontSee('lp-visi', false);
    }

    public function test_sections_follow_the_menu_order(): void
    {
        $this->get('/')->assertOk()->assertSeeInOrder([
            'id="beranda"', 'id="profil"', 'id="potensi"', 'id="pemerintahan"', 'id="layanan"', 'id="informasi"', 'id="galeri"', 'id="kontak"',
        ], false);
    }

    public function test_potentials_are_listed_by_category_with_tourism_open_first(): void
    {
        $this->createPotential('Sawah Hijau', 'Pertanian', 1);
        $this->createPotential('Air Terjun', 'Wisata Desa', 2);

        $html = $this->get('/')->assertOk()
            ->assertSee('<span class="lp-daftar-judul">Pertanian</span>', false)
            ->assertSeeText('Sawah Hijau')
            ->getContent();

        $this->assertSame(1, preg_match_all('/aria-expanded="true" aria-controls="lp-potensi-(\d+)"/', $html, $open));
        $this->assertSame('1', $open[1][0]);
    }

    public function test_potentials_with_the_same_category_are_listed_by_title(): void
    {
        $this->createPotential('Kopi Bukit', 'UMKM', 1);
        $this->createPotential('Keripik Pisang', 'UMKM', 2);

        $this->get('/')->assertOk()
            ->assertSee('<span class="lp-daftar-judul">Kopi Bukit</span>', false)
            ->assertSee('<span class="lp-daftar-judul">Keripik Pisang</span>', false);
    }

    public function test_village_head_comes_first_and_missing_photo_has_no_image(): void
    {
        $this->createOfficial('Ani', 'Sekretaris Desa', 'a.jpg', 1);
        $this->createOfficial('Citra', 'Wakil Kepala Desa', 'c.jpg', 2);
        $this->createOfficial('Budi', 'Kepala Desa', '', 3);

        $html = $this->get('/')->assertOk()
            ->assertSeeInOrder(['<h3>Budi</h3>', '<h3>Ani</h3>', '<h3>Citra</h3>'], false)
            ->assertSee('src="/storage/a.jpg" alt="Foto Sekretaris Desa"', false)
            ->assertDontSee('alt="Foto Kepala Desa"', false)
            ->getContent();

        $this->assertSame(1, substr_count($html, '<h3>Budi</h3>'));
    }

    public function test_transparency_shows_the_latest_budget_year(): void
    {
        $this->createBudget(2025, 1000000, 950000);
        $this->createBudget(2026, 1000000, 681000);

        $this->get('/')->assertOk()
            ->assertSeeText('68,1%')
            ->assertSeeText('tahun anggaran 2026')
            ->assertSee('--isi: 0.681', false)
            ->assertSee('aria-label="68,1 persen belanja terealisasi"', false)
            ->assertSeeText('Selisih belanja ditutup dari pembiayaan desa.');
    }

    public function test_transparency_links_remain_without_budget_year(): void
    {
        $html = $this->get('/')->assertOk()
            ->assertDontSeeText('Belanja desa yang sudah terealisasi')
            ->getContent();

        $this->assertSame(1, preg_match('/<section id="layanan" class="lp lp-trans">.*?<\/section>/s', $html, $section));
        foreach (['apbdes', 'realisasi', 'pembangunan', 'dokumen'] as $route) {
            $this->assertStringContainsString('href="'.route($route).'"', $section[0]);
        }
    }

    public function test_latest_news_are_all_linked_and_missing_photo_has_no_image(): void
    {
        $category = BeritaCategory::query()->create(['name' => 'Pengumuman', 'slug' => 'pengumuman']);
        $items = Berita::factory()->count(3)->create(['berita_category_id' => $category->id]);
        $withoutPhoto = Berita::factory()->create(['berita_category_id' => $category->id, 'image' => null]);

        $html = $this->get('/')->assertOk()
            ->assertSee('href="'.route('berita').'"', false)
            ->getContent();

        $this->assertSame(1, preg_match('/<section id="informasi" class="lp lp-krem lp-berita".*?<\/section>/s', $html, $section));
        foreach ($items->push($withoutPhoto) as $item) {
            $this->assertStringContainsString('href="'.route('berita.show', $item->slug).'"', $section[0]);
        }
        $this->assertSame(3, substr_count($section[0], '<img '));
        $this->assertSame(4, substr_count($section[0], '<span class="lp-pengumuman">Pengumuman</span>'));
    }

    public function test_gallery_filter_only_appears_with_several_categories(): void
    {
        $this->createGalleryPhoto('Kegiatan', 'Foto A', 1);

        $this->get('/')->assertOk()
            ->assertSee('lp-galeri-tunggal', false)
            ->assertSee('alt="Foto A"', false)
            ->assertDontSee('data-filter', false);

        $this->createGalleryPhoto('Lingkungan', 'Foto B', 2);

        $this->get('/')->assertOk()
            ->assertDontSee('lp-galeri-tunggal', false)
            ->assertSee('alt="Foto B"', false)
            ->assertSee('data-filter="Lingkungan"', false);
    }

    public function test_gallery_is_hidden_when_empty(): void
    {
        config(['village.gallery' => []]);

        $this->get('/')->assertOk()->assertDontSee('id="galeri"', false);
    }

    public function test_contact_links_use_phone_and_email_and_skip_empty_values(): void
    {
        VillageSetting::factory()->create(['id' => 1, 'phone' => '0812 3456', 'email' => 'desa@example.test', 'operational_hours' => null]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, preg_match('/<section id="kontak" class="lp lp-kontak">.*?<\/section>/s', $html, $section));
        $this->assertStringContainsString('<a class="lp-btn lp-btn-utama" href="tel:08123456">Hubungi Pemerintah Desa</a>', $section[0]);
        $this->assertStringContainsString('href="mailto:desa@example.test"', $section[0]);
        $this->assertStringContainsString('title="Peta lokasi kantor desa"', $section[0]);
        $this->assertStringNotContainsString('Jam Operasional', $section[0]);
    }

    private function createGalleryPhoto(string $category, string $alt, int $order): void
    {
        Gallery::query()->create([
            'category' => $category,
            'image' => 'galeri/'.$order.'.jpg',
            'alt' => $alt,
            'sort_order' => $order,
            'is_active' => true,
        ]);
    }

    private function createBudget(int $year, int $budget, int $realized): void
    {
        $budgetYear = BudgetYear::query()->create(['year' => $year, 'is_active' => true]);
        $field = BudgetField::query()->firstOrCreate(['code' => 1], ['name' => 'Pemerintahan']);
        BudgetActivity::query()->create([
            'budget_year_id' => $budgetYear->id,
            'budget_field_id' => $field->id,
            'name' => 'Kegiatan Uji',
            'budget_amount' => $budget,
            'realized_amount' => $realized,
            'status' => 'Sedang Berjalan',
        ]);
    }

    private function createOfficial(string $name, string $position, string $image, int $order): void
    {
        PerangkatDesa::query()->create([
            'name' => $name,
            'position' => $position,
            'image' => $image,
            'sort_order' => $order,
            'is_active' => true,
        ]);
    }

    private function createPotential(string $title, string $category, int $order): void
    {
        PotensiDesa::query()->create([
            'title' => $title,
            'type' => 'umkm',
            'category' => $category,
            'description' => 'Uraian '.$title,
            'sort_order' => $order,
            'is_active' => true,
        ]);
    }
}
