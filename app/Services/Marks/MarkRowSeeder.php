<?php

namespace App\Services\Marks;

use App\Models\ClassSection;
use App\Models\Mark;
use App\Models\Subject;
use App\Models\Term;

/**
 * Bulk-creates blank Mark rows for every (active student × sequence_type)
 * tuple in the (class section × subject × term) trio. Idempotent — re-running
 * after some marks are already entered won't overwrite or duplicate.
 *
 * Uses Mark::insert() to bypass model events — we don't want the activity log
 * polluted with hundreds of "blank row created" entries.
 */
class MarkRowSeeder
{
    /** @return int rows created */
    public function seedFor(ClassSection $section, Subject $subject, Term $term): int
    {
        $studentIds = $section->students()
            ->where('is_active', true)
            ->pluck('id');

        if ($studentIds->isEmpty()) {
            return 0;
        }

        // Find existing marks so we don't try to re-insert them
        $existing = Mark::query()
            ->where('subject_id', $subject->id)
            ->where('term_id', $term->id)
            ->whereIn('student_id', $studentIds)
            ->select('student_id', 'sequence_type')
            ->get()
            ->map(fn ($m) => "{$m->student_id}:{$m->sequence_type}")
            ->all();

        $existingSet = array_flip($existing);

        $now = now();
        $rows = [];

        foreach ($studentIds as $sid) {
            foreach ([Mark::SEQ_SEQUENCE, Mark::SEQ_EXAMINATION] as $type) {
                $key = "{$sid}:{$type}";
                if (isset($existingSet[$key])) continue;

                $rows[] = [
                    'student_id'         => $sid,
                    'subject_id'         => $subject->id,
                    'term_id'            => $term->id,
                    'sequence_type'      => $type,
                    'score'              => null,
                    'entered_by_user_id' => null,
                    'entered_at'         => null,
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ];
            }
        }

        if ($rows) {
            // Bulk insert in a single query — bypasses model events.
            Mark::insert($rows);
        }

        return count($rows);
    }
}
