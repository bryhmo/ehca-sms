<?php

namespace App\Http\Requests\Admin;

use App\Enums\QualificationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStaffQualificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('qualification.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'qualification_type' => ['required', 'string', Rule::in(QualificationType::values())],
            'qualification_name' => ['required', 'string', 'max:200'],
            'institution' => ['required', 'string', 'max:200'],
            'course_of_study' => ['nullable', 'string', 'max:200'],
            'year_obtained' => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'grade' => ['nullable', 'string', 'max:50'],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'certificate_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // 5MB max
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
            'qualification_type' => 'qualification type',
            'qualification_name' => 'qualification name',
            'institution' => 'institution name',
            'course_of_study' => 'course of study',
            'year_obtained' => 'year obtained',
            'grade' => 'grade/class obtained',
            'certificate_number' => 'certificate number',
            'certificate_file' => 'certificate file',
            'remarks' => 'remarks',
        ];
    }
}
