<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_id',
        'quote_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_company',
        'title',
        'description',
        'subtotal',
        'tax',
        'discount',
        'total',
        'valid_until',
        'status',
        'notes',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function items(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public static function generateQuoteNumber(): string
    {
        $prefix = 'QUOTE-' . date('Y') . '-';
        $lastQuote = self::where('quote_number', 'like', $prefix . '%')
            ->orderBy('quote_number', 'desc')
            ->first();

        if ($lastQuote) {
            $lastNumber = (int) str_replace($prefix, '', $lastQuote->quote_number);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'accepted' => 'green',
            'rejected' => 'red',
            'expired' => 'gray',
            'pending' => 'yellow',
            default => 'gray',
        };
    }
}
