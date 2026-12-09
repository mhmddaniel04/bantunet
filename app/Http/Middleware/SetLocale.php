<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the language for every page: English (en) or Bahasa Melayu (ms).
 *
 *  1. The volunteer's choice from the EN | BM switch (session, then a 1-year cookie)
 *  2. Otherwise the browser's language
 *  3. Otherwise config('app.locale')
 *
 * The NPO portal (/npo/...) stays in English for now.
 */
class SetLocale
{
    /** code => [short label, full name] */
    public const LOCALES = [
        'en' => ['EN', 'English'],
        'ms' => ['BM', 'Bahasa Melayu'],
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->is('npo', 'npo/*') ? 'en' : $this->chosenLocale($request);

        App::setLocale($locale);
        Carbon::setLocale($locale); // "Sab, 20 Dis" with translatedFormat()

        return $next($request);
    }

    public static function isSupported(?string $locale): bool
    {
        return $locale !== null && array_key_exists($locale, self::LOCALES);
    }

    private function chosenLocale(Request $request): string
    {
        foreach ([$request->session()->get('locale'), $request->cookie('locale')] as $saved) {
            if (self::isSupported($saved)) {
                return $saved;
            }
        }

        // Accept-Language header, e.g. "ms-MY,ms;q=0.9,en;q=0.8"
        $browser = $request->getPreferredLanguage(array_keys(self::LOCALES));

        return self::isSupported($browser) ? $browser : config('app.locale', 'en');
    }
}