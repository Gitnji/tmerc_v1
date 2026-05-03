<?php

namespace App\Services\Grading\DTOs;

/**
 * Immutable result of computing one (student × subject × term) grade.
 *
 * Per CHANGE #17, average = simple mean of (sequence + examination); both
 * required for a non-null average. If either is null, average is null and
 * the subject is excluded from the weighted term calculation.
 */
readonly class SubjectGrade
{
    public function __construct(
        public int $studentId,
        public int $subjectId,
        public string $subjectName,
        public ?string $subjectCode,
        public int $coefficient,
        public ?float $sequenceScore,
        public ?float $examinationScore,
        public ?float $average,
        public ?string $letter,
        public ?bool $isPassing,
    ) {}

    public function isComplete(): bool
    {
        return $this->average !== null;
    }

    /**
     * Contribution to the grand total used in the weighted term average.
     * Returns 0 if the subject is incomplete (no average computed).
     */
    public function weightedContribution(): float
    {
        return $this->isComplete() ? $this->average * $this->coefficient : 0.0;
    }

    /**
     * Effective coefficient — equals the configured coefficient if the
     * subject has a complete average, 0 otherwise.
     */
    public function effectiveCoefficient(): int
    {
        return $this->isComplete() ? $this->coefficient : 0;
    }
}
