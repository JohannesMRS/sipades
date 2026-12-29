<?php

namespace App\Services;

use App\Models\Pembangunan;
use App\Models\ProjectDocumentation;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ProjectPublicService
{
    /** Documentation stages in the order they are shown, with their public label. */
    private const STAGES = ['Sebelum' => 'Sebelum pembangunan', 'Proses' => 'Proses pembangunan', 'Setelah' => 'Setelah pembangunan'];

    /**
     * Projects from the earliest start date. Without a main photo, the latest documentation photo is used.
     *
     * @return Collection<int, array{id: int, name: string, location: string, category: string, budget: int, start: string|null, end: string|null, status: string, progress: int, source: string|null, executor: string|null, description: string|null, photo: string|null, documentation: Collection<int, array{stage: string, date: string|null, caption: string|null, photo: string}>}>
     */
    public function projects(): Collection
    {
        return Pembangunan::query()->with('documentation')->orderBy('start_date')->orderBy('id')->get()->toBase()->map(function (Pembangunan $project): array {
            $documentation = $project->documentation->toBase()->sortBy('date');
            $photo = $project->image ?: $documentation->last()?->image;

            return [
                'id' => $project->id,
                'name' => $project->name,
                'location' => $project->location,
                'category' => $project->category,
                'budget' => (int) $project->budget,
                'start' => $project->start_date?->translatedFormat('j F Y'),
                'end' => $project->end_date?->translatedFormat('j F Y'),
                'status' => $project->status,
                'progress' => (int) $project->progress,
                'source' => $project->source,
                'executor' => $project->executor,
                'description' => $project->description,
                'photo' => $photo ? $this->imageUrl($photo) : null,
                'documentation' => collect(self::STAGES)->flatMap(fn (string $label, string $stage): array => $documentation
                    ->where('stage', $stage)
                    ->map(fn (ProjectDocumentation $item): array => [
                        'stage' => $label,
                        'date' => $item->date?->translatedFormat('j F Y'),
                        'caption' => $item->caption,
                        'photo' => $this->imageUrl($item->image),
                    ])->values()->all())->values(),
            ];
        });
    }

    private function imageUrl(string $path): string
    {
        return Str::startsWith($path, ['http://', 'https://']) ? $path : '/storage/'.ltrim($path, '/');
    }
}
