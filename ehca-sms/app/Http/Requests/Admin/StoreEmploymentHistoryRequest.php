<?php

namespace App\Http\Requests\Admin;

use App\Enums\EmploymentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmploymentHistoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('employment.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'staff_profile_id' => ['required', 'uuid', 'exists:staff_profiles,id'],
            'position' => ['required', 'string', 'max:150'],
            'employment_type' => ['required', 'string', Rule::in(EmploymentType::values())],
            'employment_grade' => ['nullable', 'string', 'max:50'],
            'salary_grade' => ['nullable', 'string', 'max:50'],
            'department_id' => ['required', 'uuid', 'exists:departments,id'],
            'start_date' => ['required', 'date', 'before_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'staff_profile_id' => 'staff member',
            'position' => 'position',
            'employment_type' => 'employment type',
            'employment_grade' => 'employment grade',
            'salary_grade' => 'salary grade',
            'department_id' => 'department',
            'start_date' => 'start date',
            'end_date' => 'end date',
            'remarks' => 'remarks',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'end_date.after' => 'The end date must be after the start date.',
            'start_date.before_or_equal' => 'The start date cannot be in the future.',
        ];
    }
}
