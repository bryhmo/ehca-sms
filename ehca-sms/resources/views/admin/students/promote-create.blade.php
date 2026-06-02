@extends('layouts.app')

@section('title', 'Promote Student')

@section('content')
<style>
    .wizard-container {
        max-width: 900px;
        margin: 0 auto;
    }
    
    .wizard-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(16,185,129,0.2);
    }
    
    .wizard-header h1 {
        font-size: 1.875rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .wizard-header p {
        opacity: 0.95;
        font-size: 1rem;
    }
    
    .wizard-card {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .current-assignment {
        background: #d1fae5;
        border: 2px solid #10b981;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .assignment-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .assignment-item {
        display: flex;
        flex-direction: column;
    }
    
    .assignment-label {
        font-size: 0.75rem;
        color: #065f46;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.25rem;
        font-weight: 700;
    }
    
    .assignment-value {
        font-size: 1.125rem;
        font-weight: 800;
        color: #047857;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.9375rem;
    }
    
    .required-mark {
        color: #ef4444;
    }
    
    .form-select, .form-input, .form-textarea {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 0.9375rem;
        transition: all 0.3s;
        color: #1f2937;
        background: white;
    }
    
    .form-select:focus, .form-input:focus, .form-textarea:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.1);
    }
    
    .form-textarea {
        resize: vertical;
        min-height: 120px;
        font-family: inherit;
    }
    
    .form-hint {
        font-size: 0.8125rem;
        color: #6b7280;
        margin-top: 0.5rem;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 0.8125rem;
        margin-top: 0.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }
    
    .promotion-options {
        display: grid;
        gap: 1rem;
        margin-top: 0.75rem;
    }
    
    .promotion-option {
        position: relative;
    }
    
    .promotion-option input[type="radio"] {
        position: absolute;
        opacity: 0;
    }
    
    .promotion-option label {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .promotion-option input[type="radio"]:checked + label {
        border-color: #10b981;
        background: #d1fae5;
    }
    
    .option-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .option-content h4 {
        font-size: 1rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .option-content p {
        font-size: 0.8125rem;
        color: #6b7280;
        line-height: 1.4;
    }
    
    .button-group {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid #f3f4f6;
    }
    
    .btn {
        padding: 0.875rem 1.75rem;
        font-size: 0.9375rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-cancel {
        background: #f3f4f6;
        color: #1f2937;
        border-color: #e5e7eb;
    }
    
    .btn-cancel:hover {
        background: #e5e7eb;
    }
    
    .btn-submit {
        background: #10b981;
        color: white;
        border-color: #10b981;
    }
    
    .btn-submit:hover {
        background: #059669;
        border-color: #059669;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(16,185,129,0.3);
    }
    
    .alert-danger {
        background: #fee2e2;
        border: 2px solid #ef4444;
        color: #991b1b;
        padding: 1rem 1.25rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
</style>

<div class="wizard-container">
    <!-- Header -->
    <div class="wizard-header">
        <x-breadcrumb :items="[
            ['label' => 'Admin', 'url' => route('admin.index')],
            ['label' => 'Students', 'url' => route('admin.admissions.index')],
            ['label' => $student->full_name, 'url' => route('admin.admissions.show', $student)],
            ['label' => 'Promote']
        ]" dark="true" />
        <h1>🎓 Promote Student</h1>
        <p>Advance {{ $student->full_name }} to the next academic level</p>
    </div>

    @if($errors->any())
        <div class="alert-danger">
            <svg style="width: 20px; height: 20px;" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 0.5rem 0 0 0; padding-left: 1.25rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Current Class -->
    <div class="wizard-card">
        <h2 class="section-title">
            <span>📚</span>
            Current Class
        </h2>
        
        @if($student->currentClassAssignment)
            <div class="current-assignment">
                <div class="assignment-grid">
                    <div class="assignment-item">
                        <span class="assignment-label">Current Class</span>
                        <span class="assignment-value">
                            {{ $student->currentClassAssignment->classArm->schoolClass->name->value }}{{ $student->currentClassAssignment->classArm->arm->name->value }}
                        </span>
                    </div>
                    <div class="assignment-item">
                        <span class="assignment-label">Session</span>
                        <span class="assignment-value">{{ $student->currentClassAssignment->academicSession->label }}</span>
                    </div>
                    <div class="assignment-item">
                        <span class="assignment-label">Term</span>
                        <span class="assignment-value">{{ $student->currentClassAssignment->term->name->value }}</span>
                    </div>
                </div>
            </div>
        @else
            <div style="padding: 1.5rem; background: #fef3c7; border-radius: 10px; color: #92400e;">
                ⚠️ This student has no current class assignment.
            </div>
        @endif
    </div>

    <!-- Promotion Form -->
    <form method="POST" action="{{ route('admin.students.promote.store', $student) }}">
        @csrf
        
        <div class="wizard-card">
            <h2 class="section-title">
                <span>🎯</span>
                Promotion Target
            </h2>
            
            <div class="form-group">
                <label class="form-label" for="to_class_arm_id">
                    To Class <span class="required-mark">*</span>
                </label>
                <select id="to_class_arm_id" name="to_class_arm_id" class="form-select" required>
                    <option value="">-- Select target class --</option>
                    @foreach($classArms as $classArm)
                        <option value="{{ $classArm->id }}" {{ old('to_class_arm_id') == $classArm->id ? 'selected' : '' }}>
                            {{ $classArm->schoolClass->name->value }}{{ $classArm->arm->name->value }}
                        </option>
                    @endforeach
                </select>
                @error('to_class_arm_id')
                    <div class="error-message">⚠️ {{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label" for="academic_session_id">
                    For Session <span class="required-mark">*</span>
                </label>
                <select id="academic_session_id" name="academic_session_id" class="form-select" required>
                    <option value="">-- Select session --</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}" {{ old('academic_session_id') == $session->id ? 'selected' : '' }}>
                            {{ $session->label }}
                            @if($session->is_active)
                                (Active)
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('academic_session_id')
                    <div class="error-message">⚠️ {{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <div class="wizard-card">
            <h2 class="section-title">
                <span>📊</span>
                Promotion Status
            </h2>
            
            <div class="form-group">
                <label class="form-label">
                    Select Promotion Type <span class="required-mark">*</span>
                </label>
                
                <div class="promotion-options">
                    <div class="promotion-option">
                        <input type="radio" id="promoted" name="promotion_status" value="promoted" {{ old('promotion_status', 'promoted') == 'promoted' ? 'checked' : '' }} required>
                        <label for="promoted">
                            <div class="option-icon" style="background: #d1fae5; color: #059669;">⬆️</div>
                            <div class="option-content">
                                <h4>Promoted</h4>
                                <p>Student advances to the next class level based on academic performance</p>
                            </div>
                        </label>
                    </div>
                    
                    <div class="promotion-option">
                        <input type="radio" id="repeated" name="promotion_status" value="repeated" {{ old('promotion_status') == 'repeated' ? 'checked' : '' }}>
                        <label for="repeated">
                            <div class="option-icon" style="background: #fef3c7; color: #d97706;">🔁</div>
                            <div class="option-content">
                                <h4>Repeated</h4>
                                <p>Student repeats the same class level for additional learning time</p>
                            </div>
                        </label>
                    </div>
                    
                    <div class="promotion-option">
                        <input type="radio" id="graduated" name="promotion_status" value="graduated" {{ old('promotion_status') == 'graduated' ? 'checked' : '' }}>
                        <label for="graduated">
                            <div class="option-icon" style="background: #dbeafe; color: #2563eb;">🎓</div>
                            <div class="option-content">
                                <h4>Graduated</h4>
                                <p>Student completes JSS3 and graduates from the school</p>
                            </div>
                        </label>
                    </div>
                </div>
                
                @error('promotion_status')
                    <div class="error-message">⚠️ {{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <div class="wizard-card">
            <h2 class="section-title">
                <span>📝</span>
                Additional Details
            </h2>
            
            <div class="form-group">
                <label class="form-label" for="promotion_date">
                    Promotion Date
                </label>
                <input type="date" id="promotion_date" name="promotion_date" class="form-input" value="{{ old('promotion_date', date('Y-m-d')) }}">
                <div class="form-hint">Defaults to today if not specified</div>
                @error('promotion_date')
                    <div class="error-message">⚠️ {{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label" for="remarks">
                    Remarks / Comments
                </label>
                <textarea id="remarks" name="remarks" class="form-textarea" placeholder="Add any remarks about this promotion...">{{ old('remarks') }}</textarea>
                <div class="form-hint">Optional notes about academic performance, conduct, or special achievements</div>
                @error('remarks')
                    <div class="error-message">⚠️ {{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="button-group">
            <a href="{{ route('admin.admissions.show', $student) }}" class="btn btn-cancel">
                ← Cancel
            </a>
            <button type="submit" class="btn btn-submit">
                <span>✓</span> Promote Student
            </button>
        </div>
    </form>
</div>
@endsection
