<x-mail::message>
# Thank you, {{ $submission->volunteer_name }}!

@php $hours = $submission->hoursLabel(); @endphp
{{ $submission->event->organization->org_name }} has confirmed that you volunteered at **{{ $submission->event->title }}** on {{ $submission->event->event_date->format('j F Y') }}{{ $hours ? ', giving '.$hours.' '.Str::plural('hour', (float) $hours).' of your time' : '' }}.

Your certificate is attached to this email as a PDF. You can also download it again any time from your application page.

<x-mail::button :url="$trackUrl">
View my application
</x-mail::button>

<x-mail::panel>
**Certificate number:** {{ $submission->certificate_code }}
Anyone (for example a university or an employer) can check it at {{ $verifyUrl }}
</x-mail::panel>

Thank you for helping,<br>
{{ config('app.name') }}
</x-mail::message>