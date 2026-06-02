<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>429 — Too Many Requests | EHCA-SMS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4 font-sans antialiased">
    <div class="max-w-md w-full text-center">
        <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
        <h1 class="text-6xl font-bold text-gray-800 mb-2">429</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Too Many Requests</h2>
        <p class="text-gray-500 text-sm mb-6">
            You've made too many requests in a short period. Please wait a moment before trying again.
        </p>
        <button onclick="history.back()"
                class="bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 px-6 rounded-lg text-sm transition-colors">
            Go Back
        </button>
    </div>
</body>
</html>
