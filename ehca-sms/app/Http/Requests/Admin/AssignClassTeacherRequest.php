<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AssignClassTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-classes');
    }

    public function rules(): array
    {
        return [
            'teacher_user_id'      => ['required', 'exists:users,id'],
            'academic_session_id'  => ['required', 'exists:academic_sessions,id'],
            'term_id'              => ['required', 'exists:terms,id'],
        ];
    }
}
