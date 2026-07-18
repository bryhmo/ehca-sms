@extends('layouts.app')

@section('title', 'Child Attendance')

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
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-left: 4px solid;
        transition: all 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    
    .stat-card.green { border-color: #10b981; }
    .stat-card.red { border-color: #ef4444; }
    .stat-card.yellow { border-color: #f59e0b; }
    .stat-card.blue { border-color: #3b82f6; }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .stat-card.green .stat-icon { background: #d1fae5; }
    .stat-card.red .stat-icon { background: #fee2e2; }
    .stat-card.yellow .stat-icon { background: #fef3c7; }
    .stat-card.blue .stat-icon { background: #dbeafe; }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 600;
    }
    
    .stat-percentage {
        font-size: 1rem;
        font-weight: 700;
        margin-top: 0.5rem;
    }
    
    .stat-card.green .stat-percentage { color: #10b981; }
    .stat-card.red .stat-percentage { color: #ef4444; }
    
    .timeline-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .card-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #003366;
    }
    
    .timeline {
        position: relative;
        padding-left: 2rem;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 0.5rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e5e7eb;
    }
    
    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
    }
    
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    
    .timeline-marker {
        position: absolute;
        left: -1.5rem;
        top: 0.25rem;
        width: 1rem;
        height: 1rem;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    
    .timeline-marker.present { background: #10b981; }
    .timeline-marker.absent { background: #ef4444; }
    .timeline-marker.late { background: #f59e0b; }
    .timeline-marker.excused { background: #3b82f6; }
    
    .timeline-content {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 12px;
    }
    
    .timeline-date {
        font-weight: 700;
        color: #003366;
        font-size: 0.9375rem;
    }
    
    .timeline-details {
        font-size: 0.8125rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.8125rem;
        font-weight: 700;
        margin-top: 0.5rem;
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
    
    .alert-info {
        background: #dbeafe;
        border-left: 4px solid #3b82f6;
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        display: flex;
        align-items: start;
        gap: 1rem;
    }
    
    .alert-info-icon {
        width: 40px;
        height: 40px;
        background: #3b82f6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <x-breadcrumb :items="[
        ['label' => 'Parent Portal', 'url' => route('parent.dashboard')], 
        ['label' => 'My Children', 'url' => route('parent.children.index')], 
        ['label' => $student->full_name, 'url' => route('parent.children.show', $student)],
        ['label' => 'Attendance']
    ]" />
    <h1>📊 Attendance Record</h1>
    <p>{{ $student->full_name }} - {{ $student->admission_number }}</p>
</div>

<!-- Info Alert -->
<div class="alert-info">
    <div class="alert-info-icon">ℹ️</div>
    <div style="flex: 1;">
        <p style="font-weight: 700; color: #1e40af; margin-bottom: 0.5rem;">
            Read-Only View
        </p>
        <p style="font-size: 0.875rem; color: #1e3a8a;">
            This is a read-only view of your child's attendance record. For any concerns or corrections, 
            please contact the class teacher or school administration.
        </p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card green">
        <div class="stat-icon">✓</div>
        <div class="stat-value">{{ $statistics['present_count'] }}</div>
        <div class="stat-label">Days Present</div>
    </div>
    
    <div class="stat-card red">
        <div class="stat-icon">✗</div>
        <div class="stat-value">{{ $statistics['absent_count'] }}</div>
        <div class="stat-label">Days Absent</div>
        @if($statistics['absent_count'] > 0)
            <div class="stat-percentage">
                {{ round(($statistics['absent_count'] / max($statistics['total_days'], 1)) * 100, 1) }}% of total
            </div>
        @endif
    </div>
    
    <div class="stat-card yellow">
        <div class="stat-icon">⏰</div>
        <div class="stat-value">{{ $statistics['late_count'] }}</div>
        <div class="stat-label">Times Late</div>
    </div>
    
    <div class="stat-card blue">
        <div class="stat-icon">ℹ️</div>
        <div class="stat-value">{{ $statistics['excused_count'] }}</div>
        <div class="stat-label">Days Excused</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">📈</div>
        <div class="stat-value">{{ $statistics['total_days'] }}</div>
        <div class="stat-label">Total Days Recorded</div>
        <div class="stat-percentage">
            {{ $statistics['attendance_rate'] }}% Attendance Rate
        </div>
    </div>
</div>

<!-- Attendance Timeline -->
<div class="timeline-card">
    <div class="card-header">
        <h2 class="card-title">Recent Attendance History</h2>
        <span style="font-size: 0.875rem; color: #6b7280;">
            Showing last {{ $attendanceRecords->count() }} records
        </span>
    </div>
    
    @if($attendanceRecords->isNotEmpty())
        <div class="timeline">
            @foreach($attendanceRecords as $record)
                @php
                    $markerClass = match($record->status->value) {
                        'Present' => 'present',
                        'Absent' => 'absent',
                        'Late' => 'late',
                        'Excused' => 'excused',
                        default => 'present'
                    };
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
                <div class="timeline-item">
                    <div class="timeline-marker {{ $markerClass }}"></div>
                    <div class="timeline-content">
                        <div class="timeline-date">
                            {{ \Carbon\Carbon::parse($record->date)->format('l, d F Y') }}
                        </div>
                        <div class="timeline-details">
                            {{ $record->classArm->schoolClass->name->value }} {{ $record->classArm->arm->name->value }} • 
                            {{ $record->academicSession->label }} • {{ $record->term->name->value }}
                        </div>
                        <span class="status-badge {{ $statusClass }}">
                            {{ $statusIcon }} {{ $record->status->value }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($attendanceRecords->hasPages())
            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid #f3f4f6;">
                {{ $attendanceRecords->links() }}
            </div>
        @endif
    @else
        <div style="padding: 4rem 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; background: #f3f4f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2.5rem;">
                📋
            </div>
            <h3 style="font-size: 1.25rem; font-weight: 800; color: #1f2937; margin-bottom: 0.5rem;">
                No Attendance Records
            </h3>
            <p style="color: #6b7280; font-size: 0.9375rem;">
                No attendance has been recorded for your child yet.
            </p>
        </div>
    @endif
</div>

<!-- Back to Profile Button -->
<div style="margin-top: 2rem; display: flex; justify-content: center;">
    <a href="{{ route('parent.children.show', $student) }}" 
       style="padding: 1rem 2rem; background: #003366; color: white; font-weight: 700; border-radius: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 0.75rem; transition: all 0.3s;">
        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Child Profile
    </a>
</div>
@endsection
