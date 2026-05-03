<?php

namespace App\Services\Grading\DTOs;

/**
 * One student's position in a ClassRanking. Rank is null when the student
 * has no complete subjects yet (placed at end of entries collection).
 */
readonly class RankEntry
{
    public function __construct(
        public TermReport $termReport,
        public ?int $rank,
    ) {}
}
