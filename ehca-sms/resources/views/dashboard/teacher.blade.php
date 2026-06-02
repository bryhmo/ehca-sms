@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<style>
    .teacher-header {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(249,115,22,0.2);
        position: relative;
        overflow: hidden;
    }
    
    .teacher-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .welcome-content {
        position: relative;
        z-index: 2;
    }
    
    .welcome-content h1 {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .welcome-content p {
        font-size: 1.125rem;
        opacity: 0.95;
    }
    
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border-left: 4px solid;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 150px;
        height: 150px;
        background: currentColor;
        opacity: 0.05;
        border-radius: 50%;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    
    .stat-card.orange { border-color: #f97316; color: #f97316; }
    .stat-card.blue { border-color: #3b82f6; color: #3b82f6; }
    .stat-card.green { border-color: #10b981; color: #10b981; }
    .stat-card.purple { border-color: #8b5cf6; color: #8b5cf6; }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
        font-size: 1.75rem;
        position: relative;
        z-index: 2;
    }
    
    .stat-card.orange .stat-icon { background: #ffedd5; }
    .stat-card.blue .stat-icon { background: #eff6ff; }
    .stat-card.green .stat-icon { background: #d1fae5; }
    .stat-card.purple .stat-icon { background: #f5f3ff; }
    
    .stat-value {
        font-size: 2.5rem;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }
    
    .stat-label {
        font-size: 0.9375rem;
        color: #6b7280;
        font-weight: 600;
        position: relative;
        z-index: 2;
    }
    
    .session-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .session-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .session-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }
    
    .session-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #f97316;
    }
    
    .session-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }
    
    .info-item {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
    }
    
    .info-label {
        font-size: 0.75rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }
    
    .info-value {
        font-size: 1.125rem;
        font-weight: 800;
        color: #1f2937;
    }
    
    .assignments-section {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .assignment-item {
        padding: 1.25rem;
        background: #f8f9fa;
        border-radius: 12px;
        margin-bottom: 1rem;
        border-left: 4px solid #f97316;
    }
    
    .assignment-item:last-child {
        margin-bottom: 0;
    }
    
    .assignment-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 0.5rem;
    }
    
    .assignment-subject {
        font-size: 1rem;
        font-weight: 800;
        color: #1f2937;
    }
    
    .assignment-class {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 600;
    }
    
    .empty-state {
        padding: 3rem 2rem;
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
    
    .coming-soon {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 16px;
        padding: 2.5rem 2rem;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border: 2px dashed #d1d5db;
        margin-bottom: 2rem;
    }
    
    .coming-soon-icon {
        width: 70px;
        height: 70px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .coming-soon h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }
    
    .coming-soon p {
        font-size: 0.9375rem;
        color: #6b7280;
        max-width: 500px;
        margin: 0 auto;
    }
    
    @media (max-width: 768px) {
        .teacher-header {
            padding: 1.5rem;
        }
        
        .welcome-content h1 {
            font-size: 1.5rem;
        }
        
        .stat-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Teacher Header -->
<div class="teacher-header">
    <div class="welcome-content">
        <h1>👋 Welcome, {{ auth()->user()->name }}!</h1>
        <p>Teacher Dashboard</p>
    </div>
</div>

<!-- Statistics -->
@php
    $teacherSubjects = \App\Models\ClassArmSubject::where('teacher_user_id', auth()->id())->get();
    $uniqueSubjects = $teacherSubjects->pluck('subject_id')->unique()->count();
    $uniqueClasses = $teacherSubjects->pluck('class_arm_id')->unique()->count();
    $classTeacherAssignments = \App\Models\ClassArmTeacher::where('teacher_user_id', auth()->id())->count();
@endphp

<div class="stat-grid">
    <div class="stat-card orange">
        <div class="stat-icon">📚</div>
        <div class="stat-value">{{ $uniqueSubjects }}</div>
        <div class="stat-label">Subjects Teaching</div>
    </div>
    
    <div class="stat-card blue">
        <div class="stat-icon">🏫</div>
        <div class="stat-value">{{ $uniqueClasses }}</div>
        <div class="stat-label">Classes Assigned</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">👨‍🏫</div>
        <div class="stat-value">{{ $classTeacherAssignments }}</div>
        <div class="stat-label">Class Teacher For</div>
    </div>
    
    <div class="stat-card purple">
        <div class="stat-icon">📖</div>
        <div class="stat-value">{{ $teacherSubjects->count() }}</div>
        <div class="stat-label">Total Assignments</div>
    </div>
</div>

<!-- Active Session Info -->
<div class="session-card">
    <div class="session-header">
        <div class="session-icon">📆</div>
        <h2 class="session-title">Current Academic Period</h2>
    </div>
    
    @php
        $activeSession = \App\Models\AcademicSession::where('is_active', true)->first();
        $activeTerm = \App\Models\Term::where('is_active', true)->first();
    @endphp
    
    @if($activeSession && $activeTerm)
        <div class="session-info">
            <div class="info-item">
                <div class="info-label">Active Session</div>
                <div class="info-value">{{ $activeSession->label }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Current Term</div>
                <div class="info-value">{{ $activeTerm->name->value ?? $activeTerm->name }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Term Period</div>
                <div class="info-value" style="font-size: 0.9375rem;">
                    {{ $activeTerm->opening_date->format('d M Y') }} — {{ $activeTerm->closing_date->format('d M Y') }}
                </div>
            </div>
        </div>
    @else
        <div style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; background: #fef3c7; border-radius: 12px; border-left: 4px solid #FFB81C;">
            <svg style="width: 24px; height: 24px; color: #d97706; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <p style="font-weight: 700; color: #92400e; margin-bottom: 0.25rem;">⚠️ No Active Session or Term</p>
                <p style="font-size: 0.875rem; color: #b45309;">Please contact the administrator to activate a session and term.</p>
            </div>
        </div>
    @endif
</div>

<!-- My Teaching Assignments -->
<div class="assignments-section">
    <div class="session-header">
        <div class="session-icon">📖</div>
        <h2 class="session-title">My Teaching Assignments</h2>
    </div>
    
    @if($teacherSubjects->count() > 0)
        @foreach($teacherSubjects as $assignment)
            <div class="assignment-item">
                <div class="assignment-header">
                    <div>
                        <div class="assignment-subject">{{ $assignment->subject->name }}</div>
                        <div class="assignment-class">{{ $assignment->classArm->schoolClass->name->value }}{{ $assignment->classArm->arm->name->value }}</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase; font-weight: 700;">Code</div>
                        <div style="font-family: 'Courier New', monospace; font-weight: 700; color: #1f2937;">{{ $assignment->subject->code }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h3 class="empty-title">No Teaching Assignments Yet</h3>
            <p class="empty-text">You haven't been assigned to teach any subjects yet. Please contact the academic office.</p>
        </div>
    @endif
</div>

<!-- Coming Soon Section -->
<div class="coming-soon">
    <div class="coming-soon-icon">🚧</div>
    <h3>More Features Coming Soon</h3>
    <p>
        Attendance recording, score entry, student remarks, and class management features will be available in Phase 3.
    </p>
</div>

<!-- System Info -->
<div class="session-card">
    <div class="session-header">
        <div class="session-icon">ℹ️</div>
        <h2 class="session-title">Your Information</h2>
    </div>
    
    <div class="session-info">
        <div class="info-item">
            <div class="info-label">Your Role</div>
            <div class="info-value" style="font-size: 1rem;">
                <x-role-badge :role="'teacher'" />
            </div>
        </div>
        <div class="info-item">
            <div class="info-label">Last Login</div>
            <div class="info-value" style="font-size: 0.9375rem;">
                {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : 'First login' }}
            </div>
        </div>
        <div class="info-item">
            <div class="info-label">Status</div>
            <div class="info-value" style="font-size: 0.9375rem; color: #10b981;">
                ✓ Active Teacher
            </div>
        </div>
    </div>
</div>
@endsection
