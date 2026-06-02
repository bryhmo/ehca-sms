@extends('layouts.app')

@section('title', 'Edit Academic Session')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(59,130,246,0.2);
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
        max-width: 600px;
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
    
    .form-input {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 1rem;
        color: #1f2937;
        transition: all 0.3s;
        font-weight: 500;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
    }
    
    .form-input.error {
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
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        font-weight: 800;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(59,130,246,0.3);
        font-size: 0.9375rem;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59,130,246,0.4);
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
        ['label' => 'Admin', 'url' => route('admin.index')],
        ['label' => 'Sessions', 'url' => route('admin.sessions.index')],
        ['label' => 'Edit'],
    ]" />
    <h1>✏️ Edit Academic Session</h1>
    <p>Update session: {{ $session->label }}</p>
</div>

<!-- Form Card -->
<div class="form-card">
    <form method="POST" action="{{ route('admin.sessions.update', $session) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="label" class="form-label">
                Session Label<span class="required">*</span>
            </label>
            <input type="text" 
                   id="label" 
                   name="label" 
                   value="{{ old('label', $session->label) }}"
                   placeholder="e.g. 2025/2026"
                   class="form-input @error('label') error @enderror"
                   autofocus>
            @error('label')
                <p class="error-message">{{ $message }}</p>
            @enderror
            <div class="help-text">
                <span class="help-icon">💡</span>
                <span>Format: YYYY/YYYY — years must be consecutive (e.g. 2025/2026)</span>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-primary">
                ✓ Update Session
            </button>
            <a href="{{ route('admin.sessions.index') }}" class="btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
