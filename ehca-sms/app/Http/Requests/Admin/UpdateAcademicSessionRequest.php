<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAcademicSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-sessions');
    }

    public function rules(): array
    {
        $sessionId = $this->route('session')?->id ?? $this->route('session');

        return [
            'label' => [
                'required',
                'string',
                'max:20',
                Rule::unique('academic_sessions', 'label')->ignore($sessionId),
                'regex:/^\d{4}\/\d{4}$/',
                function ($attribute, $value, $fail) {
                    if (preg_match('/^(\d{4})\/(\d{4})$/', $value, $m)) {
                        if ((int) $m[2] !== (int) $m[1] + 1) {
                            $fail('The session years must be consecutive (e.g. 2025/2026).');
                        }
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'label.regex' => 'The session label must be in the format YYYY/YYYY (e.g. 2025/2026).',
        ];
    }
}
