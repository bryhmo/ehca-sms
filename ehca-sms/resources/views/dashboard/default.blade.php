@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-gray-600 to-gray-800 rounded-2xl p-6 text-white mb-6">
        <h1 class="text-2xl font-bold">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-gray-300 mt-1 text-sm">
            <x-role-badge :role="auth()->user()->role?->value ?? auth()->user()->getRoleNames()->first()" class="bg-white/20 text-white border-white/30" />
        </p>
        <p class="text-gray-300 mt-2 text-sm">
            Last login: {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : 'First login' }}
        </p>
    </div>

    <!-- Active Session/Term -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Current Academic Period</h2>
        @if(isset($activeSession) && $activeSession && isset($activeTerm) && $activeTerm)
            <div class="flex flex-wrap gap-4">
                <div>
                    <p class="text-xs text-gray-400">Session</p>
                    <p class="text-lg font-bold text-gray-800">{{ $activeSession->label }}</p>
                </div>
                <div class="border-l border-gray-200 pl-4">
                    <p class="text-xs text-gray-400">Term</p>
                    <p class="text-lg font-bold text-gray-800">{{ $activeTerm->name->value ?? $activeTerm->name }}</p>
                </div>
            </div>
        @else
            <p class="text-sm text-yellow-700 bg-yellow-50 rounded-lg p-3">No active session or term.</p>
        @endif
    </div>

    <!-- Placeholder -->
    <div class="bg-white rounded-xl shadow-sm border border-dashed border-gray-300 p-8 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Dashboard Coming in Phase 3</h3>
        <p class="text-sm text-gray-500 max-w-md mx-auto">
            Your role-specific dashboard will be available in Phase 3.
        </p>
    </div>
@endsection
