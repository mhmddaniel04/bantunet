{{--
    Volunteer certificate, drawn by dompdf as one A4 landscape page.
    dompdf understands simple CSS only: inline styles, tables, absolute positions.
    DejaVu fonts come with dompdf and cover accented and other non-English letters in names.
--}}
@php
    $hours = $submission->hoursLabel();

    // Long names and titles get a smaller size so everything stays on one page.
    $nameSize  = mb_strlen($submission->volunteer_name) > 26 ? 23 : 30;
    $titleSize = mb_strlen($event->title) > 48 ? 13 : 16;
    $orgSize   = mb_strlen($organization->org_name) > 28 ? 9.5 : 12;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Certificate · {{ $submission->volunteer_name }}</title>
<style>
    @page { margin: 0; }

    body {
        margin: 0;
        font-family: "DejaVu Sans", sans-serif;
        color: #1A1A1A;
    }

    .page {
        position: relative;
        width: 297mm;
        height: 209mm;      /* 1mm under A4 so dompdf never adds a blank second page */
        background: #FBF8F3;
        overflow: hidden;
    }

    /* Red outer frame + thin inner line */
    .frame {
        position: absolute;
        top: 10mm; left: 10mm; right: 10mm; bottom: 10mm;
        border: 2.5mm solid #C41E2E;
    }

    .frame-inner {
        position: absolute;
        top: 15mm; left: 15mm; right: 15mm; bottom: 15mm;
        border: 0.3mm solid #D9C9B8;
    }

    /* Corner accent */
    .corner {
        position: absolute;
        top: 12.5mm; right: 12.5mm;
        width: 0; height: 0;
        border-top: 30mm solid #C41E2E;
        border-left: 30mm solid transparent;
    }

    .brand {
        position: absolute;
        top: 24mm; left: 26mm;
        font-size: 17pt;
        font-weight: bold;
        letter-spacing: -0.3pt;
    }

    .brand span { color: #C41E2E; }

    .number {
        position: absolute;
        top: 25.5mm; right: 48mm;
        font-size: 8pt;
        color: #6B6B6B;
        text-align: right;
    }

    .content {
        position: absolute;
        top: 40mm; left: 30mm; right: 30mm;
        text-align: center;
    }

    .eyebrow {
        margin: 0;
        color: #C41E2E;
        font-size: 11pt;
        font-weight: bold;
        letter-spacing: 4pt;
    }

    .eyebrow-ms {
        margin: 2mm 0 0;
        color: #6B6B6B;
        font-family: "DejaVu Serif", serif;
        font-size: 10pt;
        font-style: italic;
    }

    .presented {
        margin: 8mm 0 0;
        color: #4A4A4A;
        font-size: 11pt;
    }

    .name {
        margin: 3mm 0 0;
        font-family: "DejaVu Serif", serif;
        font-size: 30pt;
        font-weight: bold;
        line-height: 1.15;
    }

    .rule {
        width: 28mm;
        height: 0.8mm;
        margin: 5mm auto 0;
        background: #C41E2E;
    }

    .reason {
        margin: 5mm 0 0;
        color: #4A4A4A;
        font-size: 11pt;
        line-height: 1.6;
    }

    .event-title {
        margin: 1.5mm 0 0;
        font-family: "DejaVu Serif", serif;
        font-size: 16pt;
        font-weight: bold;
        line-height: 1.3;
    }

    .details {
        margin: 3mm 0 0;
        color: #4A4A4A;
        font-size: 10.5pt;
        line-height: 1.6;
    }

    .hours {
        display: inline-block;
        margin-top: 5mm;
        padding: 2mm 6mm;
        border: 0.4mm solid #C41E2E;
        border-radius: 10mm;
        color: #C41E2E;
        font-size: 10pt;
        font-weight: bold;
    }

    /* Signature row (dompdf places by "top" reliably, not by "bottom") */
    .footer {
        position: absolute;
        top: 155mm;
        left: 30mm;
        width: 237mm;
        border-collapse: collapse;
    }

    .footer td {
        width: 33%;
        height: 28mm;
        vertical-align: bottom;
        text-align: center;
        font-size: 9pt;
        color: #4A4A4A;
    }

    .sign-value {
        padding-bottom: 2mm;
        font-family: "DejaVu Serif", serif;
        font-size: 12pt;
        font-weight: bold;
        color: #1A1A1A;
    }

    .sign-line {
        width: 62mm;
        margin: 0 auto;
        padding-top: 2mm;
        border-top: 0.3mm solid #1A1A1A;
    }

    .seal {
        width: 26mm;
        height: 26mm;
        margin: 0 auto;
        border: 0.6mm solid #C41E2E;
        border-radius: 13mm;
        text-align: center;
    }

    .seal-text {
        padding-top: 8mm;
        color: #C41E2E;
        font-size: 7pt;
        font-weight: bold;
        letter-spacing: 1pt;
        line-height: 1.4;
    }

    .verify {
        position: absolute;
        top: 188mm;
        left: 0;
        width: 297mm;
        text-align: center;
        font-size: 7.5pt;
        color: #6B6B6B;
    }
</style>
</head>
<body>
<div class="page">
    <div class="frame"></div>
    <div class="frame-inner"></div>
    <div class="corner"></div>

    <div class="brand">Bantu<span>Net</span></div>
    <div class="number">Certificate no. {{ $submission->certificate_code }}</div>

    <div class="content">
        <p class="eyebrow">CERTIFICATE OF APPRECIATION</p>
        <p class="eyebrow-ms">Sijil Penghargaan</p>

        <p class="presented">This certificate is proudly presented to</p>
        <p class="name" style="font-size: {{ $nameSize }}pt;">{{ $submission->volunteer_name }}</p>
        <div class="rule"></div>

        <p class="reason">in recognition of their time and kindness as a volunteer at</p>
        <p class="event-title" style="font-size: {{ $titleSize }}pt;">{{ $event->title }}</p>
        <p class="details">
            organised by <strong>{{ $organization->org_name }}</strong><br>
            on {{ $event->event_date->format('l, j F Y') }} · {{ $event->location }}, {{ $event->state }}
        </p>

        @if ($hours)
            <span class="hours">{{ $hours }} {{ Str::plural('hour', (float) $hours) }} of volunteer service</span>
        @endif
    </div>

    <table class="footer">
        <tr>
            <td>
                <div class="sign-value" style="font-size: {{ $orgSize }}pt;">{{ $organization->org_name }}</div>
                <div class="sign-line">Organiser</div>
            </td>
            <td>
                <div class="seal"><div class="seal-text">VERIFIED<br>VOLUNTEER</div></div>
            </td>
            <td>
                <div class="sign-value">{{ $submission->certificate_issued_at->format('j F Y') }}</div>
                <div class="sign-line">Date issued</div>
            </td>
        </tr>
    </table>

    <div class="verify">
        Check this certificate at {{ $verifyUrl }}
    </div>
</div>
</body>
</html>