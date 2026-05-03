<?php

namespace App\Services\Grading;

use App\Models\GradeBand;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use App\Services\Grading\DTOs\SubjectGrade;
use App\Services\Grading\DTOs\TermReport;
use Illuminate\Support\Collection;

/**
 * Pure-PHP grading calculations. Per CHANGE #17, per-subject average is the
 * simple mean of (sequence + examination); both are required for non-null.
 *
 * The weighted term average sums (subject_avg × coefficient) over complete
 * subjects only and divides by the sum of those coefficients.
 *
 * Phase 7 deliverable. Phase 8 (PDF) consumes these DTOs.
 */
class GradingService
{
    /**
     * Per-school grade-band cache. Avoids re-querying when grading a whole
     * class. Keyed by school_id, value is a Collection<GradeBand>.
     *
     * @var array<int, Collection<int, GradeBand>>
     */
    private array $gradeBandsCache = [];

    /**
     * Compute the SubjectGrade for one (student × subject × term).
     * Looks up the subject's coefficient on the student's level via
     * the level_subject pivot.
     */
    public function averageForSubject(Student $student, Subject $subject, Term $term): SubjectGrade
    {
        $student->loadMissing('classSection.level');
        $level = $student->classSection->level;

        $pivot = $level->subjects()
            ->where('subjects.id', $subject->id)
            ->wherePivot('is_active', true)
            ->first();

        $coefficient = $pivot ? (int) $pivot->pivot->coefficient : 1;

        $marks = Mark::query()
            ->where('student_id', $student->id)
            ->where('subject_id', $subject->id)
            ->where('term_id', $term->id)
            ->get(['sequence_type', 'score']);

        return $this->buildSubjectGrade(
            $student->id,
            $subject,
            $coefficient,
            $marks,
            $this->getGradeBands($level->school_id),
        );
    }

    /**
     * Compute the full TermReport for one student.
     * Issues a small fixed number of queries regardless of subject count.
     */
    public function termReport(Student $student, Term $term): TermReport
    {
        $student->loadMissing('classSection.level');
        $level = $student->classSection->level;

        $bands = $this->getGradeBands($level->school_id);

        $subjects = $level->subjects()
            ->wherePivot('is_active', true)
            ->orderBy('subjects.name')
            ->get();

        $allMarks = Mark::query()
            ->where('student_id', $student->id)
            ->where('term_id', $term->id)
            ->whereIn('subject_id', $subjects->pluck('id'))
            ->get(['subject_id', 'sequence_type', 'score'])
            ->groupBy('subject_id');

        $subjectGrades = $subjects->map(function ($subject) use ($student, $allMarks, $bands) {
            return $this->buildSubjectGrade(
                $student->id,
                $subject,
                (int) $subject->pivot->coefficient,
                $allMarks->get($subject->id, collect()),
                $bands,
            );
        });

        return $this->aggregateTermReport($student, $term, $subjectGrades);
    }

    /**
     * Bulk variant: compute TermReports for multiple students in the SAME class
     * section. Drops query count from O(students) to O(1) constant.
     *
     * @param  Collection<int, Student>  $students
     * @return Collection<int, TermReport>
     */
    public function termReportsBulk(Collection $students, Term $term): Collection
    {
        if ($students->isEmpty()) {
            return collect();
        }

        // All students must be in the same class section (typical use case).
        $first = $students->first();
        $first->loadMissing('classSection.level');
        $level = $first->classSection->level;
        $bands = $this->getGradeBands($level->school_id);

        $subjects = $level->subjects()
            ->wherePivot('is_active', true)
            ->orderBy('subjects.name')
            ->get();

        $studentIds = $students->pluck('id');
        $subjectIds = $subjects->pluck('id');

        // ONE query for ALL marks across ALL students × ALL subjects for this term
        $allMarks = Mark::query()
            ->whereIn('student_id', $studentIds)
            ->where('term_id', $term->id)
            ->whereIn('subject_id', $subjectIds)
            ->get(['student_id', 'subject_id', 'sequence_type', 'score']);

        // Group by (student_id, subject_id) for fast lookup
        $marksGrouped = [];
        foreach ($allMarks as $m) {
            $marksGrouped[$m->student_id][$m->subject_id][] = $m;
        }

        return $students->map(function (Student $student) use ($subjects, $marksGrouped, $bands, $term) {
            $studentMarks = $marksGrouped[$student->id] ?? [];

            $subjectGrades = $subjects->map(function ($subject) use ($student, $studentMarks, $bands) {
                $marks = collect($studentMarks[$subject->id] ?? []);
                return $this->buildSubjectGrade(
                    $student->id,
                    $subject,
                    (int) $subject->pivot->coefficient,
                    $marks,
                    $bands,
                );
            });

            return $this->aggregateTermReport($student, $term, $subjectGrades);
        });
    }

    /**
     * Look up the GradeBand whose [min_score, max_score] interval contains
     * the given score. Returns null if no band matches (shouldn't happen with
     * a properly-seeded school but defensive nonetheless).
     */
    public function letterFor(float $score, int $schoolId): ?GradeBand
    {
        $bands = $this->getGradeBands($schoolId);
        return $bands->first(fn ($b) =>
            (float) $b->min_score <= $score
            && $score <= (float) $b->max_score
        );
    }

    // ── Private helpers ────────────────────────────────────────────────────

    private function buildSubjectGrade(
        int $studentId,
        Subject $subject,
        int $coefficient,
        Collection $marks,
        Collection $bands,
    ): SubjectGrade {
        $seqRow = $marks->first(fn ($m) => $m->sequence_type === Mark::SEQ_SEQUENCE);
        $examRow = $marks->first(fn ($m) => $m->sequence_type === Mark::SEQ_EXAMINATION);

        $seq = $seqRow?->score !== null ? (float) $seqRow->score : null;
        $exam = $examRow?->score !== null ? (float) $examRow->score : null;

        $avg = ($seq !== null && $exam !== null)
            ? round(($seq + $exam) / 2, 2)
            : null;

        $band = null;
        if ($avg !== null) {
            $band = $bands->first(fn ($b) =>
                (float) $b->min_score <= $avg
                && $avg <= (float) $b->max_score
            );
        }

        return new SubjectGrade(
            studentId:        $studentId,
            subjectId:        $subject->id,
            subjectName:      $subject->name,
            subjectCode:      $subject->code,
            coefficient:      $coefficient,
            sequenceScore:    $seq,
            examinationScore: $exam,
            average:          $avg,
            letter:           $band?->letter,
            isPassing:        $band !== null ? (bool) $band->is_pass : null,
        );
    }

    private function aggregateTermReport(Student $student, Term $term, Collection $subjectGrades): TermReport
    {
        $grandTotal = $subjectGrades->sum(fn (SubjectGrade $sg) => $sg->weightedContribution());
        $totalEffCoef = $subjectGrades->sum(fn (SubjectGrade $sg) => $sg->effectiveCoefficient());

        $weightedAvg = $totalEffCoef > 0
            ? round($grandTotal / $totalEffCoef, 2)
            : null;

        $completeCount = $subjectGrades->filter(fn (SubjectGrade $sg) => $sg->isComplete())->count();
        $passedCount = $subjectGrades->filter(fn (SubjectGrade $sg) => $sg->isPassing === true)->count();

        return new TermReport(
            studentId:                 $student->id,
            studentName:               $student->fullName(),
            matricule:                 $student->matricule,
            termId:                    $term->id,
            subjectGrades:             $subjectGrades,
            grandTotal:                round($grandTotal, 2),
            totalEffectiveCoefficient: $totalEffCoef,
            weightedAverage:           $weightedAvg,
            totalSubjects:             $subjectGrades->count(),
            completeSubjects:          $completeCount,
            passedSubjects:            $passedCount,
        );
    }

    private function getGradeBands(int $schoolId): Collection
    {
        if (! isset($this->gradeBandsCache[$schoolId])) {
            $this->gradeBandsCache[$schoolId] = GradeBand::query()
                ->where('school_id', $schoolId)
                ->orderBy('display_order')
                ->get();
        }
        return $this->gradeBandsCache[$schoolId];
    }
}
