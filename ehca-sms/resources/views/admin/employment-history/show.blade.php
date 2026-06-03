@extends('layouts.app')

@section('title', 'Employment Record Details')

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
    
    .status-ended {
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
    
    .type-full-time {
        background: #d1fae5;
        color: #065f46;
    }
    
    .type-part-time {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .type-contract {
        background: #fef3c7;
        color: #92400e;
    }
    
    .type-temporary {
        background: #fce7f3;
        color: #9f1239;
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
    
    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
        border-color: #ef4444;
    }
    
    .btn-delete:hover {
        background: #ef4444;
        color: white;
    }
    
    .duration-display {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border: 2px solid #10b981;
        border-radius: 12px;
        text-align: center;
    }
    
    .duration-value {
        font-size: 2rem;
        font-weight: 900;
        color: #065f46;
    }
    
    .duration-label {
        font-size: 0.875rem;
        color: #047857;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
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
                ['label' => 'Employment History', 'url' => route('admin.employment-history.index')],
                ['label' => 'Details'],
            ]" />
            <h1>💼 Employment Record Details</h1>
            <p>{{ $employmentHistory->staffProfile->full_name }}</p>
        </div>
        <div class="action-buttons">
            @can('update', $employmentHistory)
                <a href="{{ route('admin.employment-history.edit', $employmentHistory) }}" class="btn-action btn-edit">
                    ✏️ Edit
                </a>
            @endcan
            <a href="{{ route('admin.employment-history.index') }}" class="btn-action btn-back">
                ← Back
            </a>
            @can('delete', $employmentHistory)
                <form method="POST" action="{{ route('admin.employment-history.destroy', $employmentHistory) }}"
                      onsubmit="return confirm('Delete this employment record? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action btn-delete">
                        🗑️ Delete
                    </button>
                </form>
            @endcan
        </div>
    </div>
</div>

<!-- Staff Information -->
<div class="info-card">
    <h2 class="section-title">Staff Member</h2>
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Full Name</span>
            <a href="{{ route('admin.staff-profiles.show', $employmentHistory->staffProfile) }}" class="info-value" style="color: #1e40af; text-decoration: none;">
                {{ $employmentHistory->staffProfile->full_name }}
            </a>
        </div>
        
        <div class="info-item">
            <span class="info-label">Staff ID</span>
            <span class="info-value" style="color: #1e40af;">{{ $employmentHistory->staffProfile->staff_id_number }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Current Department</span>
            <span class="info-value">{{ $employmentHistory->staffProfile->department->name }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Current Designation</span>
            <span class="info-value">{{ $employmentHistory->staffProfile->designation }}</span>
        </div>
    </div>
</div>

<!-- Employment Details -->
<div class="info-card">
    <h2 class="section-title">Employment Details</h2>
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Position</span>
            <span class="info-value">{{ $employmentHistory->position }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Department</span>
            <span class="info-value">{{ $employmentHistory->department->name }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Employment Type</span>
            <span class="type-badge type-{{ strtolower(str_replace(' ', '-', $employmentHistory->employment_type->value)) }}">
                {{ $employmentHistory->employment_type->value }}
            </span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Status</span>
            @if($employmentHistory->isActive())
                <span class="status-badge status-active">✓ Active</span>
            @else
                <span class="status-badge status-ended">⊗ Ended</span>
            @endif
        </div>
        
        @if($employmentHistory->employment_grade)
            <div class="info-item">
                <span class="info-label">Employment Grade</span>
                <span class="info-value">{{ $employmentHistory->employment_grade }}</span>
            </div>
        @endif
        
        @if($employmentHistory->salary_grade)
            <div class="info-item">
                <span class="info-label">Salary Grade</span>
                <span class="info-value">{{ $employmentHistory->salary_grade }}</span>
            </div>
        @endif
    </div>
</div>

<!-- Employment Period -->
<div class="info-card">
    <h2 class="section-title">Employment Period</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
        <div class="info-item">
            <span class="info-label">Start Date</span>
            <span class="info-value" style="color: #10b981;">{{ $employmentHistory->start_date->format('d M Y') }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">End Date</span>
            @if($employmentHistory->end_date)
                <span class="info-value" style="color: #ef4444;">{{ $employmentHistory->end_date->format('d M Y') }}</span>
            @else
                <span class="info-value" style="color: #10b981;">Current / Ongoing</span>
            @endif
        </div>
        
        <div class="info-item">
            <span class="info-label">Duration</span>
            <span class="info-value" style="color: #003366;">{{ $employmentHistory->duration }}</span>
        </div>
    </div>
    
    <!-- Visual Duration Display -->
    <div class="duration-display">
        <div class="duration-value">{{ $employmentHistory->duration }}</div>
        <div class="duration-label">Total Duration</div>
    </div>
</div>

<!-- Additional Information -->
@if($employmentHistory->remarks)
    <div class="info-card">
        <h2 class="section-title">Remarks</h2>
        <div style="padding: 1.5rem; background: #f9fafb; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 1rem; color: #1f2937; line-height: 1.6;">
            {{ $employmentHistory->remarks }}
        </div>
    </div>
@endif

<!-- Audit Information -->
<div class="info-card">
    <h2 class="section-title">Record Information</h2>
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Created Date</span>
            <span class="info-value">{{ $employmentHistory->created_at->format('d M Y, h:i A') }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Last Updated</span>
            <span class="info-value">{{ $employmentHistory->updated_at->format('d M Y, h:i A') }}</span>
        </div>
    </div>
</div>
@endsection
