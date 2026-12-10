<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Organization;
use App\Models\Submission;
use Carbon\CarbonImmutable;

/**
 * Numbers, progress and chart data shown on the NPO dashboard overview.
 */
class NpoDashboardService
{
    /** How many months the "Applications per month" chart covers (this month included). */
    public const MONTHS = 12;

    /** How many recent past initiatives the attendance chart lists. */
    public const ATTENDANCE_EVENTS = 8;

    public function stats(Organization $organization): array
    {
        return [
            'open_events'  => $organization->events()->openForApplications()->count(),
            'total_events' => $organization->events()->count(),
            'applications' => $organization->submissions()->count(),
            'pending'      => $organization->submissions()
                                ->where('review_status', Submission::STATUS_PENDING)
                                ->count(),
        ];
    }

    public function checklist(array $stats): array
    {
        return [
            ['label' => 'Create your NPO account',                 'done' => true],
            ['label' => 'Publish your first volunteer initiative', 'done' => $stats['total_events'] > 0],
            ['label' => 'Review your first volunteer application', 'done' => $stats['applications'] > 0],
        ];
    }

    /**
     * Applications received per calendar month for the last 12 months,
     * split by where they came from (Smart Match or Browse).
     * Months with no applications are still listed (as zero) so the axis has no gaps.
     */
    public function monthlyApplications(Organization $organization): array
    {
        $thisMonth = CarbonImmutable::today()->startOfMonth();
        $start = $thisMonth->subMonths(self::MONTHS - 1);

        // Empty bucket for every month, oldest first.
        $months = [];
        for ($month = $start; $month <= $thisMonth; $month = $month->addMonth()) {
            $months[$month->format('Y-m')] = [
                'label'       => $month->format('M'),
                'full'        => $month->format('F Y'),
                'smart_match' => 0,
                'browse'      => 0,
            ];
        }

        // Grouped in PHP so the same code runs on PostgreSQL and SQLite (tests).
        $organization->submissions()
            ->where('submissions.created_at', '>=', $start)
            ->get(['submissions.created_at', 'submissions.source'])
            ->each(function (Submission $submission) use (&$months) {
                $key = $submission->created_at->format('Y-m');
                $source = $submission->source === Submission::SOURCE_SMART_MATCH ? 'smart_match' : 'browse';

                if (isset($months[$key])) {
                    $months[$key][$source]++;
                }
            });

        $months = array_values($months);
        $smart = array_sum(array_column($months, 'smart_match'));
        $total = $smart + array_sum(array_column($months, 'browse'));

        return [
            'months'      => $months,
            'total'       => $total,
            'smart_share' => $total > 0 ? (int) round($smart / $total * 100) : null,
        ];
    }

    /**
     * Attendance rate = approved volunteers marked "attended" ÷ approved volunteers.
     * Only initiatives that already happened count (a future event has nobody to mark yet),
     * and only ones with at least one approved volunteer.
     */
    public function attendance(Organization $organization): array
    {
        $events = $organization->events()
            ->whereNotIn('status', [Event::STATUS_DRAFT, Event::STATUS_CANCELLED])
            ->whereDate('event_date', '<', today())
            ->withCount([
                'approvedSubmissions as approved_count',
                'approvedSubmissions as attended_count' => fn ($q) => $q->where('attended', true),
            ])
            ->orderByDesc('event_date')
            ->get(['event_id', 'title', 'event_date'])
            ->filter(fn (Event $event) => $event->approved_count > 0)
            ->values();

        $approved = (int) $events->sum('approved_count');
        $attended = (int) $events->sum('attended_count');

        $rows = $events->take(self::ATTENDANCE_EVENTS)->map(fn (Event $event) => [
            'title'    => $event->title,
            'date'     => $event->event_date->format('j M Y'),
            'approved' => (int) $event->approved_count,
            'attended' => (int) $event->attended_count,
            'rate'     => (int) round($event->attended_count / $event->approved_count * 100),
        ]);

        return [
            'events'   => $rows->all(),          // newest first
            'counted'  => $events->count(),      // all past initiatives in the overall rate
            'approved' => $approved,
            'attended' => $attended,
            'rate'     => $approved > 0 ? (int) round($attended / $approved * 100) : null,
        ];
    }
}