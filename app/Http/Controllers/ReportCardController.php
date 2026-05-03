<?php

namespace App\Http\Controllers;

use App\Models\ReportCard;
use App\Services\Reports\ReportCardRenderer;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams private report-card PDFs from the local disk to authenticated admins.
 * The local disk is NOT publicly accessible — Laravel pipes the file through
 * a streamed response.
 */
class ReportCardController extends Controller
{
    /**
     * Download a previously-generated PDF by ReportCard id.
     */
    public function download(int $id): StreamedResponse
    {
        abort_unless(auth()->check() && auth()->user()->hasRole('admin'), 403);

        $card = ReportCard::with('student')->findOrFail($id);

        abort_unless(Storage::disk('local')->exists($card->pdf_path), 404,
            'The PDF file no longer exists on disk. Re-generate it.');

        $filename = sprintf(
            '%s-%s-Term%d.pdf',
            preg_replace('/[^A-Za-z0-9_-]/', '_', $card->student->fullName()),
            $card->student->matricule,
            $card->term_id,
        );

        return Storage::disk('local')->download($card->pdf_path, $filename);
    }

    /**
     * Render an HTML preview of the report card (no PDF generation needed).
     * Useful for debugging the template without Browsershot.
     */
    public function previewHtml(int $studentId, int $termId)
    {
        abort_unless(auth()->check() && auth()->user()->hasRole('admin'), 403);

        $student = \App\Models\Student::findOrFail($studentId);
        $term = \App\Models\Term::findOrFail($termId);

        return (new ReportCardRenderer())->renderHtml($student, $term);
    }
}
