@extends('layouts.app')

@section('title', 'Edit Student')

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
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .form-section {
        margin-bottom: 2rem;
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
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    
    .form-label.required::after {
        content: ' *';
        color: #ef4444;
    }
    
    .form-input, .form-select, .form-textarea {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
    }
    
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.1);
    }
    
    .form-error {
        color: #ef4444;
        font-size: 0.8125rem;
        margin-top: 0.5rem;
    }
    
    .current-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #f59e0b;
        margin-bottom: 1rem;
    }
    
    .btn-submit {
        padding: 1rem 2rem;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        font-weight: 700;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(245,158,11,0.3);
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245,158,11,0.4);
    }
    
    .btn-cancel {
        padding: 1rem 2rem;
        background: #f3f4f6;
        color: #4b5563;
        font-weight: 700;
        border-radius: 12px;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }
    
    .btn-cancel:hover {
        background: #e5e7eb;
    }
    
    .readonly-field {
        background: #f9fafb;
        color: #6b7280;
        cursor: not-allowed;
    }
    
    .info-note {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
        padding: 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        color: #92400e;
        margin-bottom: 1.5rem;
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <x-breadcrumb :items="[
        ['label' => 'Admin', 'url' => route('admin.index')],
        ['label' => 'Students', 'url' => route('admin.admissions.index')],
        ['label' => $student->full_name, 'url' => route('admin.admissions.show', $student)],
        ['label' => 'Edit']
    ]" />
    <h1 style="font-size: 2rem; font-weight: 900; margin-top: 0.5rem;">✏️ Edit Student Profile</h1>
    <p style="opacity: 0.9;">Update {{ $student->full_name }}'s information</p>
</div>

<form method="POST" action="{{ route('admin.admissions.update', $student) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <!-- Personal Information -->
    <div class="form-card">
        <div class="form-section">
            <h2 class="section-title">👤 Personal Information</h2>
            
            <div class="info-note">
                <strong>ℹ️ Note:</strong> Admission number cannot be changed after admission.
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Admission Number</label>
                    <input type="text" value="{{ $student->admission_number }}" class="form-input readonly-field" readonly>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Student ID Number</label>
                    <input type="text" name="student_id_number" value="{{ old('student_id_number', $student->student_id_number) }}" class="form-input" placeholder="Optional">
                    @error('student_id_number')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}" class="form-input" required>
                    @error('full_name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        @foreach(\App\Enums\Gender::cases() as $gender)
                            <option value="{{ $gender->value }}" {{ old('gender', $student->gender->value) === $gender->value ? 'selected' : '' }}>
                                {{ $gender->value }}
                            </option>
                        @endforeach
                    </select>
                    @error('gender')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth->format('Y-m-d')) }}" class="form-input" required>
                    @error('date_of_birth')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Nationality</label>
                    <input type="text" name="nationality" value="{{ old('nationality', $student->nationality) }}" class="form-input">
                    @error('nationality')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">State of Origin</label>
                    <input type="text" name="state_of_origin" value="{{ old('state_of_origin', $student->state_of_origin) }}" class="form-input">
                    @error('state_of_origin')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">LGA</label>
                    <input type="text" name="lga" value="{{ old('lga', $student->lga) }}" class="form-input">
                    @error('lga')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Religion</label>
                    <input type="text" name="religion" value="{{ old('religion', $student->religion) }}" class="form-input">
                    @error('religion')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(\App\Enums\StudentStatus::cases() as $status)
                            <option value="{{ $status->value }}" {{ old('status', $student->status->value) === $status->value ? 'selected' : '' }}>
                                {{ $status->value }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Home Address</label>
                <textarea name="home_address" rows="3" class="form-textarea">{{ old('home_address', $student->home_address) }}</textarea>
                @error('home_address')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    
    <!-- Medical Information -->
    <div class="form-card">
        <div class="form-section">
            <h2 class="section-title">🏥 Medical Information</h2>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Blood Group</label>
                    <select name="blood_group" class="form-select">
                        <option value="">Select Blood Group</option>
                        @foreach(\App\Enums\BloodGroup::cases() as $bloodGroup)
                            <option value="{{ $bloodGroup->value }}" {{ old('blood_group', $student->blood_group?->value) === $bloodGroup->value ? 'selected' : '' }}>
                                {{ $bloodGroup->value }}
                            </option>
                        @endforeach
                    </select>
                    @error('blood_group')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Genotype</label>
                    <select name="genotype" class="form-select">
                        <option value="">Select Genotype</option>
                        @foreach(\App\Enums\Genotype::cases() as $genotype)
                            <option value="{{ $genotype->value }}" {{ old('genotype', $student->genotype?->value) === $genotype->value ? 'selected' : '' }}>
                                {{ $genotype->value }}
                            </option>
                        @endforeach
                    </select>
                    @error('genotype')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Allergies</label>
                <textarea name="allergies" rows="2" class="form-textarea" placeholder="List any known allergies">{{ old('allergies', $student->allergies) }}</textarea>
                @error('allergies')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Medical Conditions</label>
                <textarea name="medical_conditions" rows="2" class="form-textarea" placeholder="List any medical conditions">{{ old('medical_conditions', $student->medical_conditions) }}</textarea>
                @error('medical_conditions')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    
    <!-- Academic Information -->
    <div class="form-card">
        <div class="form-section">
            <h2 class="section-title">🎓 Academic Information</h2>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Previous School</label>
                    <input type="text" name="previous_school" value="{{ old('previous_school', $student->previous_school) }}" class="form-input">
                    @error('previous_school')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Last Class Completed</label>
                    <input type="text" name="last_class_completed" value="{{ old('last_class_completed', $student->last_class_completed) }}" class="form-input">
                    @error('last_class_completed')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    
    <!-- Passport Photo -->
    <div class="form-card">
        <div class="form-section">
            <h2 class="section-title">📸 Passport Photograph</h2>
            
            @if($student->passport_photo)
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label">Current Photo</label>
                    <div>
                        <img src="{{ Storage::url($student->passport_photo) }}" alt="{{ $student->full_name }}" class="current-photo">
                    </div>
                </div>
            @endif
            
            <div class="form-group">
                <label class="form-label">{{ $student->passport_photo ? 'Update Photo' : 'Upload Photo' }} (JPG, PNG, WEBP - Max 2MB)</label>
                <input type="file" name="passport_photo" accept="image/jpeg,image/png,image/webp" class="form-input" 
                       onchange="previewPhoto(event)">
                @error('passport_photo')
                    <div class="form-error">{{ $message }}</div>
                @enderror
                
                @if($student->passport_photo)
                    <p style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">
                        Leave empty to keep current photo
                    </p>
                @endif
            </div>
            
            <!-- Photo Preview -->
            <div id="photoPreview" style="display: none; margin-top: 1rem;">
                <label class="form-label">New Photo Preview</label>
                <img id="previewImage" src="" alt="Preview" class="current-photo">
            </div>
        </div>
    </div>
    
    <!-- Guardian Information -->
    <div class="form-card">
        <div class="form-section">
            <h2 class="section-title">👨‍👩‍👧 Guardian Information</h2>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Father's Name</label>
                    <input type="text" name="father_name" value="{{ old('father_name', $student->guardian?->father_name) }}" class="form-input">
                    @error('father_name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Father's Occupation</label>
                    <input type="text" name="father_occupation" value="{{ old('father_occupation', $student->guardian?->father_occupation) }}" class="form-input">
                    @error('father_occupation')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Mother's Name</label>
                    <input type="text" name="mother_name" value="{{ old('mother_name', $student->guardian?->mother_name) }}" class="form-input">
                    @error('mother_name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Mother's Occupation</label>
                    <input type="text" name="mother_occupation" value="{{ old('mother_occupation', $student->guardian?->mother_occupation) }}" class="form-input">
                    @error('mother_occupation')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Guardian Name</label>
                    <input type="text" name="guardian_name" value="{{ old('guardian_name', $student->guardian?->guardian_name) }}" class="form-input" required>
                    @error('guardian_name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Guardian Phone</label>
                    <input type="tel" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian?->guardian_phone) }}" class="form-input" required>
                    @error('guardian_phone')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Parent Phone</label>
                    <input type="tel" name="parent_phone" value="{{ old('parent_phone', $student->guardian?->parent_phone) }}" class="form-input">
                    @error('parent_phone')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Parent Email</label>
                    <input type="email" name="parent_email" value="{{ old('parent_email', $student->guardian?->parent_email) }}" class="form-input">
                    @error('parent_email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    
    <!-- Passport Photo -->
    <div class="form-card">
        <div class="form-section">
            <h2 class="section-title">📸 Passport Photograph</h2>
            
            @if($student->passport_photo)
                <div style="margin-bottom: 1rem;">
                    <label class="form-label">Current Photo</label>
                    <div>
                        <img src="{{ Storage::url($student->passport_photo) }}" alt="{{ $student->full_name }}" class="current-photo">
                    </div>
                </div>
            @endif
            
            <div class="form-group">
                <label class="form-label">Upload New Photo (JPG, PNG, WEBP - Max 2MB)</label>
                <input type="file" name="passport_photo" accept="image/jpeg,image/png,image/webp" class="form-input">
                <div style="font-size: 0.8125rem; color: #6b7280; margin-top: 0.5rem;">
                    Leave empty to keep current photo
                </div>
                @error('passport_photo')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    
    <!-- Submit Buttons -->
    <div style="display: flex; gap: 1rem; justify-content: flex-end;">
        <a href="{{ route('admin.admissions.show', $student) }}" class="btn-cancel">
            Cancel
        </a>
        <button type="submit" class="btn-submit">
            ✓ Update Student
        </button>
    </div>
</form>

<script>
function previewPhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('photoPreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('photoPreview').style.display = 'none';
    }
}
</script>
@endsection
