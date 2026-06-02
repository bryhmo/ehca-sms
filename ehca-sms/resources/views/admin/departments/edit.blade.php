@extends('layouts.app')

@section('title', 'Edit Department')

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
    
    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .form-checkbox {
        width: 20px;
        height: 20px;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        cursor: pointer;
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
        ['label' => 'Admin', 'url' => route('admin.index')],
        ['label' => 'Departments', 'url' => route('admin.departments.index')],
        ['label' => $department->name, 'url' => route('admin.departments.show', $department)],
        ['label' => 'Edit'],
    ]" />
    <h1>✏️ Edit Department</h1>
    <p>Update {{ $department->name }} information</p>
</div>

<!-- Form Card -->
<div class="form-card">
    <form method="POST" action="{{ route('admin.departments.update', $department) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name" class="form-label">
                Department Name<span class="required">*</span>
            </label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   value="{{ old('name', $department->name) }}"
                   placeholder="e.g. Mathematics Department"
                   class="form-input @error('name') error @enderror"
                   autofocus>
            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="code" class="form-label">
                Department Code<span class="required">*</span>
            </label>
            <input type="text" 
                   id="code" 
                   name="code" 
                   value="{{ old('code', $department->code) }}"
                   placeholder="e.g. MATH"
                   class="form-input @error('code') error @enderror"
                   maxlength="20">
            @error('code')
                <p class="error-message">{{ $message }}</p>
            @enderror
            <div class="help-text">
                <span class="help-icon">💡</span>
                <span>Short unique code (max 20 characters)</span>
            </div>
        </div>

        <div class="form-group">
            <label for="description" class="form-label">
                Description
            </label>
            <textarea id="description" 
                      name="description" 
                      class="form-textarea @error('description') error @enderror"
                      placeholder="Brief description of the department's responsibilities...">{{ old('description', $department->description) }}</textarea>
            @error('description')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="head_of_department_id" class="form-label">
                Head of Department
            </label>
            <select id="head_of_department_id" 
                    name="head_of_department_id" 
                    class="form-select @error('head_of_department_id') error @enderror">
                <option value="">-- Select Head of Department --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" 
                            {{ old('head_of_department_id', $department->head_of_department_id) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('head_of_department_id')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <div class="checkbox-wrapper">
                <input type="checkbox" 
                       id="is_active" 
                       name="is_active" 
                       value="1"
                       {{ old('is_active', $department->is_active) ? 'checked' : '' }}
                       class="form-checkbox">
                <label for="is_active" class="form-label" style="margin: 0;">
                    Active Department
                </label>
            </div>
            <div class="help-text">
                <span class="help-icon">💡</span>
                <span>Active departments can be assigned to staff members</span>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-primary">
                ✓ Update Department
            </button>
            <a href="{{ route('admin.departments.show', $department) }}" class="btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
