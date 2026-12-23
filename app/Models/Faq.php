<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    /** The pages that show a list of questions. */
    public const PAGES = [
        'home' => 'Home',
        'services' => 'Services',
        'pricing' => 'Pricing',
        'compare' => 'Compare',
        'how-it-works' => 'How it works',
        'contact' => 'Contact',
    ];

    protected $fillable = ['page', 'anchor', 'question', 'answer', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeForPage(Builder $query, string $page): Builder
    {
        return $query->where('page', $page)->where('is_active', true)->orderBy('sort_order');
    }

    public function anchorId(): string
    {
        return $this->anchor ?: 'faq-' . $this->id;
    }
}
