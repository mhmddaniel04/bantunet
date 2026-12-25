<?php

namespace App\Http\Controllers\Npo;

use App\Http\Controllers\Controller;
use App\Http\Requests\Npo\AttendanceRequest;
use App\Models\Event;
use App\Models\Submission;
use App\Services\CertificateService;
use App\Services\RosterService;
use App\Support\Csv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RosterController extends Controller
{
    public function __construct(
        private RosterService $roster,
        private CertificateService $certificates,
    ) {
    }

    public function show(Event $event): View
    {
        Gate::authorize('viewSubmissions', $event);

        return view('npo.roster.show', [
            'event'        => $event->loadCount('approvedSubmissions'),
            'volunteers'   => $this->roster->volunteers($event),
            'sizes'        => $this->roster->tshirtSummary($event),
            'defaultHours' => $this->roster->defaultHours($event),
            'canMark'      => $this->roster->canMarkAttendance($event),
        ]);
    }

    public function attendance(AttendanceRequest $request, Event $event): RedirectResponse
    {
        $count = $this->roster->saveAttendance($event, $request->validated('attendance'));
        $emailed = $this->certificates->issueForEvent($event);

        $message = "Attendance saved for {$count} ".str('volunteer')->plural($count).'.';
        if ($emailed > 0) {
            $message .= " Certificates emailed to {$emailed} ".str('volunteer')->plural($emailed).'.';
        }

        return redirect()
            ->route('npo.events.roster', $event)
            ->with('success', $message);
    }

    public function export(Event $event): StreamedResponse
    {
        Gate::authorize('viewSubmissions', $event);

        return Csv::download($this->roster->filename($event), $this->roster->csvRows($event));
    }

    /** The NPO can download any attended volunteer's certificate (e.g. to print and hand out). */
    public function certificate(Event $event, Submission $submission): Response
    {
        Gate::authorize('viewSubmissions', $event);

        abort_unless((int) $submission->event_id === (int) $event->event_id && $submission->hasCertificate(), 404);

        return $this->certificates->pdf($submission)->download($this->certificates->filename($submission));
    }

    public function print(Event $event): View
    {
        Gate::authorize('viewSubmissions', $event);

        return view('npo.roster.print', [
            'event'      => $event->load('organization'),
            'volunteers' => $this->roster->volunteers($event),
            'sizes'      => $this->roster->tshirtSummary($event),
        ]);
    }
}