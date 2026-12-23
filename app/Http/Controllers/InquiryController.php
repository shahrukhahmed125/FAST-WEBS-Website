<?php

namespace App\Http\Controllers;

use App\Mail\NewInquiryNotification;
use App\Models\Inquiry;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

/**
 * Receives the request popup, the contact form and the website brief.
 * Each one is saved (it appears under Inquiries in the admin) and emailed
 * to the notification address in Site Settings.
 */
class InquiryController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        // Spam traps: a hidden field only bots fill in, and forms sent a
        // moment after opening. Bots get a normal reply and learn nothing.
        $elapsed = $request->input('elapsed');
        if ($request->filled('company_website') || (is_numeric($elapsed) && (int) $elapsed < 1500)) {
            return $this->reply($request, true, 'Thank you.');
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{7,40}$/'],
            'whatsapp' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{7,40}$/'],
            'business' => ['nullable', 'string', 'max:120'],
            'service' => ['nullable', 'string', 'max:60'],
            'interest' => ['nullable', 'string', 'max:60'],
            'time' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:5000'],
            'details' => ['nullable', 'string', 'max:60000'],
            'answers' => ['nullable', 'string', 'max:120000'],
            'form' => ['nullable', 'string', 'max:40'],
            'page' => ['nullable', 'string', 'max:200'],
            'cta' => ['nullable', 'string', 'max:80'],
            'tz' => ['nullable', 'string', 'max:60'],
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address, like name@business.com.',
            'phone.regex' => 'Please enter your phone number with the country code, using numbers only.',
            'whatsapp.regex' => 'Please enter your WhatsApp number with the country code, using numbers only.',
        ]);

        if ($validator->fails()) {
            return $this->reply($request, false, $validator->errors()->first(), 422, $validator->errors()->toArray());
        }

        $data = $validator->validated();

        $inquiry = Inquiry::create([
            'form' => $data['form'] ?? 'Website inquiry',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? $data['whatsapp'] ?? null,
            'business' => $data['business'] ?? null,
            'service' => $data['service'] ?? $data['interest'] ?? null,
            'best_time' => $data['time'] ?? null,
            'message' => $data['message'] ?? null,
            'details' => $data['details'] ?? null,
            'answers' => $this->answers($data['answers'] ?? null),
            'cta' => $data['cta'] ?? null,
            'page' => $data['page'] ?? null,
            'time_zone' => $data['tz'] ?? null,
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        // The inquiry is already saved, so a mail problem never loses a lead.
        try {
            Mail::to(SiteSetting::current()->notification_email)->send(new NewInquiryNotification($inquiry));
        } catch (\Throwable $e) {
            Log::error('Inquiry email failed: ' . $e->getMessage(), ['inquiry' => $inquiry->id]);
        }

        return $this->reply($request, true, 'Thank you. Your message is on its way to our team.');
    }

    /**
     * The questionnaire's answers arrive as JSON: sections, each with
     * question and answer pairs. Keep only that shape, as plain strings.
     */
    private function answers(?string $json): ?array
    {
        $sections = json_decode((string) $json, true);
        if (! is_array($sections)) {
            return null;
        }

        $clean = [];
        foreach (array_slice($sections, 0, 30) as $section) {
            if (! is_array($section) || ! is_array($section['answers'] ?? null)) {
                continue;
            }
            $rows = [];
            foreach (array_slice($section['answers'], 0, 60) as $row) {
                $question = is_array($row) ? trim((string) ($row['question'] ?? '')) : '';
                $answer = is_array($row) ? trim((string) ($row['answer'] ?? '')) : '';
                if ($question !== '' && $answer !== '') {
                    $rows[] = ['question' => mb_substr($question, 0, 300), 'answer' => mb_substr($answer, 0, 6000)];
                }
            }
            if ($rows) {
                $clean[] = ['section' => mb_substr(trim((string) ($section['section'] ?? '')), 0, 120), 'answers' => $rows];
            }
        }

        return $clean ?: null;
    }

    private function reply(Request $request, bool $ok, string $message, int $status = 200, array $errors = []): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $ok, 'message' => $message, 'errors' => $errors], $status);
        }

        return $ok
            ? redirect()->route('thank-you')
            : back()->withErrors($errors ?: ['form' => $message])->withInput();
    }
}
