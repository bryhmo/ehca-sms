@extends('layouts.app')

@section('title', 'Teacher Subject Assignments')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(6,182,212,0.2);
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .page-header h1 {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }
    
    .page-header p {
        font-size: 1rem;
        opacity: 0.95;
        position: relative;
        z-index: 2;
    }
    
    .table-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: linear-gradient(135deg, #cffafe 0%, #a5f3fc 100%);
    }
    
    th {
        padding: 1.25rem 1.5rem;
        text-align: left;
        font-weight: 800;
        font-size: 0.875rem;
        color: #164e63;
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
        background: #ecfeff;
    }
    
    td {
        padding: 1.25rem 1.5rem;
        color: #1f2937;
        font-size: 0.9375rem;
    }
    
    .class-name {
        font-weight: 700;
        color: #06b6d4;
        font-size: 1rem;
    }
    
    .teacher-name {
        font-weight: 600;
        color: #0891b2;
    }
    
    .no-teacher {
        color: #9ca3af;
        font-style: italic;
    }
    
    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
    }
    
    .btn-assign {
        padding: 0.625rem 1.25rem;
        font-size: 0.8125rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid #3b82f6;
        background: #dbeafe;
        color: #1e40af;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-assign:hover {
        background: #3b82f6;
        color: white;
    }
    
    .btn-remove {
        padding: 0.625rem 1.25rem;
        font-size: 0.8125rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid #ef4444;
        background: #fee2e2;
        color: #991b1b;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-remove:hover {
        background: #ef4444;
        color: white;
    }
    
    .assign-form {
        margin-top: 1rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);
        border-radius: 12px;
        border: 2px solid #14b8a6;
    }
    
    .form-row {
        display: flex;
        gap: 1rem;
        align-items: flex-end;
    }
    
    .form-group {
        flex: 1;
    }
    
    .form-label {
        display: block;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .form-select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #14b8a6;
        border-radius: 10px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
        background: white;
    }
    
    .form-select:focus {
        outline: none;
        border-color: #0891b2;
        box-shadow: 0 0 0 4px rgba(6,182,212,0.1);
    }
    
    .btn-save {
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        font-weight: 800;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(16,185,129,0.3);
        font-size: 0.875rem;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16,185,129,0.4);
    }
    
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }
    
    .empty-icon {
        width: 80px;
        height: 80px;
        background: #cffafe;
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
        
        .page-header h1 {
            font-size: 1.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
            align-items: stretch;
        }
        
        .form-row {
            flex-direction: column;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <x-breadcrumb :items="[['label' => 'Academics', 'url' => route('academic.index')], ['label' => 'Teacher Assignments']]" />
    <h1>👨‍🏫 Teacher Subject Assignments</h1>
    <p>Assign teachers to subjects within class-arms for effective teaching management</p>
</div>

<!-- Assignments Table -->
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Class Arm</th>
                <th>Subject</th>
                <th>Session / Term</th>
                <th>Assigned Teacher</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $assignment)
                <tr x-data="{ showForm: false }">
                    <td>
                        <span class="class-name">
                            {{ $assignment->classArm->schoolClass->name->value }}{{ $assignment->classArm->arm->name->value }}
                        </span>
                    </td>
                    <td>
                        <span style="font-weight: 600;">{{ $assignment->subject->name }}</span>
                    </td>
                    <td>
                        <div style="font-size: 0.875rem;">
                            <div style="font-weight: 600;">{{ $assignment->academicSession->label }}</div>
                            <div style="color: #6b7280;">{{ $assignment->term->name->value }}</div>
                        </div>
                    </td>
                    <td>
                        @if($assignment->teacher)
                            <span class="teacher-name">{{ $assignment->teacher->name }}</span>
                        @else
                            <span class="no-teacher">Not assigned</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button @click="showForm = !showForm" class="btn-assign">
                                {{ $assignment->teacher ? '🔄 Change' : '➕ Assign' }}
                            </button>
                            @if($assignment->teacher)
                                <form method="POST" action="{{ route('academic.teacher-subjects.destroy', $assignment) }}"
                                      onsubmit="return confirm('Remove teacher from this subject?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-remove">
                                        🗑️ Remove
                                    </button>
                                </form>
                            @endif
                        </div>
                        
                        <!-- Assignment Form -->
                        <div x-show="showForm" 
                             x-transition
                             class="assign-form" 
                             style="display: none;">
                            <form method="POST" action="{{ route('academic.teacher-subjects.store') }}">
                                @csrf
                                <input type="hidden" name="class_arm_subject_id" value="{{ $assignment->id }}">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Select Teacher</label>
                                        <select name="teacher_user_id" class="form-select" required>
                                            <option value="">Choose a teacher...</option>
                                            @foreach($teachers as $teacher)
                                                <option value="{{ $teacher->id }}" {{ $assignment->teacher_user_id == $teacher->id ? 'selected' : '' }}>
                                                    {{ $teacher->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn-save">
                                        ✓ Save Assignment
                                    </button>
                                </div>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon">👨‍🏫</div>
                            <h3 style="font-size: 1.25rem; font-weight: 800; color: #1f2937; margin-bottom: 0.5rem;">No Subject Assignments Found</h3>
                            <p style="color: #6b7280; font-size: 0.9375rem;">First assign subjects to class arms before assigning teachers</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if($assignments->hasPages())
    <div style="margin-top: 2rem;">
        {{ $assignments->links() }}
    </div>
@endif
@endsection
