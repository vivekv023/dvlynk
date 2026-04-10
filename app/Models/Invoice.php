<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_id',
        'invoice_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'subtotal',
        'tax',
        'discount',
        'total',
        'notes',
        'status',
        'due_date',
        'paid_at',
        'share_token',
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice) {
            if (empty($invoice->share_token)) {
                $invoice->share_token = Str::random(32);
            }
        });
    }

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function items(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public static function findByShareToken(string $token): ?self
    {
        return self::where('share_token', $token)->first();
    }

    public function getShareUrl(): string
    {
        return route('invoices.share.show', $this->share_token);
    }

    public function getFormattedTotalAttribute(): string
    {
        return '₹' . number_format($this->total, 2);
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV-' . date('Y') . '-';
        $lastInvoice = self::where('invoice_number', 'like', $prefix . '%')
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = (int) str_replace($prefix, '', $lastInvoice->invoice_number);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
    }

    public function markAsPaid(): void
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'paid' => 'green',
            'pending' => 'yellow',
            'overdue' => 'red',
            'cancelled' => 'gray',
            default => 'gray',
        };
    }

    public function getProfessionalShareMessage(): array
    {
        $companyName = $this->card->user->name ?? 'Business';
        $statusText = match ($this->status) {
            'paid' => '✓ PAID',
            'pending' => '⏳ PENDING',
            'overdue' => '⚠️ OVERDUE',
            default => strtoupper($this->status),
        };

        return [
            'title' => "Invoice {$this->invoice_number}",
            'message' => "📄 Invoice from {$companyName}\n\n" .
                        "Invoice #: {$this->invoice_number}\n" .
                        "Amount: {$this->formatted_total}\n" .
                        "Status: {$statusText}\n" .
                        "Due Date: " . ($this->due_date ? $this->due_date->format('M d, Y') : 'N/A') . "\n\n" .
                        "View & Pay: {$this->getShareUrl()}",
            'short_message' => "Invoice {$this->invoice_number} - {$this->formatted_total} from {$companyName}",
        ];
    }
}
