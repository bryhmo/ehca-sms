@extends('layouts.app')

@section('title', 'Subject Assignments')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(245,158,11,0.2);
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
    
    .assign-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    
    .card-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .card-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .form-label {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .form-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
        background: white;
    }
    
    .form-select:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.1);
    }
    
    .form-select.error {
        border-color: #ef4444;
        background: #fef2f2;
    }
    
    .error-message {
        margin-top: 0.5rem;
        font-size: 0.8125rem;
        color: #ef4444;
        font-weight: 600;
    }
    
    .btn-assign {
        padding: 1rem 2.5rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        font-weight: 800;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(16,185,129,0.3);
        font-size: 0.9375rem;
    }
    
    .btn-assign:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16,185,129,0.4);
    }
    
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .filter-grid {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .filter-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        min-width: 200px;
        transition: all 0.3s;
    }
    
    .filter-select:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.1);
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
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    }
    
    th {
        padding: 1.25rem 1.5rem;
        text-align: left;
        font-weight: 800;
        font-size: 0.875rem;
        color: #92400e;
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
        background: #fffbeb;
    }
    
    td {
        padding: 1.25rem 1.5rem;
        color: #1f2937;
        font-size: 0.9375rem;
    }
    
    .class-name {
        font-weight: 700;
        color: #f59e0b;
        font-size: 1rem;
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
    
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }
    
    .empty-icon {
        width: 80px;
        height: 80px;
        background: #fef3c7;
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
        
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .filter-grid {
            flex-direction: column;
            align-items: stretch;
        }
        
        .filter-select {
            width: 100%;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <x-breadcrumb :items="[['label' => 'Academics', 'url' => route('academic.index')], ['label' => 'Subject Assignments']]" />
    <h1>📚 Subject Assignments</h1>
    <p>Assign subjects to class-arms for specific sessions and terms</p>
</div>

<!-- Assign Subject Form -->
<div class="assign-card">
    <h2 class="card-title">
        <span class="card-icon">➕</span>
        Assign Subject to Class Arm
    </h2>
    <form method="POST" action="{{ route('academic.class-arm-subjects.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Class Arm</label>
                <select name="class_arm_id" class="form-select @error('class_arm_id') error @enderror">
                    <option value="">Select class arm...</option>
                    @foreach($classArms as $classArm)
                        <option value="{{ $classArm->id }}" {{ old('class_arm_id') == $classArm->id ? 'selected' : '' }}>
                            {{ $classArm->schoolClass->name->value }}{{ $classArm->arm->name->value }}
                        </option>
                    @endforeach
                </select>
                @error('class_arm_id')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Subject</label>
                <select name="subject_id" class="form-select @error('subject_id') error @enderror">
                    <option value="">Select subject...</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
                @error('subject_id')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Session</label>
                <select name="academic_session_id" class="form-select @error('academic_session_id') error @enderror">
                    <option value="">Select session...</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}" {{ old('academic_session_id') == $session->id ? 'selected' : '' }}>
                            {{ $session->label }}
                        </option>
                    @endforeach
                </select>
                @error('academic_session_id')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Term</label>
                <select name="term_id" class="form-select @error('term_id') error @enderror">
                    <option value="">Select term...</option>
                    @foreach($terms as $term)
                        <option value="{{ $term->id }}" {{ old('term_id') == $term->id ? 'selected' : '' }}>
                            {{ $term->academicSession->label }} — {{ $term->name->value }}
                        </option>
                    @endforeach
                </select>
                @error('term_id')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <button type="submit" class="btn-assign">
            ✓ Assign Subject
        </button>
    </form>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" action="{{ route('academic.class-arm-subjects.index') }}" class="filter-grid">
        <select name="session_id" class="filter-select">
            <option value="">All Sessions</option>
            @foreach($sessions as $session)
                <option value="{{ $session->id }}" {{ request('session_id') == $session->id ? 'selected' : '' }}>
                    {{ $session->label }}
                </option>
            @endforeach
        </select>
        <select name="term_id" class="filter-select">
            <option value="">All Terms</option>
            @foreach($terms as $term)
                <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                    {{ $term->academicSession->label }} — {{ $term->name->value }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn-filter">
            🔍 Filter
        </button>
    </form>
</div>

<!-- Assignments Table -->
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Class Arm</th>
                <th>Subject</th>
                <th>Session</th>
                <th>Term</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $assignment)
                <tr>
                    <td>
                        <span class="class-name">
                            {{ $assignment->classArm->schoolClass->name->value }}{{ $assignment->classArm->arm->name->value }}
                        </span>
                    </td>
                    <td>
                        <span style="font-weight: 600;">{{ $assignment->subject->name }}</span>
                    </td>
                    <td>
                        {{ $assignment->academicSession->label }}
                    </td>
                    <td>
                        {{ $assignment->term->name->value }}
                    </td>
                    <td>
                        <div style="display: flex; justify-content: flex-end;">
                            <form method="POST" action="{{ route('academic.class-arm-subjects.destroy', $assignment) }}"
                                  onsubmit="return confirm('Remove this subject assignment?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-remove">
                                    🗑️ Remove
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon">📚</div>
                            <h3 style="font-size: 1.25rem; font-weight: 800; color: #1f2937; margin-bottom: 0.5rem;">No Subject Assignments Found</h3>
                            <p style="color: #6b7280; font-size: 0.9375rem;">Start by assigning subjects to class arms above</p>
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
