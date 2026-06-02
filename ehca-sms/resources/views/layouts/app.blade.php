<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EHCA-SMS') }} — @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary-blue: #003366;
            --secondary-gold: #FFB81C;
            --accent-red: #CC0000;
            --dark-gray: #2C3E50;
            --light-gray: #F8F9FA;
            --sidebar-width: 280px;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; }
        
        /* Top Navigation */
        .top-nav { 
            background: white; 
            border-bottom: 1px solid #e5e7eb; 
            position: fixed; 
            top: 0; 
            left: 0; 
            right: 0; 
            height: 70px; 
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .nav-container { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            height: 100%; 
            padding: 0 1.5rem; 
        }
        
        .logo-section { 
            display: flex; 
            align-items: center; 
            gap: 1rem; 
            min-width: var(--sidebar-width);
        }
        
        .logo-circle { 
            width: 45px; 
            height: 45px; 
            background: var(--primary-blue); 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,51,102,0.2);
        }
        
        .logo-circle img { width: 35px; height: 35px; object-fit: contain; }
        
        .logo-text h1 { 
            font-size: 1.125rem; 
            font-weight: 800; 
            color: var(--primary-blue); 
            margin: 0; 
        }
        
        .logo-text p { 
            font-size: 0.7rem; 
            color: var(--secondary-gold); 
            font-style: italic; 
            margin: 0; 
        }
        
        .session-badge { 
            display: inline-flex; 
            align-items: center; 
            gap: 0.5rem; 
            background: #ecfdf5; 
            color: #059669; 
            padding: 0.5rem 1rem; 
            border-radius: 50px; 
            font-size: 0.875rem; 
            font-weight: 600;
            border: 1px solid #a7f3d0;
        }
        
        .session-dot { 
            width: 8px; 
            height: 8px; 
            background: #10b981; 
            border-radius: 50%; 
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        /* Sidebar */
        .sidebar { 
            position: fixed; 
            top: 70px; 
            left: 0; 
            bottom: 0; 
            width: var(--sidebar-width); 
            background: white; 
            border-right: 1px solid #e5e7eb; 
            overflow-y: auto; 
            z-index: 999;
            transition: transform 0.3s ease;
        }
        
        .sidebar::-webkit-scrollbar { width: 6px; }
        .sidebar::-webkit-scrollbar-track { background: #f1f1f1; }
        .sidebar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .sidebar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .sidebar-nav { padding: 1.5rem 1rem; }
        
        .nav-section { margin-bottom: 2rem; }
        
        .nav-section-title { 
            font-size: 0.75rem; 
            font-weight: 700; 
            color: #9ca3af; 
            text-transform: uppercase; 
            letter-spacing: 0.05em; 
            padding: 0 1rem; 
            margin-bottom: 0.75rem;
        }
        
        .nav-link { 
            display: flex; 
            align-items: center; 
            gap: 0.875rem; 
            padding: 0.75rem 1rem; 
            border-radius: 12px; 
            font-size: 0.9375rem; 
            font-weight: 500; 
            color: #4b5563; 
            text-decoration: none; 
            transition: all 0.2s;
            margin-bottom: 0.25rem;
        }
        
        .nav-link:hover { background: #f3f4f6; color: var(--primary-blue); }
        
        .nav-link.active { 
            background: linear-gradient(135deg, var(--primary-blue) 0%, #004080 100%); 
            color: white; 
            box-shadow: 0 4px 12px rgba(0,51,102,0.2);
        }
        
        .nav-link svg { width: 20px; height: 20px; flex-shrink: 0; }
        
        /* Main Content */
        .main-content { 
            margin-left: var(--sidebar-width); 
            margin-top: 70px; 
            padding: 2rem; 
            min-height: calc(100vh - 70px);
        }
        
        /* User Menu */
        .user-menu { position: relative; }
        
        .user-avatar { 
            width: 45px; 
            height: 45px; 
            background: linear-gradient(135deg, var(--primary-blue) 0%, #004080 100%); 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            font-weight: 700; 
            font-size: 1rem; 
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,51,102,0.2);
            transition: transform 0.2s;
        }
        
        .user-avatar:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,51,102,0.3); }
        
        .user-dropdown { 
            position: absolute; 
            right: 0; 
            top: calc(100% + 0.5rem); 
            width: 280px; 
            background: white; 
            border-radius: 16px; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.15); 
            border: 1px solid #e5e7eb; 
            overflow: hidden;
            z-index: 1001;
        }
        
        .user-dropdown-header { 
            padding: 1.25rem; 
            background: linear-gradient(135deg, var(--primary-blue) 0%, #004080 100%); 
            color: white;
        }
        
        .user-dropdown-header h4 { font-size: 1rem; font-weight: 700; margin-bottom: 0.25rem; }
        .user-dropdown-header p { font-size: 0.8125rem; opacity: 0.9; }
        
        .user-dropdown-menu { padding: 0.5rem; }
        
        .dropdown-link { 
            display: flex; 
            align-items: center; 
            gap: 0.75rem; 
            padding: 0.75rem 1rem; 
            border-radius: 10px; 
            font-size: 0.875rem; 
            color: #4b5563; 
            text-decoration: none; 
            transition: all 0.2s;
        }
        
        .dropdown-link:hover { background: #f3f4f6; color: var(--primary-blue); }
        .dropdown-link.logout { color: #dc2626; }
        .dropdown-link.logout:hover { background: #fef2f2; }
        
        .dropdown-divider { height: 1px; background: #e5e7eb; margin: 0.5rem 0; }
        
        /* Mobile Menu Button */
        .mobile-menu-btn { 
            display: none; 
            background: none; 
            border: none; 
            padding: 0.5rem; 
            cursor: pointer; 
            color: var(--primary-blue);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-menu-btn { display: block; }
            .logo-section { min-width: auto; }
            .session-badge { display: none; }
        }
        
        @media (max-width: 640px) {
            .nav-container { padding: 0 1rem; }
            .main-content { padding: 1rem; }
            .logo-text h1 { font-size: 0.95rem; }
            .logo-text p { display: none; }
            .user-info { display: none; }
        }
        
        /* Sidebar Overlay */
        .sidebar-overlay { 
            display: none; 
            position: fixed; 
            top: 70px; 
            left: 0; 
            right: 0; 
            bottom: 0; 
            background: rgba(0,0,0,0.5); 
            z-index: 998;
        }
        
        .sidebar-overlay.show { display: block; }
    </style>

    @stack('styles')
</head>
<body x-data="{ sidebarOpen: false, userMenuOpen: false }">

    <!-- Top Navigation -->
    <nav class="top-nav">
        <div class="nav-container">
            <!-- Left: Logo & Menu Button -->
            <div style="display: flex; align-items: center; gap: 1rem;">
                <button @click="sidebarOpen = !sidebarOpen" class="mobile-menu-btn">
                    <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                
                <div class="logo-section">
                    <div class="logo-circle">
                        <img src="{{ asset('images/logo.png') }}" alt="EHCA" onerror="this.style.display='none'">
                    </div>
                    <div class="logo-text">
                        <h1>EHCA-SMS</h1>
                        <p>"Walk in Wisdom"</p>
                    </div>
                </div>
            </div>

            <!-- Center: Active Session -->
            <div style="display: flex; align-items: center;">
                @php
                    $activeSession = \App\Models\AcademicSession::where('is_active', true)->first();
                    $activeTerm = \App\Models\Term::where('is_active', true)->first();
                @endphp
                @if($activeSession && $activeTerm)
                    <div class="session-badge">
                        <span class="session-dot"></span>
                        <span>{{ $activeSession->label }} — {{ $activeTerm->name->value ?? $activeTerm->name }}</span>
                    </div>
                @endif
            </div>

            <!-- Right: User Menu -->
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <div class="user-info" style="text-align: right; display: none;">
                    <p style="font-size: 0.875rem; font-weight: 600; color: #1f2937; margin-bottom: 0.125rem;">{{ auth()->user()->name }}</p>
                    <x-role-badge :role="auth()->user()->role?->value ?? auth()->user()->getRoleNames()->first()" />
                </div>
                
                <div class="user-menu">
                    <div class="user-avatar" @click="userMenuOpen = !userMenuOpen">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    
                    <div x-show="userMenuOpen" 
                         @click.outside="userMenuOpen = false"
                         x-transition
                         class="user-dropdown"
                         style="display: none;">
                        <div class="user-dropdown-header">
                            <h4>{{ auth()->user()->name }}</h4>
                            <p>{{ auth()->user()->email }}</p>
                        </div>
                        <div class="user-dropdown-menu">
                            <a href="{{ route('profile.edit') }}" class="dropdown-link">
                                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                My Profile
                            </a>
                            <a href="{{ route('password.change') }}" class="dropdown-link">
                                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                                Change Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-link logout" style="width: 100%; border: none; background: none; cursor: pointer; text-align: left;">
                                    <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" :class="{ 'show': sidebarOpen }" @click="sidebarOpen = false"></div>

    <!-- Sidebar -->
    <aside class="sidebar" :class="{ 'open': sidebarOpen }">
        <nav class="sidebar-nav">

            <!-- Dashboard -->
            <div class="nav-section">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>
            </div>

            <!-- Admin Section -->
            @role('super_administrator')
            <div class="nav-section">
                <div class="nav-section-title">Administration</div>
                <a href="{{ route('admin.index') }}" class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Admin Panel
                </a>
                <a href="{{ route('admin.sessions.index') }}" class="nav-link {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Academic Sessions
                </a>
                <a href="{{ route('admin.terms.index') }}" class="nav-link {{ request()->routeIs('admin.terms.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Terms
                </a>
                <a href="{{ route('admin.classes.index') }}" class="nav-link {{ request()->routeIs('admin.classes.*') || request()->routeIs('admin.class-arms.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Classes & Arms
                </a>
                <a href="{{ route('admin.subjects.index') }}" class="nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Subjects
                </a>
            </div>
            @endrole

            <!-- Academic Section -->
            @hasanyrole('super_administrator|principal|vp_academics')
            <div class="nav-section">
                <div class="nav-section-title">Academics</div>
                <a href="{{ route('academic.index') }}" class="nav-link {{ request()->routeIs('academic.index') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Academics
                </a>
                @hasanyrole('super_administrator|vp_academics')
                <a href="{{ route('academic.class-arm-subjects.index') }}" class="nav-link {{ request()->routeIs('academic.class-arm-subjects.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    Subject Assignment
                </a>
                <a href="{{ route('academic.teacher-subjects.index') }}" class="nav-link {{ request()->routeIs('academic.teacher-subjects.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Teacher Assignment
                </a>
                @endhasanyrole
            </div>
            @endhasanyrole

            <!-- Finance Section -->
            @hasanyrole('super_administrator|principal|bursar')
            <div class="nav-section">
                <div class="nav-section-title">Finance</div>
                <a href="{{ route('finance.index') }}" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Finance
                </a>
            </div>
            @endhasanyrole

            <!-- Teacher Section -->
            @hasanyrole('super_administrator|teacher')
            <div class="nav-section">
                <div class="nav-section-title">Teaching</div>
                <a href="{{ route('teacher.index') }}" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    My Classes
                </a>
            </div>
            @endhasanyrole

            <!-- Parent Section -->
            @role('parent')
            <div class="nav-section">
                <div class="nav-section-title">My Children</div>
                <a href="{{ route('parent.index') }}" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Parent Portal
                </a>
            </div>
            @endrole

        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Flash Messages -->
        @if(session('success'))
            <x-alert type="success" :message="session('success')" class="mb-4" />
        @endif
        @if(session('error'))
            <x-alert type="error" :message="session('error')" class="mb-4" />
        @endif
        @if(session('warning'))
            <x-alert type="warning" :message="session('warning')" class="mb-4" />
        @endif
        @if(session('info'))
            <x-alert type="info" :message="session('info')" class="mb-4" />
        @endif

        <!-- Breadcrumb -->
        @hasSection('breadcrumb')
            <div style="margin-bottom: 1.5rem;">
                @yield('breadcrumb')
            </div>
        @endif

        <!-- Page Content -->
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
