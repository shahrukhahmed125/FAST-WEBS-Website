<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * A website in the portfolio, shown on the Home and Work pages.
 */
class Project extends Model
{
    protected $fillable = ['name', 'industry', 'location', 'summary', 'url', 'image', 'image_phone', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /** Bundled screenshots live in public/assets; uploads live on the public disk. */
    public static function fileUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'assets/') ? asset($path) : Storage::url($path);
    }

    public function imageUrl(): ?string
    {
        return static::fileUrl($this->image);
    }

    public function phoneImageUrl(): ?string
    {
        return static::fileUrl($this->image_phone);
    }

    /** "image-1600.webp 1600w, image-960.webp 960w" for bundled screenshots. */
    public function imageSrcset(): ?string
    {
        if (! $this->image || ! str_ends_with($this->image, '-1600.webp')) {
            return null;
        }

        $small = str_replace('-1600.webp', '-960.webp', $this->image);

        return static::fileUrl($small) . ' 960w, ' . static::fileUrl($this->image) . ' 1600w';
    }

    /** The website address without https:// or a trailing slash. */
    public function displayUrl(): ?string
    {
        return $this->url ? rtrim(preg_replace('#^https?://(www\.)?#', '', $this->url), '/') : null;
    }
}
