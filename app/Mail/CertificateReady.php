<?php

namespace App\Mail;

use App\Models\Submission;
use App\Services\CertificateService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** To the volunteer: thank you for attending, certificate attached as a PDF. */
class CertificateReady extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Submission $submission)
    {
        $this->submission->loadMissing('event.organization');
    }

    public function envelope(): Envelope
    {
        $organization = $this->submission->event->organization;

        return new Envelope(
            subject: 'Your volunteer certificate: '.$this->submission->event->title,
            replyTo: [new Address($organization->org_email, $organization->org_name)],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.certificate-ready',
            with: [
                'trackUrl'  => route('track.index', ['code' => $this->submission->tracking_code]),
                'verifyUrl' => route('certificates.verify', $this->submission->certificate_code),
            ],
        );
    }

    public function attachments(): array
    {
        $certificates = app(CertificateService::class);

        return [
            Attachment::fromData(
                fn () => $certificates->pdf($this->submission)->output(),
                $certificates->filename($this->submission),
            )->withMime('application/pdf'),
        ];
    }
}