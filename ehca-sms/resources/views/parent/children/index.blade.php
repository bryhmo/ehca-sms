@extends('layouts.app')

@section('title', 'My Children')

@section('content')
<style>
    .children-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .children-header {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(99,102,241,0.2);
    }
    
    .children-header h1 {
        font-size: 1.875rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .children-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
    }
    
    .child-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border: 2px solid #f3f4f6;
    }
    
    .child-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        border-color: #6366f1;
    }
    
    .child-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .child-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.75rem;
        font-weight: 900;
        box-shadow: 0 4px 12px rgba(99,102,241,0.3);
    }
    
    .child-info h3 {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .child-info p {
        font-size: 0.875rem;
        color: #6b7280;
    }
    
    .child-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .stat-item {
        padding: 0.75rem;
        background: #f9fafb;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }
    
    .stat-label {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    
    .stat-value {
        font-size: 0.9375rem;
        color: #1f2937;
        font-weight: 700;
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
    
    .status-suspended {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-withdrawn {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .btn {
        width: 100%;
        padding: 0.875rem;
        font-size: 0.9375rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .btn-primary {
        background: #6366f1;
        color: white;
        border-color: #6366f1;
    }
    
    .btn-primary:hover {
        background: #4f46e5;
        border-color: #4f46e5;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(99,102,241,0.3);
    }
    
    .empty-state {
        background: white;
        border-radius: 16px;
        padding: 4rem 2rem;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }
    
    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }
    
    .empty-state p {
        font-size: 1rem;
        color: #6b7280;
    }
</style>

<div class="children-container">
    <!-- Header -->
    <div class="children-header">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'My Children']
        ]" dark="true" />
        <h1>👨‍👩‍👧‍👦 My Children</h1>
        <p>{{ $children->count() }} {{ Str::plural('child', $children->count()) }} linked to your account</p>
    </div>

    @if($children->count() > 0)
        <!-- Children Grid -->
        <div class="children-grid">
            @foreach($children as $child)
                <div class="child-card">
                    <div class="child-header">
                        <div class="child-avatar">
                            @if($child->passport_photo)
                                <img src="{{ asset('storage/' . $child->passport_photo) }}" alt="{{ $child->full_name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                                {{ strtoupper(substr($child->first_name, 0, 1)) }}{{ strtoupper(substr($child->last_name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="child-info">
                            <h3>{{ $child->full_name }}</h3>
                            <p>{{ $child->student_id }}</p>
                        </div>
                    </div>
                    
                    <div class="child-stats">
                        <div class="stat-item">
                            <div class="stat-label">Class</div>
                            <div class="stat-value">
                                @if($child->currentClassAssignment)
                                    {{ $child->currentClassAssignment->classArm->schoolClass->name->value }}{{ $child->currentClassAssignment->classArm->arm->name->value }}
                                @else
                                    Not Assigned
                                @endif
                            </div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-label">Status</div>
                            <div class="stat-value">
                                @if($child->status === \App\Enums\StudentStatus::Active)
                                    <span class="status-badge status-active">✓ Active</span>
                                @elseif($child->status === \App\Enums\StudentStatus::Graduated)
                                    <span class="status-badge status-graduated">🎓 Graduated</span>
                                @elseif($child->status === \App\Enums\StudentStatus::Suspended)
                                    <span class="status-badge status-suspended">⚠ Suspended</span>
                                @elseif($child->status === \App\Enums\StudentStatus::Withdrawn)
                                    <span class="status-badge status-withdrawn">✗ Withdrawn</span>
                                @else
                                    <span class="status-badge">{{ $child->status->value }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-label">Session</div>
                            <div class="stat-value">
                                @if($child->currentClassAssignment)
                                    {{ $child->currentClassAssignment->academicSession->label }}
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-label">Term</div>
                            <div class="stat-value">
                                @if($child->currentClassAssignment)
                                    {{ $child->currentClassAssignment->term->name->value }}
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('parent.children.show', $child) }}" class="btn btn-primary">
                        View Full Profile →
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-state-icon">👨‍👩‍👧‍👦</div>
            <h3>No children linked yet</h3>
            <p>Please contact the school administration to link your children to your account.</p>
        </div>
    @endif
</div>
@endsection
