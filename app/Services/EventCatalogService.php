<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use App\Models\Skill;
use App\Models\Submission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Everything the public website needs to find and list initiatives.
 */
class EventCatalogService
{
    /** Most pins drawn on the browse map at once (keeps the page light). */
    public const MAP_LIMIT = 300;

    /**
     * Browse page: open initiatives filtered by the volunteer's choices.
     *
     * @param  array{q?: string, category?: string, state?: string, skill?: string, when?: string, sort?: string}  $filters
     */
    public function search(array $filters): LengthAwarePaginator
    {
        return $this->filtered($filters)
            ->paginate(config('bantunet.per_page'))
            ->withQueryString();
    }

    /**
     * Browse page, map view: the same filtered initiatives as small arrays for Leaflet.
     * Labels are already translated, so map.js only has to draw them.
     */
    public function mapPins(array $filters): array
    {
        return $this->filtered($filters)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->limit(self::MAP_LIMIT)
            ->get()
            ->map(function (Event $event) {
                $left = $event->slotsLeft();

                return [
                    'id'       => $event->event_id,
                    'lat'      => $event->latitude,
                    'lng'      => $event->longitude,
                    'title'    => $event->title,
                    'org'      => $event->organization->org_name,
                    'category' => __($event->category->name),
                    'date'     => $event->event_date->translatedFormat('D, j M Y'),
                    'place'    => $event->location,
                    'spots'    => match (true) {
                        $left === null => null,
                        $left === 0    => __('Fully booked'),
                        default        => __(':left of :capacity spots left', ['left' => $left, 'capacity' => $event->capacity]),
                    },
                    'image'    => $event->imageUrl(),
                    'url'      => route('events.show', $event),
                ];
            })
            ->all();
    }

    /** Open initiatives with the browse filters and sort order applied. */
    private function filtered(array $filters): Builder
    {
        $query = $this->baseQuery()->openForApplications();

        $query->when($filters['q'] ?? null, function (Builder $q, string $term) {
            $like = '%'.addcslashes($term, '%_\\').'%';

            $q->where(function (Builder $w) use ($like) {
                $w->where('title', 'ilike', $like)
                  ->orWhere('description', 'ilike', $like)
                  ->orWhere('location', 'ilike', $like)
                  ->orWhereHas('organization', fn (Builder $o) => $o->where('org_name', 'ilike', $like));
            });
        });

        $query->when($filters['category'] ?? null, fn (Builder $q, string $slug) =>
            $q->whereHas('category', fn (Builder $c) => $c->where('slug', $slug)));

        $query->when($filters['state'] ?? null, fn (Builder $q, string $state) =>
            $q->where('state', $state));

        $query->when($filters['skill'] ?? null, fn (Builder $q, string $slug) =>
            $q->whereHas('skills', fn (Builder $s) => $s->where('slug', $slug)));

        $query->when($filters['when'] ?? null, fn (Builder $q, string $range) =>
            $this->applyDateRange($q, $range));

        if (($filters['sort'] ?? 'soonest') === 'newest') {
            $query->latest();
        } else {
            $query->orderBy('event_date')->orderBy('start_time');
        }

        return $query;
    }

        /**
     * Saved page: the initiatives a volunteer bookmarked (drafts are never shown).
     * Open ones first, soonest date first; past and closed ones follow.
     */
    public function savedEvents(array $ids): Collection
    {
        if ($ids === []) {
            return collect();
        }

        return $this->baseQuery()
            ->whereKey($ids)
            ->where('status', '!=', Event::STATUS_DRAFT)
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->get();
    }


    /** Home page: featured first, then the soonest. */
    public function featured(int $limit = 3): Collection
    {
        return $this->baseQuery()
            ->openForApplications()
            ->orderByDesc('is_featured')
            ->orderBy('event_date')
            ->limit($limit)
            ->get();
    }

    /**
     * "You may also like": open initiatives whose AI vectors are closest to this one.
     * Each result has a "similarity" attribute (0–1, cosine similarity).
     */
    public function similarTo(Event $event, int $limit = 3): Collection
    {
        $hasVector = DB::table('events')
            ->where('event_id', $event->event_id)
            ->whereNotNull('embedding')
            ->exists();

        if (! $hasVector) {
            return collect();
        }

        $source = '(SELECT src.embedding FROM events AS src WHERE src.event_id = ?)';

        return $this->baseQuery()
            ->openForApplications()
            ->whereKeyNot($event->getKey())
            ->whereNotNull('embedding')
            ->selectRaw("1 - (embedding <=> {$source}) AS similarity", [$event->event_id])
            ->orderByRaw("embedding <=> {$source}", [$event->event_id])
            ->limit($limit)
            ->get();
    }

    /** Other open initiatives by the same organisation (detail page). */
    public function moreFromOrganization(Event $event, int $limit = 3): Collection
    {
        return $this->baseQuery()
            ->openForApplications()
            ->where('org_id', $event->org_id)
            ->whereKeyNot($event->getKey())
            ->orderBy('event_date')
            ->limit($limit)
            ->get();
    }

    /** All categories with how many open initiatives each has. */
    public function categoriesWithOpenCounts(): Collection
    {
        return Category::query()
            ->withCount(['events as open_events_count' => fn (Builder $q) => $q->openForApplications()])
            ->orderBy('name')
            ->get();
    }

    /**
     * Home page hero collage: initiatives that have a photo.
     * Open initiatives come first, then past ones (their photos still show real activities).
     */
    public function heroPhotos(int $limit = 4): Collection
    {
        return Event::query()
            ->with('category')
            ->whereNotNull('image_path')
            ->whereIn('status', [Event::STATUS_PUBLISHED, Event::STATUS_COMPLETED])
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [Event::STATUS_PUBLISHED])
            ->orderByDesc('is_featured')
            ->orderByDesc('event_date')
            ->limit($limit)
            ->get();
    }

    /**
     * Home page "Partner NPO" strip: verified organisations first,
     * each with how many initiatives it has published.
     */
    public function partners(int $limit = 12): Collection
    {
        return Organization::query()
            ->withCount(['events as initiatives_count' => fn (Builder $q) =>
                $q->whereIn('status', [Event::STATUS_PUBLISHED, Event::STATUS_COMPLETED])])
            ->orderByDesc('is_verified')
            ->orderByDesc('initiatives_count')
            ->orderBy('org_name')
            ->limit($limit)
            ->get();
    }

    /** Numbers shown in the home page hero. */
    public function platformStats(): array
    {
        return [
            'open_events'       => Event::openForApplications()->count(),
            'organizations'     => Organization::count(),
            'volunteers_placed' => Submission::where('review_status', Submission::STATUS_APPROVED)->count(),
        ];
    }

    /** Dropdown options for the browse filters. */
    public function filterOptions(): array
    {
        return [
            'categories' => Category::orderBy('name')->pluck('name', 'slug')->all(),
            'skills'     => Skill::orderBy('name')->pluck('name', 'slug')->all(),
            'states'     => config('bantunet.states'),
            'dates'      => config('bantunet.date_ranges'),
            'sort'       => config('bantunet.sort_options'),
        ];
    }

    /* ------------------------------------------------------------------ */

    /** Loads everything an event card needs in as few queries as possible. */
    private function baseQuery(): Builder
    {
        return Event::query()
            ->with(['category', 'organization', 'skills'])
            ->withCount('approvedSubmissions');
    }

    private function applyDateRange(Builder $query, string $range): void
    {
        $today = today();

        match ($range) {
            'this_week'  => $query->whereBetween('event_date', [$today, $today->copy()->endOfWeek()]),
            'this_month' => $query->whereBetween('event_date', [$today, $today->copy()->endOfMonth()]),
            'next_30'    => $query->whereBetween('event_date', [$today, $today->copy()->addDays(30)]),
            'weekend'    => $query->whereRaw('EXTRACT(DOW FROM event_date) IN (0, 6)'),
            default      => null,
        };
    }
}