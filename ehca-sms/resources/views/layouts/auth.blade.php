<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EHCA-SMS') }} — @yield('title', 'Authentication')</title>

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
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            overflow-x: hidden;
            overflow-y: auto;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
        }
        
        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="none"/><circle cx="50" cy="50" r="40" stroke="rgba(255,255,255,0.1)" stroke-width="2" fill="none"/></svg>');
            opacity: 0.3;
            animation: float 20s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .auth-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            margin: 2rem auto;
        }
        
        .auth-left {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #004080 100%);
            padding: 3rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            min-height: 600px;
        }
        
        .auth-left::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        
        .logo-container {
            position: relative;
            z-index: 2;
            margin-bottom: 2rem;
        }
        
        .logo-circle {
            width: 140px;
            height: 140px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin: 0 auto;
            border: 6px solid var(--secondary-gold);
        }
        
        .logo-circle img {
            width: 110px;
            height: 110px;
            object-fit: contain;
        }
        
        .logo-fallback {
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 110px;
            height: 110px;
        }
        
        .logo-fallback span {
            font-size: 2rem;
            font-weight: 900;
            color: var(--primary-blue);
        }
        
        .auth-left h1 {
            font-size: 1.75rem;
            font-weight: 900;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }
        
        .auth-left .motto {
            font-size: 1rem;
            font-style: italic;
            color: var(--secondary-gold);
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }
        
        .auth-left .subtitle {
            font-size: 0.875rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        
        .features-list {
            margin-top: 3rem;
            text-align: left;
            position: relative;
            z-index: 2;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }
        
        .feature-icon {
            width: 40px;
            height: 40px;
            background: var(--secondary-gold);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        
        .feature-text h4 {
            font-size: 0.875rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .feature-text p {
            font-size: 0.75rem;
            opacity: 0.8;
        }
        
        .auth-right {
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
            max-height: 100vh;
        }
        
        .form-header {
            margin-bottom: 2rem;
        }
        
        .form-header h2 {
            font-size: 1.875rem;
            font-weight: 900;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
        }
        
        .form-header p {
            color: #666;
            font-size: 0.95rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: white;
            box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1);
        }
        
        .form-input.error {
            border-color: #dc3545;
            background: #fff5f5;
        }
        
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            padding: 0.25rem;
        }
        
        .password-toggle:hover {
            color: var(--primary-blue);
        }
        
        .btn-primary {
            width: 100%;
            padding: 1rem;
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(0, 51, 102, 0.3);
        }
        
        .btn-primary:hover {
            background: #002244;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 51, 102, 0.4);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .checkbox-container input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .checkbox-container label {
            font-size: 0.875rem;
            color: #666;
            cursor: pointer;
            margin: 0;
        }
        
        .link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: color 0.3s;
        }
        
        .link:hover {
            color: var(--secondary-gold);
        }
        
        .footer-text {
            text-align: center;
            margin-top: 2rem;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.75rem;
        }
        
        /* Responsive */
        @media (max-width: 968px) {
            body {
                padding: 1rem;
                align-items: flex-start;
            }
            
            .auth-container {
                grid-template-columns: 1fr;
                max-width: 500px;
                margin: 1rem auto;
            }
            
            .auth-left {
                display: none;
            }
            
            .auth-right {
                padding: 2rem 1.5rem;
                max-height: none;
            }
        }
        
        @media (max-width: 640px) {
            body {
                padding: 0.5rem;
            }
            
            .auth-container {
                border-radius: 16px;
                margin: 0.5rem auto;
            }
            
            .auth-right {
                padding: 1.5rem 1.25rem;
            }
            
            .form-header h2 {
                font-size: 1.5rem;
            }
            
            .form-header p {
                font-size: 0.875rem;
            }
            
            .logo-circle {
                width: 100px;
                height: 100px;
            }
            
            .logo-circle img {
                width: 80px;
                height: 80px;
            }
            
            .auth-left h1 {
                font-size: 1.5rem;
            }
            
            .feature-item {
                padding: 0.75rem;
            }
            
            .feature-icon {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 0;
            }
            
            .auth-container {
                border-radius: 0;
                margin: 0;
                min-height: 100vh;
            }
            
            .auth-right {
                padding: 1.5rem 1rem;
            }
            
            .form-header h2 {
                font-size: 1.375rem;
            }
            
            .form-input {
                padding: 0.75rem 0.875rem;
                font-size: 0.875rem;
            }
            
            .btn-primary {
                padding: 0.875rem;
                font-size: 0.95rem;
            }
            
            .footer-text {
                font-size: 0.7rem;
                padding: 0 1rem;
            }
        }
        
        @media (max-width: 360px) {
            .auth-right {
                padding: 1.25rem 0.875rem;
            }
            
            .form-header h2 {
                font-size: 1.25rem;
            }
            
            .form-group {
                margin-bottom: 1.25rem;
            }
        }
        
        /* Landscape mobile devices */
        @media (max-height: 600px) and (orientation: landscape) {
            body {
                align-items: flex-start;
                padding: 1rem;
            }
            
            .auth-container {
                margin: 1rem auto;
            }
            
            .auth-left {
                min-height: auto;
                padding: 2rem 1.5rem;
            }
            
            .auth-right {
                padding: 2rem 1.5rem;
            }
            
            .logo-circle {
                width: 80px;
                height: 80px;
                margin-bottom: 1rem;
            }
            
            .logo-circle img {
                width: 65px;
                height: 65px;
            }
            
            .features-list {
                margin-top: 1.5rem;
            }
            
            .feature-item {
                margin-bottom: 1rem;
                padding: 0.75rem;
            }
        }
        
        /* Tablet landscape */
        @media (min-width: 769px) and (max-width: 1024px) {
            .auth-container {
                max-width: 900px;
            }
            
            .auth-left {
                padding: 2.5rem 2rem;
            }
            
            .auth-right {
                padding: 2.5rem 2rem;
            }
        }
        
        /* Large tablets and small laptops */
        @media (min-width: 1025px) and (max-width: 1200px) {
            .auth-container {
                max-width: 1000px;
            }
        }
        
        /* Custom scrollbar for auth-right */
        .auth-right::-webkit-scrollbar {
            width: 6px;
        }
        
        .auth-right::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .auth-right::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        
        .auth-right::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Left Side - Branding -->
        <div class="auth-left">
            <div class="logo-container">
                <div class="logo-circle">
                    <img src="{{ asset('images/logo.png') }}" 
                         alt="ECWA Hills Christian Academy"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="logo-fallback">
                        <span>EHCA</span>
                    </div>
                </div>
            </div>
            
            <h1>ECWA Hills Christian Academy</h1>
            <p class="motto">"Walk in Wisdom"</p>
            <p class="subtitle">School Management System</p>
            
            <div class="features-list">
                <div class="feature-item">
                    <div class="feature-icon">🎓</div>
                    <div class="feature-text">
                        <h4>Academic Excellence</h4>
                        <p>Quality education for JSS1-JSS3</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✝️</div>
                    <div class="feature-text">
                        <h4>Christ-Centered</h4>
                        <p>Faith-based learning environment</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🏆</div>
                    <div class="feature-text">
                        <h4>Character Development</h4>
                        <p>Building future leaders</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Form -->
        <div class="auth-right">
            @yield('content')
        </div>
    </div>
    
    <p class="footer-text">
        &copy; {{ date('Y') }} ECWA Hills Christian Academy. All rights reserved.
    </p>
</body>
</html>
