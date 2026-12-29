<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\BeritaCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_news_is_visible_by_slug(): void
    {
        $category = BeritaCategory::query()->create(['name' => 'Berita', 'slug' => 'berita']);
        $news = Berita::factory()->create([
            'berita_category_id' => $category->id,
            'title' => 'Berita Terbit',
            'slug' => 'berita-terbit',
            'status' => 'terbit',
            'published_at' => now()->subHour(),
        ]);

        $this->get('/berita/'.$news->slug)->assertOk()->assertSee('Berita Terbit');
    }

    public function test_draft_and_future_news_are_not_visible(): void
    {
        $category = BeritaCategory::query()->create(['name' => 'Berita', 'slug' => 'berita']);
        Berita::factory()->create([
            'berita_category_id' => $category->id,
            'slug' => 'berita-draft',
            'status' => 'draft',
            'published_at' => now()->subHour(),
        ]);
        Berita::factory()->create([
            'berita_category_id' => $category->id,
            'slug' => 'berita-masa-depan',
            'status' => 'terbit',
            'published_at' => now()->addDay(),
        ]);

        $this->get('/berita/berita-draft')->assertNotFound();
        $this->get('/berita/berita-masa-depan')->assertNotFound();
    }

    public function test_news_index_supports_search_and_category_filter(): void
    {
        $category = BeritaCategory::query()->create(['name' => 'Pengumuman', 'slug' => 'pengumuman']);
        Berita::factory()->create([
            'berita_category_id' => $category->id,
            'title' => 'Pengumuman Pajak PBB',
            'excerpt' => 'Informasi pembayaran pajak',
            'slug' => 'pengumuman-pajak-pbb',
        ]);

        $this->get('/berita?q=PBB')->assertOk()->assertSee('Pengumuman Pajak PBB');
        $this->get('/berita?kategori=pengumuman')->assertOk()->assertSee('Pengumuman Pajak PBB');
    }

    public function test_news_index_uses_the_new_layout_and_ignores_malformed_filters(): void
    {
        $category = BeritaCategory::query()->create(['name' => 'Pengumuman', 'slug' => 'pengumuman']);
        Berita::factory()->create(['berita_category_id' => $category->id, 'title' => 'Pajak <b>PBB</b>', 'slug' => 'pajak', 'image' => 'berita/pajak.jpg', 'published_at' => '2026-11-19 08:00:00']);
        Berita::factory()->create(['berita_category_id' => $category->id, 'title' => 'Tanpa Foto', 'slug' => 'tanpa-foto', 'image' => null, 'published_at' => '2026-11-18 08:00:00']);
        $this->travelTo('2026-12-01');

        $response = $this->get('/berita?q[]=x&kategori[]=x')->assertOk()
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertDontSee('<b>PBB</b>', false)
            ->assertSee('src="/storage/berita/pajak.jpg"', false)
            ->assertSee('datetime="2026-11-19"', false)
            ->assertSeeTextInOrder(['Semua', 'Pengumuman', '19 November 2026', 'Pajak <b>PBB</b>', 'Tanpa Foto'])
            ->assertDontSeeText('Hapus filter');
        $this->assertSame(1, substr_count($response->getContent(), 'lp-kabar-foto'));

        $this->get('/berita?q=pajak')->assertOk()
            ->assertSee('href="'.e(route('berita', ['q' => 'pajak', 'kategori' => 'pengumuman'])).'"', false)
            ->assertSeeText('Hapus filter');
        $this->get('/berita?q=zzz')->assertOk()->assertSeeText('Tidak ada berita yang cocok dengan pencarian atau filter Anda.');
    }

    public function test_news_page_shows_sanitized_content_and_up_to_three_other_news(): void
    {
        $category = BeritaCategory::query()->create(['name' => 'Berita', 'slug' => 'berita']);
        $this->travelTo('2026-12-01');
        Berita::factory()->create(['berita_category_id' => $category->id, 'title' => 'Berita Utama', 'slug' => 'utama', 'excerpt' => 'Ringkasan "utama"', 'content' => '<p>Isi berita</p><script>alert(1)</script>', 'published_at' => '2026-11-19 08:00:00']);
        foreach (range(1, 4) as $number) {
            Berita::factory()->create(['berita_category_id' => $category->id, 'title' => 'Kabar '.$number, 'slug' => 'kabar-'.$number, 'published_at' => now()->subDays($number)]);
        }

        $this->get('/berita/utama')->assertOk()
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertSee('<meta name="description" content="Ringkasan &quot;utama&quot;">', false)
            ->assertSee('<h1>Berita Utama</h1>', false)
            ->assertSee('<p>Isi berita</p>', false)
            ->assertDontSee('alert(1)', false)
            ->assertSeeTextInOrder(['Berita, 19 November 2026', 'Isi berita', 'Semua Berita', 'Berita Lainnya', 'Kabar 1', 'Kabar 2', 'Kabar 3'])
            ->assertDontSeeText('Kabar 4');
    }

    public function test_news_page_without_image_content_or_other_news_does_not_fail(): void
    {
        Berita::factory()->create(['title' => 'Sendiri', 'slug' => 'sendiri', 'excerpt' => 'Ringkasan saja', 'content' => null, 'image' => null]);

        $this->get('/berita/sendiri')->assertOk()
            ->assertSeeText('Ringkasan saja')
            ->assertDontSee('lp-artikel-foto', false)
            ->assertDontSeeText('Berita Lainnya');
    }

    public function test_news_index_paginates_beyond_the_first_six_items(): void
    {
        $category = BeritaCategory::query()->create(['name' => 'Berita', 'slug' => 'berita']);
        foreach (range(1, 7) as $number) {
            Berita::factory()->create([
                'berita_category_id' => $category->id,
                'title' => 'Kabar Nomor '.$number,
                'slug' => 'kabar-nomor-'.$number,
                'published_at' => now()->subDays($number),
            ]);
        }

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Menampilkan 1–6 dari 7 berita')
            ->assertDontSee('Kabar Nomor 7');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Kabar Nomor 7')
            ->assertSee('aria-current="page"', false);
    }
}
