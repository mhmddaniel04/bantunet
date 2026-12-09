<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\EventCatalogService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(EventCatalogService $catalog): View
    {
        return view('public.home', [
            'featured'     => $catalog->featured(3),
            'categories'   => $catalog->categoriesWithOpenCounts(),
            'stats'        => $catalog->platformStats(),
            'photos'       => $catalog->heroPhotos(4),
            'partners'     => $catalog->partners(12),

            // Mini Smart Match form in the hero
            'availability' => config('bantunet.availability'),
            'states'       => config('bantunet.states'),
        ]);
    }
}