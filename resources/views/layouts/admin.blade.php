<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin · TMERC' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-tmerc-neutral-100 text-tmerc-neutral-900" x-data="{ sidebarOpen: false }">
    @php
        $isActive = fn (string $prefix) => str_starts_with(request()->path(), trim($prefix, '/'))
            ? 'bg-white/15 text-white font-semibold'
            : 'text-white/85 hover:bg-white/10';
    @endphp

    <div class="flex h-full">
        <aside
            class="fixed inset-y-0 left-0 z-30 w-60 bg-tmerc-primary text-white transform transition-transform lg:translate-x-0 overflow-y-auto"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        >
            <div class="px-6 py-5 border-b border-white/10">
                <h1 class="text-xl font-bold">TMERC</h1>
                <p class="text-xs opacity-70 mt-0.5">Admin</p>
            </div>
            <nav class="px-4 py-4 space-y-0.5 text-sm pb-12">
                <a href="/admin/dashboard" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/dashboard') }}">
                    Dashboard
                </a>

                <p class="px-3 pt-4 pb-1 text-xs uppercase tracking-wider opacity-50">School Setup</p>
                <a href="/admin/school" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/school') }}">
                    School Profile
                </a>
                <a href="/admin/academic-years" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/academic-years') }}">
                    Academic Years
                </a>
                <a href="/admin/terms" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/terms') }}">
                    Terms
                </a>
                <a href="/admin/grade-bands" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/grade-bands') }}">
                    Grade Bands
                </a>

                <p class="px-3 pt-4 pb-1 text-xs uppercase tracking-wider opacity-50">Academic Structure</p>
                <a href="/admin/levels" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/levels') }}">
                    Levels
                </a>
                <a href="/admin/class-sections" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/class-sections') }}">
                    Class Sections
                </a>
                <a href="/admin/subjects" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/subjects') }}">
                    Subjects
                </a>

                <p class="px-3 pt-4 pb-1 text-xs uppercase tracking-wider opacity-50">People</p>
                <a href="/admin/students" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/students') }}">
                    Students
                </a>
                <a href="/admin/enrollments/promote" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/enrollments') }}">
                    Promote Class
                </a>
                <a href="/admin/teachers" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/teachers') }}">
                    Teachers
                </a>
                <a href="/admin/teacher-assignments" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/teacher-assignments') }}">
                    Teacher Assignments
                </a>

                <p class="px-3 pt-4 pb-1 text-xs uppercase tracking-wider opacity-50">Marks &amp; Reports</p>
                <a href="/admin/teacher-assignments" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md text-white/85 hover:bg-white/10">
                    Marks Entry
                    <span class="ml-auto text-xs opacity-60">via Assignments</span>
                </a>
                <a href="/admin/report-cards" wire:navigate
                   class="flex items-center px-3 py-2 rounded-md {{ $isActive('admin/report-cards') }}">
                    Report Cards
                </a>

                <p class="px-3 pt-4 pb-1 text-xs uppercase tracking-wider opacity-50">Phase 9+</p>
                <span class="block px-3 py-1.5 text-white/40 text-xs">Audit Log Viewer</span>
                <span class="block px-3 py-1.5 text-white/40 text-xs">Async PDF Queue</span>
            </nav>
        </aside>

        <div x-show="sidebarOpen" @click="sidebarOpen = false"
             class="fixed inset-0 z-20 bg-black/40 lg:hidden" style="display: none;"></div>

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
                        @php $school = \App\Models\School::first(); @endphp
                        @if ($school)
                            <span class="font-medium">{{ $school->short_name ?? $school->name }}</span>
                            @if ($current = $school->currentAcademicYear())
                                <span class="text-tmerc-neutral-500 text-xs ml-2">{{ $current->label }}</span>
                            @endif
                        @endif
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
