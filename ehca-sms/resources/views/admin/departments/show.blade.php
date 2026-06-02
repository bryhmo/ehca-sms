@extends('layouts.app')

@section('title', $department->name)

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
    
    .page-header p {
        font-size: 1rem;
        opacity: 0.9;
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
    
    .status-inactive {
        background: #f3f4f6;
        color: #6b7280;
        border: 2px solid #d1d5db;
    }
    
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        animation: pulse 2s ease-in-out infinite;
    }
    
    .status-active .status-dot {
        background: #10b981;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    .staff-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .staff-item {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
        margin-bottom: 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .staff-name {
        font-weight: 700;
        color: #1f2937;
    }
    
    .staff-designation {
        font-size: 0.875rem;
        color: #6b7280;
    }
    
    .empty-state {
        padding: 2rem;
        text-align: center;
        color: #9ca3af;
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
                ['label' => 'Departments', 'url' => route('admin.departments.index')],
                ['label' => $department->name],
            ]" />
            <h1>🏢 {{ $department->name }}</h1>
            <p>Department Details</p>
        </div>
        <div class="action-buttons">
            <a href="{{ route('admin.departments.edit', $department) }}" class="btn-action btn-edit">
                ✏️ Edit
            </a>
            <a href="{{ route('admin.departments.index') }}" class="btn-action btn-back">
                ← Back
            </a>
        </div>
    </div>
</div>

<!-- Department Information -->
<div class="info-card">
    <h2 class="section-title">Department Information</h2>
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Department Name</span>
            <span class="info-value">{{ $department->name }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Department Code</span>
            <span class="info-value">{{ $department->code }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Status</span>
            @if($department->is_active)
                <span class="status-badge status-active">
                    <span class="status-dot"></span>
                    Active
                </span>
            @else
                <span class="status-badge status-inactive">
                    Inactive
                </span>
            @endif
        </div>
        
        <div class="info-item">
            <span class="info-label">Head of Department</span>
            <span class="info-value">
                @if($department->headOfDepartment)
                    {{ $department->headOfDepartment->name }}
                @else
                    <span style="color: #9ca3af;">Not assigned</span>
                @endif
            </span>
        </div>
        
        @if($department->description)
            <div class="info-item" style="grid-column: 1 / -1;">
                <span class="info-label">Description</span>
                <span class="info-value" style="font-weight: 500; line-height: 1.6;">{{ $department->description }}</span>
            </div>
        @endif
        
        <div class="info-item">
            <span class="info-label">Total Staff</span>
            <span class="info-value">{{ $department->staffProfiles->count() }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Created Date</span>
            <span class="info-value">{{ $department->created_at->format('d M Y') }}</span>
        </div>
    </div>
</div>

<!-- Staff Members -->
<div class="info-card">
    <h2 class="section-title">Staff Members ({{ $department->staffProfiles->count() }})</h2>
    
    @if($department->staffProfiles->count() > 0)
        <ul class="staff-list">
            @foreach($department->staffProfiles as $staff)
                <li class="staff-item">
                    <div>
                        <div class="staff-name">{{ $staff->full_name }}</div>
                        <div class="staff-designation">{{ $staff->designation }} • {{ $staff->staff_type }}</div>
                    </div>
                    <a href="{{ route('admin.staff-profiles.show', $staff) }}" 
                       style="padding: 0.5rem 1rem; background: #dbeafe; color: #1e40af; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 0.8125rem;">
                        View Profile
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <div class="empty-state">
            <p>No staff members assigned to this department yet</p>
        </div>
    @endif
</div>
@endsection
