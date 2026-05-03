<?php

namespace App\Observers;

use App\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;

/**
 * Per Group G.6 (and CHANGE #11):
 *  - exactly one student_enrollments.is_current=true per student
 *  - students.class_section_id mirrors that current enrollment for fast lookups
 *
 * This observer fires on save. The migration's partial unique index is the
 * absolute floor; this observer is the cooperative layer that keeps the
 * denormalized students.class_section_id in sync.
 */
class StudentEnrollmentObserver
{
    public function saving(StudentEnrollment $enrollment): void
    {
        if (! $enrollment->is_current) {
            return;
        }

        DB::transaction(function () use ($enrollment) {
            // Flip sibling enrollments to non-current
            StudentEnrollment::where('student_id', $enrollment->student_id)
                ->where('id', '!=', $enrollment->id ?? 0)
                ->where('is_current', true)
                ->update(['is_current' => false]);
        });
    }

    public function saved(StudentEnrollment $enrollment): void
    {
        if (! $enrollment->is_current) {
            return;
        }

        // Sync the denormalized current-class pointer on the student.
        DB::table('students')
            ->where('id', $enrollment->student_id)
            ->update(['class_section_id' => $enrollment->class_section_id]);
    }
}
