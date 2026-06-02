@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<style>
    .profile-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .profile-header {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(99,102,241,0.2);
    }
    
    .profile-header h1 {
        font-size: 1.875rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .profile-card {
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
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
    }
    
    .info-label {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .info-value {
        font-size: 1rem;
        color: #1f2937;
        font-weight: 500;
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
    
    .children-list {
        display: grid;
        gap: 1rem;
    }
    
    .child-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        background: #f9fafb;
        border-radius: 10px;
        border: 2px solid #e5e7eb;
    }
    
    .child-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .child-avatar {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.875rem;
    }
    
    .child-details h4 {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .child-details p {
        font-size: 0.875rem;
        color: #6b7280;
    }
    
    .btn-link {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6366f1;
        text-decoration: none;
    }
    
    .btn-link:hover {
        color: #4f46e5;
    }
</style>

<div class="profile-container">
    <!-- Header -->
    <div class="profile-header">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'My Profile']
        ]" dark="true" />
        <h1>👤 My Profile</h1>
        <p>View and manage your account information</p>
    </div>

    <!-- Personal Information -->
    <div class="profile-card">
        <div class="section-title">
            <span>📝</span>
            Personal Information
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Full Name</span>
                <span class="info-value">{{ $user->name }}</span>
            </div>
            
            <div class="info-item">
                <span class="info-label">Email Address</span>
                <span class="info-value">{{ $user->email }}</span>
            </div>
            
            <div class="info-item">
                <span class="info-label">Account Role</span>
                <span class="info-value">Parent</span>
            </div>
        </div>
        
        <div style="margin-top: 2rem;">
            <a href="{{ route('parent.profile.edit') }}" class="btn btn-primary">
                <span>✏️</span> Edit Profile
            </a>
        </div>
    </div>

    <!-- Linked Children -->
    <div class="profile-card">
        <div class="section-title">
            <span>👨‍👩‍👧‍👦</span>
            Linked Children ({{ $children->count() }})
        </div>
        
        @if($children->count() > 0)
            <div class="children-list">
                @foreach($children as $child)
                    <div class="child-item">
                        <div class="child-info">
                            <div class="child-avatar">
                                {{ strtoupper(substr($child->first_name, 0, 1)) }}{{ strtoupper(substr($child->last_name, 0, 1)) }}
                            </div>
                            <div class="child-details">
                                <h4>{{ $child->full_name }}</h4>
                                <p>
                                    @if($child->currentClassAssignment)
                                        {{ $child->currentClassAssignment->classArm->schoolClass->name->value }}{{ $child->currentClassAssignment->classArm->arm->name->value }}
                                    @else
                                        Not Assigned
                                    @endif
                                    • {{ $child->student_id }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('parent.children.show', $child) }}" class="btn-link">
                            View Profile →
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div style="padding: 2rem; text-align: center; color: #6b7280; background: #f9fafb; border-radius: 10px;">
                <p style="font-size: 1.125rem; margin-bottom: 0.5rem;">No children linked yet</p>
                <p style="font-size: 0.875rem;">Please contact the school administration to link your children to your account.</p>
            </div>
        @endif
    </div>
</div>
@endsection
