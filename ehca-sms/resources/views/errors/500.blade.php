<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 — Server Error | EHCA-SMS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4 font-sans antialiased">
    <div class="max-w-md w-full text-center">
        <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h1 class="text-6xl font-bold text-gray-800 mb-2">500</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Server Error</h2>
        <p class="text-gray-500 text-sm mb-6">
            Something went wrong on our end. Our team has been notified. Please try again later.
        </p>
        <div class="flex gap-3 justify-center">
            <button onclick="window.location.reload()"
                    class="bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 px-6 rounded-lg text-sm transition-colors">
                Try Again
            </button>
            <button onclick="history.back()"
                    class="bg-white hover:bg-gray-50 text-gray-700 font-semibold py-2 px-6 rounded-lg text-sm border border-gray-300 transition-colors">
                Go Back
            </button>
        </div>
    </div>
</body>
</html>
