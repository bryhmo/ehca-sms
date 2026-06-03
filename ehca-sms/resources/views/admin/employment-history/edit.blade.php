@extends('layouts.app')

@section('title', 'Edit Employment Record')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(245,158,11,0.2);
    }
    
    .form-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        max-width: 800px;
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #f59e0b;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.75rem;
        font-size: 0.9375rem;
    }
    
    .required {
        color: #ef4444;
        margin-left: 0.25rem;
    }
    
    .form-input, .form-select, .form-textarea {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 1rem;
        color: #1f2937;
        transition: all 0.3s;
        font-weight: 500;
    }
    
    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.1);
    }
    
    .form-input.error, .form-select.error {
        border-color: #ef4444;
        background: #fef2f2;
    }
    
    .error-message {
        margin-top: 0.5rem;
        font-size: 0.8125rem;
        color: #ef4444;
        font-weight: 600;
    }
    
    .help-text {
        margin-top: 0.5rem;
        font-size: 0.8125rem;
        color: #6b7280;
    }
    
    .button-group {
        display: flex;
        gap: 1rem;
        padding-top: 1rem;
    }
    
    .btn-primary {
        padding: 1rem 2rem;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        font-weight: 800;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(245,158,11,0.3);
        font-size: 0.9375rem;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245,158,11,0.4);
    }
    
    .btn-secondary {
        padding: 1rem 2rem;
        color: #6b7280;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.3s;
        font-size: 0.9375rem;
    }
    
    .btn-secondary:hover {
        color: #1f2937;
    }
    
    .info-box {
        background: #f9fafb;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-bottom: 2rem;
    }
    
    .info-label {
        font-size: 0.8125rem;
        color: #6b7280;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .info-value {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
        margin-top: 0.25rem;
    }
</style>

<div class="page-header">
    <x-breadcrumb :items="[
        ['label' => 'Admin', 'url' => route('admin.index')],
        ['label' => 'Employment History', 'url' => route('admin.employment-history.index')],
        ['label' => 'Edit Record'],
    ]" />
    <h1>✏️ Edit Employment Record</h1>
    <p>Update employment history record for {{ $employmentHistory->staffProfile->full_name }}</p>
</div>

<div class="form-card">
    <!-- Staff Information -->
    <div class="info-box">
        <div class="info-label">Staff Member</div>
        <div class="info-value">
            {{ $employmentHistory->staffProfile->full_name }} ({{ $employmentHistory->staffProfile->staff_id_number }})
        </div>
    </div>

    <form method="POST" action="{{ route('admin.employment-history.update', $employmentHistory) }}">
        @csrf
        @method('PUT')

        <h3 class="section-title">Employment Details</h3>
        <div class="form-grid">
            <div class="form-group">
                <label for="position" class="form-label">
                    Position/Designation<span class="required">*</span>
                </label>
                <input type="text" 
                       name="position" 
                       id="position"
                       value="{{ old('position', $employmentHistory->position) }}"
                       placeholder="e.g., Senior Teacher, Principal"
                       class="form-input @error('position') error @enderror"
                       required>
                @error('position')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="employment_type" class="form-label">
                    Employment Type<span class="required">*</span>
                </label>
                <select name="employment_type" id="employment_type" class="form-select @error('employment_type') error @enderror" required>
                    <option value="">Select Type</option>
                    @foreach($employmentTypes as $value => $label)
                        <option value="{{ $value }}" {{ old('employment_type', $employmentHistory->employment_type->value) === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('employment_type')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="department_id" class="form-label">
                Department<span class="required">*</span>
            </label>
            <select name="department_id" id="department_id" class="form-select @error('department_id') error @enderror" required>
                <option value="">Select Department</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ old('department_id', $employmentHistory->department_id) == $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
            @error('department_id')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <h3 class="section-title">Grade & Salary Information</h3>
        <div class="form-grid">
            <div class="form-group">
                <label for="employment_grade" class="form-label">
                    Employment Grade
                </label>
                <input type="text" 
                       name="employment_grade" 
                       id="employment_grade"
                       value="{{ old('employment_grade', $employmentHistory->employment_grade) }}"
                       placeholder="e.g., Grade 3, Senior Staff"
                       class="form-input @error('employment_grade') error @enderror">
                <p class="help-text">Staff grade level or classification</p>
                @error('employment_grade')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="salary_grade" class="form-label">
                    Salary Grade
                </label>
                <input type="text" 
                       name="salary_grade" 
                       id="salary_grade"
                       value="{{ old('salary_grade', $employmentHistory->salary_grade) }}"
                       placeholder="e.g., Level 12, Level 14"
                       class="form-input @error('salary_grade') error @enderror">
                <p class="help-text">Salary scale or level</p>
                @error('salary_grade')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <h3 class="section-title">Employment Period</h3>
        <div class="form-grid">
            <div class="form-group">
                <label for="start_date" class="form-label">
                    Start Date<span class="required">*</span>
                </label>
                <input type="date" 
                       name="start_date" 
                       id="start_date"
                       value="{{ old('start_date', $employmentHistory->start_date->format('Y-m-d')) }}"
                       max="{{ date('Y-m-d') }}"
                       class="form-input @error('start_date') error @enderror"
                       required>
                @error('start_date')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="end_date" class="form-label">
                    End Date
                </label>
                <input type="date" 
                       name="end_date" 
                       id="end_date"
                       value="{{ old('end_date', $employmentHistory->end_date?->format('Y-m-d')) }}"
                       class="form-input @error('end_date') error @enderror">
                <p class="help-text">Leave blank if currently active</p>
                @error('end_date')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="remarks" class="form-label">
                Remarks
            </label>
            <textarea name="remarks" 
                      id="remarks" 
                      class="form-textarea @error('remarks') error @enderror"
                      placeholder="Additional notes (e.g., promotion, transfer, updates)...">{{ old('remarks', $employmentHistory->remarks) }}</textarea>
            @error('remarks')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="button-group">
            <button type="submit" class="btn-primary">
                💾 Update Employment Record
            </button>
            <a href="{{ route('admin.employment-history.show', $employmentHistory) }}" class="btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
