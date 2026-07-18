<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreExaminationScoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // For create requests, check general create permission
        // For update, the controller will handle authorization
        if (!$this->route('score')) {
            return \Gate::allows('create', \App\Models\ExaminationScore::class);
        }
        
        return true; // Let controller handle update authorization
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'examination_id' => 'required|exists:examinations,id',
            'class_arm_id' => 'required|exists:class_arms,id',
            'assignment_score' => 'required|numeric|min:0|max:10',
            'class_test_score' => 'required|numeric|min:0|max:10',
            'project_score' => 'required|numeric|min:0|max:10',
            'midterm_score' => 'required|numeric|min:0|max:10',
            'examination_score' => 'required|numeric|min:0|max:60',
            'teacher_comment' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'assignment_score.max' => 'Assignment score cannot exceed 10 marks.',
            'class_test_score.max' => 'Class test score cannot exceed 10 marks.',
            'project_score.max' => 'Project score cannot exceed 10 marks.',
            'midterm_score.max' => 'Midterm score cannot exceed 10 marks.',
            'examination_score.max' => 'Examination score cannot exceed 60 marks.',
        ];
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Only prepare data for create requests (no route score parameter)
        if (!$this->route('score')) {
            $this->merge([
                'entered_by' => auth()->id(),
                'status' => 'draft',
            ]);
        }
    }

    /**
     * Validate that total score doesn't exceed 100.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $total = ($this->assignment_score ?? 0)
                + ($this->class_test_score ?? 0)
                + ($this->project_score ?? 0)
                + ($this->midterm_score ?? 0)
                + ($this->examination_score ?? 0);

            if ($total > 100) {
                $validator->errors()->add('total_score', 'Total score cannot exceed 100 marks.');
            }
        });
    }
}
