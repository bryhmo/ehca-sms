<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentTransferRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('student.transfer');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'new_class_arm_id' => [
                'required',
                Rule::exists('class_arms', 'id'),
            ],
            'new_session_id' => [
                'required',
                Rule::exists('academic_sessions', 'id'),
            ],
            'transfer_reason' => 'nullable|string|max:1000',
            'transfer_date' => 'nullable|date|before_or_equal:today',
        ];
    }

    /**
     * Get custom attribute names for error messages
     */
    public function attributes(): array
    {
        return [
            'new_class_arm_id' => 'new class',
            'new_session_id' => 'new academic session',
            'transfer_reason' => 'transfer reason',
            'transfer_date' => 'transfer date',
        ];
    }

    /**
     * Get custom messages for validation errors
     */
    public function messages(): array
    {
        return [
            'new_class_arm_id.required' => 'Please select a class to transfer the student to.',
            'new_class_arm_id.exists' => 'The selected class does not exist.',
            'new_session_id.required' => 'Please select an academic session.',
            'new_session_id.exists' => 'The selected academic session does not exist.',
            'transfer_date.before_or_equal' => 'Transfer date cannot be in the future.',
        ];
    }
}
