@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<style>
    .edit-container {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .edit-header {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(99,102,241,0.2);
    }
    
    .edit-header h1 {
        font-size: 1.875rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .edit-card {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-size: 0.9375rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    
    .form-input {
        width: 100%;
        padding: 0.875rem 1rem;
        font-size: 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        transition: all 0.3s;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
    }
    
    .form-error {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.5rem;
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
    
    .btn-primary {
        background: #6366f1;
        color: white;
        border-color: #6366f1;
    }
    
    .btn-primary:hover {
        background: #4f46e5;
        border-color: #4f46e5;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(99,102,241,0.3);
    }
    
    .btn-secondary {
        background: white;
        color: #374151;
        border-color: #d1d5db;
    }
    
    .btn-secondary:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }
    
    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
</style>

<div class="edit-container">
    <!-- Header -->
    <div class="edit-header">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'My Profile', 'url' => route('parent.profile')],
            ['label' => 'Edit']
        ]" dark="true" />
        <h1>✏️ Edit Profile</h1>
        <p>Update your account information</p>
    </div>

    <!-- Edit Form -->
    <div class="edit-card">
        <form method="POST" action="{{ route('parent.profile.update') }}">
            @csrf
            @method('PUT')
            
            <!-- Name -->
            <div class="form-group">
                <label for="name" class="form-label">Full Name *</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-input" 
                    value="{{ old('name', $user->name) }}" 
                    required 
                    autofocus
                >
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Email -->
            <div class="form-group">
                <label for="email" class="form-label">Email Address *</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-input" 
                    value="{{ old('email', $user->email) }}" 
                    required
                >
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <span>💾</span> Save Changes
                </button>
                <a href="{{ route('parent.profile') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
