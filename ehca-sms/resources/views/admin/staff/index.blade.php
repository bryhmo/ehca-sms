@extends('layouts.app')

@section('title', 'Staff Profiles')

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
    
    .staff-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e5e7eb;
    }
    
    .staff-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .staff-name {
        font-weight: 700;
        color: #003366;
        font-size: 1rem;
    }
    
    .staff-id {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #eff6ff;
        color: #1e40af;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.8125rem;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.8125rem;
        font-weight: 700;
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
        padding: 0.375rem 0.875rem;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 700;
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
            <x-breadcrumb :items="[['label' => 'Admin', 'url' => route('admin.index')], ['label' => 'Staff Profiles']]" />
            <h1>👥 Staff Profiles</h1>
            <p>Manage staff members and their information</p>
        </div>
        <a href="{{ route('admin.staff-profiles.create') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-bold rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>New Staff</span>
        </a>
    </div>
</div>

<!-- Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $staffProfiles->total() }}</div>
        <div class="stat-label">Total Staff</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $staffProfiles->where('employment_status', 'Active')->count() }}</div>
        <div class="stat-label">Active Staff</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $staffProfiles->where('staff_type', 'Teaching')->count() }}</div>
        <div class="stat-label">Teaching Staff</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $staffProfiles->where('staff_type', 'Non-Teaching')->count() }}</div>
        <div class="stat-label">Non-Teaching Staff</div>
    </div>
</div>

<!-- Search Section -->
<div class="search-section">
    <form method="GET" action="{{ route('admin.staff-profiles.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}"
               placeholder="Search by name, email, or staff ID..."
               class="search-input"
               style="flex: 1; max-width: 400px;">
        
        <select name="employment_status" class="filter-select">
            <option value="">All Status</option>
            <option value="Active" {{ request('employment_status') === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="On Leave" {{ request('employment_status') === 'On Leave' ? 'selected' : '' }}>On Leave</option>
            <option value="Suspended" {{ request('employment_status') === 'Suspended' ? 'selected' : '' }}>Suspended</option>
            <option value="Retired" {{ request('employment_status') === 'Retired' ? 'selected' : '' }}>Retired</option>
            <option value="Resigned" {{ request('employment_status') === 'Resigned' ? 'selected' : '' }}>Resigned</option>
        </select>
        
        <select name="staff_type" class="filter-select">
            <option value="">All Types</option>
            <option value="Teaching" {{ request('staff_type') === 'Teaching' ? 'selected' : '' }}>Teaching</option>
            <option value="Non-Teaching" {{ request('staff_type') === 'Non-Teaching' ? 'selected' : '' }}>Non-Teaching</option>
            <option value="Administrative" {{ request('staff_type') === 'Administrative' ? 'selected' : '' }}>Administrative</option>
        </select>
        
        <select name="department_id" class="filter-select">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>
        
        <button type="submit" class="btn-search">
            🔍 Search
        </button>
        @if(request('search') || request('employment_status') || request('staff_type') || request('department_id'))
            <a href="{{ route('admin.staff-profiles.index') }}" class="btn-clear">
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
                    <th>Staff</th>
                    <th>Staff ID</th>
                    <th>Designation</th>
                    <th>Department</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffProfiles as $staff)
                    <tr>
                        <td>
                            <div class="staff-info">
                                @if($staff->passport_photo)
                                    <img src="{{ asset('storage/' . $staff->passport_photo) }}" alt="{{ $staff->full_name }}" class="staff-avatar">
                                @else
                                    <div class="staff-avatar" style="background: #e5e7eb; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #6b7280;">
                                        {{ substr($staff->first_name, 0, 1) }}{{ substr($staff->last_name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="staff-name">{{ $staff->full_name }}</div>
                                    <div style="font-size: 0.875rem; color: #6b7280;">{{ $staff->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="staff-id">{{ $staff->staff_id_number }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $staff->designation }}</span>
                        </td>
                        <td>
                            @if($staff->department)
                                {{ $staff->department->name }}
                            @else
                                <span style="color: #9ca3af;">N/A</span>
                            @endif
                        </td>
                        <td>
                            <span class="type-badge type-{{ strtolower(str_replace(' ', '-', $staff->staff_type->value)) }}">
                                {{ $staff->staff_type->value }}
                            </span>
                        </td>
                        <td>
                            @if($staff->employment_status->value === 'Active')
                                <span class="status-badge status-active">
                                    Active
                                </span>
                            @elseif($staff->employment_status->value === 'On Leave')
                                <span class="status-badge status-on-leave">
                                    On Leave
                                </span>
                            @else
                                <span class="status-badge status-suspended">
                                    {{ $staff->employment_status->value }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.staff-profiles.show', $staff) }}" class="btn-action btn-view">
                                    👁️ View
                                </a>
                                <a href="{{ route('admin.staff-profiles.edit', $staff) }}" class="btn-action btn-edit">
                                    ✏️ Edit
                                </a>
                                <form method="POST" action="{{ route('admin.staff-profiles.destroy', $staff) }}"
                                      onsubmit="return confirm('Delete staff {{ $staff->full_name }}? This will also delete their user account.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon">👥</div>
                                <h3 class="empty-title">No Staff Profiles Found</h3>
                                <p class="empty-text">Get started by adding your first staff member</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($staffProfiles->hasPages())
    <div style="margin-top: 2rem;">
        {{ $staffProfiles->links() }}
    </div>
@endif
@endsection
