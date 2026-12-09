<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Presentation data set: lookup tables + 10 NPOs with exactly 60 initiatives
     * (with photos) and ~390 applications.
     *
     * Optional extra demo account: php artisan db:seed --class=DemoSeeder
     * Afterwards run: php artisan events:embed  and  php artisan submissions:embed
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            SkillSeeder::class,
            SampleDataSeeder::class,
        ]);
    }
}