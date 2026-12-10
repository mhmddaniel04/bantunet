<?php

namespace App\Http\Requests\Public;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/**
 * Checks the search/filter values in the browse page URL.
 * Invalid values (e.g. ?category=abc) simply reset the filters.
 */
class EventFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q'        => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'state'    => ['nullable', Rule::in(config('bantunet.states'))],
            'skill'    => ['nullable', 'string', 'exists:skills,slug'],
            'when'     => ['nullable', Rule::in(array_keys(config('bantunet.date_ranges')))],
            'sort'     => ['nullable', Rule::in(array_keys(config('bantunet.sort_options')))],
            'view'     => ['nullable', Rule::in(['list', 'map'])],
        ];
    }

    /** Only the filters that were actually filled in ("view" is a display choice, not a filter). */
    public function filters(): array
    {
        return array_filter(Arr::except($this->validated(), 'view'), fn ($value) => filled($value));
    }

    /** "list" (cards, default) or "map" (Leaflet pins). */
    public function viewMode(): string
    {
        return $this->validated('view') ?? 'list';
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(redirect()->route('events.index'));
    }
}