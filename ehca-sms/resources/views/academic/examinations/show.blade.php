@extends('layouts.app')

@section('title', $examination->name)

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
    
    .info-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .info-grid {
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
        font-size: 0.8125rem;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }
    
    .info-value {
        font-size: 1.125rem;
        color: #1f2937;
        font-weight: 700;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 700;
    }
    
    .status-published {
        background: #d1fae5;
        color: #065f46;
        border: 2px solid #10b981;
    }
    
    .status-draft {
        background: #fef3c7;
        color: #92400e;
        border: 2px solid #f59e0b;
    }
    
    .action-bar {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 0.75rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-publish {
        background: #d1fae5;
        color: #065f46;
        border-color: #10b981;
    }
    
    .btn-publish:hover {
        background: #10b981;
        color: white;
    }
    
    .btn-unpublish {
        background: #fef3c7;
        color: #92400e;
        border-color: #f59e0b;
    }
    
    .btn-unpublish:hover {
        background: #f59e0b;
        color: white;
    }
    
    .btn-edit {
        background: #dbeafe;
        color: #1e40af;
        border-color: #3b82f6;
    }
    
    .btn-edit:hover {
        background: #3b82f6;
        color: white;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1f2937;
    }
    
    .btn-add {
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        font-weight: 700;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16,185,129,0.3);
    }
    
    .schedule-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .schedule-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .schedule-table thead {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .schedule-table th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 800;
        font-size: 0.875rem;
        color: #1f2937;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .schedule-table th:last-child {
        text-align: right;
    }
    
    .schedule-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
    }
    
    .schedule-table tbody tr:last-child {
        border-bottom: none;
    }
    
    .schedule-table td {
        padding: 1rem 1.5rem;
        color: #1f2937;
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
    }
    
    .empty-icon {
        width: 80px;
        height: 80px;
        background: #f3f4f6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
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
    }
    
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }
    
    .modal.active {
        display: flex;
    }
    
    .modal-content {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        max-width: 600px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .modal-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1f2937;
    }
    
    .btn-close {
        font-size: 1.5rem;
        color: #6b7280;
        cursor: pointer;
        background: none;
        border: none;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }
    
    .required {
        color: #ef4444;
    }
    
    .form-input, .form-select {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 1rem;
        color: #1f2937;
        transition: all 0.3s;
    }
    
    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16,185,129,0.1);
    }
    
    .btn-submit {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        font-weight: 700;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16,185,129,0.3);
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
        }
        
        .info-card {
            padding: 1.5rem;
        }
        
        .schedule-card {
            padding: 1rem;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <x-breadcrumb :items="[
        ['label' => 'Academic', 'url' => route('dashboard')],
        ['label' => 'Examinations', 'url' => route('academic.examinations.index')],
        ['label' => $examination->name],
    ]" />
    <h1>{{ $examination->name }}</h1>
    <p>{{ $examination->academicSession->label }} - {{ $examination->term->name->value }}</p>
</div>

<!-- Info Card -->
<div class="info-card">
    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Status</div>
            <div class="info-value">
                @if($examination->is_published)
                    <span class="status-badge status-published">✓ Published</span>
                @else
                    <span class="status-badge status-draft">● Draft</span>
                @endif
            </div>
        </div>
        <div class="info-item">
            <div class="info-label">Schedules</div>
            <div class="info-value">{{ $examination->schedules->count() }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Created By</div>
            <div class="info-value">{{ $examination->creator->name }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Created Date</div>
            <div class="info-value">{{ $examination->created_at->format('d M Y') }}</div>
        </div>
    </div>

    @if($examination->description)
        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid #f3f4f6;">
            <div class="info-label">Description</div>
            <div style="margin-top: 0.5rem; color: #1f2937;">{{ $examination->description }}</div>
        </div>
    @endif

    @can('update', $examination)
        <div class="action-bar" style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid #f3f4f6;">
            @if($examination->is_published)
                <form method="POST" action="{{ route('academic.examinations.unpublish', $examination) }}">
                    @csrf
                    <button type="submit" class="btn-action btn-unpublish">
                        ✗ Unpublish
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('academic.examinations.publish', $examination) }}">
                    @csrf
                    <button type="submit" class="btn-action btn-publish">
                        ✓ Publish
                    </button>
                </form>
            @endif
            <a href="{{ route('academic.examinations.edit', $examination) }}" class="btn-action btn-edit">
                ✏️ Edit Details
            </a>
        </div>
    @endcan
</div>

<!-- Schedules Section -->
<div class="schedule-card">
    <div class="section-header">
        <h2 class="section-title">Examination Schedules</h2>
        @can('update', $examination)
            <button onclick="openAddScheduleModal()" class="btn-add">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Add Schedule
            </button>
        @endcan
    </div>

    @if($examination->schedules->count() > 0)
        <div style="overflow-x: auto;">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Class/Arm</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($examination->schedules as $schedule)
                        <tr>
                            <td>
                                <span style="font-weight: 700;">{{ $schedule->subject->name }}</span>
                            </td>
                            <td>
                                {{ $schedule->classArm->schoolClass->name->value }}{{ $schedule->classArm->arm->name->value }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($schedule->scheduled_date)->format('D, d M Y') }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - 
                                {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                            </td>
                            <td style="text-align: right;">
                                @can('update', $examination)
                                    <form method="POST" action="{{ route('academic.examinations.schedules.destroy', [$examination, $schedule]) }}"
                                          onsubmit="return confirm('Delete this schedule?')"
                                          style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action" style="background: #fee2e2; color: #991b1b; border-color: #ef4444;">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">📅</div>
            <h3 class="empty-title">No Schedules Yet</h3>
            <p class="empty-text">Add examination schedules for subjects and classes</p>
        </div>
    @endif
</div>

<!-- Add Schedule Modal -->
@can('update', $examination)
    <div id="addScheduleModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Add Examination Schedule</h3>
                <button class="btn-close" onclick="closeAddScheduleModal()">&times;</button>
            </div>
            <form method="POST" action="{{ route('academic.examinations.schedules.store', $examination) }}">
                @csrf
                <div class="form-group">
                    <label for="subject_id" class="form-label">Subject<span class="required">*</span></label>
                    <select id="subject_id" name="subject_id" class="form-select" required>
                        <option value="">-- Select Subject --</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="class_arm_id" class="form-label">Class/Arm<span class="required">*</span></label>
                    <select id="class_arm_id" name="class_arm_id" class="form-select" required>
                        <option value="">-- Select Class/Arm --</option>
                        @foreach($classArms as $classArm)
                            <option value="{{ $classArm->id }}">
                                {{ $classArm->schoolClass->name->value }}{{ $classArm->arm->name->value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="exam_date" class="form-label">Exam Date<span class="required">*</span></label>
                    <input type="date" id="exam_date" name="exam_date" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="start_time" class="form-label">Start Time<span class="required">*</span></label>
                    <input type="time" id="start_time" name="start_time" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="end_time" class="form-label">End Time<span class="required">*</span></label>
                    <input type="time" id="end_time" name="end_time" class="form-input" required>
                </div>
                <button type="submit" class="btn-submit">Add Schedule</button>
            </form>
        </div>
    </div>

    <script>
        function openAddScheduleModal() {
            document.getElementById('addScheduleModal').classList.add('active');
        }

        function closeAddScheduleModal() {
            document.getElementById('addScheduleModal').classList.remove('active');
        }

        // Close modal on outside click
        document.getElementById('addScheduleModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAddScheduleModal();
            }
        });
    </script>
@endcan
@endsection
