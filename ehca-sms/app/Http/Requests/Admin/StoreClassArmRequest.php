<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClassArmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-classes');
    }

    public function rules(): array
    {
        return [
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'arm_id'          => [
                'required',
                'exists:arms,id',
                Rule::unique('class_arms', 'arm_id')->where('school_class_id', $this->input('school_class_id')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'arm_id.unique' => 'This class-arm combination already exists.',
        ];
    }
}
