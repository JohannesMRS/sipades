<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Support\PhotoSizes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PhotoSizesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_smaller_copy_is_made_once_and_keeps_the_original(): void
    {
        $this->photo('galeri/sawah.jpg', 1600, 1000);
        $original = Storage::disk('public')->get('galeri/sawah.jpg');

        $this->get('/storage/kecil/400/galeri/sawah.jpg.webp')->assertOk()->assertHeader('Content-Type', 'image/webp');

        $size = getimagesize(Storage::disk('public')->path('kecil/400/galeri/sawah.jpg.webp'));
        $this->assertSame([400, 250, IMAGETYPE_WEBP], [$size[0], $size[1], $size[2]]);
        $this->assertSame($original, Storage::disk('public')->get('galeri/sawah.jpg'));
        $this->assertSame(['kecil/400/galeri/sawah.jpg.webp'], Storage::disk('public')->allFiles('kecil'));
    }

    public function test_small_photo_is_not_enlarged(): void
    {
        $this->photo('galeri/kecil.png', 300, 200);

        $this->get('/storage/kecil/800/galeri/kecil.png.webp')->assertOk();

        $this->assertSame(300, getimagesize(Storage::disk('public')->path('kecil/800/galeri/kecil.png.webp'))[0]);
    }

    public function test_unreadable_photo_falls_back_to_the_original(): void
    {
        Storage::disk('public')->put('galeri/rusak.jpg', 'bukan foto');

        $this->get('/storage/kecil/400/galeri/rusak.jpg.webp')->assertRedirect('/storage/galeri/rusak.jpg');
    }

    /** @return array<string, array{string}> */
    public static function refusedAddresses(): array
    {
        return [
            'photo that does not exist' => ['/storage/kecil/400/galeri/tidak-ada.jpg.webp'],
            'size that is not offered' => ['/storage/kecil/401/galeri/sawah.jpg.webp'],
            'file that is not a photo' => ['/storage/kecil/400/dokumen-publik/laporan.pdf.webp'],
            'path outside the folder' => ['/storage/kecil/400/../../galeri/sawah.jpg.webp'],
            'copy of a copy' => ['/storage/kecil/400/kecil/400/galeri/sawah.jpg.webp'],
        ];
    }

    #[DataProvider('refusedAddresses')]
    public function test_other_addresses_never_create_a_file(string $address): void
    {
        $this->photo('galeri/sawah.jpg', 1600, 1000);
        Storage::disk('public')->put('dokumen-publik/laporan.pdf', 'pdf');

        $this->assertContains($this->get($address)->getStatusCode(), [403, 404]);
        $this->assertSame([], Storage::disk('public')->allFiles('kecil'));
    }

    public function test_home_page_offers_smaller_sizes_for_uploads_only(): void
    {
        Gallery::query()->create(['category' => 'Alam', 'image' => 'galeri/sawah.jpg', 'alt' => 'Sawah', 'sort_order' => 1, 'is_active' => true]);

        $this->get('/')->assertOk()->assertSee('srcset="/storage/kecil/400/galeri/sawah.jpg.webp 400w, /storage/kecil/800/galeri/sawah.jpg.webp 800w, /storage/kecil/1200/galeri/sawah.jpg.webp 1200w, /storage/kecil/1600/galeri/sawah.jpg.webp 1600w"', false);
        $this->assertNull(PhotoSizes::srcset('https://example.com/foto.jpg'));
        $this->assertNull(PhotoSizes::srcset('/images/desa.jpg'));
        $this->assertNull(PhotoSizes::srcset(null));
    }

    private function photo(string $path, int $width, int $height): void
    {
        Storage::disk('public')->put($path, UploadedFile::fake()->image(basename($path), $width, $height)->getContent());
    }
}
