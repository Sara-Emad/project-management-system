<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait CommonQueryScopes
{
    /**
     * Filter by status.
     *
     * @param  Builder  $query
     * @param  string|null  $status
     * @return Builder
     */
    public function scopeFilterByStatus(Builder $query, ?string $status = null): Builder
    {
        if ($status && in_array($status, $this->getStatusOptions())) {
            return $query->where('status', $status);
        }

        return $query;
    }

    /**
     * Search by title.
     *
     * @param  Builder  $query
     * @param  string|null  $search
     * @return Builder
     */
    public function scopeSearchByTitle(Builder $query, ?string $search = null): Builder
    {
        if ($search) {
            return $query->where('title', 'like', '%' . $search . '%');
        }

        return $query;
    }

    /**
     * Get available status options.
     * Override this method in models that use this trait.
     *
     * @return array
     */
    protected function getStatusOptions(): array
    {
        // Default status options - can be overridden in models
        return ['pending', 'in-progress', 'done'];
    }
}

