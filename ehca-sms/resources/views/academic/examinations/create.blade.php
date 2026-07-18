@extends('layouts.app')

@section('title', 'Create Examination')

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
        min-height: 120px;
        font-family: inherit;
    }
    
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16,185,129,0.1);
    }
    
    .form-input.error, .form-select.error, .form-textarea.error {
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
        ['label' => 'Create'],
    ]" />
    <h1>✨ Create New Examination</h1>
    <p>Set up a new examination for a session and term</p>
</div>

<!-- Form Card -->
<div class="form-card">
    <form method="POST" action="{{ route('academic.examinations.store') }}">
        @csrf

        <div class="form-group">
            <label for="session_id" class="form-label">
                Academic Session<span class="required">*</span>
            </label>
            <select id="session_id" 
                    name="session_id" 
                    class="form-select @error('session_id') error @enderror"
                    required>
                <option value="">-- Select Session --</option>
                @foreach($sessions as $session)
                    <option value="{{ $session->id }}" {{ old('session_id') == $session->id ? 'selected' : '' }}>
                        {{ $session->label }}
                    </option>
                @endforeach
            </select>
            @error('session_id')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="term_id" class="form-label">
                Term<span class="required">*</span>
            </label>
            <select id="term_id" 
                    name="term_id" 
                    class="form-select @error('term_id') error @enderror"
                    required>
                <option value="">-- Select Term --</option>
                @foreach($terms as $term)
                    <option value="{{ $term->id }}" {{ old('term_id') == $term->id ? 'selected' : '' }}>
                        {{ $term->academicSession->label }} - {{ $term->name->value }}
                    </option>
                @endforeach
            </select>
            @error('term_id')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="name" class="form-label">
                Examination Name<span class="required">*</span>
            </label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   value="{{ old('name') }}"
                   placeholder="e.g. Mid-Term Examination, Final Examination"
                   class="form-input @error('name') error @enderror"
                   maxlength="100"
                   required>
            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
            <div class="help-text">
                <span class="help-icon">💡</span>
                <span>A descriptive name for this examination (max 100 characters)</span>
            </div>
        </div>

        <div class="form-group">
            <label for="description" class="form-label">
                Description
            </label>
            <textarea id="description" 
                      name="description" 
                      placeholder="Optional description or instructions for this examination"
                      class="form-textarea @error('description') error @enderror"
                      maxlength="500">{{ old('description') }}</textarea>
            @error('description')
                <p class="error-message">{{ $message }}</p>
            @enderror
            <div class="help-text">
                <span class="help-icon">💡</span>
                <span>Provide additional context or instructions (optional, max 500 characters)</span>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-primary">
                ✓ Create Examination
            </button>
            <a href="{{ route('academic.examinations.index') }}" class="btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
