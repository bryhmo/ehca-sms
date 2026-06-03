@extends('layouts.app')

@section('title', 'Employment History')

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
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 900;
        color: #003366;
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 600;
    }
    
    .search-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .search-input, .filter-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
    }
    
    .search-input:focus, .filter-select:focus {
        outline: none;
        border-color: #003366;
        box-shadow: 0 0 0 4px rgba(0,51,102,0.1);
    }
    
    .btn-search {
        padding: 0.875rem 1.5rem;
        background: #f3f4f6;
        color: #1f2937;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-search:hover {
        background: #e5e7eb;
    }
    
    .btn-clear {
        padding: 0.875rem 1.5rem;
        color: #6b7280;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .btn-clear:hover {
        color: #1f2937;
    }
    
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .table-wrapper {
        overflow-x: auto;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    th {
        padding: 1.25rem 1.5rem;
        text-align: left;
        font-weight: 800;
        font-size: 0.875rem;
        color: #1f2937;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    th:last-child {
        text-align: right;
    }
    
    tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.2s;
    }
    
    tbody tr:hover {
        background: #f8f9fa;
    }
    
    tbody tr:last-child {
        border-bottom: none;
    }
    
    td {
        padding: 1.25rem 1.5rem;
        color: #1f2937;
        font-size: 0.9375rem;
    }
    
    .staff-name {
        font-weight: 700;
        color: #003366;
        font-size: 0.9375rem;
    }
    
    .position-name {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .department-name {
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    .type-badge {
        padding: 0.375rem 0.875rem;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 700;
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
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.875rem;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 700;
    }
    
    .status-active {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-ended {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
    }
    
    .btn-action {
        padding: 0.625rem 1.25rem;
        font-size: 0.8125rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-view {
        background: #dbeafe;
        color: #1e40af;
        border-color: #3b82f6;
    }
    
    .btn-view:hover {
        background: #3b82f6;
        color: white;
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
    
    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
        border-color: #ef4444;
    }
    
    .btn-delete:hover {
        background: #ef4444;
        color: white;
    }
    
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }
    
    .empty-icon {
        width: 80px;
        height: 80px;
        background: #f3f4f6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
    }
    
    .empty-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }
    
    .empty-text {
        color: #6b7280;
        font-size: 0.9375rem;
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
        }
        
        .search-section {
            padding: 1rem;
        }
        
        .action-buttons {
            flex-direction: column;
            align-items: stretch;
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
            <x-breadcrumb :items="[['label' => 'Admin', 'url' => route('admin.index')], ['label' => 'Employment History']]" />
            <h1>💼 Employment History</h1>
            <p>Track staff employment records, promotions, and department transfers</p>
        </div>
        @can('create', App\Models\EmploymentHistory::class)
            <a href="{{ route('admin.employment-history.create') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-bold rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add Employment Record</span>
            </a>
        @endcan
    </div>
</div>

<!-- Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $employments->total() }}</div>
        <div class="stat-label">Total Records</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $employments->where('end_date', null)->count() }}</div>
        <div class="stat-label">Active Records</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $employments->where('employment_type', 'Full Time')->count() }}</div>
        <div class="stat-label">Full-Time Staff</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $employments->unique('staff_profile_id')->count() }}</div>
        <div class="stat-label">Staff Members</div>
    </div>
</div>

<!-- Search Section -->
<div class="search-section">
    <form method="GET" action="{{ route('admin.employment-history.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}"
               placeholder="Search by staff name, position, department..."
               class="search-input"
               style="flex: 1; max-width: 400px;">
        
        <select name="employment_type" class="filter-select">
            <option value="">All Types</option>
            @foreach(\App\Enums\EmploymentType::cases() as $type)
                <option value="{{ $type->value }}" {{ request('employment_type') === $type->value ? 'selected' : '' }}>
                    {{ $type->value }}
                </option>
            @endforeach
        </select>
        
        <select name="department_id" class="filter-select" style="max-width: 200px;">
            <option value="">All Departments</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        
        <select name="staff_profile_id" class="filter-select" style="max-width: 200px;">
            <option value="">All Staff</option>
            @foreach($staffProfiles as $staff)
                <option value="{{ $staff->id }}" {{ request('staff_profile_id') == $staff->id ? 'selected' : '' }}>
                    {{ $staff->full_name }}
                </option>
            @endforeach
        </select>
        
        <select name="status" class="filter-select">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Ended</option>
        </select>
        
        <button type="submit" class="btn-search">
            🔍 Search
        </button>
        @if(request()->hasAny(['search', 'employment_type', 'department_id', 'staff_profile_id', 'status']))
            <a href="{{ route('admin.employment-history.index') }}" class="btn-clear">
                Clear
            </a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="table-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Staff Member</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Type</th>
                    <th>Grade</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employments as $employment)
                    <tr>
                        <td>
                            <a href="{{ route('admin.staff-profiles.show', $employment->staffProfile) }}" class="staff-name">
                                {{ $employment->staffProfile->full_name }}
                            </a>
                            <div style="font-size: 0.875rem; color: #6b7280;">
                                {{ $employment->staffProfile->staff_id_number }}
                            </div>
                        </td>
                        <td>
                            <div class="position-name">{{ $employment->position }}</div>
                            @if($employment->employment_grade)
                                <div class="department-name">{{ $employment->employment_grade }}</div>
                            @endif
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $employment->department->name }}</span>
                        </td>
                        <td>
                            <span class="type-badge type-{{ strtolower(str_replace(' ', '-', $employment->employment_type->value)) }}">
                                {{ $employment->employment_type->value }}
                            </span>
                        </td>
                        <td>
                            @if($employment->salary_grade)
                                <span style="font-weight: 600;">{{ $employment->salary_grade }}</span>
                            @else
                                <span style="color: #9ca3af;">N/A</span>
                            @endif
                        </td>
                        <td>
                            <span style="font-weight: 700; color: #003366;">
                                {{ $employment->start_date->format('d M Y') }}
                            </span>
                        </td>
                        <td>
                            @if($employment->end_date)
                                <span style="font-weight: 600;">
                                    {{ $employment->end_date->format('d M Y') }}
                                </span>
                            @else
                                <span style="color: #10b981; font-weight: 700;">
                                    Current
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($employment->isActive())
                                <span class="status-badge status-active">
                                    ✓ Active
                                </span>
                            @else
                                <span class="status-badge status-ended">
                                    ⊗ Ended
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                @can('view', $employment)
                                    <a href="{{ route('admin.employment-history.show', $employment) }}" class="btn-action btn-view">
                                        👁️ View
                                    </a>
                                @endcan
                                @can('update', $employment)
                                    <a href="{{ route('admin.employment-history.edit', $employment) }}" class="btn-action btn-edit">
                                        ✏️ Edit
                                    </a>
                                @endcan
                                @can('delete', $employment)
                                    <form method="POST" action="{{ route('admin.employment-history.destroy', $employment) }}"
                                          onsubmit="return confirm('Delete this employment record? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <div class="empty-icon">💼</div>
                                <h3 class="empty-title">No Employment Records Found</h3>
                                <p class="empty-text">No employment history records have been created yet</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($employments->hasPages())
    <div style="margin-top: 2rem;">
        {{ $employments->links() }}
    </div>
@endif
@endsection
