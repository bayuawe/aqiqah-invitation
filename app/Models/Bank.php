<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Bank extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'banks';

    protected $fillable = [
        'name',
        'slug',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function gifts()
    {
        return $this->hasMany(Gift::class);
    }

     public function registerMediaCollections(): void
    {
        $this->addMediaCollection('banks')
            ->useDisk('public')
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('preview')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
    }

    /**
     * Accessor to get the bank logo URL.
     * Returns the 'preview' conversion URL if available, otherwise the original media URL.
     * If no media exists, returns an empty string.
     *
     * Usage in Blade: <img src="{{ $bank->logo_url ?: asset('images/no-image.png') }}" alt="...">
     *
     * @return string
     */
    public function getLogoUrlAttribute(): string
    {
        // Try to get the conversion url first from the 'banks' collection,
        // then fall back to 'default', then any media URL.
        $url = $this->getFirstMediaUrl('banks', 'preview');

        if (empty($url)) {
            $url = $this->getFirstMediaUrl('default', 'preview');
        }

        // Fallback to the original media url (no conversion)
        if (empty($url)) {
            $url = $this->getFirstMediaUrl();
        }

        return $url ?: '';
    }
}
