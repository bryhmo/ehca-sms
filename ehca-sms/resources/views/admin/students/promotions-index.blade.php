@extends('layouts.app')

@section('title', 'Promotion History')

@section('content')
<style>
    .history-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    .history-header {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(99,102,241,0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .history-header h1 {
        font-size: 1.875rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .history-header p {
        opacity: 0.95;
        font-size: 1rem;
    }
    
    .history-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    .history-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .history-table thead {
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .history-table th {
        padding: 1rem 1.25rem;
        text-align: left;
        font-weight: 700;
        font-size: 0.8125rem;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .history-table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.9375rem;
        color: #1f2937;
    }
    
    .history-table tbody tr:hover {
        background: #f9fafb;
    }
    
    .student-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .student-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.875rem;
    }
    
    .student-info {
        display: flex;
        flex-direction: column;
    }
    
    .student-name {
        font-weight: 700;
        color: #1f2937;
    }
    
    .student-id {
        font-size: 0.8125rem;
        color: #6b7280;
    }
    
    .class-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.8125rem;
        gap: 0.375rem;
    }
    
    .class-from {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .class-to {
        background: #d1fae5;
        color: #065f46;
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
    
    .status-promoted {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-repeated {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-graduated {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .date-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.625rem;
        background: #eff6ff;
        border-radius: 8px;
        font-size: 0.8125rem;
        color: #1e40af;
        font-weight: 600;
    }
    
    .remarks-text {
        max-width: 300px;
        color: #6b7280;
        font-size: 0.875rem;
        line-height: 1.5;
    }
    
    .performer-text {
        font-size: 0.875rem;
        color: #4b5563;
    }
    
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
        color: #6b7280;
    }
    
    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }
    
    .empty-state h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    
    .empty-state p {
        font-size: 0.9375rem;
        margin-bottom: 1.5rem;
    }
    
    .pagination-container {
        padding: 1.5rem;
        border-top: 2px solid #f3f4f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .pagination-info {
        font-size: 0.875rem;
        color: #6b7280;
    }
    
    .arrow-icon {
        font-size: 1.25rem;
        margin: 0 0.5rem;
    }
</style>

<div class="history-container">
    <!-- Header -->
    <div class="history-header">
        <div>
            <x-breadcrumb :items="[
                ['label' => 'Admin', 'url' => route('admin.index')],
                ['label' => 'Promotion History']
            ]" dark="true" />
            <h1>🎓 Promotion History</h1>
            <p>Complete record of all student promotions and graduations</p>
        </div>
    </div>

    <!-- Promotion History Table -->
    <div class="history-card">
        @if($promotions->count() > 0)
            <div class="table-container">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>From Class</th>
                            <th></th>
                            <th>To Class</th>
                            <th>Status</th>
                            <th>Session</th>
                            <th>Promotion Date</th>
                            <th>Remarks</th>
                            <th>Performed By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($promotions as $promotion)
                            <tr>
                                <td>
                                    <div class="student-cell">
                                        <div class="student-avatar">
                                            {{ strtoupper(substr($promotion->student->first_name, 0, 1)) }}{{ strtoupper(substr($promotion->student->last_name, 0, 1)) }}
                                        </div>
                                        <div class="student-info">
                                            <span class="student-name">{{ $promotion->student->full_name }}</span>
                                            <span class="student-id">{{ $promotion->student->student_id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="class-badge class-from">
                                        📚 {{ $promotion->fromClassArm->schoolClass->name->value }}{{ $promotion->fromClassArm->arm->name->value }}
                                    </span>
                                </td>
                                <td>
                                    <span class="arrow-icon">→</span>
                                </td>
                                <td>
                                    @if($promotion->promotion_status === 'graduated')
                                        <span class="class-badge class-to">
                                            🎓 Graduated
                                        </span>
                                    @else
                                        <span class="class-badge class-to">
                                            📚 {{ $promotion->toClassArm->schoolClass->name->value }}{{ $promotion->toClassArm->arm->name->value }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($promotion->promotion_status === 'promoted')
                                        <span class="status-badge status-promoted">✓ Promoted</span>
                                    @elseif($promotion->promotion_status === 'repeated')
                                        <span class="status-badge status-repeated">↻ Repeated</span>
                                    @elseif($promotion->promotion_status === 'graduated')
                                        <span class="status-badge status-graduated">🎓 Graduated</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-size: 0.875rem; color: #6b7280;">
                                        {{ $promotion->academicSession->label }}
                                    </div>
                                </td>
                                <td>
                                    <span class="date-badge">
                                        📅 {{ \Carbon\Carbon::parse($promotion->promotion_date)->format('M d, Y') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="remarks-text">
                                        {{ $promotion->remarks ?? '—' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="performer-text">
                                        {{ $promotion->promotedBy->name ?? 'System' }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="pagination-container">
                <div class="pagination-info">
                    Showing {{ $promotions->firstItem() }} to {{ $promotions->lastItem() }} of {{ $promotions->total() }} promotions
                </div>
                <div>
                    {{ $promotions->links() }}
                </div>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">🎓</div>
                <h3>No Promotion History</h3>
                <p>No student promotions have been recorded yet.</p>
            </div>
        @endif
    </div>
</div>
@endsection
