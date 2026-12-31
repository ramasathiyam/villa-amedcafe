<?php

namespace App\Models;

use App\Services\StayDateValidator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'label', 'title', 'description', 'image',
    'display_from', 'display_until', 'show_in_popup', 'is_active', 'sort_order',
])]
class SpecialOffer extends Model
{
    protected function casts(): array
    {
        return [
            'display_from' => 'date',
            'display_until' => 'date',
            'show_in_popup' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Offers that are switched on and inside their display window today, using the
     * hotel's calendar date (Asia/Makassar), the same rule as Event::scopeVisibleOnHome().
     * Used by the Special Offers page, the site-wide popup and the Dashboard count.
     */
    public function scopeVisible(Builder $query): Builder
    {
        $today = self::today();

        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('display_from')->orWhere('display_from', '<=', $today))
            ->where(fn ($q) => $q->whereNull('display_until')->orWhere('display_until', '>=', $today))
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Visible offers that should also appear in the popup shown on a visitor's first
     * page load.
     */
    public function scopeInPopup(Builder $query): Builder
    {
        return $query->visible()->where('show_in_popup', true);
    }

    /**
     * Admin index's Status column: Active, Scheduled, Ended or Inactive.
     */
    public function status(): string
    {
        if (! $this->is_active) {
            return 'Inactive';
        }

        $today = self::today();

        if ($this->display_from && $this->display_from->toDateString() > $today) {
            return 'Scheduled';
        }

        if ($this->display_until && $this->display_until->toDateString() < $today) {
            return 'Ended';
        }

        return 'Active';
    }

    private static function today(): string
    {
        return Carbon::now(StayDateValidator::HOTEL_TIMEZONE)->toDateString();
    }
}
