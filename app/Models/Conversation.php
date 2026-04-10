<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'card_id',
        'visitor_id',
        'visitor_name',
        'visitor_email',
        'last_message_at',
        'is_read_by_owner',
        'is_read_by_visitor',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'is_read_by_owner' => 'boolean',
        'is_read_by_visitor' => 'boolean',
    ];

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
    }

    public function latestMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function unreadCount(): int
    {
        return $this->messages()
            ->where('is_read', false)
            ->where('sender_type', 'visitor')
            ->count();
    }

    public function markAsReadByOwner(): void
    {
        $this->update(['is_read_by_owner' => true]);
        $this->messages()
            ->where('sender_type', 'visitor')
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function markAsReadByVisitor(): void
    {
        $this->update(['is_read_by_visitor' => true]);
    }

    public function scopeForCard($query, int $cardId)
    {
        return $query->where('card_id', $cardId);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read_by_owner', false);
    }
}
