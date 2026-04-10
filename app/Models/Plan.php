<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'cards_limit',
        'analytics',
        'custom_themes',
        'crm_leads',
        'priority_support',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'analytics' => 'boolean',
        'custom_themes' => 'boolean',
        'crm_leads' => 'boolean',
        'priority_support' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'plan_features')
            ->withPivot('limit', 'is_enabled')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getPriceFormattedAttribute(): string
    {
        return $this->price == 0 ? 'Free' : '₹' . number_format($this->price, 0);
    }

    public function hasFeature(string $featureSlug): bool
    {
        return $this->features()->where('slug', $featureSlug)->exists();
    }

    public function getFeature(string $featureSlug): ?Feature
    {
        return $this->features()->where('slug', $featureSlug)->first();
    }

    public function enableFeature(Feature $feature, ?int $limit = null): void
    {
        $this->features()->syncWithoutDetaching([
            $feature->id => ['is_enabled' => true, 'limit' => $limit]
        ]);
    }

    public function disableFeature(Feature $feature): void
    {
        $pivot = $this->features()->where('feature_id', $feature->id)->first();
        if ($pivot) {
            $this->features()->updateExistingPivot($feature->id, ['is_enabled' => false]);
        }
    }

    public function getEnabledFeatures(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->features()->where('is_enabled', true)->get();
    }
}
