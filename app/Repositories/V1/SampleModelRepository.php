<?php

namespace App\Repositories\V1;

use Illuminate\Database\Eloquent\Model;
use Spatie\QueryBuilder\AllowedFilter;

class SampleModelRepository extends BaseRepository
{
    public function __construct(Model $model)
    {
        parent::__construct($model);
    }

    public function getFilteredTickets()
    {
        return $this->query(
            allowedFilters: [
                'status',
                'priority',
                // Nested filtering for your relationships
                //use dot notation in the allowedFilters array. This tells the Query Builder to look into the related tables.
                // Make sure you have the relationship defined in your model
                AllowedFilter::exact('product', 'product.slug'),
                AllowedFilter::exact('policy', 'policy.type'),
                // Simple Partial Search
                \Spatie\QueryBuilder\AllowedFilter::partial('search', 'title'),

                // Advanced Search (Searching multiple columns)
                \Spatie\QueryBuilder\AllowedFilter::callback('global_search', function ($query, $value) {
                    $query->where(function ($q) use ($value) {
                        $q->where('title', 'LIKE', "%{$value}%")
                            ->orWhere('description', 'LIKE', "%{$value}%")
                            ->orWhere('ticket_number', 'LIKE', "%{$value}%");
                    });
                }),

                // Date Range
                \Spatie\QueryBuilder\AllowedFilter::callback('between_dates', function ($query, $value) {
                    // Expecting an array or comma-separated string: "2023-01-01,2023-12-31"
                    $dates = is_array($value) ? $value : explode(',', $value);

                    if (count($dates) === 2) {
                        $query->whereBetween('created_at', [$dates[0], $dates[1]]);
                    }
                }),
            ],
            allowedSorts: ['created_at', 'status'],
            allowedIncludes: ['product', 'policy', 'user']
        );
    }
}
