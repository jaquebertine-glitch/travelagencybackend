<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ActivityRequest;
use App\Http\Resources\AdminActivityResource;
use App\Models\Activity;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    /** GET /api/v1/admin/activities?type=&search=&active= */
    public function index(Request $request)
    {
        $query = Activity::query()->with('categories')->withCount('bookings')->orderBy('sort_order')->orderBy('id');

        if ($type = $request->query('type')) {
            $query->ofType($type);
        }
        if ($search = $request->query('search')) {
            $query->search($search);
        }
        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        return AdminActivityResource::collection($query->paginate(min(100, (int) $request->query('per_page', 25)))->withQueryString());
    }

    /** POST /api/v1/admin/activities */
    public function store(ActivityRequest $request)
    {
        $activity = DB::transaction(function () use ($request) {
            $data = $request->validated();
            $activity = Activity::create($this->attributes($data));
            $this->syncCategories($activity, $data['categories'] ?? [], $data['primary_category'] ?? null);

            return $activity;
        });

        return (new AdminActivityResource($activity->load('categories')))->response()->setStatusCode(201);
    }

    /** GET /api/v1/admin/activities/{activity} */
    public function show(Activity $activity)
    {
        return new AdminActivityResource($activity->load('categories')->loadCount('bookings'));
    }

    /** PUT/PATCH /api/v1/admin/activities/{activity} */
    public function update(ActivityRequest $request, Activity $activity)
    {
        DB::transaction(function () use ($request, $activity) {
            $data = $request->validated();
            $activity->update($this->attributes($data));

            if (array_key_exists('categories', $data) || array_key_exists('primary_category', $data)) {
                $slugs = $data['categories'] ?? $activity->categories->pluck('slug')->all();
                $this->syncCategories($activity, $slugs, $data['primary_category'] ?? $activity->primaryCategorySlug());
            }
        });

        return new AdminActivityResource($activity->fresh('categories'));
    }

    /**
     * DELETE /api/v1/admin/activities/{activity}
     * Suppression « douce » : les réservations existantes restent consultables.
     */
    public function destroy(Activity $activity)
    {
        $activity->delete();

        return response()->noContent();
    }

    /** Attributs de la table (sans les catégories). */
    private function attributes(array $data): array
    {
        unset($data['categories'], $data['primary_category']);

        return $data;
    }

    private function syncCategories(Activity $activity, array $slugs, ?string $primary): void
    {
        $ids = Category::whereIn('slug', $slugs)->pluck('id', 'slug');
        $primary ??= $slugs[0] ?? null;

        $sync = [];
        foreach ($slugs as $slug) {
            if (isset($ids[$slug])) {
                $sync[$ids[$slug]] = ['is_primary' => $slug === $primary];
            }
        }

        $activity->categories()->sync($sync);
    }
}
