@extends('layouts.app')

@section('title', 'Parent Dashboard')

@section('content')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary-blue) 0%, #004080 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,51,102,0.2);
    }
    
    .welcome-text h1 {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .welcome-text p {
        font-size: 1.125rem;
        opacity: 0.9;
    }
    
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.75rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border-left: 4px solid;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    
    .stat-card.blue { border-color: var(--primary-blue); }
    .stat-card.gold { border-color: var(--secondary-gold); }
    .stat-card.red { border-color: var(--accent-red); }
    .stat-card.green { border-color: #10b981; }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }
    
    .stat-card.blue .stat-icon { background: #eff6ff; color: var(--primary-blue); }
    .stat-card.gold .stat-icon { background: #fef3c7; color: var(--secondary-gold); }
    .stat-card.red .stat-icon { background: #fee2e2; color: var(--accent-red); }
    .stat-card.green .stat-icon { background: #d1fae5; color: #10b981; }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 600;
    }
    
    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .card {
        background: white;
        border-radius: 16px;
        padding: 1.75rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .card-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--primary-blue);
    }
    
    .child-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border: 2px solid #e5e7eb;
        transition: all 0.3s;
    }
    
    .child-card:hover {
        border-color: var(--primary-blue);
        transform: translateX(5px);
    }
    
    .child-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .child-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-blue) 0%, #004080 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: 900;
        box-shadow: 0 4px 12px rgba(0,51,102,0.2);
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
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }
    
    .child-stat {
        text-align: center;
        padding: 0.75rem;
        background: white;
        border-radius: 8px;
    }
    
    .child-stat-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--primary-blue);
    }
    
    .child-stat-label {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }
    
    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: var(--primary-blue);
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s;
        margin-top: 1rem;
    }
    
    .btn-view:hover {
        background: #002244;
        transform: translateY(-2px);
    }
    
    .event-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        border-radius: 12px;
        background: #f8f9fa;
        margin-bottom: 1rem;
        transition: all 0.3s;
    }
    
    .event-item:hover {
        background: #e9ecef;
    }
    
    .event-date {
        flex-shrink: 0;
        width: 60px;
        height: 60px;
        background: var(--primary-blue);
        color: white;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    .event-day {
        font-size: 1.5rem;
        font-weight: 900;
        line-height: 1;
    }
    
    .event-month {
        font-size: 0.75rem;
        text-transform: uppercase;
    }
    
    .event-content h4 {
        font-size: 0.9375rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    
    .event-content p {
        font-size: 0.8125rem;
        color: #6b7280;
    }
    
    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 640px) {
        .dashboard-header {
            padding: 1.5rem;
        }
        
        .welcome-text h1 {
            font-size: 1.5rem;
        }
        
        .stat-grid {
            grid-template-columns: 1fr;
        }
        
        .child-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Dashboard Header -->
<div class="dashboard-header">
    <div class="welcome-text">
        <h1>👋 Welcome back, {{ auth()->user()->name }}!</h1>
        <p>Here's what's happening with your children's education today</p>
    </div>
</div>

<!-- Statistics -->
<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-icon">👨‍👩‍👧‍👦</div>
        <div class="stat-value">2</div>
        <div class="stat-label">My Children</div>
    </div>
    
    <div class="stat-card gold">
        <div class="stat-icon">📚</div>
        <div class="stat-value">14</div>
        <div class="stat-label">Total Subjects</div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-icon">✅</div>
        <div class="stat-value">95%</div>
        <div class="stat-label">Attendance Rate</div>
    </div>
    
    <div class="stat-card red">
        <div class="stat-icon">💰</div>
        <div class="stat-value">₦0</div>
        <div class="stat-label">Outstanding Fees</div>
    </div>
</div>

<!-- Main Content -->
<div class="content-grid">
    <!-- Left Column: Children -->
    <div>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">My Children</h2>
            </div>
            
            <!-- Child 1 -->
            <div class="child-card">
                <div class="child-header">
                    <div class="child-avatar">AO</div>
                    <div class="child-info">
                        <h3>Adebayo Okonkwo</h3>
                        <p>JSS 2A • Student ID: STU2024001</p>
                    </div>
                </div>
                
                <div class="child-stats">
                    <div class="child-stat">
                        <div class="child-stat-value">85%</div>
                        <div class="child-stat-label">Average Score</div>
                    </div>
                    <div class="child-stat">
                        <div class="child-stat-value">96%</div>
                        <div class="child-stat-label">Attendance</div>
                    </div>
                    <div class="child-stat">
                        <div class="child-stat-value">2nd</div>
                        <div class="child-stat-label">Class Position</div>
                    </div>
                </div>
                
                <a href="#" class="btn-view">
                    View Full Report
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
            <!-- Child 2 -->
            <div class="child-card">
                <div class="child-header">
                    <div class="child-avatar">CO</div>
                    <div class="child-info">
                        <h3>Chioma Okonkwo</h3>
                        <p>JSS 1B • Student ID: STU2024045</p>
                    </div>
                </div>
                
                <div class="child-stats">
                    <div class="child-stat">
                        <div class="child-stat-value">78%</div>
                        <div class="child-stat-label">Average Score</div>
                    </div>
                    <div class="child-stat">
                        <div class="child-stat-value">94%</div>
                        <div class="child-stat-label">Attendance</div>
                    </div>
                    <div class="child-stat">
                        <div class="child-stat-value">5th</div>
                        <div class="child-stat-label">Class Position</div>
                    </div>
                </div>
                
                <a href="#" class="btn-view">
                    View Full Report
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Events & Announcements -->
    <div>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Upcoming Events</h2>
            </div>
            
            <div class="event-item">
                <div class="event-date">
                    <div class="event-day">15</div>
                    <div class="event-month">JUN</div>
                </div>
                <div class="event-content">
                    <h4>Parent-Teacher Meeting</h4>
                    <p>Discuss student progress and academic performance</p>
                </div>
            </div>
            
            <div class="event-item">
                <div class="event-date">
                    <div class="event-day">20</div>
                    <div class="event-month">JUN</div>
                </div>
                <div class="event-content">
                    <h4>Mid-Term Examinations</h4>
                    <p>All students to prepare for assessments</p>
                </div>
            </div>
            
            <div class="event-item">
                <div class="event-date">
                    <div class="event-day">30</div>
                    <div class="event-month">JUN</div>
                </div>
                <div class="event-content">
                    <h4>Sports Day</h4>
                    <p>Annual inter-house sports competition</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Quick Actions</h2>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <a href="#" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 12px; text-decoration: none; color: #1f2937; transition: all 0.3s;">
            <div style="width: 40px; height: 40px; background: #eff6ff; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary-blue); font-size: 1.25rem;">📊</div>
            <div>
                <div style="font-weight: 700; font-size: 0.9375rem;">View Reports</div>
                <div style="font-size: 0.75rem; color: #6b7280;">Academic performance</div>
            </div>
        </a>
        
        <a href="#" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 12px; text-decoration: none; color: #1f2937; transition: all 0.3s;">
            <div style="width: 40px; height: 40px; background: #fef3c7; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--secondary-gold); font-size: 1.25rem;">💳</div>
            <div>
                <div style="font-weight: 700; font-size: 0.9375rem;">Pay Fees</div>
                <div style="font-size: 0.75rem; color: #6b7280;">Make payments online</div>
            </div>
        </a>
        
        <a href="#" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 12px; text-decoration: none; color: #1f2937; transition: all 0.3s;">
            <div style="width: 40px; height: 40px; background: #d1fae5; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 1.25rem;">📅</div>
            <div>
                <div style="font-weight: 700; font-size: 0.9375rem;">Attendance</div>
                <div style="font-size: 0.75rem; color: #6b7280;">Check attendance records</div>
            </div>
        </a>
        
        <a href="#" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 12px; text-decoration: none; color: #1f2937; transition: all 0.3s;">
            <div style="width: 40px; height: 40px; background: #fee2e2; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--accent-red); font-size: 1.25rem;">💬</div>
            <div>
                <div style="font-weight: 700; font-size: 0.9375rem;">Messages</div>
                <div style="font-size: 0.75rem; color: #6b7280;">Contact teachers</div>
            </div>
        </a>
    </div>
</div>
@endsection
