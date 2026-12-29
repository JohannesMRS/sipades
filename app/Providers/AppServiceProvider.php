<?php

namespace App\Providers;

use App\Models\Berita;
use App\Models\Gallery;
use App\Models\PerangkatDesa;
use App\Models\PotensiDesa;
use App\Models\VillageSetting;
use App\Services\BudgetDataService;
use Carbon\Carbon;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        // Foto dikecilkan di browser admin sebelum diunggah; foto yang sudah kecil dan dokumen tidak diubah
        FileUpload::configureUsing(fn (FileUpload $upload): FileUpload => $upload
            ->automaticallyResizeImagesMode('contain')
            ->automaticallyResizeImagesToWidth('1600')
            ->automaticallyResizeImagesToHeight('1600')
            ->automaticallyUpscaleImagesWhenResizing(false));

        View::composer('landing_page', function ($view): void {
            $fallback = config('village', []);
            $setting = VillageSetting::query()->find(1);
            $officials = PerangkatDesa::query()->activeOrdered()->get(['name', 'position', 'image'])->map(fn (PerangkatDesa $official): array => [
                'name' => $official->name ?: '—',
                'role' => $official->position ?: '—',
                'photo' => $official->image
                    ? (str_starts_with($official->image, 'http://') || str_starts_with($official->image, 'https://')
                        ? $official->image
                        : '/storage/'.ltrim($official->image, '/'))
                    : '',
            ])->all();

            $news = Berita::query()->published()->with('category')->orderByDesc('is_featured')->latest('published_at')->take(4)->get()->map(fn (Berita $berita): array => [
                'category' => $berita->category?->name ?? 'Berita',
                'date' => $berita->published_at?->translatedFormat('j F Y') ?? '—',
                'day' => $berita->published_at?->format('j'),
                'month' => $berita->published_at?->translatedFormat('M Y'),
                'datetime' => $berita->published_at?->toDateString(),
                'title' => $berita->title,
                'excerpt' => $berita->excerpt,
                'image' => $berita->image
                    ? (str_starts_with($berita->image, 'http://') || str_starts_with($berita->image, 'https://')
                        ? $berita->image
                        : '/storage/'.ltrim($berita->image, '/'))
                    : '',
                'url' => route('berita.show', $berita->slug),
                'content' => $berita->content ? [$berita->content] : null,
            ])->all();

            $potentials = PotensiDesa::query()->activeOrdered()->get(['title', 'category', 'description', 'image'])->map(fn (PotensiDesa $item): array => [
                'category' => $item->category ?: '—',
                'title' => $item->title ?: '—',
                'text' => $item->description ?: '—',
                'image' => $item->image
                    ? (str_starts_with($item->image, 'http://') || str_starts_with($item->image, 'https://')
                        ? $item->image
                        : '/storage/'.ltrim($item->image, '/'))
                    : '',
            ])->all();

            $gallery = Gallery::query()->activeOrdered()->get(['category', 'image', 'alt'])->map(fn (Gallery $item): array => [
                'cat' => $item->category ?: '—',
                'src' => $item->image
                    ? (str_starts_with($item->image, 'http://') || str_starts_with($item->image, 'https://')
                        ? $item->image
                        : '/storage/'.ltrim($item->image, '/'))
                    : '',
                'alt' => $item->alt ?: '—',
            ])->all();

            $address = $setting?->address ?: ($fallback['contact']['address'] ?? '—');
            $mapEmbed = $setting?->map_embed ?: 'https://www.google.com/maps?q='.urlencode((string) $address).'&output=embed';
            $mapLink = 'https://www.google.com/maps/search/?api=1&query='.urlencode((string) $address);

            $village = $fallback;
            $village['name'] = $setting?->name ?: ($fallback['name'] ?? '—');
            $village['tagline'] = $setting?->tagline ?: ($fallback['tagline'] ?? '—');
            $village['logo'] = $setting?->logoUrl() ?? ($fallback['logo'] ?? 'images/logo.png');
            $profileImage = $setting?->foto_profil;
            $profileMissions = is_array($setting?->misi) ? $setting->misi : [];
            $village['profile'] = [
                'description' => $setting?->deskripsi_singkat,
                'vision' => filled($setting?->visi) ? trim((string) $setting->visi) : null,
                'missions' => collect($profileMissions)->map(fn ($mission): string => trim(is_array($mission) ? (string) (reset($mission) ?: '') : (string) $mission))->filter()->values()->all(),
                'image' => filled($profileImage)
                    ? (str_starts_with($profileImage, 'http://') || str_starts_with($profileImage, 'https://')
                        ? $profileImage
                        : '/storage/'.ltrim($profileImage, '/'))
                    : '/images/desa.jpg',
                'has_content' => filled(trim(strip_tags((string) $setting?->sejarah)))
                    || filled($setting?->visi)
                    || collect($profileMissions)->contains(fn ($mission): bool => filled($mission))
                    || filled(trim(strip_tags((string) $setting?->letak_geografis)))
                    || filled($setting?->batas_utara)
                    || filled($setting?->batas_selatan)
                    || filled($setting?->batas_timur)
                    || filled($setting?->batas_barat),
            ];
            $village['officials'] = $officials ?: ($fallback['officials'] ?? []);
            $village['stats'] = [
                ['icon' => 'users', 'value' => $setting?->population === null ? '—' : number_format((int) $setting->population, 0, ',', '.'), 'label' => 'Jumlah Penduduk'],
                ['icon' => 'home', 'value' => $setting?->family_count === null ? '—' : number_format((int) $setting->family_count, 0, ',', '.'), 'label' => 'Kepala Keluarga'],
                ['icon' => 'map', 'value' => $setting?->hamlet_count === null ? '—' : number_format((int) $setting->hamlet_count, 0, ',', '.'), 'label' => 'Dusun'],
                ['icon' => 'area', 'value' => $setting?->area_size === null ? '—' : number_format((float) $setting->area_size, 1, ',', '.').' '.($setting->area_unit ?: 'km²'), 'label' => 'Luas Wilayah'],
            ];
            $village['contact'] = [
                'address' => $address,
                'phone' => $setting?->phone ?: '—',
                'email' => $setting?->email ?: '—',
                'hours' => $setting?->operational_hours ?: '—',
                'map_embed' => $mapEmbed,
                'map_link' => $mapLink,
            ];

            $village['budget'] = $this->budgetSummary(app(BudgetDataService::class)->all());

            if ($news !== []) {
                $village['news'] = $news;
            }
            if ($potentials !== []) {
                $village['potentials'] = $potentials;
            }
            if ($gallery !== []) {
                $village['gallery'] = $gallery;
            }

            $view->with('v', $village);
        });
    }

    /**
     * Summary of the latest active budget year for the home page, or null when no year exists.
     *
     * @param  array{years: array<int, array{income: array<int, array<int, mixed>>, activities: array<int, array<int, mixed>>}>}  $budget
     * @return array{year: int, updated: ?string, percent: float, income: string, expense: string, realized: string, has_gap: bool}|null
     */
    private function budgetSummary(array $budget): ?array
    {
        $year = array_key_first($budget['years'] ?? []);

        if ($year === null) {
            return null;
        }

        $data = $budget['years'][$year];
        $income = array_sum(array_column($data['income'], 2));
        $expense = array_sum(array_column($data['activities'], 2));
        $realized = array_sum(array_column($data['activities'], 3));
        $compact = fn (int $amount): string => $amount >= 1_000_000_000
            ? 'Rp '.number_format($amount / 1_000_000_000, 2, ',', '.').' miliar'
            : 'Rp '.number_format($amount / 1_000_000, 0, ',', '.').' juta';

        return [
            'year' => (int) $year,
            'updated' => $data['updated'] ?? null,
            'percent' => $expense > 0 ? round($realized / $expense * 100, 1) : 0.0,
            'income' => $compact($income),
            'expense' => $compact($expense),
            'realized' => $compact($realized),
            'has_gap' => $expense > $income,
        ];
    }
}
