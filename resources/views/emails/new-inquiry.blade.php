<!doctype html>
<html lang="en-US">
<head><meta charset="utf-8"><title>{{ $inquiry->form }} from {{ $inquiry->name }}</title></head>
<body style="margin:0;padding:24px;background:#f3f6fb;font-family:Arial,Helvetica,sans-serif;color:#0b1628;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;">
    <tr><td style="padding:22px 28px;background:#040914;color:#ffffff;">
      <p style="margin:0;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#35c2ef;">{{ $inquiry->form }}</p>
      <h1 style="margin:6px 0 0;font-size:22px;">{{ $inquiry->name }}@if($inquiry->service) <span style="font-weight:normal;color:#b3c1d8;">is interested in {{ $inquiry->service }}</span>@endif</h1>
    </td></tr>
    <tr><td style="padding:24px 28px;">
      <table role="presentation" width="100%" cellpadding="6" cellspacing="0" style="font-size:15px;">
        <tr><td style="color:#5b6b85;width:150px;">Email</td><td><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></td></tr>
        <tr><td style="color:#5b6b85;">Phone</td><td>{{ $inquiry->phone ?: 'Not given' }}</td></tr>
        @if ($inquiry->business)<tr><td style="color:#5b6b85;">Business</td><td>{{ $inquiry->business }}</td></tr>@endif
        @if ($inquiry->service)<tr><td style="color:#5b6b85;">Interested in</td><td>{{ $inquiry->service }}</td></tr>@endif
        @if ($inquiry->best_time)<tr><td style="color:#5b6b85;">Best time for a call</td><td>{{ $inquiry->best_time }}</td></tr>@endif
        @if ($inquiry->time_zone)<tr><td style="color:#5b6b85;">Their time zone</td><td>{{ $inquiry->time_zone }}</td></tr>@endif
      </table>
      @if ($inquiry->message)
      <h2 style="margin:22px 0 8px;font-size:16px;">Message</h2>
      <p style="margin:0;white-space:pre-line;line-height:1.55;">{{ $inquiry->message }}</p>
      @endif
      @if (filled($inquiry->answers))
      @foreach ($inquiry->answers as $section)
      <h2 style="margin:24px 0 6px;padding-top:14px;border-top:1px solid #e3e9f2;font-size:16px;">{{ $section['section'] ?? '' }}</h2>
      @foreach ($section['answers'] ?? [] as $row)
      <p style="margin:10px 0 2px;font-size:13px;color:#5b6b85;">{{ $row['question'] ?? '' }}</p>
      <p style="margin:0;white-space:pre-line;line-height:1.5;">{{ $row['answer'] ?? '' }}</p>
      @endforeach
      @endforeach
      @elseif ($inquiry->details)
      <h2 style="margin:22px 0 8px;font-size:16px;">Website brief</h2>
      <p style="margin:0;white-space:pre-line;line-height:1.55;">{{ $inquiry->details }}</p>
      @endif
      <p style="margin:24px 0 0;font-size:13px;color:#5b6b85;">
        @if ($inquiry->cta)Button pressed: {{ $inquiry->cta }}<br>@endif
        @if ($inquiry->page)Sent from: {{ $inquiry->page }}<br>@endif
        Received {{ $inquiry->created_at->format('D, j M Y, H:i') }} ({{ config('app.timezone') }}).
        Reply to this email to answer {{ $inquiry->name }} directly, or open it in the admin:
        <a href="{{ url('/admin/inquiries/' . $inquiry->id) }}">{{ url('/admin/inquiries/' . $inquiry->id) }}</a>
      </p>
    </td></tr>
  </table>
</body>
</html>
