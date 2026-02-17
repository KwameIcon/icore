<?php

namespace App\Repositories\V1;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\QueryBuilder;

abstract class BaseRepository
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * The Dynamic Query Method
     */
    public function query(
        array $allowedFilters = [],
        array $allowedSorts = [],
        array $allowedIncludes = [],
        int $defaultPerPage = 15
    ): LengthAwarePaginator {
        return QueryBuilder::for($this->model)
            ->allowedFilters($allowedFilters)
            ->allowedSorts($allowedSorts)
            ->allowedIncludes($allowedIncludes)
            ->defaultSort('-created_at')
            ->paginate(request('per_page', $defaultPerPage))
            ->withQueryString();
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?Model
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->find($id)->update($data);
    }

    public function delete(int $id): bool
    {
        return $this->find($id)->delete();
    }


    /**
     * Count the number of records between two dates
     */
    public function countBetween($start, $end): int
    {
        return $this->model->whereBetween('created_at', [$start, $end])->count();
    }


    /**
     * Get trend data grouped by 'day', 'month', or 'year'
     */
    public function getTrend($start, $end, string $groupBy = 'day'): \Illuminate\Support\Collection
    {
        $format = match ($groupBy) {
            'year'  => '%Y-%m',    // Group by Month
            'month' => '%Y-%v',    // Group by Week (ISO Week)
            default => '%Y-%m-%d', // Group by Day
        };

        return $this->model->whereBetween('created_at', [$start, $end])
            ->selectRaw("DATE_FORMAT(created_at, '$format') as period, COUNT(*) as count")
            ->groupBy('period')
            ->orderBy('period', 'ASC')
            ->get();
    }
}
