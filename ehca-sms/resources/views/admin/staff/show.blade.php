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

<!-- Tabs Section -->
<div class="info-card" x-data="{ activeTab: 'qualifications' }">
    <style>
        .tab-buttons {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .tab-button {
            padding: 1rem 1.5rem;
            font-weight: 700;
            font-size: 0.9375rem;
            color: #6b7280;
            border: none;
            background: none;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
            position: relative;
            bottom: -2px;
        }
        
        .tab-button.active {
            color: #003366;
            border-bottom-color: #003366;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
    </style>
    
    <!-- Tab Buttons -->
    <div class="tab-buttons">
        <button @click="activeTab = 'qualifications'" 
                :class="{'active': activeTab === 'qualifications'}" 
                class="tab-button">
            🎓 Qualifications
        </button>
        <button @click="activeTab = 'employment'" 
                :class="{'active': activeTab === 'employment'}" 
                class="tab-button">
            💼 Employment History
        </button>
    </div>
    
    <!-- Qualifications Tab -->
    <div x-show="activeTab === 'qualifications'" class="tab-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 class="section-title" style="margin-bottom: 0;">Academic Qualifications</h2>
            @can('create', App\Models\StaffQualification::class)
                <a href="{{ route('admin.qualifications.create', ['staff_profile_id' => $staffProfile->id]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-bold rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Add Qualification</span>
                </a>
            @endcan
        </div>
        
        @if($staffProfile->qualifications->count() > 0)
            <div style="display: grid; gap: 1rem;">
                @foreach($staffProfile->qualifications as $qualification)
                    <div style="background: #f9fafb; border: 2px solid #e5e7eb; border-radius: 12px; padding: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: start; gap: 1rem; flex-wrap: wrap;">
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                                    <h3 style="font-size: 1.125rem; font-weight: 800; color: #1f2937;">
                                        {{ $qualification->qualification_name }}
                                    </h3>
                                    <span style="padding: 0.25rem 0.75rem; background: #dbeafe; color: #1e40af; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">
                                        {{ $qualification->qualification_type->value }}
                                    </span>
                                </div>
                                <div style="color: #6b7280; font-size: 0.9375rem; margin-bottom: 0.5rem;">
                                    <strong>{{ $qualification->institution }}</strong>
                                    @if($qualification->course_of_study)
                                        • {{ $qualification->course_of_study }}
                                    @endif
                                </div>
                                <div style="display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; font-size: 0.875rem;">
                                    <span style="color: #1f2937; font-weight: 600;">
                                        📅 Year: <strong>{{ $qualification->year_obtained }}</strong>
                                    </span>
                                    @if($qualification->grade)
                                        <span style="color: #1f2937; font-weight: 600;">
                                            🏆 Grade: <strong>{{ $qualification->grade }}</strong>
                                        </span>
                                    @endif
                                    @if($qualification->certificate_file)
                                        <a href="{{ route('admin.qualifications.download', $qualification) }}"
                                           style="color: #10b981; font-weight: 700; text-decoration: none;">
                                            📄 Download Certificate
                                        </a>
                                    @else
                                        <span style="color: #ef4444; font-weight: 600;">
                                            ❌ No Certificate
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div style="display: flex; gap: 0.5rem;">
                                @can('view', $qualification)
                                    <a href="{{ route('admin.qualifications.show', $qualification) }}"
                                       style="padding: 0.5rem 1rem; background: #dbeafe; color: #1e40af; border: 2px solid #3b82f6; border-radius: 8px; font-size: 0.8125rem; font-weight: 700; text-decoration: none; transition: all 0.3s;">
                                        👁️ View
                                    </a>
                                @endcan
                                @can('update', $qualification)
                                    <a href="{{ route('admin.qualifications.edit', $qualification) }}"
                                       style="padding: 0.5rem 1rem; background: #fef3c7; color: #92400e; border: 2px solid #f59e0b; border-radius: 8px; font-size: 0.8125rem; font-weight: 700; text-decoration: none; transition: all 0.3s;">
                                        ✏️ Edit
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 3rem 1rem; background: #f9fafb; border-radius: 12px;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎓</div>
                <h3 style="font-size: 1.125rem; font-weight: 700; color: #1f2937; margin-bottom: 0.5rem;">
                    No Qualifications Recorded
                </h3>
                <p style="color: #6b7280; font-size: 0.9375rem;">
                    No academic qualifications have been added for this staff member yet.
                </p>
            </div>
        @endif
    </div>
    
    <!-- Employment History Tab -->
    <div x-show="activeTab === 'employment'" class="tab-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 class="section-title" style="margin-bottom: 0;">Employment History</h2>
            @can('create', App\Models\EmploymentHistory::class)
                <a href="{{ route('admin.employment-history.create', ['staff_profile_id' => $staffProfile->id]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-bold rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Add Employment Record</span>
                </a>
            @endcan
        </div>
        
        @if($staffProfile->employmentHistory->count() > 0)
            <!-- Employment Timeline -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                @foreach($staffProfile->employmentHistory->sortByDesc('start_date') as $employment)
                    <div style="background: #f9fafb; border-left: 4px solid {{ $employment->isActive() ? '#10b981' : '#6b7280' }}; border-radius: 8px; padding: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: start; gap: 1rem; flex-wrap: wrap;">
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem; flex-wrap: wrap;">
                                    <h3 style="font-size: 1.25rem; font-weight: 800; color: #1f2937;">
                                        {{ $employment->position }}
                                    </h3>
                                    @if($employment->isActive())
                                        <span style="padding: 0.375rem 0.875rem; background: #d1fae5; color: #065f46; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">
                                            ✓ CURRENT
                                        </span>
                                    @endif
                                    <span style="padding: 0.375rem 0.875rem; background: #dbeafe; color: #1e40af; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">
                                        {{ $employment->employment_type->value }}
                                    </span>
                                </div>
                                
                                <div style="color: #6b7280; font-size: 0.9375rem; margin-bottom: 0.75rem;">
                                    <strong style="color: #003366;">{{ $employment->department->name }}</strong>
                                    @if($employment->employment_grade)
                                        • Grade: {{ $employment->employment_grade }}
                                    @endif
                                    @if($employment->salary_grade)
                                        • Salary: {{ $employment->salary_grade }}
                                    @endif
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; font-size: 0.875rem;">
                                    <span style="color: #1f2937; font-weight: 600;">
                                        📅 Start: <strong style="color: #10b981;">{{ $employment->start_date->format('d M Y') }}</strong>
                                    </span>
                                    <span style="color: #1f2937; font-weight: 600;">
                                        @if($employment->end_date)
                                            📅 End: <strong style="color: #ef4444;">{{ $employment->end_date->format('d M Y') }}</strong>
                                        @else
                                            📅 End: <strong style="color: #10b981;">Current</strong>
                                        @endif
                                    </span>
                                    <span style="color: #1f2937; font-weight: 600;">
                                        ⏱️ Duration: <strong style="color: #003366;">{{ $employment->duration }}</strong>
                                    </span>
                                </div>
                                
                                @if($employment->remarks)
                                    <div style="margin-top: 0.75rem; padding: 0.75rem; background: white; border-radius: 8px; font-size: 0.875rem; color: #6b7280; font-style: italic;">
                                        "{{ $employment->remarks }}"
                                    </div>
                                @endif
                            </div>
                            
                            <div style="display: flex; gap: 0.5rem;">
                                @can('view', $employment)
                                    <a href="{{ route('admin.employment-history.show', $employment) }}"
                                       style="padding: 0.5rem 1rem; background: #dbeafe; color: #1e40af; border: 2px solid #3b82f6; border-radius: 8px; font-size: 0.8125rem; font-weight: 700; text-decoration: none; transition: all 0.3s;">
                                        👁️ View
                                    </a>
                                @endcan
                                @can('update', $employment)
                                    <a href="{{ route('admin.employment-history.edit', $employment) }}"
                                       style="padding: 0.5rem 1rem; background: #fef3c7; color: #92400e; border: 2px solid #f59e0b; border-radius: 8px; font-size: 0.8125rem; font-weight: 700; text-decoration: none; transition: all 0.3s;">
                                        ✏️ Edit
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 3rem 1rem; background: #f9fafb; border-radius: 12px;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">💼</div>
                <h3 style="font-size: 1.125rem; font-weight: 700; color: #1f2937; margin-bottom: 0.5rem;">
                    No Employment History
                </h3>
                <p style="color: #6b7280; font-size: 0.9375rem;">
                    No employment history records have been added for this staff member yet.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
