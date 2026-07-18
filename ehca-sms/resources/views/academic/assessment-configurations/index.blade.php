@extends('layouts.app')

@section('title', 'Assessment Configurations')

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
    
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .filter-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
        width: 100%;
    }
    
    .filter-select:focus {
        outline: none;
        border-color: #7c3aed;
        box-shadow: 0 0 0 4px rgba(124,58,237,0.1);
    }
    
    .btn-filter {
        padding: 0.875rem 1.5rem;
        background: #7c3aed;
        color: white;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-filter:hover {
        background: #6d28d9;
    }
    
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    th {
        padding: 1.25rem 1.5rem;
        text-align: left;
        font-weight: 800;
        font-size: 0.875rem;
        color: #1f2937;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    th:last-child {
        text-align: right;
    }
    
    tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.2s;
    }
    
    tbody tr:hover {
        background: #f8f9fa;
    }
    
    tbody tr:last-child {
        border-bottom: none;
    }
    
    td {
        padding: 1.25rem 1.5rem;
        color: #1f2937;
        font-size: 0.9375rem;
    }
    
    .subject-name {
        font-weight: 700;
        color: #7c3aed;
        font-size: 1rem;
    }
    
    .weight-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        margin: 0.125rem;
    }
    
    .weight-assignment { background: #dbeafe; color: #1e40af; }
    .weight-classtest { background: #fef3c7; color: #92400e; }
    .weight-project { background: #d1fae5; color: #065f46; }
    .weight-midterm { background: #fce7f3; color: #9f1239; }
    .weight-exam { background: #e0e7ff; color: #3730a3; }
    
    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
    }
    
    .btn-action {
        padding: 0.625rem 1.25rem;
        font-size: 0.8125rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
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
    
    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
        border-color: #ef4444;
    }
    
    .btn-delete:hover {
        background: #ef4444;
        color: white;
    }
    
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }
    
    .empty-icon {
        width: 80px;
        height: 80px;
        background: #f3f4f6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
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
        font-size: 0.9375rem;
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <x-breadcrumb :items="[['label' => 'Academic', 'url' => route('dashboard')], ['label' => 'Assessment Configurations']]" />
            <h1>Assessment Configurations</h1>
            <p>Configure assessment weights for subjects (Assignment, Class Test, Project, Mid-Term, Examination)</p>
        </div>
        @can('create', App\Models\AssessmentConfiguration::class)
            <a href="{{ route('academic.assessment-configurations.create') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white text-sm font-bold rounded-xl hover:from-purple-700 hover:to-purple-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>New Configuration</span>
            </a>
        @endcan
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" action="{{ route('academic.assessment-configurations.index') }}">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1f2937;">Subject</label>
                <select name="subject_id" class="filter-select">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1f2937;">Session</label>
                <select name="session_id" class="filter-select">
                    <option value="">All Sessions</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}" {{ request('session_id') == $session->id ? 'selected' : '' }}>
                            {{ $session->label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1f2937;">Term</label>
                <select name="term_id" class="filter-select">
                    <option value="">All Terms</option>
                    @foreach($terms as $term)
                        <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                            {{ $term->academicSession->label }} - {{ $term->name->value }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn-filter">
                🔍 Filter
            </button>
            @if(request()->hasAny(['subject_id', 'session_id', 'term_id']))
                <a href="{{ route('academic.assessment-configurations.index') }}" style="padding: 0.875rem 1.5rem; color: #6b7280; font-weight: 600; text-decoration: none;">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Table -->
<div class="table-card">
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Session & Term</th>
                    <th>Assessment Weights (%)</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($configurations as $config)
                    <tr>
                        <td>
                            <span class="subject-name">{{ $config->subject->name }}</span>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $config->session->label }}</div>
                            <div style="font-size: 0.8125rem; color: #6b7280;">{{ $config->term->name->value }}</div>
                        </td>
                        <td>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.25rem;">
                                <span class="weight-badge weight-assignment">A: {{ $config->assignment_weight }}%</span>
                                <span class="weight-badge weight-classtest">CT: {{ $config->class_test_weight }}%</span>
                                <span class="weight-badge weight-project">P: {{ $config->project_weight }}%</span>
                                <span class="weight-badge weight-midterm">MT: {{ $config->mid_term_weight }}%</span>
                                <span class="weight-badge weight-exam">E: {{ $config->examination_weight }}%</span>
                            </div>
                        </td>
                        <td>
                            <span style="font-weight: 700; font-size: 1.125rem; color: {{ $config->getTotalWeight() == 100 ? '#10b981' : '#ef4444' }};">
                                {{ $config->getTotalWeight() }}%
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                @can('update', $config)
                                    <a href="{{ route('academic.assessment-configurations.edit', $config) }}" class="btn-action btn-edit">
                                        ✏️ Edit
                                    </a>
                                @endcan
                                @can('delete', $config)
                                    <form method="POST" action="{{ route('academic.assessment-configurations.destroy', $config) }}"
                                          onsubmit="return confirm('Delete this configuration?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon">⚙️</div>
                                <h3 class="empty-title">No Configurations Found</h3>
                                <p class="empty-text">Create assessment weight configurations for subjects</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($configurations->hasPages())
    <div style="margin-top: 2rem;">
        {{ $configurations->links() }}
    </div>
@endif
@endsection
