<?php

namespace App\Http\Controllers\transparansi;

use App\Http\Controllers\Controller;
use App\Services\BudgetDataService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RealisasiController extends Controller
{
    private const PER_PAGE = 10;

    private const STATUSES = ['Belum Dimulai', 'Sedang Berjalan', 'Selesai'];

    public function __invoke(Request $request, BudgetDataService $budgetData): View|StreamedResponse
    {
        $budget = $budgetData->all();
        $year = $budgetData->selectYear($budget['years'], $request->query('tahun'));
        $data = $budget['years'][$year] ?? ['updated' => null, 'activities' => []];
        $filter = $this->filter($request, $budget['bidang']);
        $matches = $this->matchingActivities($data['activities'], $budget['bidang'], $filter);

        if ($year !== null && $request->query('unduh') === 'excel') {
            return $this->excel($matches, $year);
        }

        return view('pages.realisasi', [
            'years' => array_keys($budget['years']),
            'year' => $year,
            'updated' => $data['updated'],
            'total' => $budgetData->totals(collect($data['activities'])),
            'fields' => $budgetData->fields($budget['bidang'], $data['activities']),
            'statuses' => self::STATUSES,
            'filter' => $filter,
            'matches' => $matches,
            'activities' => $this->paginate($matches, $request, ['tahun' => $year, ...array_filter($filter)]),
            'reportPdf' => $budgetData->reportPdfs()[$year] ?? null,
        ]);
    }

    /**
     * Filter values from the address; unknown values are ignored.
     *
     * @param  array<int, string>  $fields
     * @return array{q: string, bidang: int|null, status: string|null}
     */
    private function filter(Request $request, array $fields): array
    {
        $search = $request->query('q');
        $field = $request->query('bidang');
        $status = $request->query('status');

        return [
            'q' => is_string($search) ? trim($search) : '',
            'bidang' => is_string($field) && isset($fields[$field]) ? (int) $field : null,
            'status' => in_array($status, self::STATUSES, true) ? $status : null,
        ];
    }

    /**
     * @param  array<int, array{0: string, 1: int, 2: int, 3: int, 4: string}>  $activities
     * @param  array<int, string>  $fields
     * @param  array{q: string, bidang: int|null, status: string|null}  $filter
     * @return Collection<int, array{name: string, field: string, budget: int, realized: int, status: string}>
     */
    private function matchingActivities(array $activities, array $fields, array $filter): Collection
    {
        return collect($activities)
            ->filter(fn (array $row): bool => ($filter['q'] === '' || Str::contains($row[0], $filter['q'], ignoreCase: true))
                && ($filter['bidang'] === null || $row[1] === $filter['bidang'])
                && ($filter['status'] === null || $row[4] === $filter['status']))
            ->map(fn (array $row): array => [
                'name' => $row[0],
                'field' => $fields[$row[1]] ?? '',
                'budget' => $row[2],
                'realized' => $row[3],
                'status' => $row[4],
            ])
            ->values();
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $matches
     * @param  array<string, mixed>  $query
     */
    private function paginate(Collection $matches, Request $request, array $query): LengthAwarePaginator
    {
        $lastPage = max(1, (int) ceil($matches->count() / self::PER_PAGE));
        $page = min(max(1, $request->integer('halaman')), $lastPage);

        return (new LengthAwarePaginator($matches->forPage($page, self::PER_PAGE)->values(), $matches->count(), self::PER_PAGE, $page, [
            'path' => route('realisasi'),
            'pageName' => 'halaman',
            'query' => $query,
        ]))->fragment('kegiatan');
    }

    /**
     * CSV that opens directly in Excel: byte order mark and a separator line first.
     *
     * @param  Collection<int, array{name: string, field: string, budget: int, realized: int, status: string}>  $matches
     */
    private function excel(Collection $matches, int $year): StreamedResponse
    {
        $lines = $matches->map(fn (array $row, int $index): array => [
            $index + 1,
            $row['name'],
            $row['field'],
            $row['budget'],
            $row['realized'],
            $row['budget'] - $row['realized'],
            $row['budget'] ? round($row['realized'] / $row['budget'] * 100, 1) : 0,
            $row['status'],
        ])->prepend(['No', 'Nama Kegiatan', 'Bidang', 'Anggaran', 'Realisasi', 'Sisa Anggaran', 'Persentase (%)', 'Status']);

        return response()->streamDownload(function () use ($lines): void {
            echo "\u{FEFF}sep=;\n".$lines
                ->map(fn (array $line): string => collect($line)->map(fn (mixed $cell): string => '"'.str_replace('"', '""', (string) $cell).'"')->implode(';'))
                ->implode("\n");
        }, "laporan-realisasi-anggaran-{$year}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
