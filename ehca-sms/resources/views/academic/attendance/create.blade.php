@extends('layouts.app')

@section('title', 'Record Attendance')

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
    
    .selector-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .selector-grid {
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
    
    .btn-load {
        padding: 0.875rem 1.5rem;
        background: #003366;
        color: white;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-load:hover {
        background: #004080;
    }
    
    .attendance-card {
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
    
    .bulk-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .btn-bulk {
        padding: 0.625rem 1rem;
        font-size: 0.8125rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        background: white;
    }
    
    .btn-bulk:hover {
        transform: translateY(-2px);
    }
    
    .btn-present {
        color: #065f46;
        border-color: #10b981;
    }
    
    .btn-present:hover {
        background: #d1fae5;
    }
    
    .btn-absent {
        color: #991b1b;
        border-color: #ef4444;
    }
    
    .btn-absent:hover {
        background: #fee2e2;
    }
    
    .btn-late {
        color: #92400e;
        border-color: #f59e0b;
    }
    
    .btn-late:hover {
        background: #fef3c7;
    }
    
    .btn-excused {
        color: #1e40af;
        border-color: #3b82f6;
    }
    
    .btn-excused:hover {
        background: #dbeafe;
    }
    
    .student-list {
        display: grid;
        gap: 1rem;
    }
    
    .student-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1.5fr;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
        transition: all 0.2s;
    }
    
    .student-row:hover {
        background: #e9ecef;
    }
    
    .student-info {
        display: flex;
        flex-direction: column;
    }
    
    .student-name {
        font-weight: 700;
        color: #003366;
        font-size: 1rem;
    }
    
    .student-admission {
        font-size: 0.8125rem;
        color: #6b7280;
    }
    
    .status-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .status-btn {
        flex: 1;
        min-width: 80px;
        padding: 0.625rem 0.75rem;
        font-size: 0.8125rem;
        font-weight: 700;
        border-radius: 8px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
        background: white;
    }
    
    .status-btn.active {
        transform: scale(1.05);
    }
    
    .status-btn.present {
        color: #065f46;
        border-color: #10b981;
    }
    
    .status-btn.present.active {
        background: #d1fae5;
        border-width: 3px;
    }
    
    .status-btn.absent {
        color: #991b1b;
        border-color: #ef4444;
    }
    
    .status-btn.absent.active {
        background: #fee2e2;
        border-width: 3px;
    }
    
    .status-btn.late {
        color: #92400e;
        border-color: #f59e0b;
    }
    
    .status-btn.late.active {
        background: #fef3c7;
        border-width: 3px;
    }
    
    .status-btn.excused {
        color: #1e40af;
        border-color: #3b82f6;
    }
    
    .status-btn.excused.active {
        background: #dbeafe;
        border-width: 3px;
    }
    
    .btn-submit {
        padding: 1rem 2rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        font-weight: 700;
        font-size: 1rem;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(16,185,129,0.3);
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16,185,129,0.4);
    }
    
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }
    
    @media (max-width: 768px) {
        .student-row {
            grid-template-columns: 1fr;
        }
        
        .bulk-actions {
            flex-direction: column;
        }
        
        .btn-bulk {
            width: 100%;
        }
    }
</style>

<div x-data="{
    attendance: {},
    markAll(status) {
        const students = document.querySelectorAll('[data-student-id]');
        students.forEach(el => {
            const studentId = el.dataset.studentId;
            this.attendance[studentId] = status;
        });
    },
    setStatus(studentId, status) {
        this.attendance[studentId] = status;
    }
}">
    <!-- Page Header -->
    <div class="page-header">
        <x-breadcrumb :items="[['label' => 'Academic', 'url' => route('dashboard')], ['label' => 'Attendance', 'url' => route('academic.attendance.index')], ['label' => 'Record Attendance']]" />
        <h1>📝 Record Attendance</h1>
        <p>Mark attendance for students in a class</p>
    </div>

    <!-- Class & Date Selector -->
    <div class="selector-card">
        <form method="GET" action="{{ route('academic.attendance.create') }}">
            <div class="selector-grid">
                <div class="form-group">
                    <label class="form-label">Select Class Arm</label>
                    <select name="class_arm_id" class="form-select" required>
                        <option value="">Choose a class...</option>
                        @foreach($classArms as $arm)
                            <option value="{{ $arm->id }}" {{ request('class_arm_id') == $arm->id ? 'selected' : '' }}>
                                {{ $arm->schoolClass->name->value }} {{ $arm->arm->name->value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Date</label>
                    <input type="date" 
                           name="date" 
                           value="{{ $date }}" 
                           max="{{ now()->toDateString() }}"
                           class="form-input" 
                           required>
                </div>
                
                <div class="form-group" style="display: flex; align-items: flex-end;">
                    <button type="submit" class="btn-load" style="width: 100%;">
                        📋 Load Students
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if($students && $students->isNotEmpty())
        <!-- Attendance Form -->
        <div class="attendance-card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">
                        {{ $classArm->schoolClass->name->value }} {{ $classArm->arm->name->value }} - 
                        {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                    </h2>
                    <p style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">
                        {{ $students->count() }} student(s) | Session: {{ $activeSession->label ?? 'N/A' }} | 
                        Term: {{ $activeTerm->name->value ?? 'N/A' }}
                    </p>
                </div>
                <div class="bulk-actions">
                    <button type="button" 
                            @click="markAll('Present')" 
                            class="btn-bulk btn-present">
                        ✓ Mark All Present
                    </button>
                    <button type="button" 
                            @click="markAll('Absent')" 
                            class="btn-bulk btn-absent">
                        ✗ Mark All Absent
                    </button>
                    <button type="button" 
                            @click="markAll('Late')" 
                            class="btn-bulk btn-late">
                        ⏰ Mark All Late
                    </button>
                    <button type="button" 
                            @click="markAll('Excused')" 
                            class="btn-bulk btn-excused">
                        ℹ️ Mark All Excused
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('academic.attendance.store-bulk') }}">
                @csrf
                <input type="hidden" name="class_arm_id" value="{{ $classArm->id }}">
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="academic_session_id" value="{{ $activeSession->id ?? '' }}">
                <input type="hidden" name="term_id" value="{{ $activeTerm->id ?? '' }}">

                <div class="student-list">
                    @foreach($students as $student)
                        @php
                            $existingStatus = $existingAttendance->get($student->id)?->status->value ?? 'Present';
                        @endphp
                        <div class="student-row" data-student-id="{{ $student->id }}">
                            <div class="student-info">
                                <span class="student-name">{{ $student->full_name }}</span>
                                <span class="student-admission">{{ $student->admission_number }}</span>
                            </div>
                            
                            <div style="font-size: 0.75rem; color: #6b7280;">
                                @if($existingAttendance->has($student->id))
                                    <span style="padding: 0.25rem 0.75rem; background: #fef3c7; border-radius: 50px; font-weight: 700;">
                                        📝 Previously recorded
                                    </span>
                                @endif
                            </div>
                            
                            <div class="status-buttons">
                                <button type="button" 
                                        @click="setStatus({{ $student->id }}, 'Present')"
                                        class="status-btn present"
                                        :class="{ 'active': attendance[{{ $student->id }}] === 'Present' }"
                                        x-init="attendance[{{ $student->id }}] = '{{ $existingStatus }}'">
                                    ✓ Present
                                </button>
                                <button type="button" 
                                        @click="setStatus({{ $student->id }}, 'Absent')"
                                        class="status-btn absent"
                                        :class="{ 'active': attendance[{{ $student->id }}] === 'Absent' }">
                                    ✗ Absent
                                </button>
                                <button type="button" 
                                        @click="setStatus({{ $student->id }}, 'Late')"
                                        class="status-btn late"
                                        :class="{ 'active': attendance[{{ $student->id }}] === 'Late' }">
                                    ⏰ Late
                                </button>
                                <button type="button" 
                                        @click="setStatus({{ $student->id }}, 'Excused')"
                                        class="status-btn excused"
                                        :class="{ 'active': attendance[{{ $student->id }}] === 'Excused' }">
                                    ℹ️ Excused
                                </button>
                                
                                <input type="hidden" 
                                       :name="'attendance[{{ $student->id }}]'" 
                                       :value="attendance[{{ $student->id }}]">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="{{ route('academic.attendance.index') }}" 
                       style="padding: 1rem 2rem; background: #f3f4f6; color: #1f2937; font-weight: 700; border-radius: 12px; text-decoration: none;">
                        Cancel
                    </a>
                    <button type="submit" class="btn-submit">
                        💾 Save Attendance
                    </button>
                </div>
            </form>
        </div>
    @elseif(request('class_arm_id'))
        <!-- No Students -->
        <div class="attendance-card">
            <div class="empty-state">
                <div style="width: 80px; height: 80px; background: #f3f4f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2.5rem;">
                    👥
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: #1f2937; margin-bottom: 0.5rem;">
                    No Active Students Found
                </h3>
                <p style="color: #6b7280; font-size: 0.9375rem;">
                    There are no active students assigned to {{ $classArm->schoolClass->name->value }} {{ $classArm->arm->name->value }}.
                </p>
            </div>
        </div>
    @else
        <!-- Instructions -->
        <div class="attendance-card">
            <div class="empty-state">
                <div style="width: 80px; height: 80px; background: #f3f4f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2.5rem;">
                    📋
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: #1f2937; margin-bottom: 0.5rem;">
                    Select a Class to Begin
                </h3>
                <p style="color: #6b7280; font-size: 0.9375rem;">
                    Choose a class arm and date above to load the student roster for attendance recording.
                </p>
            </div>
        </div>
    @endif
</div>
@endsection
