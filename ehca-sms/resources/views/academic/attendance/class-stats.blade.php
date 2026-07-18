@extends('layouts.app')

@section('title', 'Class Attendance Statistics')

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
    
    .filter-card {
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
    
    .form-input {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
    }
    
    .form-input:focus {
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
    
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .summary-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-left: 4px solid;
        transition: all 0.3s;
    }
    
    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    
    .summary-card.blue { border-color: #003366; }
    .summary-card.green { border-color: #10b981; }
    .summary-card.red { border-color: #ef4444; }
    .summary-card.yellow { border-color: #f59e0b; }
    
    .summary-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .summary-card.blue .summary-icon { background: #eff6ff; }
    .summary-card.green .summary-icon { background: #d1fae5; }
    .summary-card.red .summary-icon { background: #fee2e2; }
    .summary-card.yellow .summary-icon { background: #fef3c7; }
    
    .summary-value {
        font-size: 2rem;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .summary-label {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 600;
    }
    
    .table-card {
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
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    th {
        padding: 1rem 1.5rem;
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
        padding: 1rem 1.5rem;
        color: #1f2937;
        font-size: 0.9375rem;
    }
    
    .student-name {
        font-weight: 700;
        color: #003366;
    }
    
    .rate-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.8125rem;
        font-weight: 700;
    }
    
    .rate-excellent {
        background: #d1fae5;
        color: #065f46;
        border: 2px solid #10b981;
    }
    
    .rate-good {
        background: #dbeafe;
        color: #1e40af;
        border: 2px solid #3b82f6;
    }
    
    .rate-fair {
        background: #fef3c7;
        color: #92400e;
        border: 2px solid #f59e0b;
    }
    
    .rate-poor {
        background: #fee2e2;
        color: #991b1b;
        border: 2px solid #ef4444;
    }
    
    @media (max-width: 768px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
        
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <x-breadcrumb :items="[
        ['label' => 'Academic', 'url' => route('dashboard')], 
        ['label' => 'Attendance', 'url' => route('academic.attendance.index')], 
        ['label' => 'Class Statistics']
    ]" />
    <h1>📊 Class Attendance Statistics</h1>
    <p>{{ $classArm->schoolClass->name->value }} {{ $classArm->arm->name->value }}</p>
</div>

<!-- Date Range Filter -->
<div class="filter-card">
    <form method="GET" action="{{ route('academic.attendance.class-stats', $classArm) }}">
        <div class="filter-grid">
            <div class="form-group">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" max="{{ now()->toDateString() }}" class="form-input" required>
            </div>
            
            <div class="form-group" style="display: flex; align-items: flex-end;">
                <button type="submit" class="btn-filter" style="width: 100%;">
                    🔍 Apply Date Range
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Class Summary -->
<div class="summary-grid">
    <div class="summary-card blue">
        <div class="summary-icon">👥</div>
        <div class="summary-value">{{ $classStats['total_students'] }}</div>
        <div class="summary-label">Total Students</div>
    </div>
    
    <div class="summary-card green">
        <div class="summary-icon">✓</div>
        <div class="summary-value">{{ $classStats['total_present'] }}</div>
        <div class="summary-label">Total Present</div>
    </div>
    
    <div class="summary-card red">
        <div class="summary-icon">✗</div>
        <div class="summary-value">{{ $classStats['total_absent'] }}</div>
        <div class="summary-label">Total Absent</div>
    </div>
    
    <div class="summary-card yellow">
        <div class="summary-icon">⏰</div>
        <div class="summary-value">{{ $classStats['total_late'] }}</div>
        <div class="summary-label">Total Late</div>
    </div>
    
    <div class="summary-card blue">
        <div class="summary-icon">ℹ️</div>
        <div class="summary-value">{{ $classStats['total_excused'] }}</div>
        <div class="summary-label">Total Excused</div>
    </div>
    
    <div class="summary-card green">
        <div class="summary-icon">📈</div>
        <div class="summary-value">{{ number_format($classStats['average_attendance_rate'], 1) }}%</div>
        <div class="summary-label">Average Attendance Rate</div>
    </div>
</div>

<!-- Student Statistics Table -->
<div class="table-card">
    <div class="card-header">
        <h2 class="card-title">Student-wise Statistics</h2>
        <span style="font-size: 0.875rem; color: #6b7280;">
            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </span>
    </div>
    
    @if($statistics->isNotEmpty())
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Admission No.</th>
                        <th>Total Days</th>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Late</th>
                        <th>Excused</th>
                        <th>Attendance Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($statistics->sortByDesc('attendance_rate') as $stat)
                        <tr>
                            <td>
                                <a href="{{ route('academic.attendance.student-history', $stat['student']) }}" 
                                   class="student-name" 
                                   style="text-decoration: none;">
                                    {{ $stat['student']->full_name }}
                                </a>
                            </td>
                            <td>{{ $stat['student']->admission_number }}</td>
                            <td><strong>{{ $stat['total_days'] }}</strong></td>
                            <td style="color: #10b981; font-weight: 700;">{{ $stat['present_count'] }}</td>
                            <td style="color: #ef4444; font-weight: 700;">{{ $stat['absent_count'] }}</td>
                            <td style="color: #f59e0b; font-weight: 700;">{{ $stat['late_count'] }}</td>
                            <td style="color: #3b82f6; font-weight: 700;">{{ $stat['excused_count'] }}</td>
                            <td>
                                @php
                                    $rate = $stat['attendance_rate'];
                                    $badgeClass = match(true) {
                                        $rate >= 90 => 'rate-excellent',
                                        $rate >= 75 => 'rate-good',
                                        $rate >= 60 => 'rate-fair',
                                        default => 'rate-poor'
                                    };
                                @endphp
                                <span class="rate-badge {{ $badgeClass }}">
                                    {{ number_format($rate, 1) }}%
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="padding: 4rem 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; background: #f3f4f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2.5rem;">
                📊
            </div>
            <h3 style="font-size: 1.25rem; font-weight: 800; color: #1f2937; margin-bottom: 0.5rem;">
                No Data Available
            </h3>
            <p style="color: #6b7280; font-size: 0.9375rem;">
                No attendance records found for the selected date range.
            </p>
        </div>
    @endif
</div>
@endsection
