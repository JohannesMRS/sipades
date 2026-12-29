<?php

namespace Tests\Feature;

use App\Filament\Pages\VillageSetting as VillageSettingPage;
use App\Models\PerangkatDesa;
use App\Models\User;
use App\Models\VillageSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class VillageSettingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_village_setting_can_be_saved(): void
    {
        VillageSetting::factory()->create([
            'id' => 1,
            'name' => 'Desa Uji',
            'population' => 1234,
        ]);

        $setting = VillageSetting::query()->findOrFail(1);

        $this->assertSame('Desa Uji', $setting->name);
        $this->assertSame(1234, $setting->population);
    }

    public function test_only_active_officials_are_returned_in_sort_order(): void
    {
        PerangkatDesa::query()->create(['name' => 'B', 'position' => 'Jabatan B', 'image' => 'b.jpg', 'sort_order' => 2, 'is_active' => true]);
        PerangkatDesa::query()->create(['name' => 'A', 'position' => 'Jabatan A', 'image' => 'a.jpg', 'sort_order' => 1, 'is_active' => true]);
        PerangkatDesa::query()->create(['name' => 'Nonaktif', 'position' => 'Jabatan C', 'image' => 'c.jpg', 'sort_order' => 0, 'is_active' => false]);

        $names = PerangkatDesa::query()->activeOrdered()->pluck('name')->all();

        $this->assertSame(['A', 'B'], $names);
    }

    public function test_public_home_page_remains_available(): void
    {
        $this->get('/')->assertOk();
    }

    /** @return array<string, array{?string, string}> */
    public static function logos(): array
    {
        return [
            'uploaded in the admin' => ['desa/logo-baru.png', '/storage/desa/logo-baru.png'],
            'bundled with the site' => ['images/logo.png', '/images/logo.png'],
            'external address' => ['https://example.com/logo.png', 'https://example.com/logo.png'],
            'not set' => [null, '/images/logo.png'],
        ];
    }

    #[DataProvider('logos')]
    public function test_logo_is_shown_on_public_pages_and_in_the_admin(?string $logo, string $address): void
    {
        VillageSetting::factory()->create(['id' => 1, 'logo' => $logo]);

        foreach (['/', '/apbdes', '/admin/login'] as $page) {
            $this->get($page)->assertOk()->assertSee('src="'.asset($address).'"', false);
        }
    }

    public function test_logo_uploaded_through_the_admin_form_appears_on_the_public_site(): void
    {
        Storage::fake('public');
        VillageSetting::factory()->create(['id' => 1, 'logo' => null, 'phone' => '081234567890', 'email' => 'desa@example.com']);
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        Livewire::test(VillageSettingPage::class)
            ->fillForm(['logo' => UploadedFile::fake()->image('logo.png', 200, 200)])
            ->call('save')
            ->assertHasNoFormErrors();

        $logo = VillageSetting::query()->findOrFail(1)->logo;
        Storage::disk('public')->assertExists($logo);
        $this->get('/')->assertSee('src="'.asset('storage/'.$logo).'"', false);
    }

    public function test_browser_tab_icon_follows_the_logo(): void
    {
        $setting = VillageSetting::factory()->create(['id' => 1, 'logo' => null]);

        foreach (['/', '/apbdes'] as $page) {
            $this->get($page)->assertSee('<link rel="icon" href="'.asset('favicon.ico').'">', false);
        }

        $setting->update(['logo' => 'desa/logo-baru.png']);

        foreach (['/', '/apbdes'] as $page) {
            $this->get($page)->assertSee('<link rel="icon" href="'.asset('storage/desa/logo-baru.png').'">', false);
        }
    }

    public function test_public_pages_have_a_search_description(): void
    {
        foreach (['/', '/apbdes', '/realisasi-anggaran', '/informasi-pembangunan', '/dokumen-publik', '/berita'] as $page) {
            $this->assertMatchesRegularExpression('/<meta name="description" content="[^"]{40,}">/', $this->get($page)->getContent(), $page);
        }
    }
}
