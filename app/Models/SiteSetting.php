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
            'phone' => '+1 202 555 0147',
            'whatsapp_message' => 'Hi FAST WEBS! I have a question about your websites.',
            'footer_text' => 'Luxury websites designed from scratch and live in 48 hours, for $50 a month.',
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

    /** The phone number as digits only, for wa.me and tel: links. */
    public function phoneDigits(): string
    {
        return preg_replace('/\D+/', '', (string) $this->phone);
    }
}
