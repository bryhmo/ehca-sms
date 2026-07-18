@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    .admin-header {
        background: linear-gradient(135deg, #003366 0%, #004080 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,51,102,0.2);
        position: relative;
        overflow: hidden;
    }
    
    .admin-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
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
    }
    
    .welcome-content p {
        font-size: 1.125rem;
        opacity: 0.9;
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
    
    .stat-card.blue { border-color: #003366; color: #003366; }
    .stat-card.gold { border-color: #FFB81C; color: #FFB81C; }
    .stat-card.red { border-color: #CC0000; color: #CC0000; }
    .stat-card.green { border-color: #10b981; color: #10b981; }
    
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
    
    .stat-card.blue .stat-icon { background: #eff6ff; }
    .stat-card.gold .stat-icon { background: #fef3c7; }
    .stat-card.red .stat-icon { background: #fee2e2; }
    .stat-card.green .stat-icon { background: #d1fae5; }
    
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
        background: linear-gradient(135deg, #003366 0%, #004080 100%);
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
        color: #003366;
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
    
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .action-card {
        background: white;
        border-radius: 16px;
        padding: 1.75rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        text-decoration: none;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }
    
    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    
    .action-icon {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .action-content h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .action-content p {
        font-size: 0.8125rem;
        color: #6b7280;
    }
    
    @media (max-width: 768px) {
        .admin-header {
            padding: 1.5rem;
        }
        
        .welcome-content h1 {
            font-size: 1.5rem;
        }
        
        .stat-grid, .quick-actions {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Admin Header -->
<div class="admin-header">
    <div class="welcome-content">
        <h1>👋 Welcome back, {{ auth()->user()->name }}!</h1>
        <p>Here's your administrative overview for today</p>
    </div>
</div>

<!-- Statistics -->
<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-icon">🎓</div>
        <div class="stat-value">{{ \App\Models\AcademicSession::count() }}</div>
        <div class="stat-label">Academic Sessions</div>
    </div>
    
    <div class="stat-card gold">
        <div class="stat-icon">📚</div>
        <div class="stat-value">{{ \App\Models\Subject::count() }}</div>
        <div class="stat-label">Total Subjects</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">🏫</div>
        <div class="stat-value">{{ \App\Models\ClassArm::count() }}</div>
        <div class="stat-label">Class Arms</div>
    </div>
    
    <div class="stat-card red">
        <div class="stat-icon">📅</div>
        <div class="stat-value">{{ \App\Models\Term::count() }}</div>
        <div class="stat-label">Terms Configured</div>
    </div>
</div>

<!-- Student Status Statistics -->
@php
    $statusStats = app(\App\Services\StudentStatusService::class)->getStatusStatistics();
@endphp

<div style="margin-top: 2rem; margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: #003366; margin-bottom: 1.5rem;">Student Status Overview</h2>
</div>

<div class="stat-grid">
    <div class="stat-card green">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $statusStats['active'] }}</div>
        <div class="stat-label">Active Students</div>
    </div>
    
    <div class="stat-card gold">
        <div class="stat-icon">⏸️</div>
        <div class="stat-value">{{ $statusStats['suspended'] }}</div>
        <div class="stat-label">Suspended Students</div>
    </div>
    
    <div class="stat-card red">
        <div class="stat-icon">❌</div>
        <div class="stat-value">{{ $statusStats['withdrawn'] }}</div>
        <div class="stat-label">Withdrawn Students</div>
    </div>
    
    <div class="stat-card blue">
        <div class="stat-icon">🎓</div>
        <div class="stat-value">{{ $statusStats['graduated'] }}</div>
        <div class="stat-label">Graduated Students</div>
    </div>
    
    <div class="stat-card blue">
        <div class="stat-icon">🔄</div>
        <div class="stat-value">{{ $statusStats['transferred'] }}</div>
        <div class="stat-label">Transferred Students</div>
    </div>
</div>

<!-- Transfer & Promotion Statistics -->
<div style="margin-top: 2rem; margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: #003366; margin-bottom: 1.5rem;">Academic Progress</h2>
</div>

<div class="stat-grid">
    <div class="stat-card green">
        <div class="stat-icon">🔀</div>
        <div class="stat-value">{{ $transferStats['this_session'] ?? 0 }}</div>
        <div class="stat-label">Transfers This Session</div>
    </div>
    
    <div class="stat-card blue">
        <div class="stat-icon">⬆️</div>
        <div class="stat-value">{{ $promotionStats['promoted'] ?? 0 }}</div>
        <div class="stat-label">Promoted Students</div>
    </div>
    
    <div class="stat-card gold">
        <div class="stat-icon">🔁</div>
        <div class="stat-value">{{ $promotionStats['repeated'] ?? 0 }}</div>
        <div class="stat-label">Repeated Students</div>
    </div>
    
    <div class="stat-card blue">
        <div class="stat-icon">🎓</div>
        <div class="stat-value">{{ $promotionStats['graduated'] ?? 0 }}</div>
        <div class="stat-label">Graduated This Session</div>
    </div>
</div>

<!-- Staff Statistics -->
<div style="margin-top: 2rem; margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: #003366; margin-bottom: 1.5rem;">Staff Overview</h2>
</div>

<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-icon">👥</div>
        <div class="stat-value">{{ $staffStats['total_staff'] ?? 0 }}</div>
        <div class="stat-label">Total Staff</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $staffStats['active_staff'] ?? 0 }}</div>
        <div class="stat-label">Active Staff</div>
    </div>
    
    <div class="stat-card gold">
        <div class="stat-icon">👨‍🏫</div>
        <div class="stat-value">{{ $staffStats['teaching_staff'] ?? 0 }}</div>
        <div class="stat-label">Teaching Staff</div>
    </div>
    
    <div class="stat-card red">
        <div class="stat-icon">👔</div>
        <div class="stat-value">{{ $staffStats['non_teaching_staff'] ?? 0 }}</div>
        <div class="stat-label">Non-Teaching Staff</div>
    </div>
</div>

<!-- Employment Statistics -->
<div style="margin-top: 2rem; margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: #003366; margin-bottom: 1.5rem;">Employment Overview</h2>
</div>

<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-icon">💼</div>
        <div class="stat-value">{{ $employmentStats['total_records'] ?? 0 }}</div>
        <div class="stat-label">Total Employment Records</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $employmentStats['active_records'] ?? 0 }}</div>
        <div class="stat-label">Active Employees</div>
    </div>
    
    <div class="stat-card gold">
        <div class="stat-icon">🕐</div>
        <div class="stat-value">{{ $employmentStats['full_time'] ?? 0 }}</div>
        <div class="stat-label">Full-Time Employees</div>
    </div>
    
    <div class="stat-card red">
        <div class="stat-icon">📝</div>
        <div class="stat-value">{{ $employmentStats['contract'] ?? 0 }}</div>
        <div class="stat-label">Contract Employees</div>
    </div>
</div>

<!-- Attendance Statistics -->
@if(isset($attendanceStats))
<div style="margin-top: 2rem; margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: #003366; margin-bottom: 1.5rem;">📊 Today's Attendance Overview</h2>
</div>

<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-icon">📋</div>
        <div class="stat-value">{{ $attendanceStats['attendance_rate'] }}%</div>
        <div class="stat-label">Today's Attendance Rate</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $attendanceStats['today_present'] ?? 0 }}</div>
        <div class="stat-label">Students Present Today</div>
    </div>
    
    <div class="stat-card red">
        <div class="stat-icon">❌</div>
        <div class="stat-value">{{ $attendanceStats['today_absent'] ?? 0 }}</div>
        <div class="stat-label">Students Absent Today</div>
    </div>
    
    <div class="stat-card gold">
        <div class="stat-icon">⏰</div>
        <div class="stat-value">{{ $attendanceStats['today_late'] ?? 0 }}</div>
        <div class="stat-label">Students Late Today</div>
    </div>
    
    <div class="stat-card blue">
        <div class="stat-icon">ℹ️</div>
        <div class="stat-value">{{ $attendanceStats['today_excused'] ?? 0 }}</div>
        <div class="stat-label">Students Excused Today</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">📈</div>
        <div class="stat-value">{{ $attendanceStats['weekly_rate'] }}%</div>
        <div class="stat-label">Weekly Attendance Rate</div>
    </div>
</div>

@if($attendanceStats['by_class']->isNotEmpty())
<div style="margin-top: 2rem;">
    <div class="session-card">
        <div class="session-header">
            <div class="session-icon">🏫</div>
            <h2 class="session-title">Attendance by Class (Today)</h2>
        </div>
        
        <div style="display: grid; gap: 1rem;">
            @foreach($attendanceStats['by_class'] as $classData)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f8f9fa; border-radius: 12px;">
                    <div>
                        <span style="font-weight: 700; color: #003366; font-size: 1rem;">{{ $classData['class'] }}</span>
                        <span style="font-size: 0.875rem; color: #6b7280; margin-left: 1rem;">
                            {{ $classData['present'] }}/{{ $classData['total'] }} students
                        </span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 120px; height: 8px; background: #e5e7eb; border-radius: 50px; overflow: hidden;">
                            <div style="width: {{ $classData['rate'] }}%; height: 100%; background: {{ $classData['rate'] >= 90 ? '#10b981' : ($classData['rate'] >= 75 ? '#3b82f6' : '#f59e0b') }}; transition: width 0.3s;"></div>
                        </div>
                        <span style="font-weight: 700; color: #003366; font-size: 1rem; min-width: 50px; text-align: right;">
                            {{ $classData['rate'] }}%
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endif

<!-- Examination Statistics -->
@if(isset($examinationStats))
<div style="margin-top: 2rem; margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: #003366; margin-bottom: 1.5rem;">📝 Examination Management</h2>
</div>

<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-icon">📝</div>
        <div class="stat-value">{{ $examinationStats['total_examinations'] }}</div>
        <div class="stat-label">Total Examinations</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $examinationStats['published_examinations'] }}</div>
        <div class="stat-label">Published Examinations</div>
    </div>
    
    <div class="stat-card gold">
        <div class="stat-icon">📋</div>
        <div class="stat-value">{{ $examinationStats['total_schedules'] }}</div>
        <div class="stat-label">Total Schedules</div>
    </div>
    
    <div class="stat-card red">
        <div class="stat-icon">⚙️</div>
        <div class="stat-value">{{ $examinationStats['assessment_configurations'] }}</div>
        <div class="stat-label">Assessment Configurations</div>
    </div>
</div>

@if($examinationStats['upcoming_exams']->isNotEmpty())
<div style="margin-top: 2rem;">
    <div class="session-card">
        <div class="session-header">
            <div class="session-icon">📅</div>
            <h2 class="session-title">Upcoming Examinations</h2>
        </div>
        
        <div style="display: grid; gap: 1rem;">
            @foreach($examinationStats['upcoming_exams'] as $upcomingExam)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; background: #f8f9fa; border-radius: 12px; border-left: 4px solid #003366;">
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                            <span style="font-weight: 700; color: #003366; font-size: 1rem;">{{ $upcomingExam['exam_name'] }}</span>
                            <span style="padding: 0.25rem 0.75rem; background: #eff6ff; color: #003366; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">{{ $upcomingExam['subject'] }}</span>
                        </div>
                        <div style="display: flex; gap: 1.5rem; font-size: 0.875rem; color: #6b7280;">
                            <span style="display: flex; align-items: center; gap: 0.5rem;">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                {{ $upcomingExam['class'] }}
                            </span>
                            <span style="display: flex; align-items: center; gap: 0.5rem;">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $upcomingExam['time'] }}
                            </span>
                        </div>
                    </div>
                    <div style="text-align: right; min-width: 120px;">
                        <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Scheduled</div>
                        <div style="font-weight: 700; color: #003366; font-size: 0.9375rem;">{{ \Carbon\Carbon::parse($upcomingExam['date'])->format('d M Y') }}</div>
                        <div style="font-size: 0.75rem; color: #10b981; font-weight: 600; margin-top: 0.25rem;">{{ \Carbon\Carbon::parse($upcomingExam['date'])->diffForHumans() }}</div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid #f3f4f6; display: flex; justify-content: center;">
            <a href="{{ route('academic.examinations.index') }}" style="padding: 0.75rem 1.5rem; background: #003366; color: white; border-radius: 8px; font-size: 0.9375rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s;">
                <span>📝</span> View All Examinations
            </a>
        </div>
    </div>
</div>
@endif
@endif

<!-- Active Session Info -->
<div class="session-card">
    <div class="session-header">
        <div class="session-icon">📆</div>
        <h2 class="session-title">Current Academic Period</h2>
    </div>
    
    {{-- Debug: Remove this after testing --}}
    @php
        $debugSession = \App\Models\AcademicSession::where('is_active', true)->first();
        $debugTerm = \App\Models\Term::where('is_active', true)->first();
    @endphp
    
    @if($debugSession && $debugTerm)
        <div class="session-info">
            <div class="info-item">
                <div class="info-label">Active Session</div>
                <div class="info-value">{{ $debugSession->label }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Current Term</div>
                <div class="info-value">{{ $debugTerm->name->value ?? $debugTerm->name }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Term Period</div>
                <div class="info-value" style="font-size: 0.9375rem;">
                    {{ $debugTerm->opening_date->format('d M Y') }} — {{ $debugTerm->closing_date->format('d M Y') }}
                </div>
            </div>
        </div>
    @else
        <div style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; background: #fef3c7; border-radius: 12px; border-left: 4px solid #FFB81C;">
            <svg style="width: 24px; height: 24px; color: #d97706; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div style="flex: 1;">
                <p style="font-weight: 700; color: #92400e; margin-bottom: 0.5rem;">⚠️ No Active Session or Term Set</p>
                <p style="font-size: 0.875rem; color: #b45309; margin-bottom: 0.75rem;">
                    You have {{ \App\Models\AcademicSession::count() }} session(s) and {{ \App\Models\Term::count() }} term(s) created, but none are currently active.
                </p>
                <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                    <a href="{{ route('admin.sessions.index') }}" style="padding: 0.5rem 1rem; background: #003366; color: white; border-radius: 8px; font-size: 0.8125rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <span>📅</span> Activate Session
                    </a>
                    <a href="{{ route('admin.terms.index') }}" style="padding: 0.5rem 1rem; background: #FFB81C; color: #1f2937; border-radius: 8px; font-size: 0.8125rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <span>📋</span> Activate Term
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Quick Actions -->
<div style="margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: #003366; margin-bottom: 1.5rem;">Quick Actions</h2>
</div>

<div class="quick-actions">
    <a href="{{ route('admin.sessions.index') }}" class="action-card">
        <div class="action-icon" style="background: #eff6ff; color: #003366;">📅</div>
        <div class="action-content">
            <h3>Manage Sessions</h3>
            <p>Configure academic sessions</p>
        </div>
    </a>
    
    <a href="{{ route('admin.terms.index') }}" class="action-card">
        <div class="action-icon" style="background: #fef3c7; color: #FFB81C;">📋</div>
        <div class="action-content">
            <h3>Manage Terms</h3>
            <p>Set up term periods</p>
        </div>
    </a>
    
    <a href="{{ route('admin.classes.index') }}" class="action-card">
        <div class="action-icon" style="background: #d1fae5; color: #10b981;">🏫</div>
        <div class="action-content">
            <h3>Classes & Arms</h3>
            <p>Organize class structure</p>
        </div>
    </a>
    
    <a href="{{ route('admin.subjects.index') }}" class="action-card">
        <div class="action-icon" style="background: #fee2e2; color: #CC0000;">📚</div>
        <div class="action-content">
            <h3>Manage Subjects</h3>
            <p>Configure curriculum subjects</p>
        </div>
    </a>
    
    <a href="{{ route('admin.departments.index') }}" class="action-card">
        <div class="action-icon" style="background: #eff6ff; color: #003366;">🏢</div>
        <div class="action-content">
            <h3>Manage Departments</h3>
            <p>Organize staff departments</p>
        </div>
    </a>
    
    <a href="{{ route('admin.staff-profiles.index') }}" class="action-card">
        <div class="action-icon" style="background: #fef3c7; color: #FFB81C;">👥</div>
        <div class="action-content">
            <h3>Manage Staff</h3>
            <p>Staff profiles and assignments</p>
        </div>
    </a>
    
    @can('create', \App\Models\Examination::class)
    <a href="{{ route('academic.examinations.index') }}" class="action-card">
        <div class="action-icon" style="background: #eff6ff; color: #003366;">📝</div>
        <div class="action-content">
            <h3>Examination Management</h3>
            <p>Configure exams and schedules</p>
        </div>
    </a>
    
    <a href="{{ route('academic.assessment-configurations.index') }}" class="action-card">
        <div class="action-icon" style="background: #d1fae5; color: #10b981;">⚙️</div>
        <div class="action-content">
            <h3>Assessment Configurations</h3>
            <p>Set grading weights</p>
        </div>
    </a>
    @endcan
</div>

<!-- System Info -->
<div class="session-card">
    <div class="session-header">
        <div class="session-icon">ℹ️</div>
        <h2 class="session-title">System Information</h2>
    </div>
    
    <div class="session-info">
        <div class="info-item">
            <div class="info-label">Your Role</div>
            <div class="info-value" style="font-size: 1rem;">
                <x-role-badge :role="auth()->user()->role?->value ?? auth()->user()->getRoleNames()->first()" />
            </div>
        </div>
        <div class="info-item">
            <div class="info-label">Last Login</div>
            <div class="info-value" style="font-size: 0.9375rem;">
                {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : 'First login' }}
            </div>
        </div>
        <div class="info-item">
            <div class="info-label">System Status</div>
            <div class="info-value" style="font-size: 0.9375rem; color: #10b981;">
                ✓ All Systems Operational
            </div>
        </div>
    </div>
</div>
@endsection
