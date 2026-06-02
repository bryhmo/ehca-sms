<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>401 — Unauthorized | EHCA-SMS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4 font-sans antialiased">
    <div class="max-w-md w-full text-center">
        <div class="w-24 h-24 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h1 class="text-6xl font-bold text-gray-800 mb-2">401</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Unauthorized</h2>
        <p class="text-gray-500 text-sm mb-6">You must be signed in to access this page.</p>
        <a href="{{ route('login') }}"
           class="bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 px-6 rounded-lg text-sm transition-colors">
            Sign In
        </a>
    </div>
</body>
</html>
