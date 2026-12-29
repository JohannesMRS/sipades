<?php

namespace Tests\Feature;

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
}
