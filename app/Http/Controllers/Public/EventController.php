<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\EventFilterRequest;
use App\Models\Event;
use App\Services\EventCatalogService;
use App\Services\EventShareService;
use Illuminate\Http\Response;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(EventFilterRequest $request, EventCatalogService $catalog): View
    {
        $filters = $request->filters();
        $mode = $request->viewMode();

        return view('public.events.index', [
            'events'  => $catalog->search($filters),
            'filters' => $filters,
            'options' => $catalog->filterOptions(),
            'mode'    => $mode,
            'pins'    => $mode === 'map' ? $catalog->mapPins($filters) : [],
        ]);
    }

    public function show(Event $event, EventCatalogService $catalog): View
    {
        // Drafts are private to the NPO.
        abort_if($event->status === Event::STATUS_DRAFT, 404);

        $event->load(['category', 'organization', 'skills'])
              ->loadCount('approvedSubmissions');

        return view('public.events.show', [
            'event'         => $event,
            'similarEvents' => $catalog->similarTo($event),          // AI: "You may also like"
            'moreEvents'    => $catalog->moreFromOrganization($event),
        ]);
    }

    /** Download the initiative as an .ics file (Apple Calendar, Outlook, Google Calendar import). */
    public function calendar(Event $event, EventShareService $share): Response
    {
        abort_if($event->status === Event::STATUS_DRAFT, 404);

        $event->load('organization');

        return response($share->ics($event), 200, [
            'Content-Type'        => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$share->icsFilename($event).'"',
        ]);
    }
}