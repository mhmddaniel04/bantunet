<?php

use App\Support\MalaysiaPlaces;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Map pin for each initiative (WGS84, the same system as Google Maps and OpenStreetMap).
     * Existing initiatives get a pin from their venue text or state (see MalaysiaPlaces),
     * so the map is filled straight after "php artisan migrate".
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
        });

        DB::table('events')->select('event_id', 'location', 'state')->orderBy('event_id')
            ->each(function ($event) {
                if ($point = MalaysiaPlaces::guess($event->location, $event->state)) {
                    DB::table('events')->where('event_id', $event->event_id)
                        ->update(['latitude' => $point[0], 'longitude' => $point[1]]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};