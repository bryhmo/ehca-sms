@extends('layouts.app')

@section('title', 'Add Staff Qualification')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(16,185,129,0.2);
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
        color: #10b981;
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
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16,185,129,0.1);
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
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        font-weight: 800;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(16,185,129,0.3);
        font-size: 0.9375rem;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16,185,129,0.4);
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
    
    .file-input-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    
    .file-input {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px dashed #e5e7eb;
        border-radius: 12px;
        background: #f9fafb;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .file-input:hover {
        border-color: #10b981;
        background: #f0fdf4;
    }
</style>

<div class="page-header">
    <x-breadcrumb :items="[
        ['label' => 'Admin', 'url' => route('admin.index')],
        ['label' => 'Qualifications', 'url' => route('admin.qualifications.index')],
        ['label' => 'Add Qualification'],
    ]" />
    <h1>🎓 Add Staff Qualification</h1>
    <p>Record a new academic qualification for a staff member</p>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.qualifications.store') }}" enctype="multipart/form-data">
        @csrf

        <h3 class="section-title">Staff Member</h3>
        <div class="form-group">
            <label for="staff_profile_id" class="form-label">
                Staff Member<span class="required">*</span>
            </label>
            <select name="staff_profile_id" id="staff_profile_id" class="form-select @error('staff_profile_id') error @enderror" required>
                <option value="">Select Staff Member</option>
                @foreach($staffProfiles as $staff)
                    <option value="{{ $staff->id }}" {{ old('staff_profile_id', $selectedStaffId) == $staff->id ? 'selected' : '' }}>
                        {{ $staff->full_name }} ({{ $staff->staff_id_number }})
                    </option>
                @endforeach
            </select>
            @error('staff_profile_id')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <h3 class="section-title">Qualification Details</h3>
        <div class="form-grid">
            <div class="form-group">
                <label for="qualification_type" class="form-label">
                    Qualification Type<span class="required">*</span>
                </label>
                <select name="qualification_type" id="qualification_type" class="form-select @error('qualification_type') error @enderror" required>
                    <option value="">Select Type</option>
                    @foreach($qualificationTypes as $value => $label)
                        <option value="{{ $value }}" {{ old('qualification_type') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('qualification_type')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="qualification_name" class="form-label">
                    Qualification Name<span class="required">*</span>
                </label>
                <input type="text" 
                       name="qualification_name" 
                       id="qualification_name"
                       value="{{ old('qualification_name') }}"
                       placeholder="e.g., Bachelor of Science in Computer Science"
                       class="form-input @error('qualification_name') error @enderror"
                       required>
                @error('qualification_name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="institution" class="form-label">
                    Institution Name<span class="required">*</span>
                </label>
                <input type="text" 
                       name="institution" 
                       id="institution"
                       value="{{ old('institution') }}"
                       placeholder="e.g., University of Lagos"
                       class="form-input @error('institution') error @enderror"
                       required>
                @error('institution')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="course_of_study" class="form-label">
                    Course of Study
                </label>
                <input type="text" 
                       name="course_of_study" 
                       id="course_of_study"
                       value="{{ old('course_of_study') }}"
                       placeholder="e.g., Computer Science"
                       class="form-input @error('course_of_study') error @enderror">
                @error('course_of_study')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="year_obtained" class="form-label">
                    Year Obtained<span class="required">*</span>
                </label>
                <input type="number" 
                       name="year_obtained" 
                       id="year_obtained"
                       value="{{ old('year_obtained') }}"
                       min="1950"
                       max="{{ date('Y') + 1 }}"
                       placeholder="{{ date('Y') }}"
                       class="form-input @error('year_obtained') error @enderror"
                       required>
                @error('year_obtained')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="grade" class="form-label">
                    Grade/Class Obtained
                </label>
                <input type="text" 
                       name="grade" 
                       id="grade"
                       value="{{ old('grade') }}"
                       placeholder="e.g., First Class, Distinction"
                       class="form-input @error('grade') error @enderror">
                @error('grade')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="certificate_number" class="form-label">
                Certificate Number
            </label>
            <input type="text" 
                   name="certificate_number" 
                   id="certificate_number"
                   value="{{ old('certificate_number') }}"
                   placeholder="e.g., UNILAG/2020/CS/001"
                   class="form-input @error('certificate_number') error @enderror">
            @error('certificate_number')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <h3 class="section-title">Certificate Upload</h3>
        <div class="form-group">
            <label for="certificate_file" class="form-label">
                Certificate File
            </label>
            <input type="file" 
                   name="certificate_file" 
                   id="certificate_file"
                   accept=".pdf,.jpg,.jpeg,.png"
                   class="file-input @error('certificate_file') error @enderror">
            <p class="help-text">Supported formats: PDF, JPG, PNG (Max: 5MB)</p>
            @error('certificate_file')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="remarks" class="form-label">
                Remarks
            </label>
            <textarea name="remarks" 
                      id="remarks" 
                      class="form-textarea @error('remarks') error @enderror"
                      placeholder="Additional notes or comments...">{{ old('remarks') }}</textarea>
            @error('remarks')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="button-group">
            <button type="submit" class="btn-primary">
                💾 Save Qualification
            </button>
            <a href="{{ route('admin.qualifications.index') }}" class="btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
