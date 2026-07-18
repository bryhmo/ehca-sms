@extends('layouts.app')

@section('title', 'Edit Assessment Configuration')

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
    
    .page-header h1 {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .page-header p {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .form-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        max-width: 700px;
    }
    
    .info-box {
        background: #f3f4f6;
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 2rem;
    }
    
    .info-item {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .info-item:last-child {
        border-bottom: none;
    }
    
    .info-label {
        font-weight: 600;
        color: #6b7280;
    }
    
    .info-value {
        font-weight: 700;
        color: #1f2937;
    }
    
    .form-group {
        margin-bottom: 2rem;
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
    
    .weights-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .weight-input-group {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 12px;
    }
    
    .weight-label {
        display: block;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .weight-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 700;
        text-align: center;
        transition: all 0.3s;
    }
    
    .weight-input:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.1);
    }
    
    .total-weight {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 1rem;
    }
    
    .total-label {
        font-size: 0.875rem;
        opacity: 0.9;
        margin-bottom: 0.5rem;
    }
    
    .total-value {
        font-size: 2rem;
        font-weight: 900;
    }
    
    .error-message {
        margin-top: 0.5rem;
        font-size: 0.8125rem;
        color: #ef4444;
        font-weight: 600;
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
    
    @media (max-width: 768px) {
        .form-card {
            padding: 1.5rem;
        }
        
        .weights-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <x-breadcrumb :items="[
        ['label' => 'Academic', 'url' => route('dashboard')],
        ['label' => 'Assessment Configurations', 'url' => route('academic.assessment-configurations.index')],
        ['label' => 'Edit'],
    ]" />
    <h1>✏️ Edit Assessment Configuration</h1>
    <p>Update assessment weights (must total 100%)</p>
</div>

<!-- Form Card -->
<div class="form-card">
    <div class="info-box">
        <div class="info-item">
            <span class="info-label">Subject:</span>
            <span class="info-value">{{ $assessmentConfiguration->subject->name }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Session:</span>
            <span class="info-value">{{ $assessmentConfiguration->academicSession->label }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Term:</span>
            <span class="info-value">{{ $assessmentConfiguration->term->name->value }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('academic.assessment-configurations.update', $assessmentConfiguration) }}" x-data="assessmentForm()">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">
                Assessment Weights (%)<span class="required">*</span>
            </label>
            <div class="weights-grid">
                <div class="weight-input-group">
                    <label for="assignment_weight" class="weight-label">Assignment</label>
                    <input type="number" 
                           id="assignment_weight" 
                           name="assignment_weight" 
                           value="{{ old('assignment_weight', $assessmentConfiguration->assignment_weight) }}"
                           class="weight-input"
                           min="0"
                           max="100"
                           x-model.number="assignment"
                           required>
                </div>
                <div class="weight-input-group">
                    <label for="class_test_weight" class="weight-label">Class Test</label>
                    <input type="number" 
                           id="class_test_weight" 
                           name="class_test_weight" 
                           value="{{ old('class_test_weight', $assessmentConfiguration->class_test_weight) }}"
                           class="weight-input"
                           min="0"
                           max="100"
                           x-model.number="classTest"
                           required>
                </div>
                <div class="weight-input-group">
                    <label for="project_weight" class="weight-label">Project</label>
                    <input type="number" 
                           id="project_weight" 
                           name="project_weight" 
                           value="{{ old('project_weight', $assessmentConfiguration->project_weight) }}"
                           class="weight-input"
                           min="0"
                           max="100"
                           x-model.number="project"
                           required>
                </div>
                <div class="weight-input-group">
                    <label for="mid_term_weight" class="weight-label">Mid-Term</label>
                    <input type="number" 
                           id="mid_term_weight" 
                           name="mid_term_weight" 
                           value="{{ old('mid_term_weight', $assessmentConfiguration->mid_term_weight) }}"
                           class="weight-input"
                           min="0"
                           max="100"
                           x-model.number="midTerm"
                           required>
                </div>
                <div class="weight-input-group">
                    <label for="examination_weight" class="weight-label">Examination</label>
                    <input type="number" 
                           id="examination_weight" 
                           name="examination_weight" 
                           value="{{ old('examination_weight', $assessmentConfiguration->examination_weight) }}"
                           class="weight-input"
                           min="0"
                           max="100"
                           x-model.number="examination"
                           required>
                </div>
            </div>
            
            <div class="total-weight" :style="total === 100 ? '' : 'background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);'">
                <div class="total-label">Total Weight</div>
                <div class="total-value" x-text="total + '%'"></div>
                <div style="font-size: 0.875rem; margin-top: 0.5rem;" x-show="total !== 100">
                    ⚠️ Total must equal 100%
                </div>
            </div>

            @error('assignment_weight')
                <p class="error-message">{{ $message }}</p>
            @enderror
            @error('class_test_weight')
                <p class="error-message">{{ $message }}</p>
            @enderror
            @error('project_weight')
                <p class="error-message">{{ $message }}</p>
            @enderror
            @error('mid_term_weight')
                <p class="error-message">{{ $message }}</p>
            @enderror
            @error('examination_weight')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="button-group">
            <button type="submit" class="btn-primary">
                ✓ Update Configuration
            </button>
            <a href="{{ route('academic.assessment-configurations.index') }}" class="btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    function assessmentForm() {
        return {
            assignment: {{ old('assignment_weight', $assessmentConfiguration->assignment_weight) }},
            classTest: {{ old('class_test_weight', $assessmentConfiguration->class_test_weight) }},
            project: {{ old('project_weight', $assessmentConfiguration->project_weight) }},
            midTerm: {{ old('mid_term_weight', $assessmentConfiguration->mid_term_weight) }},
            examination: {{ old('examination_weight', $assessmentConfiguration->examination_weight) }},
            get total() {
                return this.assignment + this.classTest + this.project + this.midTerm + this.examination;
            }
        }
    }
</script>
@endsection
