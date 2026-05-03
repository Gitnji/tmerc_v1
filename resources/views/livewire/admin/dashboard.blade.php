<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-tmerc-neutral-900">Admin Dashboard</h1>
        <p class="text-sm text-tmerc-neutral-500 mt-1">Welcome back, {{ auth()->user()->name }}.</p>
    </div>

    @if (! $school)
        {{-- First-run experience per Group G.2 --}}
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-tmerc-primary/10 mb-4">
                <svg class="w-6 h-6 text-tmerc-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">Welcome to TMERC</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6 max-w-md mx-auto">
                Start by configuring your school. After that, set up your academic year, terms, levels, class sections, and subjects.
            </p>
            <a href="/admin/school" wire:navigate class="btn-primary inline-flex">
                Configure School
            </a>
        </div>
    @else
        {{-- KPI strip --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4">
                <div class="text-xs text-tmerc-neutral-500 uppercase tracking-wider">Students</div>
                <div class="text-2xl font-bold text-tmerc-neutral-900 mt-1">{{ $stats['studentsCount'] }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4">
                <div class="text-xs text-tmerc-neutral-500 uppercase tracking-wider">Class Sections</div>
                <div class="text-2xl font-bold text-tmerc-neutral-900 mt-1">{{ $stats['sectionsCount'] }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4">
                <div class="text-xs text-tmerc-neutral-500 uppercase tracking-wider">Subjects</div>
                <div class="text-2xl font-bold text-tmerc-neutral-900 mt-1">{{ $stats['subjectsCount'] }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4">
                <div class="text-xs text-tmerc-neutral-500 uppercase tracking-wider">Active Term</div>
                <div class="text-base font-semibold text-tmerc-neutral-900 mt-1 truncate">
                    {{ $stats['currentTerm']?->name ?? '—' }}
                </div>
                <div class="text-xs text-tmerc-neutral-500">
                    {{ $stats['currentYear']?->label ?? 'No current year' }}
                </div>
            </div>
        </div>

        {{-- Setup progress checklist --}}
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6">
            <h2 class="text-base font-semibold text-tmerc-neutral-900 mb-4">Setup progress</h2>
            <ul class="space-y-2 text-sm">
                <li class="flex items-center gap-3">
                    <span class="w-5 h-5 rounded-full bg-tmerc-success text-white flex items-center justify-center text-xs">✓</span>
                    School configured ({{ $stats['school']->name }})
                </li>
                <li class="flex items-center gap-3">
                    @if ($stats['currentYear'])
                        <span class="w-5 h-5 rounded-full bg-tmerc-success text-white flex items-center justify-center text-xs">✓</span>
                        Academic year set: {{ $stats['currentYear']->label }}
                    @else
                        <span class="w-5 h-5 rounded-full bg-tmerc-neutral-300 text-tmerc-neutral-700 flex items-center justify-center text-xs">○</span>
                        <a href="/admin/academic-years" wire:navigate class="text-tmerc-primary hover:underline">Set current academic year</a>
                    @endif
                </li>
                <li class="flex items-center gap-3">
                    @if ($stats['termsCount'] > 0)
                        <span class="w-5 h-5 rounded-full bg-tmerc-success text-white flex items-center justify-center text-xs">✓</span>
                        {{ $stats['termsCount'] }} term(s) configured
                    @else
                        <span class="w-5 h-5 rounded-full bg-tmerc-neutral-300 text-tmerc-neutral-700 flex items-center justify-center text-xs">○</span>
                        <a href="/admin/terms" wire:navigate class="text-tmerc-primary hover:underline">Configure terms</a>
                    @endif
                </li>
                <li class="flex items-center gap-3">
                    @if ($stats['levelsCount'] > 0)
                        <span class="w-5 h-5 rounded-full bg-tmerc-success text-white flex items-center justify-center text-xs">✓</span>
                        {{ $stats['levelsCount'] }} level(s) configured
                    @else
                        <span class="w-5 h-5 rounded-full bg-tmerc-neutral-300 text-tmerc-neutral-700 flex items-center justify-center text-xs">○</span>
                        <a href="/admin/levels" wire:navigate class="text-tmerc-primary hover:underline">Configure levels</a>
                    @endif
                </li>
                <li class="flex items-center gap-3">
                    @if ($stats['sectionsCount'] > 0)
                        <span class="w-5 h-5 rounded-full bg-tmerc-success text-white flex items-center justify-center text-xs">✓</span>
                        {{ $stats['sectionsCount'] }} class section(s)
                    @else
                        <span class="w-5 h-5 rounded-full bg-tmerc-neutral-300 text-tmerc-neutral-700 flex items-center justify-center text-xs">○</span>
                        <a href="/admin/class-sections" wire:navigate class="text-tmerc-primary hover:underline">Add class sections</a>
                    @endif
                </li>
                <li class="flex items-center gap-3">
                    @if ($stats['subjectsCount'] > 0)
                        <span class="w-5 h-5 rounded-full bg-tmerc-success text-white flex items-center justify-center text-xs">✓</span>
                        {{ $stats['subjectsCount'] }} subject(s) created
                    @else
                        <span class="w-5 h-5 rounded-full bg-tmerc-neutral-300 text-tmerc-neutral-700 flex items-center justify-center text-xs">○</span>
                        <a href="/admin/subjects" wire:navigate class="text-tmerc-primary hover:underline">Add subjects</a>
                    @endif
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-5 h-5 rounded-full bg-tmerc-neutral-300 text-tmerc-neutral-700 flex items-center justify-center text-xs">○</span>
                    <span class="text-tmerc-neutral-500">Attach subjects to levels with coefficients (Phase 4b)</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-5 h-5 rounded-full bg-tmerc-neutral-300 text-tmerc-neutral-700 flex items-center justify-center text-xs">○</span>
                    <span class="text-tmerc-neutral-500">Add students (Phase 4b)</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-5 h-5 rounded-full bg-tmerc-neutral-300 text-tmerc-neutral-700 flex items-center justify-center text-xs">○</span>
                    <span class="text-tmerc-neutral-500">Register teachers and assign them (Phase 5)</span>
                </li>
            </ul>
        </div>
    @endif
</div>
