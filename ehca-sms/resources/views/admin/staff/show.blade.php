@extends('layouts.app')

@section('title', $staffProfile->full_name)

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #003366 0%, #004080 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,51,102,0.2);
    }
    
    .page-header h1 {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .info-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #003366;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .info-label {
        font-size: 0.8125rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
    }
    
    .info-value {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1f2937;
    }
    
    .staff-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #e5e7eb;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.8125rem;
        font-weight: 700;
        width: fit-content;
    }
    
    .status-active {
        background: #d1fae5;
        color: #065f46;
        border: 2px solid #10b981;
    }
    
    .status-on-leave {
        background: #fef3c7;
        color: #92400e;
        border: 2px solid #f59e0b;
    }
    
    .status-suspended {
        background: #fee2e2;
        color: #991b1b;
        border: 2px solid #ef4444;
    }
    
    .type-badge {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 700;
        width: fit-content;
    }
    
    .type-teaching {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .type-non-teaching {
        background: #fce7f3;
        color: #9f1239;
    }
    
    .type-administrative {
        background: #fef3c7;
        color: #92400e;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 0.875rem 1.5rem;
        font-size: 0.9375rem;
        font-weight: 700;
        border-radius: 12px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-edit {
        background: #fef3c7;
        color: #92400e;
        border-color: #f59e0b;
    }
    
    .btn-edit:hover {
        background: #f59e0b;
        color: white;
    }
    
    .btn-back {
        background: #dbeafe;
        color: #1e40af;
        border-color: #3b82f6;
    }
    
    .btn-back:hover {
        background: #3b82f6;
        color: white;
    }
    
    @media (max-width: 768px) {
        .info-card {
            padding: 1.5rem;
        }
        
        .page-header {
            padding: 1.5rem;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-action {
            width: 100%;
            text-align: center;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <x-breadcrumb :items="[
                ['label' => 'Admin', 'url' => route('admin.index')],
                ['label' => 'Staff', 'url' => route('admin.staff-profiles.index')],
                ['label' => $staffProfile->full_name],
            ]" />
            <h1>👤 {{ $staffProfile->full_name }}</h1>
            <p>{{ $staffProfile->designation }}</p>
        </div>
        <div class="action-buttons">
            <a href="{{ route('admin.staff-profiles.edit', $staffProfile) }}" class="btn-action btn-edit">
                ✏️ Edit
            </a>
            <a href="{{ route('admin.staff-profiles.index') }}" class="btn-action btn-back">
                ← Back
            </a>
        </div>
    </div>
</div>

<!-- Personal Information -->
<div class="info-card">
    <h2 class="section-title">Personal Information</h2>
    <div style="display: flex; gap: 2rem; flex-wrap: wrap; margin-bottom: 2rem;">
        @if($staffProfile->passport_photo)
            <img src="{{ asset('storage/' . $staffProfile->passport_photo) }}" alt="{{ $staffProfile->full_name }}" class="staff-photo">
        @else
            <div class="staff-photo" style="background: #e5e7eb; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 700; color: #6b7280;">
                {{ substr($staffProfile->first_name, 0, 1) }}{{ substr($staffProfile->last_name, 0, 1) }}
            </div>
        @endif
        <div style="flex: 1;">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Staff ID</span>
                    <span class="info-value" style="color: #1e40af;">{{ $staffProfile->staff_id_number }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Full Name</span>
                    <span class="info-value">{{ $staffProfile->full_name }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Gender</span>
                    <span class="info-value">{{ $staffProfile->gender->value }}</span>
                </div>
                
                @if($staffProfile->date_of_birth)
                    <div class="info-item">
                        <span class="info-label">Date of Birth</span>
                        <span class="info-value">{{ $staffProfile->date_of_birth->format('d M Y') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="info-grid">
        @if($staffProfile->phone_number)
            <div class="info-item">
                <span class="info-label">Phone Number</span>
                <span class="info-value">{{ $staffProfile->phone_number }}</span>
            </div>
        @endif
        
        <div class="info-item">
            <span class="info-label">Email</span>
            <span class="info-value">{{ $staffProfile->user->email }}</span>
        </div>
        
        @if($staffProfile->state_of_origin)
            <div class="info-item">
                <span class="info-label">State of Origin</span>
                <span class="info-value">{{ $staffProfile->state_of_origin }}</span>
            </div>
        @endif
        
        <div class="info-item">
            <span class="info-label">Nationality</span>
            <span class="info-value">{{ $staffProfile->nationality }}</span>
        </div>
        
        @if($staffProfile->address)
            <div class="info-item" style="grid-column: 1 / -1;">
                <span class="info-label">Address</span>
                <span class="info-value" style="font-weight: 500;">{{ $staffProfile->address }}</span>
            </div>
        @endif
    </div>
</div>

<!-- Employment Information -->
<div class="info-card">
    <h2 class="section-title">Employment Information</h2>
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Designation</span>
            <span class="info-value">{{ $staffProfile->designation }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Department</span>
            <span class="info-value">
                @if($staffProfile->department)
                    {{ $staffProfile->department->name }}
                @else
                    <span style="color: #9ca3af;">Not assigned</span>
                @endif
            </span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Staff Type</span>
            <span class="type-badge type-{{ strtolower(str_replace(' ', '-', $staffProfile->staff_type->value)) }}">
                {{ $staffProfile->staff_type->value }}
            </span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Employment Status</span>
            @if($staffProfile->employment_status->value === 'Active')
                <span class="status-badge status-active">Active</span>
            @elseif($staffProfile->employment_status->value === 'On Leave')
                <span class="status-badge status-on-leave">On Leave</span>
            @else
                <span class="status-badge status-suspended">{{ $staffProfile->employment_status->value }}</span>
            @endif
        </div>
        
        <div class="info-item">
            <span class="info-label">Employment Date</span>
            <span class="info-value">{{ $staffProfile->employment_date->format('d M Y') }}</span>
        </div>
        
        @if($staffProfile->highest_qualification)
            <div class="info-item">
                <span class="info-label">Highest Qualification</span>
                <span class="info-value">{{ $staffProfile->highest_qualification }}</span>
            </div>
        @endif
        
        <div class="info-item">
            <span class="info-label">Created Date</span>
            <span class="info-value">{{ $staffProfile->created_at->format('d M Y') }}</span>
        </div>
    </div>
</div>
@endsection
