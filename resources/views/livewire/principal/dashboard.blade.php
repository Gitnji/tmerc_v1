<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-tmerc-neutral-900">Principal Dashboard</h1>
        <p class="text-sm text-tmerc-neutral-500 mt-1">
            Welcome back, {{ auth()->user()->name }}.
        </p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-tmerc-accent/10 mb-4">
            <svg class="w-6 h-6 text-tmerc-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">
            No report cards available yet
        </h2>
        <p class="text-sm text-tmerc-neutral-500 mb-1 max-w-md mx-auto">
            Report cards will appear here as terms complete and the admin generates them.
        </p>
        <p class="text-xs text-tmerc-neutral-500 max-w-md mx-auto">
            Remarks and report card review become available from Phase 8.
        </p>
    </div>

    <div class="mt-6 bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4">
        <h3 class="text-sm font-semibold text-tmerc-neutral-700 mb-3">
            Phase 3 verification
        </h3>
        <ul class="text-xs text-tmerc-neutral-500 space-y-1.5">
            <li class="flex items-center gap-2">
                <span class="w-2 h-2 bg-tmerc-success rounded-full"></span>
                Signed in as <code class="text-tmerc-primary">{{ auth()->user()->email }}</code>
            </li>
            <li class="flex items-center gap-2">
                <span class="w-2 h-2 bg-tmerc-success rounded-full"></span>
                Role: <code class="text-tmerc-primary">{{ auth()->user()->getRoleNames()->first() }}</code>
            </li>
        </ul>
    </div>
</div>
