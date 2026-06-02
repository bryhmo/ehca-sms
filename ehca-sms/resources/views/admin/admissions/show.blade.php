@extends('layouts.app')

@section('title', 'Student Profile')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(59,130,246,0.2);
    }
    
    .profile-header {
        display: flex;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
    }
    
    .profile-photo-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .profile-avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ffffff 0%, #f3f4f6 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3b82f6;
        font-weight: 900;
        font-size: 3rem;
        border: 5px solid white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .profile-info h1 {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .profile-meta {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
        font-size: 0.9375rem;
        opacity: 0.95;
    }
    
    .profile-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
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
    
    .status-promoted {
        background: #d1fae5;
        color: #065f46;
        border: 2px solid #10b981;
    }
    
    .status-repeated {
        background: #fef3c7;
        color: #92400e;
        border: 2px solid #f59e0b;
    }
    
    .status-graduated {
        background: #dbeafe;
        color: #1e40af;
        border: 2px solid #3b82f6;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 0.875rem 1.5rem;
        font-size: 0.9375rem;
        font-weight: 700;
        border-radius: 12px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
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
    
    .btn-status {
        background: #e0e7ff;
        color: #3730a3;
        border-color: #6366f1;
    }
    
    .btn-status:hover {
        background: #6366f1;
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
    
    .btn-back {
        background: white;
        color: #3b82f6;
        border-color: white;
    }
    
    .btn-back:hover {
        background: #f3f4f6;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    
    .info-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .info-card-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.875rem 0;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .info-label {
        font-weight: 600;
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    .info-value {
        font-weight: 700;
        color: #1f2937;
        font-size: 0.9375rem;
        text-align: right;
    }
    
    .history-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-top: 2rem;
    }
    
    .history-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .history-item {
        padding: 1.25rem;
        background: #f9fafb;
        border-radius: 12px;
        margin-bottom: 1rem;
        border-left: 4px solid #3b82f6;
    }
    
    .history-item:last-child {
        margin-bottom: 0;
    }
    
    .history-session {
        font-weight: 800;
        color: #3b82f6;
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }
    
    .history-details {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
        font-size: 0.875rem;
        color: #6b7280;
    }
    
    .empty-state {
        padding: 3rem 2rem;
        text-align: center;
        color: #9ca3af;
        font-style: italic;
    }
    
    /* Status Change Modal */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 50;
        align-items: center;
        justify-content: center;
    }
    
    .modal-overlay.active {
        display: flex;
    }
    
    .modal-content {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        max-width: 500px;
        width: 90%;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }
    
    .modal-header {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .form-select, .form-input, .form-textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.9375rem;
        transition: all 0.3s;
        color: #1f2937;
    }
    
    .form-select:focus, .form-input:focus, .form-textarea:focus {
        outline: none;
        border-color: #6366f1;
    }
    
    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 0.8125rem;
        margin-top: 0.5rem;
        font-weight: 600;
    }
    
    .modal-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
    }
    
    .btn-cancel {
        padding: 0.75rem 1.5rem;
        background: #f3f4f6;
        color: #1f2937;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-cancel:hover {
        background: #e5e7eb;
    }
    
    .btn-submit {
        padding: 0.75rem 1.5rem;
        background: #6366f1;
        color: white;
        border: 2px solid #6366f1;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-submit:hover {
        background: #4f46e5;
        border-color: #4f46e5;
    }
    
    /* Status Timeline */
    .status-timeline {
        position: relative;
        padding-left: 2rem;
    }
    
    .status-timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
    }
    
    .status-timeline-item:last-child {
        padding-bottom: 0;
    }
    
    .status-timeline-item::before {
        content: '';
        position: absolute;
        left: -1.5rem;
        top: 0.5rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #6366f1;
        border: 3px solid white;
        box-shadow: 0 0 0 2px #6366f1;
    }
    
    .status-timeline-item::after {
        content: '';
        position: absolute;
        left: -1.06rem;
        top: 1.25rem;
        width: 2px;
        height: calc(100% - 0.75rem);
        background: #e5e7eb;
    }
    
    .status-timeline-item:last-child::after {
        display: none;
    }
    
    .status-change-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }
    
    .status-arrow {
        color: #9ca3af;
        font-weight: 700;
    }
    
    .status-meta {
        font-size: 0.8125rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    
    .status-reason {
        background: #f9fafb;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        color: #374151;
        border-left: 3px solid #6366f1;
    }

</style>

<div x-data="{ showStatusModal: false, selectedStatus: '', reason: '', effectiveDate: '{{ date('Y-m-d') }}' }">
    <!-- Page Header -->
    <div class="page-header">
        <x-breadcrumb :items="[
            ['label' => 'Admin', 'url' => route('admin.index')],
            ['label' => 'Students', 'url' => route('admin.admissions.index')],
            ['label' => 'Profile']
        ]" />
        
        <div class="profile-header">
            @if($admission->passport_photo)
                <img src="{{ Storage::url($admission->passport_photo) }}" alt="{{ $admission->full_name }}" class="profile-photo-large">
            @else
                <div class="profile-avatar-large">
                    {{ strtoupper(substr($admission->full_name, 0, 1)) }}
                </div>
            @endif
            
            <div class="profile-info">
                <h1>{{ $admission->full_name }}</h1>
                <div class="profile-meta">
                    <div class="profile-meta-item">
                        <strong>📋 Admission:</strong> {{ $admission->admission_number }}
                    </div>
                    @if($admission->student_id_number)
                        <div class="profile-meta-item">
                            <strong>🆔 ID:</strong> {{ $admission->student_id_number }}
                        </div>
                    @endif
                    <div class="profile-meta-item">
                        <strong>📅 DOB:</strong> {{ $admission->date_of_birth->format('M d, Y') }}
                    </div>
                    <div class="profile-meta-item">
                        <span class="status-badge status-{{ strtolower($admission->status->value) }}">
                            {{ $admission->status->value }}
                        </span>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <a href="{{ route('admin.admissions.index') }}" class="btn-action btn-back">
                        ← Back to List
                    </a>
                    <a href="{{ route('admin.admissions.edit', $admission) }}" class="btn-action btn-edit">
                        ✏️ Edit Profile
                    </a>
                    @can('student.change_status')
                        <button type="button" @click="showStatusModal = true" class="btn-action btn-status">
                            🔄 Change Status
                        </button>
                    @endcan
                    @can('student.transfer')
                        @if($admission->status === \App\Enums\StudentStatus::Active || $admission->status === \App\Enums\StudentStatus::Suspended)
                            <a href="{{ route('admin.students.transfer.create', $admission) }}" class="btn-action btn-edit">
                                🔀 Transfer Student
                            </a>
                        @endif
                    @endcan
                    @can('student.promote')
                        @if($admission->status === \App\Enums\StudentStatus::Active || $admission->status === \App\Enums\StudentStatus::Suspended)
                            <a href="{{ route('admin.students.promote.create', $admission) }}" class="btn-action btn-status">
                                🎓 Promote Student
                            </a>
                        @endif
                    @endcan
                    <form method="POST" action="{{ route('admin.admissions.destroy', $admission) }}"
                          onsubmit="return confirm('Delete student {{ $admission->full_name }}? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action btn-delete">
                            🗑️ Delete Student
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Grid -->
    <div class="info-grid">
        <!-- Personal Information -->
        <div class="info-card">
            <h2 class="info-card-title">👤 Personal Information</h2>
            <div class="info-row">
                <span class="info-label">Full Name</span>
                <span class="info-value">{{ $admission->full_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Gender</span>
                <span class="info-value">{{ $admission->gender->value }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Date of Birth</span>
                <span class="info-value">{{ $admission->date_of_birth->format('F d, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Age</span>
                <span class="info-value">{{ $admission->date_of_birth->age }} years</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nationality</span>
                <span class="info-value">{{ $admission->nationality ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">State of Origin</span>
                <span class="info-value">{{ $admission->state_of_origin ?? 'N/A' }}</span>
            </div>
            @if($admission->lga)
                <div class="info-row">
                    <span class="info-label">LGA</span>
                    <span class="info-value">{{ $admission->lga }}</span>
                </div>
            @endif
            @if($admission->religion)
                <div class="info-row">
                    <span class="info-label">Religion</span>
                    <span class="info-value">{{ $admission->religion }}</span>
                </div>
            @endif
            @if($admission->home_address)
                <div class="info-row">
                    <span class="info-label">Home Address</span>
                    <span class="info-value">{{ $admission->home_address }}</span>
                </div>
            @endif
        </div>
        
        <!-- Academic Information -->
        <div class="info-card">
            <h2 class="info-card-title">🎓 Academic Information</h2>
            <div class="info-row">
                <span class="info-label">Admission Number</span>
                <span class="info-value">{{ $admission->admission_number }}</span>
            </div>
            @if($admission->student_id_number)
                <div class="info-row">
                    <span class="info-label">Student ID</span>
                    <span class="info-value">{{ $admission->student_id_number }}</span>
                </div>
            @endif
            @if($admission->currentClassAssignment)
                <div class="info-row">
                    <span class="info-label">Current Class</span>
                    <span class="info-value">
                        {{ $admission->currentClassAssignment->classArm->schoolClass->name->value }}{{ $admission->currentClassAssignment->classArm->arm->name->value }}
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Session</span>
                    <span class="info-value">{{ $admission->currentClassAssignment->academicSession->label }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Term</span>
                    <span class="info-value">{{ $admission->currentClassAssignment->term->name->value }}</span>
                </div>
            @else
                <div class="info-row">
                    <span class="info-label">Current Class</span>
                    <span class="info-value" style="color: #9ca3af; font-style: italic;">Not assigned</span>
                </div>
            @endif
            @if($admission->previous_school)
                <div class="info-row">
                    <span class="info-label">Previous School</span>
                    <span class="info-value">{{ $admission->previous_school }}</span>
                </div>
            @endif
            @if($admission->last_class_completed)
                <div class="info-row">
                    <span class="info-label">Last Class Completed</span>
                    <span class="info-value">{{ $admission->last_class_completed }}</span>
                </div>
            @endif
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge status-{{ strtolower($admission->status->value) }}">
                        {{ $admission->status->value }}
                    </span>
                </span>
            </div>
        </div>
        
        <!-- Medical Information -->
        <div class="info-card">
            <h2 class="info-card-title">🏥 Medical Information</h2>
            <div class="info-row">
                <span class="info-label">Blood Group</span>
                <span class="info-value">{{ $admission->blood_group?->value ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Genotype</span>
                <span class="info-value">{{ $admission->genotype?->value ?? 'N/A' }}</span>
            </div>
            @if($admission->allergies)
                <div class="info-row">
                    <span class="info-label">Allergies</span>
                    <span class="info-value">{{ $admission->allergies }}</span>
                </div>
            @endif
            @if($admission->medical_conditions)
                <div class="info-row">
                    <span class="info-label">Medical Conditions</span>
                    <span class="info-value">{{ $admission->medical_conditions }}</span>
                </div>
            @endif
        </div>
        
        <!-- Guardian Information -->
        @if($admission->guardian)
            <div class="info-card">
                <h2 class="info-card-title">👨‍👩‍👧 Guardian Information</h2>
                @if($admission->guardian->father_name)
                    <div class="info-row">
                        <span class="info-label">Father's Name</span>
                        <span class="info-value">{{ $admission->guardian->father_name }}</span>
                    </div>
                @endif
                @if($admission->guardian->father_occupation)
                    <div class="info-row">
                        <span class="info-label">Father's Occupation</span>
                        <span class="info-value">{{ $admission->guardian->father_occupation }}</span>
                    </div>
                @endif
                @if($admission->guardian->mother_name)
                    <div class="info-row">
                        <span class="info-label">Mother's Name</span>
                        <span class="info-value">{{ $admission->guardian->mother_name }}</span>
                    </div>
                @endif
                @if($admission->guardian->mother_occupation)
                    <div class="info-row">
                        <span class="info-label">Mother's Occupation</span>
                        <span class="info-value">{{ $admission->guardian->mother_occupation }}</span>
                    </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Guardian Name</span>
                    <span class="info-value">{{ $admission->guardian->guardian_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Guardian Phone</span>
                    <span class="info-value">{{ $admission->guardian->guardian_phone }}</span>
                </div>
                @if($admission->guardian->parent_phone)
                    <div class="info-row">
                        <span class="info-label">Parent Phone</span>
                        <span class="info-value">{{ $admission->guardian->parent_phone }}</span>
                    </div>
                @endif
                @if($admission->guardian->parent_email)
                    <div class="info-row">
                        <span class="info-label">Parent Email</span>
                        <span class="info-value">{{ $admission->guardian->parent_email }}</span>
                    </div>
                @endif
            </div>
        @endif
    </div>


    <!-- Status Change History -->
    @if($admission->statusHistory->isNotEmpty())
        <div class="history-card">
            <h2 class="history-title">🔄 Status Change History</h2>
            
            <div class="status-timeline">
                @foreach($admission->statusHistory as $history)
                    <div class="status-timeline-item">
                        <div class="status-change-header">
                            <span class="status-badge status-{{ strtolower($history->old_status->value) }}">
                                {{ $history->old_status->value }}
                            </span>
                            <span class="status-arrow">→</span>
                            <span class="status-badge status-{{ strtolower($history->new_status->value) }}">
                                {{ $history->new_status->value }}
                            </span>
                        </div>
                        <div class="status-meta">
                            <strong>Effective Date:</strong> {{ $history->effective_date->format('F d, Y') }} • 
                            <strong>Changed by:</strong> {{ $history->changedBy->name ?? 'System' }} • 
                            <strong>Changed on:</strong> {{ $history->created_at->format('M d, Y H:i') }}
                        </div>
                        @if($history->reason)
                            <div class="status-reason">
                                <strong>Reason:</strong> {{ $history->reason }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Class Assignment History -->
    <div class="history-card">
        <h2 class="history-title">📚 Class Assignment History</h2>
        
        @forelse($admission->classAssignments->sortByDesc('created_at') as $assignment)
            <div class="history-item">
                <div class="history-session">
                    {{ $assignment->classArm->schoolClass->name->value }}{{ $assignment->classArm->arm->name->value }}
                    @if($assignment->is_current)
                        <span class="status-badge status-active" style="margin-left: 1rem;">Current</span>
                    @endif
                </div>
                <div class="history-details">
                    <div><strong>Session:</strong> {{ $assignment->academicSession->label }}</div>
                    <div><strong>Term:</strong> {{ $assignment->term->name->value }}</div>
                    <div><strong>Assigned:</strong> {{ $assignment->created_at->format('M d, Y') }}</div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                No class assignment history available
            </div>
        @endforelse
    </div>

    <!-- Transfer History -->
    <div class="history-card">
        <h2 class="history-title">🔄 Transfer History</h2>
        
        @forelse($admission->transferHistory as $transfer)
            <div class="history-item">
                <div class="history-session">
                    Transfer: {{ $transfer->oldClassArm->schoolClass->name->value }}{{ $transfer->oldClassArm->arm->name->value }} 
                    → 
                    {{ $transfer->newClassArm->schoolClass->name->value }}{{ $transfer->newClassArm->arm->name->value }}
                </div>
                <div class="history-details">
                    <div><strong>Transfer Date:</strong> {{ $transfer->transfer_date->format('M d, Y') }}</div>
                    <div><strong>From Session:</strong> {{ $transfer->oldSession->label }}</div>
                    <div><strong>To Session:</strong> {{ $transfer->newSession->label }}</div>
                    <div><strong>Transferred By:</strong> {{ $transfer->transferredBy->name }}</div>
                </div>
                @if($transfer->transfer_reason)
                    <div style="margin-top: 0.75rem; padding: 0.75rem; background: #f9fafb; border-radius: 8px; font-size: 0.875rem; border-left: 3px solid #6366f1;">
                        <strong>Reason:</strong> {{ $transfer->transfer_reason }}
                    </div>
                @endif
            </div>
        @empty
            <div class="empty-state">
                No transfer history available
            </div>
        @endforelse
    </div>

    <!-- Promotion History -->
    <div class="history-card">
        <h2 class="history-title">🎓 Promotion History</h2>
        
        @forelse($admission->promotionHistory as $promotion)
            <div class="history-item">
                <div class="history-session">
                    {{ $promotion->fromClassArm->schoolClass->name->value }}{{ $promotion->fromClassArm->arm->name->value }} 
                    → 
                    {{ $promotion->toClassArm->schoolClass->name->value }}{{ $promotion->toClassArm->arm->name->value }}
                    <span class="status-badge status-{{ strtolower($promotion->promotion_status->value) }}" style="margin-left: 1rem;">
                        {{ $promotion->promotion_status->value }}
                    </span>
                </div>
                <div class="history-details">
                    <div><strong>Promotion Date:</strong> {{ $promotion->promotion_date->format('M d, Y') }}</div>
                    <div><strong>Session:</strong> {{ $promotion->academicSession->label }}</div>
                    <div><strong>Promoted By:</strong> {{ $promotion->promotedBy->name }}</div>
                </div>
                @if($promotion->remarks)
                    <div style="margin-top: 0.75rem; padding: 0.75rem; background: #f9fafb; border-radius: 8px; font-size: 0.875rem; border-left: 3px solid #10b981;">
                        <strong>Remarks:</strong> {{ $promotion->remarks }}
                    </div>
                @endif
            </div>
        @empty
            <div class="empty-state">
                No promotion history available
            </div>
        @endforelse
    </div>


    <!-- Status Change Modal -->
    <div class="modal-overlay" :class="{ 'active': showStatusModal }" @click.self="showStatusModal = false">
        <div class="modal-content">
            <h2 class="modal-header">🔄 Change Student Status</h2>
            
            <form method="POST" action="{{ route('admin.admissions.change-status', $admission) }}"
                  @submit.prevent="if(confirm('Are you sure you want to change this student\'s status?')) { $el.submit(); }">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Current Status</label>
                    <div class="status-badge status-{{ strtolower($admission->status->value) }}" style="display: inline-flex;">
                        {{ $admission->status->value }}
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="status">New Status <span style="color: #ef4444;">*</span></label>
                    <select id="status" name="status" x-model="selectedStatus" class="form-select" required>
                        <option value="">-- Select new status --</option>
                        @php
                            $currentStatus = $admission->status;
                            $allowedTransitions = app(\App\Services\StudentStatusService::class)->getAllowedTransitions($currentStatus);
                        @endphp
                        @foreach($allowedTransitions as $status)
                            <option value="{{ $status->value }}">{{ $status->value }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="effective_date">Effective Date</label>
                    <input type="date" id="effective_date" name="effective_date" x-model="effectiveDate" class="form-input" value="{{ date('Y-m-d') }}">
                    @error('effective_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="reason">Reason for Status Change</label>
                    <textarea id="reason" name="reason" x-model="reason" class="form-textarea" placeholder="Provide a reason for this status change..." rows="4"></textarea>
                    @error('reason')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="modal-actions">
                    <button type="button" @click="showStatusModal = false" class="btn-cancel">Cancel</button>
                    <button type="submit" class="btn-submit">Change Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            alert('{{ session('success') }}');
        });
    </script>
@endif

@if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            alert('{{ $errors->first() }}');
        });
    </script>
@endif
@endsection
