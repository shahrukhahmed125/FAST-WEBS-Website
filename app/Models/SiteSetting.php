<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Company-wide settings: one record, edited on the Site Settings page.
 */
class SiteSetting extends Model
{
    protected $fillable = [
        'company_name',
        'logo',
        'email',
        'notification_email',
        'phone',
        'whatsapp_number',
        'whatsapp_message',
        'footer_text',
        'site_url',
        'default_og_image',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'company_name' => 'FAST WEBS',
            'email' => 'info@fastwebs.us',
            'notification_email' => 'info@fastwebs.us',
            'whatsapp_message' => 'Hi FAST WEBS! I have a question about your websites.',
            'footer_text' => 'Your own tech team. Custom websites built in 24 hours and live in 48, for service businesses.',
            'site_url' => 'https://fastwebs.us',
        ]);
    }

    public function logoUrl(): string
    {
        return $this->logo ? Storage::url($this->logo) : asset('assets/images/logo.png');
    }

    public function ogImageUrl(): string
    {
        return $this->default_og_image ? Storage::url($this->default_og_image) : asset('assets/images/og-image.jpg');
    }

    /** The phone number as digits only, for tel: links. */
    public function phoneDigits(): string
    {
        return preg_replace('/\D+/', '', (string) $this->phone);
    }

    /** The WhatsApp number as digits: its own field, or the phone number. */
    public function whatsappDigits(): string
    {
        return preg_replace('/\D+/', '', (string) ($this->whatsapp_number ?: $this->phone));
    }

    public function telUrl(): ?string
    {
        return $this->phoneDigits() ? 'tel:+' . $this->phoneDigits() : null;
    }

    /** A wa.me link with the opening message typed in, or null until a number is saved. */
    public function whatsappUrl(?string $message = null): ?string
    {
        if (! $this->whatsappDigits()) {
            return null;
        }

        $text = $message ?: ($this->whatsapp_message ?: 'Hi FAST WEBS, I have a question about a website.');

        return 'https://wa.me/' . $this->whatsappDigits() . '?text=' . rawurlencode($text);
    }
}
