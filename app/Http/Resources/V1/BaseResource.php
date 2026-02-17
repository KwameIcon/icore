<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Number;

abstract class BaseResource extends JsonResource
{
    /**
     * Formatting: Standardize common fields across the whole API
     */
    public function with(Request $request): array
    {
        return [
            'status' => 'success',
        ];
    }

    /**
     * Helper to format dates consistently (Y-m-d H:i:s)
     */
    protected function formatDate($date): ?string
    {
        return $date ? $date->format('Y-m-d H:i:s') : null;
    }

    /**
     * Format: "2 days ago", "just now", "1 month ago"
     */
    protected function toRelative($date): ?string
    {
        return $date ? $date->diffForHumans() : null;
    }

    /**
     * Format: "Jan 15, 2026" (Great for clean UI cards)
     */
    protected function toReadable($date): ?string
    {
        return $date ? $date->toFormattedDateString() : null;
    }


    /**
     * Format currency: e.g., 1,500.00 GHS
     */
    protected function toCurrency($value, $currency = '$'): string
    {
        return $currency . ' ' . number_format($value, 2) ;
    }


    /**
     * User Avatars when image is not available
     */
    protected function getInitials($name): string
    {
        $initials = collect(explode(' ', $name))
            ->map(fn($segment) => mb_substr($segment, 0, 1))
            ->join('');

        return strtoupper($initials);
    }


    /**
     * Format: 1,200 (1.2k), 1,200,000 (1.2m)
     */
    protected function toCompactNumber($number): string
    {
        return Number::compact($number); // Available in Laravel 10/11
    }

    /**
     * For long articles OR descriptions, this tells the USER how long it will take to read.
     */
    protected function readingTime($text): string
    {
        $wordsPerMinute = 200;
        $words = str_word_count(strip_tags($text));
        $minutes = ceil($words / $wordsPerMinute);

        return $minutes . ' min read';
    }


    /**
     * A clean way to return progress for things like "Profile Completion" or "Steps."
     */
    protected function toPercentage($current, $total): float
    {
        if ($total <= 0) return 0;
        return round(($current / $total) * 100, 1);
    }
}
