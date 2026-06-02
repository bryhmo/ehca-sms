@extends('layouts.app')

@section('title', $student->full_name . ' - Profile')

@section('content')
<style>
    .student-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .student-header {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(99,102,241,0.2);
    }
    
    .student-header h1 {
        font-size: 1.875rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
    }
    
    .info-label {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .info-value {
        font-size: 1rem;
        color: #1f2937;
        font-weight: 500;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.8125rem;
        gap: 0.375rem;
    }
    
    .status-active {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-graduated {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .history-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .history-table th {
        text-align: left;
        padding: 0.75rem;
        background: #f9fafb;
        font-weight: 700;
        font-size: 0.875rem;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .history-table td {
        padding: 0.75rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.9375rem;
    }
    
    .empty-state {
        text-align: center;
        padding: 2rem;
        color: #6b7280;
    }
</style>

<div class="student-container">
    <!-- Header -->
    <div class="student-header">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'My Children', 'url' => route('parent.children')],
            ['label' => $student->full_name]
        ]" dark="true" />
        <h1>👤 {{ $student->full_name }}</h1>
        <p>Student ID: {{ $student->student_id }}</p>
    </div>

    <!-- Basic Information -->
    <div class="card">
        <h2 class="section-title">
            <span>📋</span>
            Basic Information
        </h2>
        
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Full Name</span>
                <span class="info-value">{{ $student->full_name }}</span>
            </div>
            
            <div class="info-item">
                <span class="info-label">Student ID</span>
                <span class="info-value">{{ $student->student_id }}</span>
            </div>
            
            <div class="info-item">
                <span class="info-label">Gender</span>
                <span class="info-value">{{ $student->gender->value }}</span>
            </div>
            
            <div class="info-item">
                <span class="info-label">Date of Birth</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($student->date_of_birth)->format('F d, Y') }}</span>
            </div>
            
            <div class="info-item">
                <span class="info-label">Status</span>
                <span class="info-value">
                    @if($student->status === \App\Enums\StudentStatus::Active)
                        <span class="status-badge status-active">✓ Active</span>
                    @elseif($student->status === \App\Enums\StudentStatus::Graduated)
                        <span class="status-badge status-graduated">🎓 Graduated</span>
                    @else
                        <span class="status-badge">{{ $student->status->value }}</span>
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- Current Class Assignment -->
    @if($student->currentClassAssignment)
        <div class="card">
            <h2 class="section-title">
                <span>📚</span>
                Current Class Assignment
            </h2>
            
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Class</span>
                    <span class="info-value">
                        {{ $student->currentClassAssignment->classArm->schoolClass->name->value }}{{ $student->currentClassAssignment->classArm->arm->name->value }}
                    </span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Academic Session</span>
                    <span class="info-value">{{ $student->currentClassAssignment->academicSession->label }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Term</span>
                    <span class="info-value">{{ $student->currentClassAssignment->term->name->value }}</span>
                </div>
            </div>
        </div>
    @endif

    <!-- Transfer History -->
    @if($student->transferHistory->count() > 0)
        <div class="card">
            <h2 class="section-title">
                <span>🔀</span>
                Transfer History
            </h2>
            
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Session</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($student->transferHistory->take(5) as $transfer)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($transfer->transfer_date)->format('M d, Y') }}</td>
                            <td>{{ $transfer->oldClassArm->schoolClass->name->value }}{{ $transfer->oldClassArm->arm->name->value }}</td>
                            <td>{{ $transfer->newClassArm->schoolClass->name->value }}{{ $transfer->newClassArm->arm->name->value }}</td>
                            <td>{{ $transfer->newSession->label }}</td>
                            <td>{{ $transfer->transfer_reason ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Promotion History -->
    @if($student->promotionHistory->count() > 0)
        <div class="card">
            <h2 class="section-title">
                <span>🎓</span>
                Promotion History
            </h2>
            
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Status</th>
                        <th>Session</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($student->promotionHistory->take(5) as $promotion)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($promotion->promotion_date)->format('M d, Y') }}</td>
                            <td>{{ $promotion->fromClassArm->schoolClass->name->value }}{{ $promotion->fromClassArm->arm->name->value }}</td>
                            <td>
                                @if($promotion->promotion_status->value === 'Graduated')
                                    Graduated
                                @else
                                    {{ $promotion->toClassArm->schoolClass->name->value }}{{ $promotion->toClassArm->arm->name->value }}
                                @endif
                            </td>
                            <td>{{ ucfirst($promotion->promotion_status->value) }}</td>
                            <td>{{ $promotion->academicSession->label }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
