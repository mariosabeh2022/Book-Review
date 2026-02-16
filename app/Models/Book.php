<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Review;
use Illuminate\Support\Facades\Cache;

class Book extends Model
{
    use HasFactory;

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeTitle(Builder $query, $title): Builder
    {
        return $query->where('title', 'LIKE', '%' . $title . '%');
    }

    public function scopeWithReviewsCount(Builder $query, $from = null, $to = null): Builder
    {
        return $query->withCount(['reviews' => fn(Builder $q) => $this->dateRangeFilter($q, $from, $to)], 'reviews_count');
    }

    public function scopeWithAverageRating(Builder $query, $from = null, $to = null): Builder
    {
        return $query->withAvg(relation: ['reviews' => fn(Builder $q) => $this->dateRangeFilter($q, $from, $to)], column: 'rating');
    }

    public function scopePopular(Builder $query, $from =  null, $to = null): Builder
    {
        return $query->withReviewsCount()->orderBy('reviews_count', 'desc');
    }

    public function scopeHighestRated(Builder $query, $from = null, $to = null): Builder
    {
        return $query->withAverageRating($from, $to)->orderBy('reviews_avg_rating', 'desc');
    }

    public function scopeMinReviews(Builder $query, int $minReviews): Builder
    {
        return $query->withCount('reviews')->having('reviews_count', '>=', $minReviews);
    }

    private function dateRangeFilter(Builder $query, $from = null, $to = null)
    {
        if ($from && !$to) {
            $query->where('created_at', '>=', $from);
        } elseif (!$from && $to) {
            $query->where('created_at', '<=', $to);
        } elseif ($from && $to) {
            $query->whereBetween('created_at', [$from, $to]);
        }

        return $query;
    }


    public function scopePopularLastMonth(Builder $query): Builder
    {
        return $query->popular(from: now()->subMonth(), to: now())->highestRated(now()->subMonth(), to: now())->minReviews(2);
    }

    public function scopePopularLast6Month(Builder $query): Builder
    {
        return $query->popular(from: now()->subMonths(6), to: now())->highestRated(now()->subMonths(6), to: now())->minReviews(5);
    }

    public function scopeHighestRatedLastMonth(Builder $query): Builder
    {
        return $query->highestRated(now()->subMonth(), to: now())->minReviews(2);
    }

    public function scopeHighestRatedLast6Months(Builder $query): Builder
    {
        return $query->highestRated(now()->subMonths(6), to: now())->minReviews(5);
    }

    protected static function booted()
    {
        static::updated(fn(Book $book) => Cache::forget("book:{$book->id}"));
        static::deleted(fn(Book $book) => Cache::forget("book:{$book->id}"));
    }
}
