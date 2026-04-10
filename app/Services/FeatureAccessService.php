<?php

namespace App\Services;

use App\Models\Feature;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Collection;

class FeatureAccessService
{
    protected ?User $user;
    protected ?Plan $plan;

    public function __construct(?User $user = null)
    {
        $this->user = $user;
        $this->plan = $user?->currentPlan;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        $this->plan = $user->currentPlan;
        return $this;
    }

    public function hasAccess(string|array $featureSlugs): bool
    {
        if (!$this->plan) {
            $freePlan = Plan::where('slug', 'free')->first();
            if ($freePlan) {
                $this->plan = $freePlan;
            } else {
                return false;
            }
        }

        $planActive = method_exists($this->plan, 'is_active') ? $this->plan->is_active : true;
        if (!$planActive) {
            return false;
        }

        $slugs = is_array($featureSlugs) ? $featureSlugs : [$featureSlugs];

        foreach ($slugs as $slug) {
            if (!$this->plan->hasFeature($slug)) {
                return false;
            }
        }

        return true;
    }

    public function canAccess(string $featureSlug): bool
    {
        return $this->hasAccess($featureSlug);
    }

    public function getAccessibleFeatures(): Collection
    {
        if (!$this->plan) {
            return collect();
        }

        return $this->plan->getEnabledFeatures();
    }

    public function getFeatureLimit(string $featureSlug): ?int
    {
        if (!$this->plan) {
            return null;
        }

        return $this->plan->getFeature($featureSlug)?->pivot->limit;
    }

    public function isUnlimited(string $featureSlug): bool
    {
        return is_null($this->getFeatureLimit($featureSlug));
    }

    public function hasReachedLimit(string $featureSlug, int $currentUsage): bool
    {
        $limit = $this->getFeatureLimit($featureSlug);
        
        if (is_null($limit)) {
            return false;
        }

        return $currentUsage >= $limit;
    }

    public function getRemainingUsage(string $featureSlug, int $currentUsage): int
    {
        $limit = $this->getFeatureLimit($featureSlug);
        
        if (is_null($limit)) {
            return -1; // Unlimited
        }

        return max(0, $limit - $currentUsage);
    }

    public function getMissingFeatures(string|array $featureSlugs): array
    {
        if (!$this->plan) {
            return is_array($featureSlugs) ? $featureSlugs : [$featureSlugs];
        }

        $slugs = is_array($featureSlugs) ? $featureSlugs : [$featureSlugs];
        $missing = [];

        foreach ($slugs as $slug) {
            if (!$this->plan->hasFeature($slug)) {
                $missing[] = $slug;
            }
        }

        return $missing;
    }

    public function getAllFeaturesByCategory(): Collection
    {
        return Feature::active()
            ->orderBy('category')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');
    }

    public static function getFeatureCategories(): array
    {
        return [
            'ai' => ['name' => 'AI Features', 'icon' => 'cpu', 'color' => 'purple'],
            'customization' => ['name' => 'Card Customization', 'icon' => 'palette', 'color' => 'pink'],
            'ecommerce' => ['name' => 'E-Commerce', 'icon' => 'shopping-cart', 'color' => 'green'],
            'crm' => ['name' => 'Lead Management', 'icon' => 'users', 'color' => 'blue'],
            'communication' => ['name' => 'Communication', 'icon' => 'message-circle', 'color' => 'yellow'],
            'marketing' => ['name' => 'Marketing & SEO', 'icon' => 'bar-chart', 'color' => 'orange'],
            'mobile' => ['name' => 'Mobile & PWA', 'icon' => 'smartphone', 'color' => 'indigo'],
            'security' => ['name' => 'Security', 'icon' => 'shield', 'color' => 'red'],
            'developer' => ['name' => 'Developer Tools', 'icon' => 'code', 'color' => 'gray'],
        ];
    }

    public static function check(User $user, string|array $featureSlugs): bool
    {
        $service = new self($user);
        return $service->hasAccess($featureSlugs);
    }
}
