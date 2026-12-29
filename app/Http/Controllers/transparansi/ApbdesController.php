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
        $year = $budgetData->selectYear($budget['years'], $request->query('tahun'));
        $data = $budget['years'][$year] ?? ['updated' => null, 'income' => [], 'financing' => [], 'activities' => []];

        $financing = collect($data['financing'])->groupBy(0)->map(fn (Collection $rows): array => $budgetData->totals($rows));
        $financingIn = $financing->get('Penerimaan', ['budget' => 0, 'realized' => 0]);
        $financingOut = $financing->get('Pengeluaran', ['budget' => 0, 'realized' => 0]);

        return view('pages.apbdes', [
            'years' => array_keys($budget['years']),
            'year' => $year,
            'updated' => $data['updated'],
            'income' => $budgetData->totals(collect($data['income'])),
            'expense' => $budgetData->totals(collect($data['activities'])),
            'financing' => [
                'in' => $financingIn['budget'],
                'out' => $financingOut['budget'],
                'net' => $financingIn['budget'] - $financingOut['budget'],
                'net_realized' => $financingIn['realized'] - $financingOut['realized'],
            ],
            'incomeGroups' => $this->incomeGroups($data['income']),
            'fields' => $budgetData->fields($budget['bidang'], $data['activities']),
        ]);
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
}
