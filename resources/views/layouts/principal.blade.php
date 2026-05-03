<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Principal · TMERC' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-tmerc-neutral-100 text-tmerc-neutral-900" x-data="{ sidebarOpen: false }">
    <div class="flex h-full">
        <aside class="fixed inset-y-0 left-0 z-30 w-60 bg-tmerc-primary text-white transform transition-transform lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="px-6 py-5 border-b border-white/10">
                <h1 class="text-xl font-bold">TMERC</h1>
                <p class="text-xs opacity-70 mt-0.5">Principal</p>
            </div>
            <nav class="px-4 py-4 space-y-1 text-sm">
                <a href="{{ route('principal.dashboard') }}"
                   wire:navigate
                   class="flex items-center px-3 py-2 rounded-md bg-white/10 hover:bg-white/20">
                    Dashboard
                </a>
                <p class="px-3 py-2 text-xs uppercase tracking-wider opacity-50 mt-4">
                    Phase 8 onwards
                </p>
                <p class="px-3 py-1.5 text-white/40">All Report Cards</p>
                <p class="px-3 py-1.5 text-white/40">Remarks</p>
            </nav>
        </aside>

        <div x-show="sidebarOpen"
             @click="sidebarOpen = false"
             class="fixed inset-0 z-20 bg-black/40 lg:hidden"
             style="display: none;">
        </div>

        <div class="flex-1 flex flex-col lg:ml-60">
            <header class="bg-white shadow-sm border-b border-tmerc-neutral-300">
                <div class="px-4 lg:px-6 py-3 flex items-center justify-between">
                    <button @click="sidebarOpen = !sidebarOpen"
                            class="lg:hidden text-tmerc-neutral-700"
                            aria-label="Toggle sidebar">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="text-sm text-tmerc-neutral-700">
                        <span class="font-medium">No school configured</span>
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

            <main class="flex-1 px-4 lg:px-6 py-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
