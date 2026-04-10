<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_id',
        'name',
        'phone',
        'email',
        'message',
        'source',
        'ip_address',
        'user_agent',
        'status',
        // Lead Scoring
        'score',
        'engagement_level',
        // Follow-up
        'follow_up_at',
        'reminder_sent',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'follow_up_at' => 'datetime',
    ];

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'new' => 'blue',
            'contacted' => 'yellow',
            'converted' => 'green',
            'lost' => 'red',
            default => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new' => 'New',
            'contacted' => 'Contacted',
            'converted' => 'Converted',
            'lost' => 'Lost',
            default => 'Unknown',
        };
    }

    public function getScoreLabelAttribute(): string
    {
        if ($this->score >= 80) return 'Hot';
        if ($this->score >= 50) return 'Warm';
        return 'Cold';
    }

    public function getScoreColorAttribute(): string
    {
        if ($this->score >= 80) return 'red';
        if ($this->score >= 50) return 'yellow';
        return 'blue';
    }

    public function calculateScore(): int
    {
        $score = 0;

        // Score based on completeness
        if ($this->email) $score += 20;
        if ($this->phone) $score += 20;
        if ($this->message && strlen($this->message) > 10) $score += 30;

        // Score based on source
        if ($this->source === 'direct') $score += 20;
        elseif ($this->source === 'qr') $score += 15;
        elseif ($this->source === 'social') $score += 10;

        // Score based on engagement (time on page could be tracked)
        $score += min(10, now()->diffInMinutes($this->created_at));

        return min(100, $score);
    }
}
