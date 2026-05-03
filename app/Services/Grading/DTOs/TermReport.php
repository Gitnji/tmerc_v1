<?php

namespace App\Services\Grading\DTOs;

use Illuminate\Support\Collection;

/**
 * Immutable result of computing one (student × term) full report.
 *
 * Weighted average formula (locked spec):
 *   weighted_average = Σ(subject_avg × coefficient) / Σ(coefficient)
 *   where the sum is taken only over subjects with complete averages.
 *
 * If no subject has a complete average, weighted_average is null.
 */
readonly class TermReport
{
    /**
     * @param  Collection<int, SubjectGrade>  $subjectGrades
     */
    public function __construct(
        public int $studentId,
        public string $studentName,
        public string $matricule,
        public int $termId,
        public Collection $subjectGrades,
        public float $grandTotal,
        public int $totalEffectiveCoefficient,
        public ?float $weightedAverage,
        public int $totalSubjects,
        public int $completeSubjects,
        public int $passedSubjects,
    ) {}

    public function isComplete(): bool
    {
        return $this->totalSubjects > 0
            && $this->completeSubjects === $this->totalSubjects;
    }

    public function completionPercent(): int
    {
        if ($this->totalSubjects === 0) return 0;
        return (int) round($this->completeSubjects / $this->totalSubjects * 100);
    }
}
