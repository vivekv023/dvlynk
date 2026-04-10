<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ReferralOffer extends Model
{
    protected $fillable = [
        'title',
        'description',
        'banner_image',
        'button_text',
        'button_url',
        'position',
        'status',
        'starts_at',
        'ends_at',
        'show_on_registration',
        'show_on_landing',
        'display_order',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'show_on_registration' => 'boolean',
        'show_on_landing' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            });
    }

    public function scopeForRegistration(Builder $query): Builder
    {
        return $query->where('show_on_registration', true);
    }

    public function scopeForLanding(Builder $query): Builder
    {
        return $query->where('show_on_landing', true);
    }

    public function scopeByPosition(Builder $query, string $position): Builder
    {
        return $query->where('position', $position);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order')->orderBy('id');
    }

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->starts_at && $this->starts_at->gt(now())) {
            return false;
        }

        if ($this->ends_at && $this->ends_at->lt(now())) {
            return false;
        }

        return true;
    }

    public function getButtonUrlAttribute($value): ?string
    {
        return $value ?: '/register';
    }
}
