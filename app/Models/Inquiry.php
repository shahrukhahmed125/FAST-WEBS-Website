<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * A message sent from the website: the request popup, the contact form or
 * the website questionnaire. Each one is also emailed to the notification address.
 */
class Inquiry extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'call_booked' => 'Call booked',
        'won' => 'Won',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'form',
        'name',
        'email',
        'phone',
        'business',
        'service',
        'best_time',
        'message',
        'details',
        'answers',
        'cta',
        'page',
        'time_zone',
        'status',
        'notes',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
        ];
    }

    /** True when there is a questionnaire or an older brief to export. */
    public function hasBrief(): bool
    {
        return filled($this->answers) || filled($this->details);
    }

    /** The questionnaire grouped by section, as HTML for the admin. */
    public function answersHtml(): HtmlString
    {
        if (blank($this->answers)) {
            return new HtmlString(nl2br(e((string) $this->details)));
        }

        $html = '';
        foreach ($this->answers as $section) {
            $html .= '<h3 style="margin:18px 0 8px;font-weight:700;">' . e($section['section'] ?? '') . '</h3><dl style="display:grid;gap:4px 0;margin:0;">';
            foreach ($section['answers'] ?? [] as $row) {
                $html .= '<dt style="margin-top:8px;opacity:.7;font-size:.9em;">' . e($row['question'] ?? '') . '</dt>'
                    . '<dd style="margin:0;">' . nl2br(e($row['answer'] ?? '')) . '</dd>';
            }
            $html .= '</dl>';
        }

        return new HtmlString($html);
    }

    public function briefFilename(): string
    {
        $name = Str::slug($this->business ?: $this->name) ?: 'client';

        return 'questionnaire-' . $name . '-' . $this->created_at->format('Y-m-d') . '.md';
    }

    /**
     * The questionnaire as one Markdown file for the build: the client's
     * contact details, how to use the file, then every answer by section.
     */
    public function briefMarkdown(): string
    {
        $title = $this->business ?: $this->name;
        $lines = [
            '# Website questionnaire: ' . $title,
            '',
            '- Client: ' . $this->name,
            '- Email: ' . $this->email,
            '- Phone or WhatsApp: ' . ($this->phone ?: 'Not given'),
            '- Received: ' . $this->created_at->format('D j M Y, H:i') . ' (' . config('app.timezone') . ')' . ($this->time_zone ? ', client time zone ' . $this->time_zone : ''),
            '- FAST WEBS inquiry #' . $this->id,
            '',
            '## How to use this file',
            '',
            'These are a FAST WEBS client\'s own answers for their new website. Before designing anything:',
            '',
            '1. Read every answer and summarize the business, its products or services, its customers and the website\'s goals.',
            '2. Research the competitors the client listed, then find the top 10 businesses in this niche and market. Study how their websites are structured, what they offer, their calls to action, trust signals and search visibility.',
            '3. Note what is trending in this niche right now, and where this client can stand out.',
            '4. Build the website with the /faraz prompt, using only the facts below. Mark anything missing as [CONFIRM: ...] and never invent reviews, numbers, clients or awards.',
            '',
        ];

        if (blank($this->answers)) {
            $lines[] = '## Brief';
            $lines[] = '';
            $lines[] = trim((string) $this->details);
            $lines[] = '';
        } else {
            foreach ($this->answers as $section) {
                $lines[] = '## ' . ($section['section'] ?? '');
                $lines[] = '';
                foreach ($section['answers'] ?? [] as $row) {
                    $lines[] = '**' . ($row['question'] ?? '') . '**';
                    $lines[] = trim((string) ($row['answer'] ?? ''));
                    $lines[] = '';
                }
            }
        }

        return implode("\n", $lines);
    }
}
