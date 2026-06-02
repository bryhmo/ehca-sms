<?php

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClassArmSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-subjects');
    }

    public function rules(): array
    {
        return [
            'class_arm_id'         => ['required', 'exists:class_arms,id'],
            'subject_id'           => [
                'required',
                Rule::exists('subjects', 'id')->where('is_active', true),
            ],
            'academic_session_id'  => ['required', 'exists:academic_sessions,id'],
            'term_id'              => ['required', 'exists:terms,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.exists' => 'The selected subject does not exist or is not active.',
        ];
    }
}
