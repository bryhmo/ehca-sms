@extends('layouts.app')

@section('title', 'Students')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(139,92,246,0.2);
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
    
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .filter-form {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto;
        gap: 1rem;
        align-items: end;
    }
    
    .filter-input, .filter-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
    }
    
    .filter-input:focus, .filter-select:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 4px rgba(139,92,246,0.1);
    }
    
    .btn-filter {
        padding: 0.875rem 1.5rem;
        background: #f3f4f6;
        color: #1f2937;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-filter:hover {
        background: #e5e7eb;
    }
    
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        overflow: hidden;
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
    
    td {
        padding: 1.25rem 1.5rem;
        color: #1f2937;
        font-size: 0.9375rem;
    }
    
    td:last-child {
        text-align: right;
    }
    
    .student-photo {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #8b5cf6;
    }
    
    .student-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 900;
        font-size: 1.125rem;
    }
    
    .student-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .student-name {
        font-weight: 700;
        color: #8b5cf6;
        font-size: 1rem;
    }
    
    .student-admission {
        font-size: 0.8125rem;
        color: #6b7280;
        font-family: 'Courier New', monospace;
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
    
    .status-graduated {
        background: #dbeafe;
        color: #1e40af;
        border: 2px solid #3b82f6;
    }
    
    .status-withdrawn {
        background: #fee2e2;
        color: #991b1b;
        border: 2px solid #ef4444;
    }
    
    .status-suspended {
        background: #fef3c7;
        color: #92400e;
        border: 2px solid #f59e0b;
    }
    
    .status-transferred {
        background: #f3f4f6;
        color: #4b5563;
        border: 2px solid #9ca3af;
    }
    
    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.5rem;
    }
    
    .btn-action {
        padding: 0.625rem 1rem;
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
        background: #eff6ff;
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
    
    @media (max-width: 1024px) {
        .filter-form {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <x-breadcrumb :items="[['label' => 'Admin', 'url' => route('admin.index')], ['label' => 'Students']]" />
            <h1>👨‍🎓 Student Management</h1>
            <p>Manage student admissions and profiles</p>
        </div>
        <a href="{{ route('admin.admissions.create') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-bold rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>New Admission</span>
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" action="{{ route('admin.admissions.index') }}" class="filter-form">
        <div>
            <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #4b5563; margin-bottom: 0.5rem;">Search</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="🔍 Search by name, admission number, or ID..."
                   class="filter-input" style="width: 100%;">
        </div>
        
        <div>
            <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #4b5563; margin-bottom: 0.5rem;">Status</label>
            <select name="status" class="filter-select" style="width: 100%;">
                <option value="">All Status</option>
                @foreach(\App\Enums\StudentStatus::cases() as $status)
                    <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                        {{ $status->value }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #4b5563; margin-bottom: 0.5rem;">Class</label>
            <select name="class_arm_id" class="filter-select" style="width: 100%;">
                <option value="">All Classes</option>
                @foreach($classArms as $classArm)
                    <option value="{{ $classArm->id }}" {{ request('class_arm_id') === $classArm->id ? 'selected' : '' }}>
                        {{ $classArm->schoolClass->name->value }}{{ $classArm->arm->name->value }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #4b5563; margin-bottom: 0.5rem;">Session</label>
            <select name="session_id" class="filter-select" style="width: 100%;">
                <option value="">All Sessions</option>
                @foreach($sessions as $session)
                    <option value="{{ $session->id }}" {{ request('session_id') === $session->id ? 'selected' : '' }}>
                        {{ $session->label }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label style="display: block; font-size: 0.875rem; font-weight: 600; color: transparent; margin-bottom: 0.5rem;">.</label>
            <button type="submit" class="btn-filter" style="width: 100%;">
                Filter
            </button>
        </div>
    </form>
    
    @if(request()->hasAny(['search', 'status', 'class_arm_id', 'session_id']))
        <div style="margin-top: 1rem;">
            <a href="{{ route('admin.admissions.index') }}" style="color: #6b7280; font-size: 0.875rem; text-decoration: underline;">
                Clear all filters
            </a>
        </div>
    @endif
</div>

<!-- Table -->
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Class</th>
                <th>Gender</th>
                <th>Guardian</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>
                        <div class="student-info">
                            @if($student->passport_photo)
                                <img src="{{ Storage::url($student->passport_photo) }}" alt="{{ $student->full_name }}" class="student-photo">
                            @else
                                <div class="student-avatar">
                                    {{ strtoupper(substr($student->full_name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="student-name">{{ $student->full_name }}</div>
                                <div class="student-admission">{{ $student->admission_number }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($student->currentClassAssignment)
                            <span style="font-weight: 600;">
                                {{ $student->currentClassAssignment->classArm->schoolClass->name->value }}{{ $student->currentClassAssignment->classArm->arm->name->value }}
                            </span>
                        @else
                            <span style="color: #9ca3af; font-style: italic;">Not assigned</span>
                        @endif
                    </td>
                    <td>
                        <span style="font-weight: 600;">{{ $student->gender->value }}</span>
                    </td>
                    <td>
                        @if($student->guardian)
                            <div style="font-weight: 600;">{{ $student->guardian->guardian_name }}</div>
                            <div style="font-size: 0.8125rem; color: #6b7280;">{{ $student->guardian->guardian_phone }}</div>
                        @else
                            <span style="color: #9ca3af; font-style: italic;">No guardian</span>
                        @endif
                    </td>
                    <td>
                        <span class="status-badge status-{{ strtolower($student->status->value) }}">
                            {{ $student->status->value }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.admissions.show', $student) }}" class="btn-action btn-view">
                                👁️ View
                            </a>
                            <a href="{{ route('admin.admissions.edit', $student) }}" class="btn-action btn-edit">
                                ✏️ Edit
                            </a>
                            <form method="POST" action="{{ route('admin.admissions.destroy', $student) }}"
                                  onsubmit="return confirm('Delete student {{ $student->full_name }}? This cannot be undone.')">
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
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon">👨‍🎓</div>
                            <h3 class="empty-title">No Students Found</h3>
                            <p class="empty-text">
                                @if(request()->hasAny(['search', 'status', 'class_arm_id', 'session_id']))
                                    No students match your search criteria. Try adjusting your filters.
                                @else
                                    Get started by admitting your first student.
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if($students->hasPages())
    <div style="margin-top: 2rem;">
        {{ $students->links() }}
    </div>
@endif
@endsection
