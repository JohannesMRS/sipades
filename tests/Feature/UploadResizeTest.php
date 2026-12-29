<?php

namespace Tests\Feature;

use App\Filament\Pages\VillageSetting as VillageSettingPage;
use App\Filament\Resources\Galleries\Pages\CreateGallery;
use App\Models\User;
use App\Models\VillageSetting;
use Filament\Forms\Components\FileUpload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UploadResizeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        VillageSetting::factory()->create(['id' => 1]);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_photos_are_reduced_to_1600_pixels_and_never_enlarged(): void
    {
        Livewire::test(CreateGallery::class)
            ->assertFormFieldExists('image', fn (FileUpload $field): bool => $this->fitsInside($field, '1600'));
    }

    public function test_logo_is_reduced_to_512_pixels(): void
    {
        Livewire::test(VillageSettingPage::class)
            ->assertFormFieldExists('logo', fn (FileUpload $field): bool => $this->fitsInside($field, '512'));
    }

    private function fitsInside(FileUpload $field, string $size): bool
    {
        return $field->getAutomaticallyResizeImagesMode() === 'contain'
            && $field->getAutomaticallyResizeImagesWidth() === $size
            && $field->getAutomaticallyResizeImagesHeight() === $size
            && ! $field->shouldAutomaticallyUpscaleImagesWhenResizing();
    }
}
