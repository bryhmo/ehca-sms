<?php

namespace App\Http\Requests\Admin;

use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Enums\StaffType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStaffProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Personal Information
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['required', Rule::enum(Gender::class)],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'state_of_origin' => ['nullable', 'string', 'max:100'],
            'nationality' => ['nullable', 'string', 'max:100'],
            
            // Passport Photo
            'passport_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            
            // Employment Information
            'employment_date' => ['required', 'date', 'before_or_equal:today'],
            'designation' => ['required', 'string', 'max:150'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'employment_status' => ['required', Rule::enum(EmploymentStatus::class)],
            'staff_type' => ['required', Rule::enum(StaffType::class)],
            'highest_qualification' => ['nullable', 'string', 'max:255'],
            
            // User Account
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required',
            'last_name.required' => 'Last name is required',
            'gender.required' => 'Gender is required',
            'date_of_birth.before' => 'Date of birth must be in the past',
            'email.required' => 'Email address is required',
            'email.email' => 'Email address must be valid',
            'email.unique' => 'This email address is already registered',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Password confirmation does not match',
            'employment_date.required' => 'Employment date is required',
            'employment_date.before_or_equal' => 'Employment date cannot be in the future',
            'designation.required' => 'Designation is required',
            'employment_status.required' => 'Employment status is required',
            'staff_type.required' => 'Staff type is required',
            'department_id.exists' => 'Selected department does not exist',
            'passport_photo.image' => 'Passport photo must be an image file',
            'passport_photo.max' => 'Passport photo must not exceed 2MB',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Set default values if not provided
        if (!$this->has('employment_status')) {
            $this->merge(['employment_status' => EmploymentStatus::Active->value]);
        }
        
        if (!$this->has('nationality')) {
            $this->merge(['nationality' => 'Nigerian']);
        }
    }
}
