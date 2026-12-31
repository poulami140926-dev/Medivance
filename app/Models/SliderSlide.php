<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SliderSlide extends Model
{
    public const ACTIVE_CACHE_KEY = 'slider_slides.active';

    protected static function booted(): void
    {
        $flush = static fn () => Cache::forget(self::ACTIVE_CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }
    protected $fillable = [
        'image_path',
        'alt_text',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'img/')) {
            return asset($this->image_path);
        }

        return asset('storage/'.$this->image_path);
    }

    /**
     * @return Collection<int, self>
     */
    public static function activeCached(): Collection
    {
        return Cache::remember(
            self::ACTIVE_CACHE_KEY,
            now()->addMinutes(30),
            static fn (): Collection => static::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
        );
    }
}
