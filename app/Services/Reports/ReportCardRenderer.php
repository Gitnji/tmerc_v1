<?php

namespace App\Services\Reports;

use App\Models\ConductRecord;
use App\Models\Mark;
use App\Models\Remark;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\Term;
use App\Services\Grading\GradingService;
use App\Services\Grading\RankingService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View as ViewFactory;
use Spatie\Browsershot\Browsershot;

/**
 * Composes all data needed for a single student's report card and renders it
 * as HTML or PDF. Phase 8 deliverable.
 *
 * The data pipeline:
 *   GradingService::termReport(student, term)        → SubjectGrade[] + weighted avg
 *   RankingService::rankClass(class, term)           → student's position
 *   ConductRecord::for(student, term)                → 4-level rating + absences
 *   Remark::principal(student, term)                 → principal remark text
 *   School data + next-term-begins date              → header context
 *
 * Pure rendering — does not mutate marks. Generation is idempotent: re-running
 * `generateAndStore()` overwrites the existing PDF for the same (student, term).
 */
class ReportCardRenderer
{
    public function __construct(
        private GradingService $grading = new GradingService(),
        private RankingService $ranking = new RankingService(),
    ) {}

    /**
     * Render the full report-card HTML as a string. Always works (no Node deps).
     */
    public function renderHtml(Student $student, Term $term): string
    {
        return $this->buildView($student, $term)->render();
    }

    /**
     * Render PDF bytes via Browsershot. Requires Node.js + Puppeteer installed
     * server-side. Throws if Browsershot can't reach Chromium.
     *
     * @return string raw PDF bytes
     */
    public function renderPdf(Student $student, Term $term): string
    {
        $html = $this->renderHtml($student, $term);

        $browsershot = Browsershot::html($html)
            ->paperSize(210, 297, 'mm')        // A4 portrait
            ->margins(0, 0, 0, 0)              // template controls margins
            ->showBackground()
            ->emulateMedia('print')
            ->waitUntilNetworkIdle();

        // Optional: explicit chrome path override via config for environments
        // where Puppeteer's bundled Chromium isn't reachable.
        $chromePath = config('reports.chrome_path');
        if ($chromePath) {
            $browsershot->setChromePath($chromePath);
        }

        $nodeBinary = config('reports.node_binary');
        if ($nodeBinary) {
            $browsershot->setNodeBinary($nodeBinary);
        }

        return $browsershot->pdf();
    }

    /**
     * Generate the PDF and persist it to storage + ReportCard table.
     * Returns the (created or updated) ReportCard model.
     */
    public function generateAndStore(Student $student, Term $term, ?int $generatedByUserId = null): ReportCard
    {
        $pdfBytes = $this->renderPdf($student, $term);

        $relativePath = $this->buildPath($student, $term);
        Storage::disk('local')->put($relativePath, $pdfBytes);

        return ReportCard::updateOrCreate(
            [
                'student_id' => $student->id,
                'term_id'    => $term->id,
            ],
            [
                'pdf_path'             => $relativePath,
                'mark_signature'       => $this->markSignature($student, $term),
                'generated_at'         => now(),
                'generated_by_user_id' => $generatedByUserId,
            ]
        );
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private function buildView(Student $student, Term $term): View
    {
        $student->loadMissing(['classSection.level.school']);
        $term->loadMissing('academicYear');

        $section = $student->classSection;
        $level = $section->level;
        $school = $level->school;
        $academicYear = $term->academicYear;

        // Phase 7 calculations
        $report = $this->grading->termReport($student, $term);
        $ranking = $this->ranking->rankClass($section, $term);
        $myEntry = $ranking->entries->first(
            fn ($e) => $e->termReport->studentId === $student->id
        );

        // Conduct (Phase 8 — manually entered by admin)
        $conduct = ConductRecord::query()
            ->where('student_id', $student->id)
            ->where('term_id', $term->id)
            ->first();

        // Principal remark
        $remark = Remark::query()
            ->where('student_id', $student->id)
            ->where('term_id', $term->id)
            ->whereNull('subject_id')
            ->first();

        // Next-term-begins date — per CHANGE #16, printed on the report card
        $nextTerm = Term::query()
            ->where('academic_year_id', $term->academic_year_id)
            ->where('term_number', '>', $term->term_number)
            ->orderBy('term_number')
            ->first();

        return ViewFactory::make('reports.report-card', [
            'student'      => $student,
            'school'       => $school,
            'term'         => $term,
            'academicYear' => $academicYear,
            'classSection' => $section,
            'level'        => $level,
            'report'       => $report,
            'rank'         => $myEntry?->rank,
            'rankedTotal'  => $ranking->rankedStudents,
            'classTotal'   => $ranking->totalStudents,
            'classAverage' => $ranking->classAverage,
            'highest'      => $ranking->highestAverage,
            'conduct'      => $conduct,
            'remark'       => $remark,
            'nextTermDate' => $nextTerm?->start_date,
            'generatedAt'  => now(),
        ]);
    }

    private function buildPath(Student $student, Term $term): string
    {
        $year = $term->academic_year_id;
        return "report-cards/{$year}/{$term->id}/{$student->id}.pdf";
    }

    /**
     * Hash of all marks for this student × term. Used for cache invalidation
     * in Phase 9: if signature differs from stored one, PDF is stale.
     */
    private function markSignature(Student $student, Term $term): string
    {
        $rows = Mark::query()
            ->where('student_id', $student->id)
            ->where('term_id', $term->id)
            ->orderBy('subject_id')
            ->orderBy('sequence_type')
            ->get(['subject_id', 'sequence_type', 'score'])
            ->map(fn ($m) => "{$m->subject_id}:{$m->sequence_type}:{$m->score}")
            ->implode('|');

        return hash('sha256', $rows);
    }
}
