@extends('layouts.app')

@section('title', 'Subjects')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #CC0000 0%, #991b1b 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(204,0,0,0.2);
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
    
    .filter-form {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .filter-input, .filter-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
    }
    
    .filter-input {
        min-width: 280px;
        flex: 1;
    }
    
    .filter-select {
        min-width: 180px;
    }
    
    .filter-input:focus, .filter-select:focus {
        outline: none;
        border-color: #CC0000;
        box-shadow: 0 0 0 4px rgba(204,0,0,0.1);
    }
    
    .btn-filter {
        padding: 0.875rem 1.5rem;
        background: #f3f4f6;
        color: #1f2937;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-filter:hover {
        background: #e5e7eb;
    }
    
    .btn-clear {
        padding: 0.875rem 1.5rem;
        color: #6b7280;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .btn-clear:hover {
        color: #1f2937;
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
    
    td {
        padding: 1.25rem 1.5rem;
        color: #1f2937;
        font-size: 0.9375rem;
    }
    
    td:last-child {
        text-align: right;
    }
    
    .subject-name {
        font-weight: 700;
        color: #CC0000;
        font-size: 1rem;
    }
    
    .subject-code {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        background: #f3f4f6;
        color: #1f2937;
        font-family: 'Courier New', monospace;
        font-size: 0.8125rem;
        font-weight: 700;
        border-radius: 8px;
        border: 2px solid #e5e7eb;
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
    
    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
        border: 2px solid #ef4444;
    }
    
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        animation: pulse 2s ease-in-out infinite;
    }
    
    .status-active .status-dot {
        background: #10b981;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.5rem;
    }
    
    .btn-action {
        padding: 0.625rem 1rem;
        font-size: 0.8125rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-toggle-active {
        background: #fef3c7;
        color: #92400e;
        border-color: #f59e0b;
    }
    
    .btn-toggle-active:hover {
        background: #f59e0b;
        color: white;
    }
    
    .btn-toggle-inactive {
        background: #d1fae5;
        color: #065f46;
        border-color: #10b981;
    }
    
    .btn-toggle-inactive:hover {
        background: #10b981;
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
        
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }
        
        .filter-input, .filter-select {
            width: 100%;
        }
        
        .action-buttons {
            flex-wrap: wrap;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <x-breadcrumb :items="[['label' => 'Admin', 'url' => route('admin.index')], ['label' => 'Subjects']]" />
            <h1>📚 Subjects Management</h1>
            <p>Configure and manage curriculum subjects</p>
        </div>
        <a href="{{ route('admin.subjects.create') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-bold rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>New Subject</span>
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" action="{{ route('admin.subjects.index') }}" class="filter-form">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="🔍 Search by name or code..."
               class="filter-input">
        <select name="status" class="filter-select">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
        </select>
        <button type="submit" class="btn-filter">
            Filter
        </button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.subjects.index') }}" class="btn-clear">Clear Filters</a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Subject Name</th>
                <th>Code</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subjects as $subject)
                <tr>
                    <td>
                        <span class="subject-name">{{ $subject->name }}</span>
                    </td>
                    <td>
                        <span class="subject-code">{{ $subject->code }}</span>
                    </td>
                    <td>
                        @if($subject->is_active)
                            <span class="status-badge status-active">
                                <span class="status-dot"></span>
                                Active
                            </span>
                        @else
                            <span class="status-badge status-inactive">
                                Inactive
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="action-buttons">
                            <form method="POST" action="{{ route('admin.subjects.toggle-active', $subject) }}">
                                @csrf
                                <button type="submit" class="btn-action {{ $subject->is_active ? 'btn-toggle-active' : 'btn-toggle-inactive' }}">
                                    {{ $subject->is_active ? '✗ Deactivate' : '✓ Activate' }}
                                </button>
                            </form>
                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn-action btn-edit">
                                ✏️ Edit
                            </a>
                            <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}"
                                  onsubmit="return confirm('Delete subject {{ $subject->name }}? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">
                                    🗑️ Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <div class="empty-icon">📚</div>
                            <h3 class="empty-title">No Subjects Found</h3>
                            <p class="empty-text">Create your first subject to get started</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if($subjects->hasPages())
    <div style="margin-top: 2rem;">
        {{ $subjects->links() }}
    </div>
@endif
@endsection
