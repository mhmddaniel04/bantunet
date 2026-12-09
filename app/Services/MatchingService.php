<?php

namespace App\Services;

use App\Data\MatchReport;
use App\Data\MatchResult;
use App\Exceptions\GeminiException;
use App\Models\Category;
use App\Models\Event;
use App\Models\MatchLog;
use App\Models\Skill;
use Illuminate\Support\Collection;

/**
 * Smart AI Matching: ranks open initiatives for a volunteer.
 *
 *  1. Volunteer answers → profile text → Gemini query vector
 *  2. PostgreSQL/pgvector finds the 50 nearest initiatives by cosine distance
 *  3. Each one gets a hybrid score (semantic + skills + cause + availability + state)
 *  4. Top results are returned with reasons, and the search is logged anonymously
 */
class MatchingService
{
    private const CANDIDATE_POOL = 50;

    public function __construct(private GeminiEmbeddingService $gemini)
    {
    }

    /**
     * @param  array{skill_ids: int[], category_id: ?int, availability: string, state: ?string, about: string}  $profile
     */
    public function recommend(array $profile, bool $log = true): MatchReport
    {
        $startedAt = hrtime(true);

        $skills = Skill::whereIn('skill_id', $profile['skill_ids'])->orderBy('name')->get();
        $category = $profile['category_id'] ? Category::find($profile['category_id']) : null;
        $queryText = $this->profileText($profile, $skills, $category);

        // 1. Ask Gemini for the volunteer's vector. If it fails, fall back to rules only.
        try {
            $vector = GeminiEmbeddingService::toVector($this->gemini->embedQuery($queryText));
        } catch (GeminiException $e) {
            report($e);
            $vector = null;
        }

        // 2–3. Nearest initiatives, scored and ranked.
        $weights = config('bantunet.matching.weights');

        $results = $this->candidates($vector)
            ->reject(fn (Event $event) => $event->isFull())
            ->map(fn (Event $event) => $this->score($event, $profile, $skills, $category, $weights, $vector !== null))
            ->sortByDesc(fn (MatchResult $result) => $result->score)
            ->take(config('bantunet.matching.limit'))
            ->values()
            ->all();

        $responseMs = (int) ((hrtime(true) - $startedAt) / 1_000_000);

        // 4. Anonymous log for evaluation (Chapter 4).
        if ($log) {
            $this->log($profile, $queryText, $results, $responseMs);
        }

        return new MatchReport($results, $queryText, $vector !== null, $responseMs, $weights);
    }

    /**
     * The text that represents the volunteer for the AI (mirrors the initiative profile).
     * Always English, whatever language the page is in, so it compares fairly with the
     * initiative vectors (which are built from English labels).
     */
    public function profileText(array $profile, Collection $skills, ?Category $category): string
    {
        return implode("\n", array_filter([
            'Volunteer looking for a volunteer initiative.',
            $skills->isNotEmpty() ? 'Skills: '.$skills->pluck('name')->implode(', ').'.' : null,
            $category ? 'Cause I care about: '.$category->name.' — '.$category->description : null,
            'Availability: '.(config('bantunet.availability')[$profile['availability']] ?? $profile['availability']).'.',
            $profile['state'] ? 'Preferred location: '.$profile['state'].', Malaysia.' : null,
            'About me: '.$profile['about'],
        ]));
    }

    /* ------------------------------------------------------------------ */

    /** Open initiatives, nearest first by cosine distance (<=>) when AI is available. */
    private function candidates(?string $vector): Collection
    {
        $query = Event::query()
            ->openForApplications()
            ->select('events.*');

        if ($vector) {
            $query->whereNotNull('embedding')
                ->selectRaw('1 - (embedding <=> ?::vector) AS semantic_score', [$vector])
                ->orderByRaw('embedding <=> ?::vector', [$vector]);
        } else {
            $query->orderBy('event_date');
        }

        return $query
            ->with(['category', 'organization', 'skills'])
            ->withCount('approvedSubmissions')
            ->limit(self::CANDIDATE_POOL)
            ->get();
    }

    private function score(Event $event, array $profile, Collection $skills, ?Category $category, array $weights, bool $usedAi): MatchResult
    {
        $matchedSkills = $event->skills->whereIn('skill_id', $skills->pluck('skill_id'));

        // Each part is 0–1, or null when the volunteer gave no preference.
        $parts = [
            'semantic'     => $usedAi ? max(0.0, (float) $event->semantic_score) : null,
            'skills'       => $skills->isEmpty() || $event->skills->isEmpty()
                                ? null
                                : $matchedSkills->count() / $event->skills->count(),
            'category'     => $category ? (float) ($event->category_id === $category->category_id) : null,
            'availability' => $profile['availability'] === 'Any'
                                ? null
                                : (float) ($profile['availability'] === $event->dayType()),
            'state'        => $profile['state'] ? (float) ($event->state === $profile['state']) : null,
        ];

        // Weighted average of the answered parts only.
        $total = 0.0;
        $weightSum = 0.0;

        foreach ($parts as $name => $value) {
            if ($value !== null) {
                $total += $weights[$name] * $value;
                $weightSum += $weights[$name];
            }
        }

        $factors = $this->factors($event, $parts, $weights, $weightSum, $matchedSkills, $category, $profile);

        return new MatchResult(
            event: $event,
            score: $weightSum > 0 ? $total / $weightSum : 0.0,
            semantic: $parts['semantic'],
            breakdown: $parts,
            reasons: collect($factors)->where('state', '!=', 'miss')->pluck('detail')->all(),
            factors: $factors,
        );
    }

    /**
     * "Why this match?": one row per part the volunteer answered.
     * points = weight × value ÷ total weight × 100, so all rows add up to the final match %.
     */
    private function factors(
        Event $event,
        array $parts,
        array $weights,
        float $weightSum,
        Collection $matchedSkills,
        ?Category $category,
        array $profile,
    ): array {
        $thresholds = config('bantunet.matching.reasons');
        $dayWord = $event->dayType() === 'Weekends' ? 'weekend' : 'weekday';
        $factors = [];

        $add = function (string $key, string $label, string $short, string $detail, string $state) use (&$factors, $parts, $weights, $weightSum) {
            $value = (float) $parts[$key];

            $factors[] = [
                'key'    => $key,
                'label'  => $label,
                'short'  => $short,
                'detail' => $detail,
                'state'  => $state,
                'value'  => $value,
                'points' => $weightSum > 0 ? round($weights[$key] * $value / $weightSum * 100, 1) : 0.0,
                'max'    => $weightSum > 0 ? round($weights[$key] / $weightSum * 100, 1) : 0.0,
            ];
        };

        // 1. Meaning (Gemini cosine similarity)
        if ($parts['semantic'] !== null) {
            $similarity = $parts['semantic'];
            $percent = round($similarity * 100);

            [$state, $detail] = match (true) {
                $similarity >= $thresholds['strong']  => ['match', __('Closely matches what you described (:percent% similar)', ['percent' => $percent])],
                $similarity >= $thresholds['related'] => ['partial', __('Related to what you described (:percent% similar)', ['percent' => $percent])],
                default                               => ['miss', __('Only loosely related to what you described (:percent% similar)', ['percent' => $percent])],
            };

            $add('semantic', __('Meaning (AI)'), __('Fits your description'), $detail, $state);
        }

        // 2. Skills
        if ($parts['skills'] !== null) {
            $needed = $event->skills->count();
            $names = $matchedSkills->pluck('name')->map(fn (string $name) => __($name));
            $uses = __('Uses :count of the :needed skills it needs: :skills', [
                'count'  => $names->count(),
                'needed' => $needed,
                'skills' => $names->implode(', '),
            ]);

            [$state, $short, $detail] = match (true) {
                $names->isEmpty()       => ['miss', __('Skills'), __('Needs different skills: :skills', [
                                               'skills' => $event->skills->pluck('name')->take(3)->map(fn (string $name) => __($name))->implode(', '),
                                           ])],
                $parts['skills'] >= 0.5 => ['match', $names->first(), $uses],
                default                 => ['partial', $names->first(), $uses],
            };

            $add('skills', __('Skills'), $short, $detail, $state);
        }

        // 3. Cause
        if ($parts['category'] !== null) {
            $cause = __($event->category->name);

            $parts['category'] === 1.0
                ? $add('category', __('Cause'), $cause, __('In your chosen cause: :cause', ['cause' => $cause]), 'match')
                : $add('category', __('Cause'), $cause, __('A different cause (:cause), you chose :chosen', [
                      'cause'  => $cause,
                      'chosen' => __($category?->name ?? ''),
                  ]), 'miss');
        }

        // 4. Availability
        if ($parts['availability'] !== null) {
            $isWeekend = $dayWord === 'weekend';
            $short = $isWeekend ? __('Weekends') : __('Weekdays');

            $parts['availability'] === 1.0
                ? $add('availability', __('Availability'), $short, $isWeekend
                      ? __('Held on a weekend: fits when you are free')
                      : __('Held on a weekday: fits when you are free'), 'match')
                : $add('availability', __('Availability'), $short, $isWeekend
                      ? __('Held on a weekend, but you are free on weekdays')
                      : __('Held on a weekday, but you are free on weekends'), 'miss');
        }

        // 5. Location
        if ($parts['state'] !== null) {
            $parts['state'] === 1.0
                ? $add('state', __('Location'), $event->state, __('Located in :state', ['state' => $event->state]), 'match')
                : $add('state', __('Location'), $event->state, __('In :state, not :chosen', ['state' => $event->state, 'chosen' => $profile['state']]), 'miss');
        }

        return $factors;
    }

    /** @param MatchResult[] $results */
    private function log(array $profile, string $queryText, array $results, int $responseMs): void
    {
        rescue(fn () => MatchLog::create([
            'query_text'   => $queryText,
            'skill_ids'    => $profile['skill_ids'],
            'category_id'  => $profile['category_id'],
            'availability' => $profile['availability'],
            'state'        => $profile['state'],
            'results'      => array_map(fn (MatchResult $r) => [
                'event_id' => $r->event->event_id,
                'semantic' => $r->semantic === null ? null : round($r->semantic, 4),
                'final'    => round($r->score, 4),
            ], $results),
            'response_ms'  => $responseMs,
        ]));
    }
}