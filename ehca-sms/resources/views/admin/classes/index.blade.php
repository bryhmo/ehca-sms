@extends('layouts.app')

@section('title', 'School Classes')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(16,185,129,0.2);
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
    
    .class-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .class-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border: 2px solid transparent;
    }
    
    .class-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        border-color: #10b981;
    }
    
    .class-header {
        background: linear-gradient(135deg, #003366 0%, #004080 100%);
        padding: 1.5rem;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .class-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .class-header h2 {
        font-size: 1.5rem;
        font-weight: 900;
        margin-bottom: 0.25rem;
        position: relative;
        z-index: 2;
    }
    
    .class-header p {
        font-size: 0.875rem;
        opacity: 0.9;
        position: relative;
        z-index: 2;
    }
    
    .arm-list {
        padding: 0;
    }
    
    .arm-item {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.2s;
    }
    
    .arm-item:last-child {
        border-bottom: none;
    }
    
    .arm-item:hover {
        background: #f8f9fa;
    }
    
    .arm-name {
        font-size: 1rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .arm-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    
    .teacher-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-top: 0.5rem;
    }
    
    .teacher-avatar {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #FFB81C 0%, #f59e0b 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.75rem;
        flex-shrink: 0;
    }
    
    .teacher-details {
        flex: 1;
    }
    
    .teacher-label {
        font-size: 0.6875rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
    }
    
    .teacher-name {
        font-size: 0.875rem;
        font-weight: 700;
        color: #1f2937;
    }
    
    .no-teacher {
        font-size: 0.8125rem;
        color: #9ca3af;
        font-style: italic;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .empty-arms {
        padding: 2rem;
        text-align: center;
        color: #9ca3af;
        font-style: italic;
    }
    
    .action-button {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1.75rem;
        background: linear-gradient(135deg, #003366 0%, #004080 100%);
        color: white;
        font-weight: 700;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(0,51,102,0.2);
    }
    
    .action-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,51,102,0.3);
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
        }
        
        .class-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <x-breadcrumb :items="[['label' => 'Admin', 'url' => route('admin.index')], ['label' => 'Classes']]" />
            <h1>🏫 School Classes</h1>
            <p>Overview of all class-arm combinations and their assigned class teachers</p>
        </div>
    </div>
</div>

<!-- Classes Grid -->
<div class="class-grid">
    @foreach($classes as $class)
        <div class="class-card">
            <div class="class-header">
                <h2>{{ $class->name->value }}</h2>
                <p>📚 {{ $class->classArms->count() }} arm(s) configured</p>
            </div>
            <div class="arm-list">
                @forelse($class->classArms as $arm)
                    <div class="arm-item">
                        <div class="arm-name">
                            <span>{{ $class->name->value }}{{ $arm->arm->name->value }}</span>
                            <span class="arm-badge">ARM</span>
                        </div>
                        @php
                            $teacher = $arm->classArmTeachers->sortByDesc('created_at')->first()?->teacher;
                        @endphp
                        @if($teacher)
                            <div class="teacher-info">
                                <div class="teacher-avatar">
                                    {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                </div>
                                <div class="teacher-details">
                                    <div class="teacher-label">Class Teacher</div>
                                    <div class="teacher-name">{{ $teacher->name }}</div>
                                </div>
                            </div>
                        @else
                            <div class="no-teacher">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                No class teacher assigned
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="empty-arms">
                        <svg style="width: 48px; height: 48px; margin: 0 auto 0.5rem; color: #d1d5db;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        No arms configured
                    </div>
                @endforelse
            </div>
        </div>
    @endforeach
</div>

<!-- Action Button -->
<div style="margin-top: 2rem;">
    <a href="{{ route('admin.class-arms.index') }}" class="action-button">
        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        Manage Class Arms
    </a>
</div>
@endsection
