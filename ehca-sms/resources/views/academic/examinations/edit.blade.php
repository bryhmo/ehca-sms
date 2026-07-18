@extends('layouts.app')

@section('title', 'Edit Examination')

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
    
    .form-input, .form-textarea {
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
        min-height: 120px;
        font-family: inherit;
    }
    
    .form-input:focus, .form-textarea:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.1);
    }
    
    .form-input.error, .form-textarea.error {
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
        display: flex;
        align-items: start;
        gap: 0.5rem;
    }
    
    .help-icon {
        flex-shrink: 0;
        margin-top: 0.125rem;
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
        
        .page-header {
            padding: 1.5rem;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
        }
        
        .button-group {
            flex-direction: column;
        }
        
        .btn-primary, .btn-secondary {
            width: 100%;
            text-align: center;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <x-breadcrumb :items="[
        ['label' => 'Academic', 'url' => route('dashboard')],
        ['label' => 'Examinations', 'url' => route('academic.examinations.index')],
        ['label' => $examination->name, 'url' => route('academic.examinations.show', $examination)],
        ['label' => 'Edit'],
    ]" />
    <h1>✏️ Edit Examination</h1>
    <p>Update examination details</p>
</div>

<!-- Form Card -->
<div class="form-card">
    <div class="info-box">
        <div class="info-item">
            <span class="info-label">Session:</span>
            <span class="info-value">{{ $examination->academicSession->label }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Term:</span>
            <span class="info-value">{{ $examination->term->name->value }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Status:</span>
            <span class="info-value">{{ $examination->is_published ? 'Published' : 'Draft' }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('academic.examinations.update', $examination) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name" class="form-label">
                Examination Name<span class="required">*</span>
            </label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   value="{{ old('name', $examination->name) }}"
                   placeholder="e.g. Mid-Term Examination, Final Examination"
                   class="form-input @error('name') error @enderror"
                   maxlength="100"
                   required>
            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="description" class="form-label">
                Description
            </label>
            <textarea id="description" 
                      name="description" 
                      placeholder="Optional description or instructions for this examination"
                      class="form-textarea @error('description') error @enderror"
                      maxlength="500">{{ old('description', $examination->description) }}</textarea>
            @error('description')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="button-group">
            <button type="submit" class="btn-primary">
                ✓ Update Examination
            </button>
            <a href="{{ route('academic.examinations.show', $examination) }}" class="btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
