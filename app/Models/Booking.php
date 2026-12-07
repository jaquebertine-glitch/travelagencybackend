<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\Formula;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'reference', 'activity_id', 'formula', 'travel_date', 'slot', 'travellers',
        'unit_price', 'total', 'currency', 'status',
        'first_name', 'last_name', 'email', 'phone', 'hotel', 'notes', 'locale',
        'admin_note', 'confirmed_at', 'cancelled_at', 'ip',
    ];

    protected function casts(): array
    {
        return [
            'formula' => Formula::class,
            'status' => BookingStatus::class,
            'travel_date' => 'date:Y-m-d',
            'unit_price' => 'decimal:2',
            'total' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class)->withTrashed();
    }

    public function scopeSearch(Builder $query, string $term): void
    {
        $like = '%'.$term.'%';

        $query->where(function (Builder $where) use ($like) {
            $where->where('reference', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('phone', 'like', $like);
        });
    }

    /** Total prêt à afficher : « 204 € » (fr) / « €204 » (en) ou null. */
    public function formattedTotal(string $locale = 'fr'): ?string
    {
        if ($this->total === null) {
            return null;
        }

        $amount = rtrim(rtrim(number_format((float) $this->total, 2, '.', ' '), '0'), '.');

        return $locale === 'en' ? '€'.$amount : $amount.' €';
    }
}
