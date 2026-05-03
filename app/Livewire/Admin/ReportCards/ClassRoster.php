<?php

namespace App\Livewire\Admin\ReportCards;

use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\ConductRecord;
use App\Models\Remark;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\Term;
use App\Services\Reports\ReportCardRenderer;
use App\Traits\RequiresSchool;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Report Cards · TMERC')]
class ClassRoster extends Component
{
    use RequiresSchool;

    #[Url]
    public ?int $class_section_id = null;

    #[Url]
    public ?int $term_id = null;

    /** Per-student conduct: keyed by student_id → { rating, absences_hours, lateness_count } */
    public array $conduct = [];

    /** Per-student remark text: keyed by student_id → string */
    public array $remarks = [];

    /** Track which student is currently being processed for batch UX. */
    public ?int $busyStudentId = null;

    /** Last batch result for the banner. */
    public ?array $batchResult = null;

    public function mount(): void
    {
        if (! $this->term_id) {
            $year = $this->school->currentAcademicYear();
            $this->term_id = $year?->terms()->orderBy('term_number')->first()?->id;
        }
        $this->loadConductAndRemarks();
    }

    public function updatedClassSectionId(): void { $this->loadConductAndRemarks(); }
    public function updatedTermId(): void { $this->loadConductAndRemarks(); }

    private function loadConductAndRemarks(): void
    {
        $this->conduct = [];
        $this->remarks = [];
        if (! $this->class_section_id || ! $this->term_id) return;

        $studentIds = Student::where('class_section_id', $this->class_section_id)
            ->where('is_active', true)
            ->pluck('id');

        $conducts = ConductRecord::where('term_id', $this->term_id)
            ->whereIn('student_id', $studentIds)
            ->get();
        foreach ($conducts as $c) {
            $this->conduct[$c->student_id] = [
                'rating'         => $c->conduct_rating,
                'absences_hours' => $c->absences_hours,
                'lateness_count' => $c->lateness_count,
            ];
        }

        $rmks = Remark::whereNull('subject_id')
            ->where('term_id', $this->term_id)
            ->whereIn('student_id', $studentIds)
            ->get();
        foreach ($rmks as $r) {
            $this->remarks[$r->student_id] = $r->body;
        }
    }

    /**
     * Save conduct fields for one student. Called by Livewire when any of the
     * conduct dropdowns / inputs change (debounced).
     */
    public function saveConduct(int $studentId): void
    {
        if (! isset($this->conduct[$studentId])) return;

        $data = $this->conduct[$studentId];
        $rating = $data['rating'] ?? null;
        if (! in_array($rating, array_keys(ConductRecord::RATINGS), true)) {
            return; // not yet selected
        }

        ConductRecord::updateOrCreate(
            ['student_id' => $studentId, 'term_id' => $this->term_id],
            [
                'conduct_rating'      => $rating,
                'absences_hours'      => max(0, (int) ($data['absences_hours'] ?? 0)),
                'lateness_count'      => max(0, (int) ($data['lateness_count'] ?? 0)),
                'recorded_by_user_id' => auth()->id(),
            ]
        );

        $this->dispatch('toast', type: 'success', message: 'Conduct saved.');
    }

    /**
     * Save the principal remark for one student.
     */
    public function saveRemark(int $studentId): void
    {
        $body = trim((string) ($this->remarks[$studentId] ?? ''));

        if ($body === '') {
            // Empty remark → delete row if exists
            Remark::where('student_id', $studentId)
                ->where('term_id', $this->term_id)
                ->whereNull('subject_id')
                ->delete();
        } else {
            Remark::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'term_id'    => $this->term_id,
                    'subject_id' => null,
                ],
                [
                    'body'           => $body,
                    'author_user_id' => auth()->id(),
                    'author_role'    => 'principal',
                ]
            );
        }

        $this->dispatch('toast', type: 'success', message: 'Remark saved.');
    }

    /**
     * Generate a single student's PDF synchronously, return a download response.
     * Per Livewire 3 semantics, this works because the action returns a redirect.
     */
    public function generateOne(int $studentId)
    {
        $student = Student::where('class_section_id', $this->class_section_id)
            ->findOrFail($studentId);
        $term = Term::findOrFail($this->term_id);

        $this->busyStudentId = $studentId;

        try {
            $renderer = new ReportCardRenderer();
            $card = $renderer->generateAndStore($student, $term, auth()->id());
            $this->dispatch('toast', type: 'success',
                message: "PDF generated ({$card->fileSizeKb()} KB). Click Download below.");
        } catch (\Throwable $e) {
            $this->dispatch('toast', type: 'error',
                message: "PDF generation failed: ".$e->getMessage());
        } finally {
            $this->busyStudentId = null;
        }
    }

    /**
     * Generate PDFs for ALL active students in the selected class+term, synchronously.
     * For 30 students this typically takes 30-60 seconds. Phase 9 will queue this.
     */
    public function generateAll(): void
    {
        if (! $this->class_section_id || ! $this->term_id) return;

        $students = Student::where('class_section_id', $this->class_section_id)
            ->where('is_active', true)
            ->orderBy('last_name')->orderBy('first_name')
            ->get();

        if ($students->isEmpty()) {
            $this->dispatch('toast', type: 'warning', message: 'No active students in this class.');
            return;
        }

        $term = Term::findOrFail($this->term_id);
        $renderer = new ReportCardRenderer();
        $generated = 0;
        $failed = 0;
        $errors = [];

        $startTs = microtime(true);
        foreach ($students as $student) {
            try {
                $renderer->generateAndStore($student, $term, auth()->id());
                $generated++;
            } catch (\Throwable $e) {
                $failed++;
                $errors[] = "{$student->fullName()}: {$e->getMessage()}";
            }
        }
        $elapsed = round(microtime(true) - $startTs, 1);

        $this->batchResult = [
            'generated' => $generated,
            'failed'    => $failed,
            'errors'    => $errors,
            'elapsed'   => $elapsed,
        ];

        $this->dispatch('toast',
            type: $failed === 0 ? 'success' : 'warning',
            message: "Generated {$generated} PDFs in {$elapsed}s. Failed: {$failed}.");
    }

    public function render()
    {
        $sections = ClassSection::query()
            ->whereHas('level', fn ($q) => $q->where('school_id', $this->school->id))
            ->with('level:id,name,display_order')
            ->orderBy('level_id')->orderBy('name')->get();

        $years = AcademicYear::where('school_id', $this->school->id)
            ->orderByDesc('start_date')->get();

        $allTerms = Term::query()
            ->whereHas('academicYear', fn ($q) => $q->where('school_id', $this->school->id))
            ->with('academicYear:id,label,is_current')
            ->orderByDesc('id')->get();

        $students = collect();
        $reportCards = collect();
        $hasMissingMarks = false;

        if ($this->class_section_id && $this->term_id) {
            $students = Student::where('class_section_id', $this->class_section_id)
                ->where('is_active', true)
                ->orderBy('last_name')->orderBy('first_name')
                ->get(['id', 'matricule', 'first_name', 'last_name', 'gender']);

            $reportCards = ReportCard::where('term_id', $this->term_id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');
        }

        return view('livewire.admin.report-cards.class-roster',
            compact('sections', 'allTerms', 'students', 'reportCards'));
    }
}
