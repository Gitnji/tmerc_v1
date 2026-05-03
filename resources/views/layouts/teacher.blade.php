<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Teacher · TMERC' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-tmerc-neutral-100 text-tmerc-neutral-900">
    <div class="min-h-full flex flex-col">
        {{-- Topbar --}}
        <header class="bg-white shadow-sm border-b border-tmerc-neutral-300">
            <div class="px-4 lg:px-6 py-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <h1 class="text-lg font-bold text-tmerc-primary">TMERC</h1>
                    <span class="text-xs text-tmerc-neutral-500 hidden sm:inline">
                        Teacher
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-tmerc-neutral-700 hidden sm:inline">
                        {{ auth()->user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-sm text-tmerc-neutral-500 hover:text-tmerc-danger">
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 px-4 lg:px-6 py-6 pb-20 lg:pb-6 max-w-5xl mx-auto w-full">
            {{ $slot }}
        </main>

        {{-- Mobile bottom nav per Group D.4 --}}
        <nav class="fixed bottom-0 inset-x-0 bg-white border-t border-tmerc-neutral-300 px-2 py-2 flex justify-around lg:hidden">
            <a href="{{ route('teacher.dashboard') }}"
               wire:navigate
               class="flex flex-col items-center text-xs text-tmerc-primary">
                <svg class="h-5 w-5 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/>
                </svg>
                Dashboard
            </a>
            <span class="flex flex-col items-center text-xs text-tmerc-neutral-300">
                <svg class="h-5 w-5 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Assignments
            </span>
            <span class="flex flex-col items-center text-xs text-tmerc-neutral-300">
                <svg class="h-5 w-5 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profile
            </span>
        </nav>
    </div>

    @livewireScripts
</body>
</html>
