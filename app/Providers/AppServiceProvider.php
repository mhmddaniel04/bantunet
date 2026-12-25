<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Laravel's built-in page links use Tailwind. Use BantuNet's plain-CSS version.
        Paginator::defaultView('pagination.default');

        // Testing with sample data: every email goes to one real inbox (see config/bantunet.php).
        if ($inbox = config('bantunet.mail_always_to')) {
            Mail::alwaysTo($inbox);
        }
    }
}