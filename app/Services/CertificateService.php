<?php

namespace App\Services;

use App\Mail\CertificateReady;
use App\Models\Event;
use App\Models\Submission;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfDocument;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Volunteer certificates (PDF) for approved volunteers marked as attended.
 * The PDF is drawn fresh each time, so a later change to hours shows up.
 */
class CertificateService
{
    /** Give the volunteer a certificate number the first time it is needed. */
    public function issue(Submission $submission): Submission
    {
        if (! $submission->certificate_code) {
            $submission->forceFill([
                'certificate_code'      => Submission::generateCertificateCode(),
                'certificate_issued_at' => now(),
            ])->save();
        }

        return $submission;
    }

    /**
     * After attendance is saved: issue certificates to newly attended volunteers
     * and email each one their PDF. Volunteers who already received one are skipped.
     *
     * @return int  how many certificates were emailed
     */
    public function issueForEvent(Event $event): int
    {
        $volunteers = $event->approvedSubmissions()
            ->where('attended', true)
            ->whereNull('certificate_issued_at')
            ->get();

        foreach ($volunteers as $volunteer) {
            $this->issue($volunteer);

            // A mail problem must not undo the attendance that was just saved.
            rescue(fn () => Mail::to($volunteer->volunteer_email)->send(new CertificateReady($volunteer)));
        }

        return $volunteers->count();
    }

    public function pdf(Submission $submission): PdfDocument
    {
        $this->issue($submission);
        $submission->loadMissing('event.organization');

        return Pdf::loadView('certificates.pdf', [
            'submission'   => $submission,
            'event'        => $submission->event,
            'organization' => $submission->event->organization,
            'verifyUrl'    => route('certificates.verify', $submission->certificate_code),
        ])
            ->setPaper('a4', 'landscape')
            // Embed only the letters used, not whole fonts (about 40 KB instead of 1.4 MB).
            ->setOption('isFontSubsettingEnabled', true);
    }

    /** e.g. "bantunet-certificate-beach-cleanup-port-dickson-aisyah-rahman.pdf" */
    public function filename(Submission $submission): string
    {
        $submission->loadMissing('event');

        return 'bantunet-certificate-'
            .Str::slug(Str::limit($submission->event->title, 40, ''))
            .'-'.Str::slug(Str::limit($submission->volunteer_name, 30, ''))
            .'.pdf';
    }

    public function findByCode(string $code): ?Submission
    {
        return Submission::with('event.organization')
            ->where('certificate_code', strtoupper(trim($code)))
            ->first();
    }
}