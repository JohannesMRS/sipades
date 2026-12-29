<?php

namespace App\Http\Controllers\transparansi;

use App\Http\Controllers\Controller;
use App\Services\BudgetDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ApbdesController extends Controller
{
    /** Order of the income sources on the page; other sources follow after these. */
    private const INCOME_GROUPS = ['Pendapatan Asli Desa (PADes)', 'Pendapatan Transfer', 'Pendapatan Lain-lain'];

    public function __invoke(Request $request, BudgetDataService $budgetData): View
    {
        $budget = $budgetData->all();
        $years = array_keys($budget['years']);
        $requested = $request->query('tahun');
        $year = is_string($requested) && isset($budget['years'][$requested]) ? (int) $requested : ($years[0] ?? null);
        $data = $budget['years'][$year] ?? ['updated' => null, 'income' => [], 'financing' => [], 'activities' => []];

        $financing = collect($data['financing'])->groupBy(0)->map(fn (Collection $rows): array => $this->totals($rows));
        $financingIn = $financing->get('Penerimaan', ['budget' => 0, 'realized' => 0]);
        $financingOut = $financing->get('Pengeluaran', ['budget' => 0, 'realized' => 0]);

        return view('pages.apbdes', [
            'years' => $years,
            'year' => $year,
            'updated' => $data['updated'],
            'income' => $this->totals(collect($data['income'])),
            'expense' => $this->totals(collect($data['activities'])),
            'financing' => [
                'in' => $financingIn['budget'],
                'out' => $financingOut['budget'],
                'net' => $financingIn['budget'] - $financingOut['budget'],
                'net_realized' => $financingIn['realized'] - $financingOut['realized'],
            ],
            'incomeGroups' => $this->incomeGroups($data['income']),
            'fields' => $this->fields($budget['bidang'], $data['activities']),
        ]);
    }

    /**
     * @param  Collection<int, array<int, mixed>>  $rows
     * @return array{budget: int, realized: int}
     */
    private function totals(Collection $rows): array
    {
        return ['budget' => (int) $rows->sum(2), 'realized' => (int) $rows->sum(3)];
    }

    /**
     * Income rows per source, the largest amount first.
     *
     * @param  array<int, array{0: string, 1: string, 2: int, 3: int}>  $income
     * @return Collection<string, Collection<int, array{name: string, budget: int, realized: int}>>
     */
    private function incomeGroups(array $income): Collection
    {
        return collect($income)
            ->sortByDesc(2)
            ->groupBy(0)
            ->map(fn (Collection $rows): Collection => $rows->map(fn (array $row): array => ['name' => $row[1], 'budget' => $row[2], 'realized' => $row[3]]))
            ->sortBy(function (Collection $rows, string $group): int {
                $position = array_search($group, self::INCOME_GROUPS, true);

                return $position === false ? count(self::INCOME_GROUPS) : $position;
            });
    }

    /**
     * Expense totals per field (bidang).
     *
     * @param  array<int, string>  $names
     * @param  array<int, array<int, mixed>>  $activities
     * @return Collection<int, array{code: int, name: string, budget: int, realized: int}>
     */
    private function fields(array $names, array $activities): Collection
    {
        $byField = collect($activities)->groupBy(1);

        return collect($names)->map(fn (string $name, int $code): array => [
            'code' => $code,
            'name' => $name,
            ...$this->totals($byField->get($code, collect())),
        ])->values();
    }
}
