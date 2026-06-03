@extends('layouts.app')

@section('title', 'Qualification Details')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(59,130,246,0.2);
    }
    
    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .details-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #3b82f6;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .detail-row {
        display: flex;
        padding: 1rem 0;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .detail-row:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        flex: 0 0 180px;
        font-weight: 700;
        color: #6b7280;
        font-size: 0.9375rem;
    }
    
    .detail-value {
        flex: 1;
        color: #1f2937;
        font-weight: 600;
        font-size: 0.9375rem;
    }
    
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 700;
    }
    
    .badge-primary {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .action-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        height: fit-content;
    }
    
    .action-button {
        width: 100%;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9375rem;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .action-button:last-child {
        margin-bottom: 0;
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
    
    .btn-download {
        background: #d1fae5;
        color: #065f46;
        border-color: #10b981;
    }
    
    .btn-download:hover {
        background: #10b981;
        color: white;
    }
    
    .btn-delete-cert {
        background: #fee2e2;
        color: #991b1b;
        border-color: #ef4444;
    }
    
    .btn-delete-cert:hover {
        background: #ef4444;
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
    
    .btn-back {
        background: #f3f4f6;
        color: #1f2937;
        border-color: #e5e7eb;
    }
    
    .btn-back:hover {
        background: #e5e7eb;
    }
    
    .staff-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        background: #eff6ff;
        border: 2px solid #3b82f6;
        border-radius: 10px;
        color: #1e40af;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .staff-link:hover {
        background: #3b82f6;
        color: white;
    }
    
    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <x-breadcrumb :items="[
                ['label' => 'Admin', 'url' => route('admin.index')],
                ['label' => 'Qualifications', 'url' => route('admin.qualifications.index')],
                ['label' => 'Details'],
            ]" />
            <h1>🎓 Qualification Details</h1>
            <p>View qualification information</p>
        </div>
    </div>
</div>

<div class="content-grid">
    <div>
        <!-- Staff Information -->
        <div class="details-card" style="margin-bottom: 2rem;">
            <h3 class="section-title">Staff Member</h3>
            <div class="detail-row">
                <div class="detail-label">Staff Name</div>
                <div class="detail-value">
                    <a href="{{ route('admin.staff-profiles.show', $qualification->staffProfile) }}" class="staff-link">
                        👤 {{ $qualification->staffProfile->full_name }}
                    </a>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Staff ID</div>
                <div class="detail-value">
                    <span class="badge badge-primary">{{ $qualification->staffProfile->staff_id_number }}</span>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Department</div>
                <div class="detail-value">
                    @if($qualification->staffProfile->department)
                        {{ $qualification->staffProfile->department->name }}
                    @else
                        <span style="color: #9ca3af;">N/A</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Qualification Details -->
        <div class="details-card">
            <h3 class="section-title">Qualification Information</h3>
            <div class="detail-row">
                <div class="detail-label">Qualification Type</div>
                <div class="detail-value">
                    <span class="badge badge-primary">{{ $qualification->qualification_type->value }}</span>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Qualification Name</div>
                <div class="detail-value">{{ $qualification->qualification_name }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Institution</div>
                <div class="detail-value">{{ $qualification->institution }}</div>
            </div>
            @if($qualification->course_of_study)
                <div class="detail-row">
                    <div class="detail-label">Course of Study</div>
                    <div class="detail-value">{{ $qualification->course_of_study }}</div>
                </div>
            @endif
            <div class="detail-row">
                <div class="detail-label">Year Obtained</div>
                <div class="detail-value">
                    <span style="font-size: 1.125rem; font-weight: 800; color: #3b82f6;">
                        {{ $qualification->year_obtained }}
                    </span>
                </div>
            </div>
            @if($qualification->grade)
                <div class="detail-row">
                    <div class="detail-label">Grade/Class</div>
                    <div class="detail-value">{{ $qualification->grade }}</div>
                </div>
            @endif
            @if($qualification->certificate_number)
                <div class="detail-row">
                    <div class="detail-label">Certificate Number</div>
                    <div class="detail-value">
                        <span class="badge badge-primary">{{ $qualification->certificate_number }}</span>
                    </div>
                </div>
            @endif
            <div class="detail-row">
                <div class="detail-label">Certificate Status</div>
                <div class="detail-value">
                    @if($qualification->certificate_file)
                        <span class="badge badge-success">✓ Certificate Available</span>
                    @else
                        <span class="badge badge-danger">✗ No Certificate</span>
                    @endif
                </div>
            </div>
            @if($qualification->remarks)
                <div class="detail-row">
                    <div class="detail-label">Remarks</div>
                    <div class="detail-value">{{ $qualification->remarks }}</div>
                </div>
            @endif
            <div class="detail-row">
                <div class="detail-label">Added On</div>
                <div class="detail-value">
                    {{ $qualification->created_at->format('F j, Y') }}
                </div>
            </div>
            @if($qualification->updated_at != $qualification->created_at)
                <div class="detail-row">
                    <div class="detail-label">Last Updated</div>
                    <div class="detail-value">
                        {{ $qualification->updated_at->format('F j, Y') }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Actions Sidebar -->
    <div>
        <div class="action-card">
            <h3 class="section-title">Actions</h3>
            
            @can('update', $qualification)
                <a href="{{ route('admin.qualifications.edit', $qualification) }}" class="action-button btn-edit">
                    ✏️ Edit Qualification
                </a>
            @endcan

            @can('view', $qualification)
                @if($qualification->certificate_file)
                    <a href="{{ route('admin.qualifications.download', $qualification) }}" class="action-button btn-download">
                        📥 Download Certificate
                    </a>
                    
                    @can('update', $qualification)
                        <form method="POST" action="{{ route('admin.qualifications.certificate.delete', $qualification) }}"
                              onsubmit="return confirm('Delete certificate file?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-button btn-delete-cert">
                                🗑️ Delete Certificate
                            </button>
                        </form>
                    @endcan
                @endif
            @endcan

            @can('delete', $qualification)
                <form method="POST" action="{{ route('admin.qualifications.destroy', $qualification) }}"
                      onsubmit="return confirm('Delete this qualification permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="action-button btn-delete">
                        🗑️ Delete Qualification
                    </button>
                </form>
            @endcan

            <a href="{{ route('admin.qualifications.index') }}" class="action-button btn-back">
                ← Back to List
            </a>
        </div>
    </div>
</div>
@endsection
