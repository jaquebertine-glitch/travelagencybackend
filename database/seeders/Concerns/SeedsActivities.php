<?php

namespace Database\Seeders\Concerns;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

trait SeedsActivities
{
    /** Texte bilingue : ['fr' => …, 'en' => …]. */
    protected function t(string $fr, string $en): array
    {
        return ['fr' => $fr, 'en' => $en];
    }

    /**
     * Crée ou met à jour les activités (clé : slug) et leurs catégories.
     * Une ligne peut contenir `categories` (slugs) et `primary_category`.
     *
     * @param  array<int, array<string, mixed>>  $rows
     */
    protected function seedActivities(array $rows): void
    {
        $categoryIds = Category::pluck('id', 'slug');

        DB::transaction(function () use ($rows, $categoryIds) {
            foreach ($rows as $row) {
                $slugs = $row['categories'] ?? [];
                $primary = $row['primary_category'] ?? null;
                unset($row['categories'], $row['primary_category']);

                $activity = Activity::withTrashed()->updateOrCreate(
                    ['slug' => $row['slug']],
                    $row + ['is_active' => true],
                );

                if ($activity->trashed()) {
                    $activity->restore();
                }

                $sync = [];
                foreach ($slugs as $slug) {
                    if (isset($categoryIds[$slug])) {
                        $sync[$categoryIds[$slug]] = ['is_primary' => $slug === $primary];
                    }
                }

                $activity->categories()->sync($sync);
            }
        });
    }
}
