<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden · TMERC</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-tmerc-neutral-100 flex flex-col items-center justify-center px-4">
    <div class="max-w-md w-full text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-tmerc-danger/10 mb-6">
            <svg class="w-8 h-8 text-tmerc-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mb-2">Access denied</h1>
        <p class="text-sm text-tmerc-neutral-500 mb-2">
            {{ $exception->getMessage() ?: "You don't have permission to view this page." }}
        </p>
        <p class="text-xs text-tmerc-neutral-500 mb-8">
            If you believe this is a mistake, contact your administrator.
        </p>
        <a href="{{ auth()->check() ? auth()->user()->dashboardRoute() : '/login' }}"
           class="btn-primary inline-flex">
            Return to dashboard
        </a>
    </div>
</body>
</html>
