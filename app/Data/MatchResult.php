<?php

namespace App\Data;

use App\Models\Event;

/**
 * One recommended initiative and why it was recommended.
 */
final readonly class MatchResult
{
    /**
     * @param  float       $score      Final hybrid score, 0–1
     * @param  float|null  $semantic   Cosine similarity from Gemini embeddings, 0–1 (null if AI unavailable)
     * @param  array       $breakdown  ['semantic' => .., 'skills' => .., 'category' => .., 'availability' => .., 'state' => ..]
     *                                 null = the volunteer did not answer that part
     * @param  string[]    $reasons    Short sentences for the parts that matched
     * @param  array       $factors    "Why this match?" rows, one per answered part:
     *                                 [key, label, short, detail, state (match|partial|miss), value 0–1, points, max]
     *                                 points = how many of the final % this part added; all points add up to percent()
     */
    public function __construct(
        public Event $event,
        public float $score,
        public ?float $semantic,
        public array $breakdown,
        public array $reasons,
        public array $factors = [],
    ) {
    }

    public function percent(): int
    {
        return (int) round($this->score * 100);
    }

    /** Short labels of the parts that matched, for the chips on the card (e.g. "Teaching", "Weekends"). */
    public function highlights(int $limit = 4): array
    {
        return collect($this->factors)
            ->whereIn('state', ['match', 'partial'])
            ->pluck('short')
            ->take($limit)
            ->all();
    }
}