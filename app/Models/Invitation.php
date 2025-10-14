<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Invitation extends Model implements HasMedia
{
    //
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'title',
        'name',
        'image',
        'event_date',
        'event_time',
        'location',
        'google_maps_embed',
        'message',
        'thankyou_message',
    ];

    public function registerMediaCollections(): void
    {
        // Collection untuk cover image
        $this->addMediaCollection('cover')
            ->singleFile();

        // Collection untuk galeri
        $this->addMediaCollection('gallery');

        // Collection untuk lagu
        $this->addMediaCollection('song')
            ->singleFile()
            ->acceptsMimeTypes(['audio/mpeg', 'audio/mp3']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        if (!$media || $media->mime_type === 'audio/mpeg') {
            return;
        }

        // Konversi untuk gambar (cover dan gallery)
        if ($media->collection_name === 'cover') {
            $this->addMediaConversion('thumbnail')
                ->fit(Fit::Contain, 300, 300)
                ->nonQueued();

            $this->addMediaConversion('medium')
                ->fit(Fit::Contain, 800, 800)
                ->nonQueued();

            $this->addMediaConversion('large')
                ->fit(Fit::Contain, 1200, 1200)
                ->nonQueued();
        }

        if ($media->collection_name === 'gallery') {
            $this->addMediaConversion('thumbnail')
                ->fit(Fit::Contain, 300, 300)
                ->nonQueued();

            $this->addMediaConversion('medium')
                ->fit(Fit::Contain, 800, 800)
                ->nonQueued();
        }
    }
}
