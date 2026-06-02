<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Access Denied | EHCA-SMS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4 font-sans antialiased">
    <div class="max-w-md w-full text-center">
        <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
            </svg>
        </div>
        <h1 class="text-6xl font-bold text-gray-800 mb-2">403</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Access Denied</h2>
        <p class="text-gray-500 text-sm mb-2">
            You don't have permission to access this page.
        </p>
        @if(!empty($requiredRole ?? null))
            <p class="text-sm text-gray-500 mb-2">
                Required role: <span class="font-semibold text-gray-700">{{ $requiredRole }}</span>
            </p>
        @endif
        @if(!empty($message ?? null) && $message !== 'This action is unauthorized.')
            <p class="text-sm text-red-600 bg-red-50 rounded-lg px-4 py-2 mb-4">{{ $message }}</p>
        @endif
        <div class="flex gap-3 justify-center mt-6">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 px-6 rounded-lg text-sm transition-colors">
                    Go to Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 px-6 rounded-lg text-sm transition-colors">
                    Sign In
                </a>
            @endauth
            <button onclick="history.back()"
                    class="bg-white hover:bg-gray-50 text-gray-700 font-semibold py-2 px-6 rounded-lg text-sm border border-gray-300 transition-colors">
                Go Back
            </button>
        </div>
    </div>
</body>
</html>
