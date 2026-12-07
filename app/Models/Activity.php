<?php

namespace App\Models;

use App\Enums\ActivityType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type', 'slug', 'name', 'description', 'place', 'route', 'tag',
        'duration', 'kind', 'days', 'image', 'gallery',
        'price', 'private_price', 'price_note', 'slots',
        'facts', 'highlights', 'stops', 'included', 'excluded', 'notes', 'bring',
        'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'type' => ActivityType::class,
            'name' => 'array',
            'description' => 'array',
            'place' => 'array',
            'route' => 'array',
            'tag' => 'array',
            'gallery' => 'array',
            'price' => 'decimal:2',
            'private_price' => 'decimal:2',
            'price_note' => 'array',
            'slots' => 'array',
            'facts' => 'array',
            'highlights' => 'array',
            'stops' => 'array',
            'included' => 'array',
            'excluded' => 'array',
            'notes' => 'array',
            'bring' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withPivot('is_primary');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeOfType(Builder $query, string $type): void
    {
        $query->where('type', $type);
    }

    /**
     * Catégorie principale ou associée ; « exclusives » regroupe aussi
     * toutes les activités qui ont une option privée.
     */
    public function scopeInCategory(Builder $query, string $slug): void
    {
        $query->where(function (Builder $where) use ($slug) {
            $where->whereHas('categories', fn (Builder $c) => $c->where('slug', $slug));

            if ($slug === 'exclusives') {
                $where->orWhereNotNull('private_price');
            }
        });
    }

    public function scopeSearch(Builder $query, string $term): void
    {
        $like = '%'.$term.'%';

        $query->where(function (Builder $where) use ($like) {
            $where->where('name->fr', 'like', $like)
                ->orWhere('name->en', 'like', $like)
                ->orWhere('place->fr', 'like', $like)
                ->orWhere('place->en', 'like', $like);
        });
    }

    /** Horaires proposés : ceux de l'activité, sinon ceux par défaut selon la durée. */
    public function availableSlots(): array
    {
        if ($this->type === ActivityType::Circuit) {
            return [];
        }

        return $this->slots ?: config('lotus.default_slots.'.($this->duration ?? 'half'), []);
    }

    public function primaryCategorySlug(): ?string
    {
        return $this->categories->firstWhere('pivot.is_primary', true)?->slug
            ?? $this->categories->first()?->slug;
    }
}
