<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A service sold on its own: Luxury Website, SMM, SEO, Cybersecurity and
 * Mobile Application Development. The slug is also the section anchor on /services.
 */
class Service extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'icon',
        'price',
        'price_prefix',
        'period',
        'index_note',
        'tagline',
        'summary',
        'highlights',
        'detail_title',
        'detail_lead',
        'button_label',
        'inquiry_key',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'highlights' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /** "50" for whole numbers, "49.99" otherwise. */
    public function priceNumber(): string
    {
        $price = (float) $this->price;

        return floor($price) == $price ? number_format($price, 0) : number_format($price, 2);
    }
}
