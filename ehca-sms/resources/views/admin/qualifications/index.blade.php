@extends('layouts.app')

@section('title', 'Staff Qualifications')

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
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 900;
        color: #003366;
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 600;
    }
    
    .search-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .search-input, .filter-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        color: #1f2937;
        transition: all 0.3s;
    }
    
    .search-input:focus, .filter-select:focus {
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
    
    .staff-name {
        font-weight: 700;
        color: #003366;
        font-size: 0.9375rem;
    }
    
    .qualification-name {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .institution {
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    .type-badge {
        padding: 0.375rem 0.875rem;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 700;
        background: #dbeafe;
        color: #1e40af;
    }
    
    .certificate-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.875rem;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 700;
    }
    
    .has-certificate {
        background: #d1fae5;
        color: #065f46;
    }
    
    .no-certificate {
        background: #fee2e2;
        color: #991b1b;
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
            <x-breadcrumb :items="[['label' => 'Admin', 'url' => route('admin.index')], ['label' => 'Staff Qualifications']]" />
            <h1>🎓 Staff Qualifications</h1>
            <p>Manage staff academic qualifications and certificates</p>
        </div>
        @can('create', App\Models\StaffQualification::class)
            <a href="{{ route('admin.qualifications.create') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-bold rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add Qualification</span>
            </a>
        @endcan
    </div>
</div>

<!-- Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $qualifications->total() }}</div>
        <div class="stat-label">Total Qualifications</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $qualifications->where('certificate_file', '!=', null)->count() }}</div>
        <div class="stat-label">With Certificates</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $qualifications->unique('staff_profile_id')->count() }}</div>
        <div class="stat-label">Staff Members</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $qualifications->unique('qualification_type')->count() }}</div>
        <div class="stat-label">Qualification Types</div>
    </div>
</div>

<!-- Search Section -->
<div class="search-section">
    <form method="GET" action="{{ route('admin.qualifications.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}"
               placeholder="Search by staff name, qualification, institution..."
               class="search-input"
               style="flex: 1; max-width: 400px;">
        
        <select name="qualification_type" class="filter-select">
            <option value="">All Types</option>
            @foreach(\App\Enums\QualificationType::cases() as $type)
                <option value="{{ $type->value }}" {{ request('qualification_type') === $type->value ? 'selected' : '' }}>
                    {{ $type->value }}
                </option>
            @endforeach
        </select>
        
        <input type="number"
               name="year_obtained"
               value="{{ request('year_obtained') }}"
               placeholder="Year Obtained"
               class="search-input"
               style="max-width: 150px;"
               min="1950"
               max="{{ date('Y') + 1 }}">
        
        <select name="staff_profile_id" class="filter-select" style="max-width: 200px;">
            <option value="">All Staff</option>
            @foreach($staffProfiles as $staff)
                <option value="{{ $staff->id }}" {{ request('staff_profile_id') == $staff->id ? 'selected' : '' }}>
                    {{ $staff->full_name }}
                </option>
            @endforeach
        </select>
        
        <button type="submit" class="btn-search">
            🔍 Search
        </button>
        @if(request()->hasAny(['search', 'qualification_type', 'year_obtained', 'staff_profile_id']))
            <a href="{{ route('admin.qualifications.index') }}" class="btn-clear">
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
                    <th>Staff Member</th>
                    <th>Qualification</th>
                    <th>Type</th>
                    <th>Institution</th>
                    <th>Year</th>
                    <th>Grade</th>
                    <th>Certificate</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($qualifications as $qualification)
                    <tr>
                        <td>
                            <a href="{{ route('admin.staff-profiles.show', $qualification->staffProfile) }}" class="staff-name">
                                {{ $qualification->staffProfile->full_name }}
                            </a>
                            <div style="font-size: 0.875rem; color: #6b7280;">
                                {{ $qualification->staffProfile->staff_id_number }}
                            </div>
                        </td>
                        <td>
                            <div class="qualification-name">{{ $qualification->qualification_name }}</div>
                            @if($qualification->course_of_study)
                                <div class="institution">{{ $qualification->course_of_study }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="type-badge">{{ $qualification->qualification_type->value }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $qualification->institution }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 700; color: #003366;">{{ $qualification->year_obtained }}</span>
                        </td>
                        <td>
                            @if($qualification->grade)
                                <span style="font-weight: 600;">{{ $qualification->grade }}</span>
                            @else
                                <span style="color: #9ca3af;">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($qualification->certificate_file)
                                <span class="certificate-badge has-certificate">
                                    📄 Available
                                </span>
                            @else
                                <span class="certificate-badge no-certificate">
                                    ❌ None
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                @can('view', $qualification)
                                    <a href="{{ route('admin.qualifications.show', $qualification) }}" class="btn-action btn-view">
                                        👁️ View
                                    </a>
                                @endcan
                                @can('update', $qualification)
                                    <a href="{{ route('admin.qualifications.edit', $qualification) }}" class="btn-action btn-edit">
                                        ✏️ Edit
                                    </a>
                                @endcan
                                @can('delete', $qualification)
                                    <form method="POST" action="{{ route('admin.qualifications.destroy', $qualification) }}"
                                          onsubmit="return confirm('Delete this qualification?')">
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
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-icon">🎓</div>
                                <h3 class="empty-title">No Qualifications Found</h3>
                                <p class="empty-text">No staff qualifications have been recorded yet</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($qualifications->hasPages())
    <div style="margin-top: 2rem;">
        {{ $qualifications->links() }}
    </div>
@endif
@endsection
