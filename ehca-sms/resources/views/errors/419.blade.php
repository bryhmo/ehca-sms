<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>419 — Session Expired | EHCA-SMS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4 font-sans antialiased">
    <div class="max-w-md w-full text-center">
        <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-6xl font-bold text-gray-800 mb-2">419</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Session Expired</h2>
        <p class="text-gray-500 text-sm mb-6">
            Your session has expired or the CSRF token is invalid. Please refresh the page and try again.
        </p>
        <button onclick="window.location.reload()"
                class="bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 px-6 rounded-lg text-sm transition-colors">
            Refresh Page
        </button>
    </div>
</body>
</html>
