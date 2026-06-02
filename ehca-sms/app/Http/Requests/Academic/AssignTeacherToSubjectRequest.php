<?php

namespace App\Http\Requests\Academic;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignTeacherToSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-subjects');
    }

    public function rules(): array
    {
        return [
            'class_arm_subject_id' => ['required', 'exists:class_arm_subjects,id'],
            'teacher_user_id'      => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    $user = User::find($value);
                    if (! $user || ! $user->hasRole('teacher')) {
                        $fail('The selected user must have the teacher role.');
                    }
                },
            ],
        ];
    }
}
