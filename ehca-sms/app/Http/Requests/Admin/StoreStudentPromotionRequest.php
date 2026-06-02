<?php

namespace App\Http\Requests\Admin;

use App\Enums\PromotionStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentPromotionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('student.promote');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'to_class_arm_id' => [
                'required',
                Rule::exists('class_arms', 'id'),
            ],
            'academic_session_id' => [
                'required',
                Rule::exists('academic_sessions', 'id'),
            ],
            'promotion_status' => [
                'required',
                Rule::enum(PromotionStatus::class),
            ],
            'remarks' => 'nullable|string|max:1000',
            'promotion_date' => 'nullable|date|before_or_equal:today',
        ];
    }

    /**
     * Get custom attribute names for error messages
     */
    public function attributes(): array
    {
        return [
            'to_class_arm_id' => 'class',
            'academic_session_id' => 'academic session',
            'promotion_status' => 'promotion status',
            'promotion_date' => 'promotion date',
        ];
    }

    /**
     * Get custom messages for validation errors
     */
    public function messages(): array
    {
        return [
            'to_class_arm_id.required' => 'Please select a class.',
            'to_class_arm_id.exists' => 'The selected class does not exist.',
            'academic_session_id.required' => 'Please select an academic session.',
            'academic_session_id.exists' => 'The selected academic session does not exist.',
            'promotion_status.required' => 'Please select a promotion status.',
            'promotion_date.before_or_equal' => 'Promotion date cannot be in the future.',
        ];
    }
}
