<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\Cache;

class ProjectCacheService
{
    /**
     * Cache TTL in minutes.
     */
    protected int $cacheTtl = 15;

    /**
     * Get cached projects with optional filters.
     *
     * @param  array  $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getCachedProjects(array $filters = [])
    {
        $cacheKey = $this->generateCacheKey($filters);

        return Cache::remember($cacheKey, now()->addMinutes($this->cacheTtl), function () use ($filters) {
            $query = Project::with(['creator', 'tasks']);

            // Apply filters if provided
            if (isset($filters['search'])) {
                $query->where('title', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            }

            if (isset($filters['created_by'])) {
                $query->where('created_by', $filters['created_by']);
            }

            if (isset($filters['start_date_from'])) {
                $query->where('start_date', '>=', $filters['start_date_from']);
            }

            if (isset($filters['start_date_to'])) {
                $query->where('start_date', '<=', $filters['start_date_to']);
            }

            return $query->orderBy('created_at', 'desc')->get();
        });
    }

    /**
     * Clear cache for projects.
     *
     * @param  array  $filters
     * @return void
     */
    public function clearCache(array $filters = []): void
    {
        $cacheKey = $this->generateCacheKey($filters);
        Cache::forget($cacheKey);

        // Also clear the base cache (no filters)
        Cache::forget($this->generateCacheKey([]));
    }

    /**
     * Clear all project caches.
     *
     * @return void
     */
    public function clearAllCache(): void
    {
        // In a real implementation, you might want to use cache tags
        // For now, we'll clear the base cache
        Cache::forget($this->generateCacheKey([]));
    }

    /**
     * Generate cache key based on filters.
     *
     * @param  array  $filters
     * @return string
     */
    protected function generateCacheKey(array $filters): string
    {
        $key = 'projects:list';

        if (!empty($filters)) {
            ksort($filters); // Sort to ensure consistent keys
            $key .= ':' . md5(json_encode($filters));
        }

        return $key;
    }

    /**
     * Set cache TTL.
     *
     * @param  int  $minutes
     * @return self
     */
    public function setCacheTtl(int $minutes): self
    {
        $this->cacheTtl = $minutes;

        return $this;
    }

    /**
     * Get cache TTL.
     *
     * @return int
     */
    public function getCacheTtl(): int
    {
        return $this->cacheTtl;
    }
}

