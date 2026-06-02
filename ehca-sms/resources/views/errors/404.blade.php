<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — Not Found | EHCA-SMS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4 font-sans antialiased">
    <div class="max-w-md w-full text-center">
        <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-6xl font-bold text-gray-800 mb-2">404</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Page Not Found</h2>
        <p class="text-gray-500 text-sm mb-6">The page you're looking for doesn't exist or has been moved.</p>
        <div class="flex gap-3 justify-center">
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
