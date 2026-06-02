<?php

namespace App\Http\Requests\Admin;

use App\Enums\TermName;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTermRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-terms');
    }

    public function rules(): array
    {
        $term      = $this->route('term');
        $termId    = $term?->id ?? $term;
        $sessionId = $this->input('academic_session_id', $term?->academic_session_id);

        return [
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'name' => [
                'required',
                Rule::in(array_column(TermName::cases(), 'value')),
                Rule::unique('terms', 'name')
                    ->where('academic_session_id', $sessionId)
                    ->ignore($termId),
            ],
            'opening_date' => ['required', 'date'],
            'closing_date' => ['required', 'date', 'after_or_equal:opening_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.in'                    => 'The term name must be one of: First Term, Second Term, Third Term.',
            'name.unique'                => 'This term already exists for the selected session.',
            'closing_date.after_or_equal' => 'The closing date must be on or after the opening date.',
        ];
    }
}
