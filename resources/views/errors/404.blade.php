<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Not Found · TMERC</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-tmerc-neutral-100 flex flex-col items-center justify-center px-4">
    <div class="max-w-md w-full text-center">
        <p class="text-6xl font-bold text-tmerc-primary mb-2">404</p>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mb-2">Page not found</h1>
        <p class="text-sm text-tmerc-neutral-500 mb-8">
            The page you're looking for doesn't exist or has been moved.
        </p>
        <a href="{{ auth()->check() ? auth()->user()->dashboardRoute() : '/login' }}"
           class="btn-primary inline-flex">
            Return to dashboard
        </a>
    </div>
</body>
</html>
