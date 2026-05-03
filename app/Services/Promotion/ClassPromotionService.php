<?php

namespace App\Services\Promotion;

use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\Student;
use App\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;

/**
 * Per Group C — orchestrates year-end class promotion.
 *
 * Inputs: source class section + source academic year, target class section +
 * target academic year, plus a per-student decision map (promote / repeat /
 * withdraw / custom).
 */
class ClassPromotionService
{
    /**
     * @param  array<int, array{action: string, custom_class_section_id?: ?int}>  $decisions
     * @return array{promoted: int, repeated: int, withdrawn: int, custom: int, skipped: int}
     */
    public function execute(
        ClassSection $sourceSection,
        AcademicYear $sourceYear,
        ?ClassSection $defaultTarget,
        AcademicYear $targetYear,
        array $decisions,
    ): array {
        $stats = ['promoted' => 0, 'repeated' => 0, 'withdrawn' => 0, 'custom' => 0, 'skipped' => 0];

        DB::transaction(function () use (&$stats, $sourceSection, $defaultTarget, $targetYear, $decisions) {

            $students = Student::where('class_section_id', $sourceSection->id)
                ->where('is_active', true)
                ->get();

            foreach ($students as $student) {
                $decision = $decisions[$student->id] ?? null;
                if (! $decision) {
                    $stats['skipped']++;
                    continue;
                }

                switch ($decision['action']) {
                    case 'promote':
                        if (! $defaultTarget) { $stats['skipped']++; break; }
                        $this->createEnrollment($student, $defaultTarget, $targetYear, 'promotion');
                        $stats['promoted']++;
                        break;

                    case 'repeat':
                        $this->createEnrollment($student, $sourceSection, $targetYear, 'repeat');
                        $stats['repeated']++;
                        break;

                    case 'withdraw':
                        $student->update(['is_active' => false]);
                        $stats['withdrawn']++;
                        break;

                    case 'custom':
                        $customId = $decision['custom_class_section_id'] ?? null;
                        if (! $customId) { $stats['skipped']++; break; }
                        $custom = ClassSection::find($customId);
                        if (! $custom) { $stats['skipped']++; break; }
                        $this->createEnrollment($student, $custom, $targetYear, 'transfer');
                        $stats['custom']++;
                        break;

                    default:
                        $stats['skipped']++;
                }
            }
        });

        return $stats;
    }

    private function createEnrollment(
        Student $student,
        ClassSection $section,
        AcademicYear $year,
        string $reason,
    ): void {
        // The StudentEnrollmentObserver flips siblings to is_current=false
        // and syncs students.class_section_id automatically.
        StudentEnrollment::updateOrCreate(
            [
                'student_id'       => $student->id,
                'academic_year_id' => $year->id,
            ],
            [
                'class_section_id' => $section->id,
                'enrolled_on'      => now(),
                'reason'           => $reason,
                'is_current'       => true,
            ]
        );
    }
}
