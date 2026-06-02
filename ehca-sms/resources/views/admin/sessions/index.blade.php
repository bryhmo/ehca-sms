@extends('layouts.app')

@section('title', 'Academic Sessions')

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
    
    .search-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .search-input {
        flex: 1;
        max-width: 400px;
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #003366;
        box-shadow: 0 0 0 4px rgba(0,51,102,0.1);
    }
    
    .btn-search {
        padding: 0.875rem 1.5rem;
        background: #f3f4f6;
        color: #1f2937;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-search:hover {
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
    
    .session-label {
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
    
    .status-active {
        background: #d1fae5;
        color: #065f46;
        border: 2px solid #10b981;
    }
    
    .status-inactive {
        background: #f3f4f6;
        color: #6b7280;
        border: 2px solid #d1d5db;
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
    
    .btn-activate {
        background: #d1fae5;
        color: #065f46;
        border-color: #10b981;
    }
    
    .btn-activate:hover {
        background: #10b981;
        color: white;
    }
    
    .btn-deactivate {
        background: #fef3c7;
        color: #92400e;
        border-color: #f59e0b;
    }
    
    .btn-deactivate:hover {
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
        
        .search-section {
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
            <x-breadcrumb :items="[['label' => 'Admin', 'url' => route('admin.index')], ['label' => 'Academic Sessions']]" />
            <h1>Academic Sessions</h1>
            <p>Manage and configure academic sessions for the school</p>
        </div>
        <a href="{{ route('admin.sessions.create') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-bold rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>New Session</span>
        </a>
    </div>
</div>

<!-- Search Section -->
<div class="search-section">
    <form method="GET" action="{{ route('admin.sessions.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}"
               placeholder="Search sessions by label..."
               class="search-input">
        <button type="submit" class="btn-search">
            🔍 Search
        </button>
        @if(request('search'))
            <a href="{{ route('admin.sessions.index') }}" class="btn-clear">
                Clear
            </a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="table-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Session Label</th>
                    <th>Status</th>
                    <th>Terms</th>
                    <th>Created Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $session)
                    <tr>
                        <td>
                            <span class="session-label">{{ $session->label }}</span>
                        </td>
                        <td>
                            @if($session->is_active)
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
                            <span style="font-weight: 600;">{{ $session->terms()->count() }}</span>
                        </td>
                        <td>
                            {{ $session->created_at->format('d M Y') }}
                        </td>
                        <td>
                            <div class="action-buttons">
                                @if($session->is_active)
                                    <form method="POST" action="{{ route('admin.sessions.deactivate', $session) }}">
                                        @csrf
                                        <button type="submit" class="btn-action btn-deactivate">
                                            ✗ Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.sessions.activate', $session) }}">
                                        @csrf
                                        <button type="submit" class="btn-action btn-activate">
                                            ✓ Activate
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.sessions.edit', $session) }}" class="btn-action btn-edit">
                                    ✏️ Edit
                                </a>
                                <form method="POST" action="{{ route('admin.sessions.destroy', $session) }}"
                                      onsubmit="return confirm('Delete session {{ $session->label }}? This cannot be undone.')">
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
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon">📅</div>
                                <h3 class="empty-title">No Academic Sessions Found</h3>
                                <p class="empty-text">Get started by creating your first academic session</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($sessions->hasPages())
    <div style="margin-top: 2rem;">
        {{ $sessions->links() }}
    </div>
@endif
@endsection
