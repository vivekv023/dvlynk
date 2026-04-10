<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Feature extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, 'plan_features')
            ->withPivot('limit', 'is_enabled')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'ai' => 'AI Features',
            'customization' => 'Card Customization',
            'ecommerce' => 'E-Commerce',
            'crm' => 'Lead Management (CRM)',
            'communication' => 'Communication',
            'marketing' => 'Marketing & SEO',
            'mobile' => 'Mobile & PWA',
            'security' => 'Security',
            'developer' => 'Developer Tools',
            default => 'General',
        };
    }

    public function isEnabledForPlan(Plan $plan): bool
    {
        return $this->plans()->where('plans.id', $plan->id)->exists();
    }

    public function getLimitForPlan(Plan $plan): ?int
    {
        $pivot = $this->plans()->where('plans.id', $plan->id)->first();
        return $pivot?->pivot->limit;
    }
}
