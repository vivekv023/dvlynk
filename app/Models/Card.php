<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'slug',
        'first_name',
        'last_name',
        'designation',
        'company_name',
        'email',
        'phone',
        'whatsapp',
        'website',
        'address',
        'bio',
        'latitude',
        'longitude',
        'profile_photo',
        'company_logo',
        'theme',
        'template',
        'custom_css',
        'custom_js',
        'layout_config',
        'is_active',
        'is_public',
        'show_in_directory',
        'views_count',
        'qr_scans_count',
        'preview_image',
        // Marketing & Analytics
        'facebook_pixel_id',
        'google_analytics_id',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'custom_qr_settings',
        // Card Customization
        'video_background_url',
        'custom_font_family',
        'custom_font_url',
        'animation_enabled',
        'animation_type',
        'theme',
        // Security
        'password',
        'password_enabled',
        'pwa_enabled',
        // Communication
        'calendly_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_public' => 'boolean',
        'show_in_directory' => 'boolean',
        'views_count' => 'integer',
        'qr_scans_count' => 'integer',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'layout_config' => 'array',
        'password_enabled' => 'boolean',
        'pwa_enabled' => 'boolean',
        'animation_enabled' => 'boolean',
        'custom_qr_settings' => 'array',
        'theme' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($card) {
            if (empty($card->slug)) {
                $card->slug = Str::slug($card->first_name . '-' . $card->last_name . '-' . Str::random(5));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class)->orderBy('sort_order');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->orderBy('sort_order');
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class)->orderBy('sort_order');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(CardView::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function paymentLinks(): HasMany
    {
        return $this->hasMany(PaymentLink::class)->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . ($this->last_name ?? ''));
    }

    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo) {
            $path = 'storage/' . $this->profile_photo;
            $version = $this->updated_at ? $this->updated_at->timestamp : time();
            return asset($path) . '?v=' . $version;
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=4f46e5&color=fff&size=200';
    }

    public function getPreviewImageUrlAttribute(): ?string
    {
        if ($this->preview_image) {
            $path = 'storage/' . $this->preview_image;
            $version = $this->updated_at ? $this->updated_at->timestamp : time();
            return asset($path) . '?v=' . $version;
        }
        
        return null;
    }

    public function getOgImageUrlAttribute(): string
    {
        if ($this->preview_image) {
            return $this->preview_image_url;
        }
        
        if ($this->profile_photo) {
            return $this->profile_photo_url;
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=4f46e5&color=fff&size=1200x630&format=png';
    }

    public function getPublicUrlAttribute(): string
    {
        return route('card.show', $this->slug);
    }

    public function getQrCodeUrlAttribute(): string
    {
        return route('card.qr', $this->slug);
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function incrementQrScans(): void
    {
        $this->increment('qr_scans_count');
    }

    public function getTotalLeadsCountAttribute(): int
    {
        return $this->leads()->count();
    }

    public function getTotalViewsCountAttribute(): int
    {
        return $this->views_count + $this->qr_scans_count;
    }
}
