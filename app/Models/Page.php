<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * One record per website page: hero heading, lead, SEO and (for the legal
 * pages) the full text. Pages are fixed, so they're edited, never created.
 */
class Page extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'hero_title',
        'hero_accent',
        'hero_accent_break',
        'hero_lead',
        'body',
        'content',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'body_class',
        'sort_order',
    ];

    protected function casts(): array
    {
        return ['hero_accent_break' => 'boolean', 'content' => 'array'];
    }

    public static function forSlug(string $slug): self
    {
        return static::firstWhere('slug', $slug)
            ?? new static(['slug' => $slug, 'name' => ucfirst($slug), 'meta_title' => 'FAST WEBS']);
    }

    /** The page's public address. */
    public function url(): string
    {
        return url($this->slug === 'home' ? '/' : '/' . $this->slug);
    }

    public function ogImageUrl(): ?string
    {
        return $this->og_image ? Storage::url($this->og_image) : null;
    }

    /**
     * The page text with an anchor on every main heading. The admin's text
     * editor may drop heading ids, so they're added back from the heading.
     */
    public function bodyWithAnchors(): string
    {
        $used = [];

        return preg_replace_callback('/<h2(\s[^>]*)?>(.*?)<\/h2>/si', function ($m) use (&$used) {
            $attrs = $m[1] ?? '';
            if (preg_match('/\bid="([^"]+)"/', $attrs, $id)) {
                $used[] = $id[1];

                return $m[0];
            }
            $slug = \Illuminate\Support\Str::slug(html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: 'section';
            $unique = $slug;
            for ($n = 2; in_array($unique, $used, true); $n++) {
                $unique = $slug . '-' . $n;
            }
            $used[] = $unique;

            return '<h2' . $attrs . ' id="' . $unique . '">' . $m[2] . '</h2>';
        }, (string) $this->body);
    }

    /** The main headings of the page text, for the legal pages' "On this page" list. */
    public function tableOfContents(): array
    {
        preg_match_all('/<h2[^>]*\bid="([^"]+)"[^>]*>(.*?)<\/h2>/si', $this->bodyWithAnchors(), $matches, PREG_SET_ORDER);

        return array_map(fn ($m) => [
            'id' => $m[1],
            'title' => html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        ], $matches);
    }
}
