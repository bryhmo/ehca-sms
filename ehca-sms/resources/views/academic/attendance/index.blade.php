@extends('layouts.app')

@section('title', 'Attendance Management')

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
    
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .form-label {
        font-size: 0.8125rem;
        font-weight: 700;
        color: #1f2937;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .form-input, .form-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
    }
    
    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: #003366;
        box-shadow: 0 0 0 4px rgba(0,51,102,0.1);
    }
    
    .btn-filter {
        padding: 0.875rem 1.5rem;
        background: #003366;
        color: white;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-filter:hover {
        background: #004080;
    }
    
    .btn-clear {
        padding: 0.875rem 1.5rem;
        background: #f3f4f6;
        color: #1f2937;
        font-weight: 600;
        border-radius: 12px;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        transition: all 0.3s;
    }
    
    .btn-clear:hover {
        background: #e5e7eb;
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
    
    .student-name {
        font-weight: 700;
        color: #003366;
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
    
    .status-present {
        background: #d1fae5;
        color: #065f46;
        border: 2px solid #10b981;
    }
    
    .status-absent {
        background: #fee2e2;
        color: #991b1b;
        border: 2px solid #ef4444;
    }
    
    .status-late {
        background: #fef3c7;
        color: #92400e;
        border: 2px solid #f59e0b;
    }
    
    .status-excused {
        background: #dbeafe;
        color: #1e40af;
        border: 2px solid #3b82f6;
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
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }
        
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <x-breadcrumb :items="[['label' => 'Academic', 'url' => route('dashboard')], ['label' => 'Attendance']]" />
            <h1>📋 Attendance Management</h1>
            <p>View and manage student attendance records</p>
        </div>
        <a href="{{ route('academic.attendance.create') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-bold rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Record Attendance</span>
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" action="{{ route('academic.attendance.index') }}">
        <div class="filter-grid">
            <div class="form-group">
                <label class="form-label">Class Arm</label>
                <select name="class_arm_id" class="form-select">
                    <option value="">All Classes</option>
                    @foreach($classArms as $classArm)
                        <option value="{{ $classArm->id }}" {{ request('class_arm_id') == $classArm->id ? 'selected' : '' }}>
                            {{ $classArm->schoolClass->name->value }} {{ $classArm->arm->name->value }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Date</label>
                <input type="date" name="date" value="{{ request('date') }}" class="form-input">
            </div>
            
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="Present" {{ request('status') == 'Present' ? 'selected' : '' }}>Present</option>
                    <option value="Absent" {{ request('status') == 'Absent' ? 'selected' : '' }}>Absent</option>
                    <option value="Late" {{ request('status') == 'Late' ? 'selected' : '' }}>Late</option>
                    <option value="Excused" {{ request('status') == 'Excused' ? 'selected' : '' }}>Excused</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Session</label>
                <select name="academic_session_id" class="form-select">
                    <option value="">All Sessions</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}" {{ request('academic_session_id') == $session->id ? 'selected' : '' }}>
                            {{ $session->label }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Term</label>
                <select name="term_id" class="form-select">
                    <option value="">All Terms</option>
                    @foreach($terms as $term)
                        <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                            {{ $term->academicSession->label }} - {{ $term->name->value }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 1rem;">
            <button type="submit" class="btn-filter">
                🔍 Filter
            </button>
            @if(request()->hasAny(['class_arm_id', 'date', 'status', 'academic_session_id', 'term_id']))
                <a href="{{ route('academic.attendance.index') }}" class="btn-clear">
                    Clear Filters
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Table -->
<div class="table-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Admission No.</th>
                    <th>Class</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Recorded By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendanceRecords as $record)
                    <tr>
                        <td>
                            <span class="student-name">{{ $record->student->full_name }}</span>
                        </td>
                        <td>{{ $record->student->admission_number }}</td>
                        <td>
                            {{ $record->classArm->schoolClass->name->value }} {{ $record->classArm->arm->name->value }}
                        </td>
                        <td>{{ \Carbon\Carbon::parse($record->date)->format('d M Y') }}</td>
                        <td>
                            @php
                                $statusClass = match($record->status->value) {
                                    'Present' => 'status-present',
                                    'Absent' => 'status-absent',
                                    'Late' => 'status-late',
                                    'Excused' => 'status-excused',
                                    default => 'status-present'
                                };
                                $statusIcon = match($record->status->value) {
                                    'Present' => '✓',
                                    'Absent' => '✗',
                                    'Late' => '⏰',
                                    'Excused' => 'ℹ️',
                                    default => '✓'
                                };
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                {{ $statusIcon }} {{ $record->status->value }}
                            </span>
                        </td>
                        <td>{{ $record->recorder->name ?? 'N/A' }}</td>
                        <td>
                            @can('delete', $record)
                                <form method="POST" action="{{ route('academic.attendance.destroy', $record) }}"
                                      onsubmit="return confirm('Delete this attendance record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">
                                        🗑️ Delete
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon">📋</div>
                                <h3 style="font-size: 1.25rem; font-weight: 800; color: #1f2937; margin-bottom: 0.5rem;">
                                    No Attendance Records Found
                                </h3>
                                <p style="color: #6b7280; font-size: 0.9375rem;">
                                    @if(request()->hasAny(['class_arm_id', 'date', 'status', 'academic_session_id', 'term_id']))
                                        Try adjusting your filters or clear them to see all records
                                    @else
                                        Start recording attendance by clicking "Record Attendance" above
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($attendanceRecords->hasPages())
    <div style="margin-top: 2rem;">
        {{ $attendanceRecords->links() }}
    </div>
@endif
@endsection
