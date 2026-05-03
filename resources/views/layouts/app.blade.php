<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'TMERC' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-gradient-to-br from-tmerc-primary via-tmerc-primary-hover to-tmerc-neutral-900 text-tmerc-neutral-900">
    <main class="min-h-screen flex flex-col items-center justify-center px-4 py-12">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-white tracking-tight">TMERC</h1>
            <p class="text-sm text-tmerc-neutral-100 mt-1 opacity-80">
                Teacher Marks Entry &amp; Report Card
            </p>
        </div>

        <div class="w-full max-w-md bg-white rounded-lg shadow-2xl p-8">
            {{ $slot }}
        </div>

        <p class="mt-6 text-xs text-tmerc-neutral-100 opacity-60">
            TMERC v1.0 &middot; Skye8 Company Ltd &middot; Cameroon
        </p>
    </main>

    @livewireScripts
</body>
</html>
