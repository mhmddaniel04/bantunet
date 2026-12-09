<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use App\Models\Skill;
use App\Models\Submission;
use Database\Factories\SubmissionFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Presentation data set:
 *  - 10 NPOs
 *  - exactly 60 initiatives: 30 upcoming (open) + 30 completed (past year)
 *  - a matching, freely licensed photo for every initiative (downloaded once)
 *  - ~390 applications with approvals, attendance and hours
 *
 * Uses a fixed random seed, so everyone gets the same data.
 * Needs internet the first time (to download the photos).
 * After seeding, run:  php artisan events:embed  and  php artisan submissions:embed
 */
class SampleDataSeeder extends Seeder
{
    private const PASSWORD = 'password123';

    /** Shared sample photos. EventService never deletes files in this folder. */
    private const PHOTO_FOLDER = 'events/sample';

    private Collection $categories;
    private Collection $skills;

    /** photo url => storage path (null when the download failed) */
    private array $photos = [];

    private int $failedPhotos = 0;

    public function run(): void
    {
        if (Organization::where('org_email', 'like', '%@sample.bantunet.local')->exists()) {
            $this->command?->warn('Sample data already exists. Use "php artisan migrate:fresh --seed" to start over.');

            return;
        }

        fake()->seed(2026);

        $organizations = require database_path('data/sample-organizations.php');
        $templates = require database_path('data/sample-initiatives.php');

        $this->categories = Category::pluck('category_id', 'slug');
        $this->skills = Skill::pluck('skill_id', 'slug');

        $this->command?->info('Creating sample data and downloading photos (needs internet the first time)...');

        // 10 NPOs × 2 causes × 2 templates = 40 template uses.
        // Pattern per 4 uses: both, both, past only, upcoming only → 30 past + 30 upcoming = 60.
        $use = 0;

        foreach ($organizations as $data) {
            $organization = $this->createOrganization($data);

            foreach ($data['focus'] as $categorySlug) {
                foreach ($templates[$categorySlug] as $template) {
                    $plan = match ($use % 4) {
                        0, 1 => ['past' => 0, 'upcoming' => 1],   // value = which of the 2 photos
                        2    => ['past' => 0],
                        3    => ['upcoming' => 1],
                    };

                    foreach ($plan as $when => $photoIndex) {
                        $this->createInitiative($organization, $data, $categorySlug, $template, $when === 'past', $photoIndex);
                    }

                    $use++;
                }
            }
        }

        $this->command?->info(sprintf(
            'Sample data ready: %d NPOs, %d initiatives (%d open, %d completed), %d applications, %d photos.',
            count($organizations),
            Event::count(),
            Event::where('status', Event::STATUS_PUBLISHED)->count(),
            Event::where('status', Event::STATUS_COMPLETED)->count(),
            Submission::count(),
            count(array_filter($this->photos)),
        ));

        if ($this->failedPhotos > 0) {
            $this->command?->warn("{$this->failedPhotos} photo(s) could not be downloaded (check your internet). Those initiatives show the placeholder.");
        }

        $this->command?->info('Next: php artisan events:embed  then  php artisan submissions:embed');
    }

    /* ------------------------------------------------------------------ */

    private function createOrganization(array $data): Organization
    {
        $organization = Organization::create([
            'org_name'        => $data['name'],
            'ros_number'      => $data['ros'],
            'org_email'       => $data['email'],
            'org_phone'       => $data['phone'],
            'org_hq_location' => $data['address'],
            'state'           => $data['state'],
            'description'     => $data['description'],
            'password'        => self::PASSWORD,
        ]);

        $organization->forceFill(['is_verified' => true])->save();

        return $organization;
    }

    private function createInitiative(Organization $organization, array $data, string $categorySlug, array $template, bool $past, int $photoIndex): void
    {
        $city = fake()->randomElement($data['cities']);

        $date = $past
            ? today()->subDays(fake()->numberBetween(5, 330))
            : today()->addDays(fake()->numberBetween(5, 60));

        $photo = $template['images'][$photoIndex] ?? null;
        $photoPath = $this->downloadPhoto($photo);

        $event = $organization->events()->make([
            'category_id'          => $this->categories[$categorySlug],
            'title'                => $template['title'].' — '.$city,
            'description'          => $template['description']."\n\nThis session takes place in {$city}, {$data['state']}.",
            'requirements'         => $template['requirements'],
            'location'             => str_replace('{city}', $city, $template['venue']),
            'state'                => $data['state'],
            'event_date'           => $date,
            'start_time'           => $template['start'],
            'end_time'             => $template['end'],
            'application_deadline' => $date->copy()->subDays(2),
            'capacity'             => $template['capacity'],
            'image_path'           => $photoPath,
            'is_featured'          => ! $past && fake()->boolean(25),
            'status'               => $past ? Event::STATUS_COMPLETED : Event::STATUS_PUBLISHED,
        ]);

        $event->forceFill([
            'image_credit'     => $photoPath ? $photo['credit'] : null,
            'image_source_url' => $photoPath ? $photo['source'] : null,
        ])->save();

        $event->skills()->sync($this->skills->only($template['skills'])->values()->all());

        $this->createApplications($event, $past, $this->hours($template));
    }

    /** Downloads a photo once into public storage and returns its path (or null). */
    private function downloadPhoto(?array $photo): ?string
    {
        if (! $photo) {
            return null;
        }

        $url = $photo['url'];

        if (array_key_exists($url, $this->photos)) {
            return $this->photos[$url];
        }

        $path = self::PHOTO_FOLDER.'/'.basename(parse_url($url, PHP_URL_PATH));

        if (! Storage::disk('public')->exists($path)) {
            try {
                $response = Http::withUserAgent('BantuNet-Seeder/1.0 (UiTM final year project)')
                    ->timeout(30)
                    ->retry(2, 1000)
                    ->get($url)
                    ->throw();

                Storage::disk('public')->put($path, $response->body());
            } catch (Throwable $e) {
                $this->failedPhotos++;

                return $this->photos[$url] = null;
            }
        }

        return $this->photos[$url] = $path;
    }

    private function createApplications(Event $event, bool $past, float $eventHours): void
    {
        $count = $past ? fake()->numberBetween(5, 14) : fake()->numberBetween(1, 8);
        $approved = 0;

        for ($i = 0; $i < $count; $i++) {
            $status = $past
                ? fake()->randomElement(['Approved', 'Approved', 'Approved', 'Approved', 'Approved', 'Approved', 'Rejected', 'Rejected', 'Withdrawn'])
                : fake()->randomElement(['Pending', 'Pending', 'Pending', 'Approved', 'Approved', 'Rejected']);

            // Never approve more volunteers than the initiative has slots for.
            if ($status === 'Approved' && $approved >= $event->capacity) {
                $status = 'Rejected';
            }
            $approved += $status === 'Approved' ? 1 : 0;

            $appliedAt = $event->event_date->copy()
                ->subDays(fake()->numberBetween(3, 30))
                ->setTime(fake()->numberBetween(8, 22), fake()->numberBetween(0, 59));

            if ($appliedAt->isFuture()) {
                $appliedAt = now()->subHours(fake()->numberBetween(1, 48));
            }

            $isReviewed = in_array($status, ['Approved', 'Rejected'], true);
            $attended = $past && $status === 'Approved' && fake()->boolean(85);

            SubmissionFactory::new()->create([
                'event_id'          => $event->event_id,
                'review_status'     => $status,
                'reviewer_note'     => $status === 'Rejected' ? 'Thank you for applying. All places have been filled this time.' : null,
                'reviewed_at'       => $isReviewed ? $this->earliest($appliedAt->copy()->addDays(fake()->numberBetween(1, 3)), now()) : null,
                'attended'          => $attended,
                'hours_volunteered' => $attended ? max(1, $eventHours - fake()->randomElement([0, 0, 0, 0.5, 1])) : null,
                'created_at'        => $appliedAt,
                'updated_at'        => $appliedAt,
            ]);
        }
    }

    private function hours(array $template): float
    {
        $minutes = Carbon::parse($template['start'])->diffInMinutes(Carbon::parse($template['end']));

        return round(abs($minutes) / 60, 1);
    }

    private function earliest(Carbon $a, Carbon $b): Carbon
    {
        return $a->lessThan($b) ? $a : $b;
    }
}