<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('departments', 'name')->ignore($this->route('department'))],
            'code' => ['required', 'string', 'max:20', Rule::unique('departments', 'code')->ignore($this->route('department'))],
            'description' => ['nullable', 'string', 'max:1000'],
            'head_of_department_id' => ['nullable', 'exists:users,id'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Department name is required',
            'name.unique' => 'A department with this name already exists',
            'code.required' => 'Department code is required',
            'code.unique' => 'A department with this code already exists',
            'code.max' => 'Department code must not exceed 20 characters',
            'head_of_department_id.exists' => 'Selected head of department does not exist',
        ];
    }
}
