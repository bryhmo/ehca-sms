@extends('layouts.app')

@section('title', 'Examinations')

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
    
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .filter-input, .filter-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
        width: 100%;
    }
    
    .filter-input:focus, .filter-select:focus {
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
    
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .table-wrapper {
        overflow-x: auto;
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
    
    .exam-name {
        font-weight: 700;
        color: #003366;
        font-size: 1rem;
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
    
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        animation: pulse 2s ease-in-out infinite;
    }
    
    .status-published .status-dot {
        background: #10b981;
    }
    
    .status-draft .status-dot {
        background: #f59e0b;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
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
    
    .btn-view {
        background: #dbeafe;
        color: #1e40af;
        border-color: #3b82f6;
    }
    
    .btn-view:hover {
        background: #3b82f6;
        color: white;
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
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
        }
        
        .filter-section {
            padding: 1rem;
        }
        
        .action-buttons {
            flex-direction: column;
            align-items: stretch;
        }
        
        .btn-action {
            width: 100%;
            text-align: center;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <x-breadcrumb :items="[['label' => 'Academic', 'url' => route('dashboard')], ['label' => 'Examinations']]" />
            <h1>Examinations</h1>
            <p>Manage examination schedules and configurations</p>
        </div>
        @can('create', App\Models\Examination::class)
            <a href="{{ route('academic.examinations.create') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-bold rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>New Examination</span>
            </a>
        @endcan
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" action="{{ route('academic.examinations.index') }}">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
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
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1f2937;">Status</label>
                <select name="status" class="filter-select">
                    <option value="">All Status</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn-filter">
                🔍 Filter
            </button>
            @if(request()->hasAny(['session_id', 'term_id', 'status']))
                <a href="{{ route('academic.examinations.index') }}" style="padding: 0.875rem 1.5rem; color: #6b7280; font-weight: 600; text-decoration: none;">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Table -->
<div class="table-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Examination Name</th>
                    <th>Session & Term</th>
                    <th>Status</th>
                    <th>Schedules</th>
                    <th>Created By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($examinations as $examination)
                    <tr>
                        <td>
                            <span class="exam-name">{{ $examination->name }}</span>
                            @if($examination->description)
                                <div style="font-size: 0.8125rem; color: #6b7280; margin-top: 0.25rem;">
                                    {{ Str::limit($examination->description, 50) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $examination->academicSession->label }}</div>
                            <div style="font-size: 0.8125rem; color: #6b7280;">{{ $examination->term->name->value }}</div>
                        </td>
                        <td>
                            @if($examination->is_published)
                                <span class="status-badge status-published">
                                    <span class="status-dot"></span>
                                    Published
                                </span>
                            @else
                                <span class="status-badge status-draft">
                                    <span class="status-dot"></span>
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $examination->schedules()->count() }}</span> schedules
                        </td>
                        <td>
                            {{ $examination->creator->name }}
                        </td>
                        <td>
                            <div class="action-buttons">
                                @can('view', $examination)
                                    <a href="{{ route('academic.examinations.show', $examination) }}" class="btn-action btn-view">
                                        👁️ View
                                    </a>
                                @endcan
                                @can('update', $examination)
                                    <a href="{{ route('academic.examinations.edit', $examination) }}" class="btn-action btn-edit">
                                        ✏️ Edit
                                    </a>
                                @endcan
                                @can('delete', $examination)
                                    <form method="POST" action="{{ route('academic.examinations.destroy', $examination) }}"
                                          onsubmit="return confirm('Delete examination {{ $examination->name }}? This will also delete all schedules.')">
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
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon">📝</div>
                                <h3 class="empty-title">No Examinations Found</h3>
                                <p class="empty-text">Get started by creating your first examination</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($examinations->hasPages())
    <div style="margin-top: 2rem;">
        {{ $examinations->links() }}
    </div>
@endif
@endsection
