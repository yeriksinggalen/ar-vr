<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'category_label',
        'province',
        'city',
        'address',
        'latitude',
        'longitude',
        'tagline',
        'description',
        'history_notes',
        'opening_hours',
        'ticket_domestic',
        'ticket_foreign',
        'ticket_notes',
        'rating',
        'unesco_status',
        'official_source',
        'highlights',
        'vr_scene_type',
        'vr_sky_color',
        'vr_ground_color',
        'vr_accent_color',
        'panorama_image',
        'ar_model_type',
        'ar_glb_file',
        'thumbnail_gradient',
        'thumbnail_image',
        'is_featured',
        'view_count',
        'vr_sessions_count',
        'ar_sessions_count',
    ];

    protected $casts = [
        'highlights' => 'array',
        'is_featured' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
        'rating' => 'float',
    ];

    public function hotspots(): HasMany
    {
        return $this->hasMany(DestinationHotspot::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function formattedDomesticPrice(): string
    {
        return $this->ticket_domestic === 0
            ? 'Gratis'
            : 'Rp ' . number_format($this->ticket_domestic, 0, ',', '.');
    }

    public function formattedForeignPrice(): string
    {
        return $this->ticket_foreign === 0
            ? 'Gratis'
            : 'Rp ' . number_format($this->ticket_foreign, 0, ',', '.');
    }

    public function thumbnailUrl(): string
    {
        if ($this->thumbnail_image) {
            return asset('storage/' . $this->thumbnail_image);
        }

        $specificPath = public_path("images/destinations/{$this->slug}.jpg");
        if (file_exists($specificPath)) {
            return asset("images/destinations/{$this->slug}.jpg");
        }

        $categoryImages = [
            'alam' => 'images/wisata-alam.jpg',
            'budaya' => 'images/budaya-borobudur.jpg',
            'museum' => 'images/museum-nusantara.jpg',
            'desa_wisata' => 'images/desa-wisata.jpg',
            'resor' => 'images/resor-nusadua.jpg',
        ];

        return asset($categoryImages[$this->category] ?? 'images/wisata-alam.jpg');
    }
}
