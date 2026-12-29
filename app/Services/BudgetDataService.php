<?php

namespace App\Services;

use App\Models\BudgetField;
use App\Models\BudgetYear;
use Illuminate\Support\Collection;

class BudgetDataService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function all(): array
    {
        $fields = BudgetField::query()->orderBy('code')->get(['code', 'name'])->mapWithKeys(fn (BudgetField $field): array => [$field->code => $field->name])->all();

        $years = BudgetYear::query()->where('is_active', true)->with([
            'incomes:id,budget_year_id,group,name,budget_amount,realized_amount,updated_at',
            'financing:id,budget_year_id,type,name,budget_amount,realized_amount,updated_at',
            'activities:id,budget_year_id,budget_field_id,name,budget_amount,realized_amount,status,updated_at',
            'activities.field:id,code',
        ])->orderByDesc('year')->get()->mapWithKeys(function (BudgetYear $year): array {
            $lastChange = collect([$year->updated_at, $year->incomes->max('updated_at'), $year->financing->max('updated_at'), $year->activities->max('updated_at')])->filter()->max();

            return [$year->year => [
                'updated' => $lastChange?->translatedFormat('j F Y'),
                'income' => $year->incomes->map(fn ($row): array => [$row->group, $row->name, (int) $row->budget_amount, (int) $row->realized_amount])->values()->all(),
                'financing' => $year->financing->map(fn ($row): array => [$row->type, $row->name, (int) $row->budget_amount, (int) $row->realized_amount])->values()->all(),
                'activities' => $year->activities->sortBy('id')->map(fn ($row): array => [$row->name, (int) $row->field->code, (int) $row->budget_amount, (int) $row->realized_amount, $row->status])->values()->all(),
            ]];
        })->all();

        return ['bidang' => $fields, 'years' => $years];
    }

    /**
     * The requested year when it is available, otherwise the latest one.
     *
     * @param  array<int, array<string, mixed>>  $years
     */
    public function selectYear(array $years, mixed $requested): ?int
    {
        return is_string($requested) && isset($years[$requested]) ? (int) $requested : array_key_first($years);
    }

    /**
     * @param  Collection<int, array<int, mixed>>  $rows
     * @return array{budget: int, realized: int}
     */
    public function totals(Collection $rows): array
    {
        return ['budget' => (int) $rows->sum(2), 'realized' => (int) $rows->sum(3)];
    }

    /**
     * Expense totals per field (bidang).
     *
     * @param  array<int, string>  $names
     * @param  array<int, array<int, mixed>>  $activities
     * @return Collection<int, array{code: int, name: string, budget: int, realized: int}>
     */
    public function fields(array $names, array $activities): Collection
    {
        $byField = collect($activities)->groupBy(1);

        return collect($names)->map(fn (string $name, int $code): array => [
            'code' => $code,
            'name' => $name,
            ...$this->totals($byField->get($code, collect())),
        ])->values();
    }

    public function reportPdfs(): array
    {
        return BudgetYear::query()
            ->whereNotNull('report_pdf')
            ->pluck('report_pdf', 'year')
            ->map(fn (?string $path): string => str_starts_with((string) $path, 'http')
                ? (string) $path
                : '/storage/'.ltrim((string) $path, '/'))
            ->all();
    }
}
