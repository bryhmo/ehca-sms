@extends('layouts.app')

@section('title', 'Create Staff Profile')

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
</style>

<div class="page-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
    <x-breadcrumb :items="[
        ['label' => 'Admin', 'url' => route('admin.index')],
        ['label' => 'Staff', 'url' => route('admin.staff-profiles.index')],
        ['label' => $staffProfile->full_name, 'url' => route('admin.staff-profiles.show', $staffProfile)],
        ['label' => 'Edit'],
    ]" />
    <h1>✏️ Edit Staff Profile</h1>
    <p>Update {{ $staffProfile->full_name }}'s information</p>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.staff-profiles.update', $staffProfile) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h3 class="section-title">Personal Information</h3>
        <div class="form-grid">
            <div class="form-group">
                <label for="first_name" class="form-label">First Name<span class="required">*</span></label>
                <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $staffProfile->first_name) }}" 
                       class="form-input @error('first_name') error @enderror" autofocus>
                @error('first_name')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="middle_name" class="form-label">Middle Name</label>
                <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $staffProfile->middle_name) }}" 
                       class="form-input @error('middle_name') error @enderror">
                @error('middle_name')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="last_name" class="form-label">Last Name<span class="required">*</span></label>
                <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $staffProfile->last_name) }}" 
                       class="form-input @error('last_name') error @enderror">
                @error('last_name')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="gender" class="form-label">Gender<span class="required">*</span></label>
                <select id="gender" name="gender" class="form-select @error('gender') error @enderror">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender', $staffProfile->gender->value) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $staffProfile->gender->value) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $staffProfile->date_of_birth?->format('Y-m-d')) }}" 
                       class="form-input @error('date_of_birth') error @enderror">
                @error('date_of_birth')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="phone_number" class="form-label">Phone Number</label>
                <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number', $staffProfile->phone_number) }}" 
                       class="form-input @error('phone_number') error @enderror">
                @error('phone_number')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="address" class="form-label">Address</label>
                <textarea id="address" name="address" class="form-textarea @error('address') error @enderror">{{ old('address', $staffProfile->address) }}</textarea>
                @error('address')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="state_of_origin" class="form-label">State of Origin</label>
                <input type="text" id="state_of_origin" name="state_of_origin" value="{{ old('state_of_origin', $staffProfile->state_of_origin) }}" 
                       class="form-input @error('state_of_origin') error @enderror">
                @error('state_of_origin')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="nationality" class="form-label">Nationality</label>
                <input type="text" id="nationality" name="nationality" value="{{ old('nationality', $staffProfile->nationality) }}" 
                       class="form-input @error('nationality') error @enderror">
                @error('nationality')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="passport_photo" class="form-label">Passport Photo</label>
                <input type="file" id="passport_photo" name="passport_photo" accept="image/*" 
                       class="form-input @error('passport_photo') error @enderror">
                @error('passport_photo')<p class="error-message">{{ $message }}</p>@enderror
                <p class="help-text">Max size: 2MB (JPG, PNG, WEBP)</p>
            </div>
        </div>

        <h3 class="section-title">Employment Information</h3>
        <div class="form-grid">
            <div class="form-group">
                <label for="employment_date" class="form-label">Employment Date<span class="required">*</span></label>
                <input type="date" id="employment_date" name="employment_date" value="{{ old('employment_date', $staffProfile->employment_date->format('Y-m-d')) }}" 
                       class="form-input @error('employment_date') error @enderror">
                @error('employment_date')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="designation" class="form-label">Designation<span class="required">*</span></label>
                <input type="text" id="designation" name="designation" value="{{ old('designation', $staffProfile->designation) }}" 
                       class="form-input @error('designation') error @enderror" placeholder="e.g. Senior Teacher">
                @error('designation')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="department_id" class="form-label">Department</label>
                <select id="department_id" name="department_id" class="form-select @error('department_id') error @enderror">
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $staffProfile->department_id) == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
                @error('department_id')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="staff_type" class="form-label">Staff Type<span class="required">*</span></label>
                <select id="staff_type" name="staff_type" class="form-select @error('staff_type') error @enderror">
                    <option value="">Select Type</option>
                    <option value="Teaching" {{ old('staff_type', $staffProfile->staff_type) == 'Teaching' ? 'selected' : '' }}>Teaching</option>
                    <option value="Non-Teaching" {{ old('staff_type', $staffProfile->staff_type) == 'Non-Teaching' ? 'selected' : '' }}>Non-Teaching</option>
                    <option value="Administrative" {{ old('staff_type', $staffProfile->staff_type) == 'Administrative' ? 'selected' : '' }}>Administrative</option>
                </select>
                @error('staff_type')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="employment_status" class="form-label">Employment Status<span class="required">*</span></label>
                <select id="employment_status" name="employment_status" class="form-select @error('employment_status') error @enderror">
                    <option value="Active" {{ old('employment_status', $staffProfile->employment_status->value) == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="On Leave" {{ old('employment_status', $staffProfile->employment_status->value) == 'On Leave' ? 'selected' : '' }}>On Leave</option>
                    <option value="Suspended" {{ old('employment_status', $staffProfile->employment_status->value) == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="Retired" {{ old('employment_status', $staffProfile->employment_status->value) == 'Retired' ? 'selected' : '' }}>Retired</option>
                    <option value="Resigned" {{ old('employment_status', $staffProfile->employment_status->value) == 'Resigned' ? 'selected' : '' }}>Resigned</option>
                </select>
                @error('employment_status')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="highest_qualification" class="form-label">Highest Qualification</label>
                <input type="text" id="highest_qualification" name="highest_qualification" value="{{ old('highest_qualification', $staffProfile->highest_qualification) }}" 
                       class="form-input @error('highest_qualification') error @enderror" placeholder="e.g. B.Ed, M.Sc">
                @error('highest_qualification')<p class="error-message">{{ $message }}</p>@enderror
            </div>
        </div>

        <h3 class="section-title">User Account</h3>
        <div class="form-grid">
            <div class="form-group">
                <label for="email" class="form-label">Email<span class="required">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $staffProfile->user->email) }}" 
                       class="form-input @error('email') error @enderror">
                @error('email')<p class="error-message">{{ $message }}</p>@enderror
                <p class="help-text">Staff ID: {{ $staffProfile->staff_id_number }}</p>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-primary">✓ Update Staff</button>
            <a href="{{ route('admin.staff-profiles.show', $staffProfile) }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
