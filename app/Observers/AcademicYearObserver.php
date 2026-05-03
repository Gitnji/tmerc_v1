<?php

namespace App\Observers;

use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;

/**
 * Per Group G.6: exactly one academic_years.is_current=true per school.
 *
 * When a year is set is_current=true, all sibling years for the same school
 * must be flipped to is_current=false. We do this transactionally and only
 * when is_current was actually changed (not on every save).
 */
class AcademicYearObserver
{
    public function saving(AcademicYear $year): void
    {
        if (! $year->is_current) {
            return;
        }

        // is_current=true; flip siblings inside a transaction.
        if (! $year->isDirty('is_current') && ! $year->wasRecentlyCreated) {
            return; // nothing changed; skip
        }

        DB::transaction(function () use ($year) {
            AcademicYear::where('school_id', $year->school_id)
                ->where('id', '!=', $year->id ?? 0)
                ->where('is_current', true)
                ->update(['is_current' => false]);
        });
    }
}
