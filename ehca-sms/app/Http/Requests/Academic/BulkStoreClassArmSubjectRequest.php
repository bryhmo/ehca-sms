<?php

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreClassArmSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-subjects');
    }

    public function rules(): array
    {
        return [
            'assignments'                          => ['required', 'array', 'min:1'],
            'assignments.*.class_arm_id'           => ['required', 'exists:class_arms,id'],
            'assignments.*.subject_id'             => [
                'required',
                Rule::exists('subjects', 'id')->where('is_active', true),
            ],
            'assignments.*.academic_session_id'    => ['required', 'exists:academic_sessions,id'],
            'assignments.*.term_id'                => ['required', 'exists:terms,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'assignments.*.subject_id.exists' => 'One or more selected subjects do not exist or are not active.',
        ];
    }
}
