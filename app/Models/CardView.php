<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardView extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_id',
        'type',
        'source',
        'referer',
        'ip_address',
        'country',
        'city',
        'device_type',
        'browser',
        'os',
    ];

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function getDeviceIconAttribute(): string
    {
        return match ($this->device_type) {
            'mobile' => 'fas fa-mobile-alt',
            'tablet' => 'fas fa-tablet-alt',
            'desktop' => 'fas fa-desktop',
            default => 'fas fa-question',
        };
    }

    public function getBrowserIconAttribute(): string
    {
        return match (strtolower($this->browser)) {
            'chrome' => 'fab fa-chrome',
            'firefox' => 'fab fa-firefox',
            'safari' => 'fab fa-safari',
            'edge' => 'fab fa-edge',
            'opera' => 'fab fa-opera',
            default => 'fas fa-globe',
        };
    }
}
