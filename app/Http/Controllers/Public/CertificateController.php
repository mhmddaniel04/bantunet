<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Volunteers download their certificate from the tracking page.
 * Anyone can check a certificate number on the verify page.
 */
class CertificateController extends Controller
{
    public function __construct(private CertificateService $certificates)
    {
    }

    /** Same rule as the tracking page: the email must have been confirmed in this session. */
    public function download(Request $request, Submission $submission): Response|RedirectResponse
    {
        if (! in_array($submission->submission_id, $request->session()->get(TrackingController::SESSION_KEY, []))) {
            return redirect()
                ->route('track.index', ['code' => $submission->tracking_code])
                ->with('error', __('Please confirm your email to view this application.'));
        }

        abort_unless($submission->hasCertificate(), 404);

        return $this->certificates->pdf($submission)->download($this->certificates->filename($submission));
    }

    public function verify(Request $request, ?string $code = null): View|RedirectResponse
    {
        // The form on the page sends ?code=…; move it into the address so the link can be shared.
        if ($code === null && $request->filled('code')) {
            $typed = $this->clean((string) $request->query('code'));

            if (strlen($typed) >= 4) {
                return redirect()->route('certificates.verify', $typed);
            }

            $code = $typed;
        }

        $code = $this->clean((string) $code);
        $submission = strlen($code) >= 4 ? $this->certificates->findByCode($code) : null;

        return view('public.certificates.verify', [
            'code'       => $code,
            'searched'   => $code !== '' || $request->has('code'),
            'submission' => $submission,
            'valid'      => $submission?->hasCertificate() ?? false,
        ]);
    }

    /** Upper case, letters/digits/dashes only, at most 20 characters. */
    private function clean(string $code): string
    {
        return substr(preg_replace('/[^A-Z0-9-]/', '', strtoupper(trim($code))), 0, 20);
    }
}