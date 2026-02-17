<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;

class ApiPagination
{
    public static function make(LengthAwarePaginator $paginator): array
    {
        return [
            'total'         => $paginator->total(),
            'count'         => $paginator->count(),
            'per_page'      => $paginator->perPage(),
            'current_page'  => $paginator->currentPage(),
            'total_pages'   => $paginator->lastPage(),
            'links' => [
                'next'     => $paginator->nextPageUrl(),
                'previous' => $paginator->previousPageUrl(),
                'first'    => $paginator->url(1),
                'last'     => $paginator->url($paginator->lastPage()),
            ],
            'path'         => $paginator->path(),
            'from'         => $paginator->firstItem(),
            'to'           => $paginator->lastItem(),
        ];
    }
}