<x-mail::message>
# New website enquiry

**{{ $inquiry->name }}** sent a message through the contact form.

<x-mail::table>
| | |
|:--|:--|
| **Name** | {{ $inquiry->name }} |
| **Email** | {{ $inquiry->email }} |
@if ($inquiry->phone)
| **Phone** | {{ $inquiry->phone }} |
@endif
@if ($inquiry->company)
| **Company** | {{ $inquiry->company }} |
@endif
| **Service** | {{ $inquiry->topic }} |
| **Budget** | {{ $inquiry->budget ?? 'Prefer to discuss' }} |
| **Received** | {{ $inquiry->created_at?->format('j M Y, H:i') }} |
</x-mail::table>

**Message**

<x-mail::panel>
{{ $inquiry->message }}
</x-mail::panel>

Reply to this email to answer {{ $inquiry->name }} directly.

{{ config('zarin.name') }}
</x-mail::message>
