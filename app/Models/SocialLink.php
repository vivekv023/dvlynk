<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_id',
        'platform',
        'url',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function getPlatformIconAttribute(): string
    {
        return match ($this->platform) {
            'facebook' => 'fab fa-facebook',
            'twitter', 'x' => 'fab fa-x-twitter',
            'instagram' => 'fab fa-instagram',
            'linkedin' => 'fab fa-linkedin',
            'youtube' => 'fab fa-youtube',
            'tiktok' => 'fab fa-tiktok',
            'snapchat' => 'fab fa-snapchat',
            'pinterest' => 'fab fa-pinterest',
            'reddit' => 'fab fa-reddit',
            'whatsapp' => 'fab fa-whatsapp',
            'telegram' => 'fab fa-telegram',
            'github' => 'fab fa-github',
            'dribbble' => 'fab fa-dribbble',
            'behance' => 'fab fa-behance',
            'medium' => 'fab fa-medium',
            'threads' => 'fab fa-threads',
            default => 'fas fa-link',
        };
    }

    public function getDisplayNameAttribute(): string
    {
        return match ($this->platform) {
            'x' => 'X (Twitter)',
            default => ucfirst($this->platform),
        };
    }
}
