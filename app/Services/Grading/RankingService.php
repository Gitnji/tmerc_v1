<?php

namespace App\Services\Grading;

use App\Models\ClassSection;
use App\Models\Term;
use App\Services\Grading\DTOs\ClassRanking;
use App\Services\Grading\DTOs\RankEntry;
use App\Services\Grading\DTOs\TermReport;
use Illuminate\Support\Collection;

/**
 * Builds a full ClassRanking for one (class section × term).
 *
 * Ranking method: "1224" — students with identical weighted averages share
 * a rank, and the next position increments by the count of tied students.
 * Example: A=18.0, B=18.0, C=15.0 → A=1, B=1, C=3.
 *
 * Students with no complete subjects (weighted_average=null) appear at the
 * end of `entries` with rank=null.
 */
class RankingService
{
    public function __construct(
        private GradingService $grading = new GradingService(),
    ) {}

    public function rankClass(ClassSection $section, Term $term): ClassRanking
    {
        $section->loadMissing('level');

        // Active students only — inactive students excluded from ranking
        $students = $section->students()
            ->where('is_active', true)
            ->orderBy('last_name')->orderBy('first_name')
            ->get();

        // Bulk-compute term reports (constant query count regardless of class size)
        $reports = $this->grading->termReportsBulk($students, $term);

        // Sort by weighted average descending; nulls last (treated as -1 sentinel)
        $sorted = $reports->sortByDesc(
            fn (TermReport $r) => $r->weightedAverage ?? -1
        )->values();

        // Assign 1224 ranks
        $entries = collect();
        $position = 0;
        $previousAvg = null;
        $previousRank = 0;

        foreach ($sorted as $report) {
            $position++;

            if ($report->weightedAverage === null) {
                $rank = null;
            } else {
                if ($previousAvg !== null && abs($previousAvg - $report->weightedAverage) < 0.005) {
                    // Same average as previous student → share rank
                    $rank = $previousRank;
                } else {
                    $rank = $position;
                    $previousRank = $rank;
                    $previousAvg = $report->weightedAverage;
                }
            }

            $entries->push(new RankEntry(termReport: $report, rank: $rank));
        }

        // Stats over ranked students only
        $rankedReports = $reports->filter(fn ($r) => $r->weightedAverage !== null);

        $classAvg = $rankedReports->isNotEmpty()
            ? round($rankedReports->avg(fn ($r) => $r->weightedAverage), 2)
            : null;

        $highest = $rankedReports->max(fn ($r) => $r->weightedAverage);
        $lowest = $rankedReports->min(fn ($r) => $r->weightedAverage);

        return new ClassRanking(
            classSectionId:  $section->id,
            classLabel:      $section->level->name . ' — ' . $section->name,
            termId:          $term->id,
            entries:         $entries,
            totalStudents:   $students->count(),
            rankedStudents:  $rankedReports->count(),
            classAverage:    $classAvg,
            highestAverage:  $highest !== null ? (float) $highest : null,
            lowestAverage:   $lowest !== null ? (float) $lowest : null,
        );
    }
}
