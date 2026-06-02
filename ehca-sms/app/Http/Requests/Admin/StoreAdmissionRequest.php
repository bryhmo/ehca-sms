<?php

namespace App\Http\Requests\Admin;

use App\Enums\BloodGroup;
use App\Enums\Gender;
use App\Enums\Genotype;
use App\Enums\StudentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Student Information
            'admission_number' => ['nullable', 'string', 'max:50', 'unique:students,admission_number', 'regex:/^EHCA-\d{4}-\d{4}$/'],
            'student_id_number' => ['nullable', 'string', 'max:50', 'unique:students,student_id_number'],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::enum(Gender::class)],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'state_of_origin' => ['nullable', 'string', 'max:100'],
            'lga' => ['nullable', 'string', 'max:100'],
            'religion' => ['nullable', 'string', 'max:100'],
            'home_address' => ['nullable', 'string', 'max:500'],
            'blood_group' => ['nullable', Rule::enum(BloodGroup::class)],
            'genotype' => ['nullable', Rule::enum(Genotype::class)],
            'allergies' => ['nullable', 'string', 'max:500'],
            'medical_conditions' => ['nullable', 'string', 'max:500'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'last_class_completed' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(StudentStatus::class)],
            
            // Passport Photo
            'passport_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            
            // Academic Assignment
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'term_id' => ['required', 'exists:terms,id'],
            'class_arm_id' => ['required', 'exists:class_arms,id'],
            
            // Guardian Information
            'father_name' => ['nullable', 'string', 'max:255'],
            'father_occupation' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_occupation' => ['nullable', 'string', 'max:255'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_phone' => ['required', 'string', 'max:20'],
            'parent_phone' => ['nullable', 'string', 'max:20'],
            'parent_email' => ['nullable', 'email', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'admission_number.regex' => 'Admission number must be in format: EHCA-YYYY-0001',
            'date_of_birth.before' => 'Date of birth must be in the past',
            'passport_photo.max' => 'Passport photo must not exceed 2MB',
            'guardian_name.required' => 'At least one guardian name is required',
            'guardian_phone.required' => 'Guardian phone number is required',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Set default status if not provided
        if (!$this->has('status')) {
            $this->merge(['status' => StudentStatus::Active->value]);
        }
    }
}
