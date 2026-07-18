@extends('layouts.app')

@section('title', 'Assessment Configuration Details')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(124,58,237,0.2);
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

    .detail-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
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

    .weights-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1.25rem;
    }

    .weight-card {
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        border: 2px solid;
    }

    .weight-card.assignment  { background: #dbeafe; border-color: #3b82f6; color: #1e40af; }
    .weight-card.class-test  { background: #fef3c7; border-color: #f59e0b; color: #92400e; }
    .weight-card.project     { background: #d1fae5; border-color: #10b981; color: #065f46; }
    .weight-card.mid-term    { background: #fce7f3; border-color: #ec4899; color: #9f1239; }
    .weight-card.examination { background: #e0e7ff; border-color: #6366f1; color: #3730a3; }

    .weight-label {
        font-size: 0.8125rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .weight-value {
        font-size: 2rem;
        font-weight: 900;
    }

    .weight-pct {
        font-size: 1rem;
        font-weight: 600;
        opacity: 0.8;
    }

    .total-row {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 1rem;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid #f3f4f6;
    }

    .validity-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1.25rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 700;
    }

    .valid   { background: #d1fae5; color: #065f46; border: 2px solid #10b981; }
    .invalid { background: #fee2e2; color: #991b1b; border: 2px solid #ef4444; }

    .action-bar {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid #f3f4f6;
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

    .btn-edit   { background: #fef3c7; color: #92400e; border-color: #f59e0b; }
    .btn-edit:hover { background: #f59e0b; color: white; }
    .btn-delete { background: #fee2e2; color: #991b1b; border-color: #ef4444; }
    .btn-delete:hover { background: #ef4444; color: white; }

    @media (max-width: 768px) {
        .page-header { padding: 1.5rem; }
        .page-header h1 { font-size: 1.5rem; }
        .detail-card { padding: 1.25rem; }
        .weights-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <x-breadcrumb :items="[
        ['label' => 'Academic', 'url' => route('dashboard')],
        ['label' => 'Assessment Configurations', 'url' => route('academic.assessment-configurations.index')],
        ['label' => $assessmentConfiguration->subject->name],
    ]" />
    <h1>⚙️ Assessment Configuration</h1>
    <p>{{ $assessmentConfiguration->subject->name }} — Weight breakdown</p>
</div>

<!-- Detail Card -->
<div class="detail-card">
    <!-- Context info -->
    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Subject</div>
            <div class="info-value">{{ $assessmentConfiguration->subject->name }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Session</div>
            <div class="info-value">{{ $assessmentConfiguration->academicSession->label }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Term</div>
            <div class="info-value">{{ $assessmentConfiguration->term->name->value }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Configured By</div>
            <div class="info-value">{{ $assessmentConfiguration->configuredBy?->name ?? '—' }}</div>
        </div>
    </div>

    <!-- Weight breakdown -->
    <h3 style="font-size: 1.125rem; font-weight: 800; color: #1f2937; margin-bottom: 1.25rem;">
        Assessment Weights
    </h3>

    <div class="weights-grid">
        <div class="weight-card assignment">
            <div class="weight-label">Assignment</div>
            <div class="weight-value">{{ $assessmentConfiguration->assignment_weight }}<span class="weight-pct">%</span></div>
        </div>
        <div class="weight-card class-test">
            <div class="weight-label">Class Test</div>
            <div class="weight-value">{{ $assessmentConfiguration->class_test_weight }}<span class="weight-pct">%</span></div>
        </div>
        <div class="weight-card project">
            <div class="weight-label">Project</div>
            <div class="weight-value">{{ $assessmentConfiguration->project_weight }}<span class="weight-pct">%</span></div>
        </div>
        <div class="weight-card mid-term">
            <div class="weight-label">Mid-Term</div>
            <div class="weight-value">{{ $assessmentConfiguration->mid_term_weight }}<span class="weight-pct">%</span></div>
        </div>
        <div class="weight-card examination">
            <div class="weight-label">Examination</div>
            <div class="weight-value">{{ $assessmentConfiguration->examination_weight }}<span class="weight-pct">%</span></div>
        </div>
    </div>

    <!-- Total validity row -->
    <div class="total-row">
        <span style="font-size: 1rem; font-weight: 600; color: #6b7280;">Total:</span>
        <span style="font-size: 1.5rem; font-weight: 900; color: {{ $assessmentConfiguration->isValidWeight() ? '#10b981' : '#ef4444' }};">
            {{ $assessmentConfiguration->getTotalWeight() }}%
        </span>
        @if($assessmentConfiguration->isValidWeight())
            <span class="validity-badge valid">✓ Valid</span>
        @else
            <span class="validity-badge invalid">⚠ Invalid — must total 100%</span>
        @endif
    </div>

    <!-- Actions -->
    @can('update', $assessmentConfiguration)
        <div class="action-bar">
            <a href="{{ route('academic.assessment-configurations.edit', $assessmentConfiguration) }}"
               class="btn-action btn-edit">
                ✏️ Edit Weights
            </a>
            @can('delete', $assessmentConfiguration)
                <form method="POST"
                      action="{{ route('academic.assessment-configurations.destroy', $assessmentConfiguration) }}"
                      onsubmit="return confirm('Delete this configuration? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action btn-delete">
                        🗑️ Delete
                    </button>
                </form>
            @endcan
        </div>
    @endcan
</div>
@endsection
