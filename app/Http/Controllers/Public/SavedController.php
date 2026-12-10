<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\SavedCardsRequest;
use App\Services\EventCatalogService;
use Illuminate\View\View;

/**
 * "Saved" initiatives (bookmarks). The list itself lives in the volunteer's browser
 * (localStorage), so there is no account and nothing is stored on the server.
 */
class SavedController extends Controller
{
    /** Page shell; app.js fills it from localStorage. */
    public function index(): View
    {
        return view('public.saved.index');
    }

    /** HTML cards for the saved ids (fetched by app.js), with fresh dates and spots left. */
    public function cards(SavedCardsRequest $request, EventCatalogService $catalog): View
    {
        $events = $catalog->savedEvents($request->ids());

        [$open, $closed] = $events->partition(fn ($event) => $event->isOpen());

        return view('public.saved._cards', [
            'open'   => $open,
            'closed' => $closed,
            'found'  => $events->pluck('event_id')->all(),
        ]);
    }
}