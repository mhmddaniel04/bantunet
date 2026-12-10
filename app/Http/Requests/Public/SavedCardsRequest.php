<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Saved page: the browser sends the ids it keeps in localStorage, e.g. ?ids=12,7,31
 */
class SavedCardsRequest extends FormRequest
{
    /** Same limit as MAX_SAVED in app.js. */
    public const MAX_IDS = 50;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['nullable', 'string', 'max:600', 'regex:/^\d+(,\d+)*$/'],
        ];
    }

    /** @return int[] unique, positive, at most MAX_IDS */
    public function ids(): array
    {
        return collect(explode(',', (string) $this->validated('ids')))
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->take(self::MAX_IDS)
            ->values()
            ->all();
    }
}