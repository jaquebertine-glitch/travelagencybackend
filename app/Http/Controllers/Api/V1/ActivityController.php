<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    /**
     * GET /api/v1/activities
     * Filtres : type, category, search, private=1 ; ?view=card pour une liste allégée ;
     * ?per_page=50 (max 100).
     */
    public function index(Request $request)
    {
        $request->validate([
            'type' => ['nullable', Rule::in(['excursion', 'circuit'])],
            'category' => ['nullable', 'string', 'max:80'],
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Activity::query()->active()->with('categories')->orderBy('sort_order')->orderBy('id');

        if ($type = $request->query('type')) {
            $query->ofType($type);
        }
        if ($category = $request->query('category')) {
            $query->inCategory($category);
        }
        if ($search = $request->query('search')) {
            $query->search($search);
        }
        if ($request->boolean('private')) {
            $query->whereNotNull('private_price');
        }

        return ActivityResource::collection(
            $query->paginate((int) $request->query('per_page', 50))->withQueryString()
        );
    }

    /** GET /api/v1/activities/{slug} */
    public function show(string $slug)
    {
        $activity = Activity::active()->with('categories')->where('slug', $slug)->firstOrFail();

        return new ActivityResource($activity);
    }

    /** GET /api/v1/activities/{slug}/related : 3 activités, de la même catégorie d'abord. */
    public function related(string $slug)
    {
        $activity = Activity::active()->with('categories')->where('slug', $slug)->firstOrFail();

        $others = Activity::active()->with('categories')
            ->where('id', '!=', $activity->id)
            ->orderBy('sort_order')
            ->get();

        $categoryIds = $activity->categories->pluck('id');

        $sorted = $others->sortBy(fn (Activity $o) => $o->categories->pluck('id')->intersect($categoryIds)->isEmpty() ? 1 : 0)
            ->take(3)
            ->values();

        return ActivityResource::collection($sorted);
    }
}
