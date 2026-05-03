<?php

namespace App\Services\Grading\DTOs;

use Illuminate\Support\Collection;

/**
 * Immutable result of ranking all active students in a class section for one term.
 *
 * Ranking method (locked decision): "1224" — students with identical weighted
 * averages share a rank, and the next position increments by the count of tied
 * students. Example: A=18, B=18, C=15 → A=1, B=1, C=3.
 *
 * Students with no complete subjects (weighted_average=null) appear at the end
 * of `entries` with rank=null. They are NOT counted in `rankedStudents`.
 */
readonly class ClassRanking
{
    /**
     * @param  Collection<int, RankEntry>  $entries
     */
    public function __construct(
        public int $classSectionId,
        public string $classLabel,
        public int $termId,
        public Collection $entries,
        public int $totalStudents,
        public int $rankedStudents,
        public ?float $classAverage,
        public ?float $highestAverage,
        public ?float $lowestAverage,
    ) {}
}
