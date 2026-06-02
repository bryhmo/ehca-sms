@extends('layouts.app')

@section('title', 'Finance Dashboard')

@section('content')
<style>
    .finance-header {
        background: linear-gradient(135deg, #FFB81C 0%, #f59e0b 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(255,184,28,0.2);
        position: relative;
        overflow: hidden;
    }
    
    .finance-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .welcome-content {
        position: relative;
        z-index: 2;
    }
    
    .welcome-content h1 {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .welcome-content p {
        font-size: 1.125rem;
        opacity: 0.95;
    }
    
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border-left: 4px solid;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 150px;
        height: 150px;
        background: currentColor;
        opacity: 0.05;
        border-radius: 50%;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    
    .stat-card.gold { border-color: #FFB81C; color: #FFB81C; }
    .stat-card.green { border-color: #10b981; color: #10b981; }
    .stat-card.blue { border-color: #3b82f6; color: #3b82f6; }
    .stat-card.red { border-color: #ef4444; color: #ef4444; }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
        font-size: 1.75rem;
        position: relative;
        z-index: 2;
    }
    
    .stat-card.gold .stat-icon { background: #fef3c7; }
    .stat-card.green .stat-icon { background: #d1fae5; }
    .stat-card.blue .stat-icon { background: #eff6ff; }
    .stat-card.red .stat-icon { background: #fee2e2; }
    
    .stat-value {
        font-size: 2.5rem;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }
    
    .stat-label {
        font-size: 0.9375rem;
        color: #6b7280;
        font-weight: 600;
        position: relative;
        z-index: 2;
    }
    
    .session-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .session-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .session-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #FFB81C 0%, #f59e0b 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }
    
    .session-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #FFB81C;
    }
    
    .session-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }
    
    .info-item {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
    }
    
    .info-label {
        font-size: 0.75rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }
    
    .info-value {
        font-size: 1.125rem;
        font-weight: 800;
        color: #1f2937;
    }
    
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .action-card {
        background: white;
        border-radius: 16px;
        padding: 1.75rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        text-decoration: none;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        border: 2px solid transparent;
    }
    
    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        border-color: #FFB81C;
    }
    
    .action-icon {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .action-content h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .action-content p {
        font-size: 0.8125rem;
        color: #6b7280;
    }
    
    .coming-soon {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 16px;
        padding: 3rem 2rem;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border: 2px dashed #d1d5db;
    }
    
    .coming-soon-icon {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .coming-soon h3 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 0.75rem;
    }
    
    .coming-soon p {
        font-size: 1rem;
        color: #6b7280;
        max-width: 500px;
        margin: 0 auto;
    }
    
    @media (max-width: 768px) {
        .finance-header {
            padding: 1.5rem;
        }
        
        .welcome-content h1 {
            font-size: 1.5rem;
        }
        
        .stat-grid, .quick-actions {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Finance Header -->
<div class="finance-header">
    <div class="welcome-content">
        <h1>👋 Welcome, {{ auth()->user()->name }}!</h1>
        <p>Finance & Bursar Dashboard</p>
    </div>
</div>

<!-- Statistics -->
<div class="stat-grid">
    <div class="stat-card gold">
        <div class="stat-icon">💰</div>
        <div class="stat-value">₦0.00</div>
        <div class="stat-label">Total Revenue</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">✅</div>
        <div class="stat-value">0</div>
        <div class="stat-label">Paid Invoices</div>
    </div>
    
    <div class="stat-card blue">
        <div class="stat-icon">📄</div>
        <div class="stat-value">0</div>
        <div class="stat-label">Pending Invoices</div>
    </div>
    
    <div class="stat-card red">
        <div class="stat-icon">⏰</div>
        <div class="stat-value">0</div>
        <div class="stat-label">Overdue Payments</div>
    </div>
</div>

<!-- Active Session Info -->
<div class="session-card">
    <div class="session-header">
        <div class="session-icon">📆</div>
        <h2 class="session-title">Current Academic Period</h2>
    </div>
    
    @php
        $activeSession = \App\Models\AcademicSession::where('is_active', true)->first();
        $activeTerm = \App\Models\Term::where('is_active', true)->first();
    @endphp
    
    @if($activeSession && $activeTerm)
        <div class="session-info">
            <div class="info-item">
                <div class="info-label">Active Session</div>
                <div class="info-value">{{ $activeSession->label }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Current Term</div>
                <div class="info-value">{{ $activeTerm->name->value ?? $activeTerm->name }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Term Period</div>
                <div class="info-value" style="font-size: 0.9375rem;">
                    {{ $activeTerm->opening_date->format('d M Y') }} — {{ $activeTerm->closing_date->format('d M Y') }}
                </div>
            </div>
        </div>
    @else
        <div style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; background: #fef3c7; border-radius: 12px; border-left: 4px solid #FFB81C;">
            <svg style="width: 24px; height: 24px; color: #d97706; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <p style="font-weight: 700; color: #92400e; margin-bottom: 0.25rem;">⚠️ No Active Session or Term</p>
                <p style="font-size: 0.875rem; color: #b45309;">Please contact the administrator to activate a session and term.</p>
            </div>
        </div>
    @endif
</div>

<!-- Coming Soon Section -->
<div class="coming-soon">
    <div class="coming-soon-icon">🚧</div>
    <h3>Finance Features Coming Soon</h3>
    <p>
        The complete finance management system including fee structures, invoices, payments, 
        and financial reports will be available in Phase 3 of the development.
    </p>
</div>

<!-- Quick Actions (Placeholder) -->
<div style="margin: 2rem 0 1.5rem;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: #FFB81C; margin-bottom: 1.5rem;">Upcoming Features</h2>
</div>

<div class="quick-actions">
    <div class="action-card" style="opacity: 0.6; cursor: not-allowed;">
        <div class="action-icon" style="background: #fef3c7; color: #FFB81C;">💳</div>
        <div class="action-content">
            <h3>Fee Structures</h3>
            <p>Configure school fees (Coming Soon)</p>
        </div>
    </div>
    
    <div class="action-card" style="opacity: 0.6; cursor: not-allowed;">
        <div class="action-icon" style="background: #eff6ff; color: #3b82f6;">📄</div>
        <div class="action-content">
            <h3>Generate Invoices</h3>
            <p>Create student invoices (Coming Soon)</p>
        </div>
    </div>
    
    <div class="action-card" style="opacity: 0.6; cursor: not-allowed;">
        <div class="action-icon" style="background: #d1fae5; color: #10b981;">💰</div>
        <div class="action-content">
            <h3>Record Payments</h3>
            <p>Process fee payments (Coming Soon)</p>
        </div>
    </div>
    
    <div class="action-card" style="opacity: 0.6; cursor: not-allowed;">
        <div class="action-icon" style="background: #fee2e2; color: #ef4444;">📊</div>
        <div class="action-content">
            <h3>Financial Reports</h3>
            <p>View revenue reports (Coming Soon)</p>
        </div>
    </div>
</div>

<!-- System Info -->
<div class="session-card">
    <div class="session-header">
        <div class="session-icon">ℹ️</div>
        <h2 class="session-title">Your Information</h2>
    </div>
    
    <div class="session-info">
        <div class="info-item">
            <div class="info-label">Your Role</div>
            <div class="info-value" style="font-size: 1rem;">
                <x-role-badge :role="auth()->user()->role?->value ?? auth()->user()->getRoleNames()->first()" />
            </div>
        </div>
        <div class="info-item">
            <div class="info-label">Last Login</div>
            <div class="info-value" style="font-size: 0.9375rem;">
                {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : 'First login' }}
            </div>
        </div>
        <div class="info-item">
            <div class="info-label">Access Level</div>
            <div class="info-value" style="font-size: 0.9375rem; color: #FFB81C;">
                ✓ Finance Management
            </div>
        </div>
    </div>
</div>
@endsection
