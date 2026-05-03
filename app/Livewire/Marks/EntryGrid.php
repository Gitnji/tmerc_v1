<?php

namespace App\Livewire\Marks;

use App\Models\ClassSection;
use App\Models\GradeBand;
use App\Models\Mark;
use App\Models\Subject;
use App\Models\Term;
use App\Services\Marks\MarkAuthorizationService;
use App\Services\Marks\MarkRowSeeder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * The marks-entry grid. Per CHANGE #8, this is the only entity in v1 that
 * writes audit log entries (via Mark model's LogsActivity trait).
 *
 * Performance budget: per-cell autosave < 500ms p95. Uses
 * wire:model.live.debounce.1500ms so a teacher typing "15.5" triggers ONE
 * roundtrip 1.5s after the last keystroke, not three.
 *
 * Layout is chosen by the user's role at mount time so a single component
 * works for both /teacher/... and /admin/... routes.
 */
class EntryGrid extends Component
{
    public ClassSection $classSection;
    public Subject $subject;
    public Term $term;

    /** Marks indexed by "{student_id}:{sequence_type}" → string score. */
    public array $marks = [];

    /** Per-cell state: idle | saving | saved | error */
    public array $cellStatus = [];

    /** Per-cell error message (only set when status = error). */
    public array $cellErrors = [];

    public bool $isLocked = false;
    public bool $isAdmin = false;

    /** Cached grade bands for live letter-grade lookup in the view. */
    public array $gradeBands = [];

    public function mount(int $classId, int $subjectId, int $termId): void
    {
        $this->classSection = ClassSection::with('level.school')->findOrFail($classId);
        $this->subject      = Subject::findOrFail($subjectId);
        $this->term         = Term::with('academicYear.school')->findOrFail($termId);

        // Cross-tenant safety: subject must belong to same school as class
        if ($this->subject->school_id !== $this->classSection->level->school_id) {
            abort(404);
        }
        if ($this->term->academicYear->school_id !== $this->classSection->level->school_id) {
            abort(404);
        }

        // Authorization (defense-in-depth at component level)
        $auth = new MarkAuthorizationService();
        if (! $auth->canEnter(auth()->user(), $this->classSection, $this->subject, $this->term)) {
            abort(403, 'Not authorized to enter marks for this class & subject.');
        }

        $this->isAdmin  = auth()->user()->hasRole('admin');
        $this->isLocked = $this->term->is_locked;

        // Pre-create blank rows for any students who don't yet have marks for this tuple
        (new MarkRowSeeder())->seedFor($this->classSection, $this->subject, $this->term);

        $this->loadMarks();
        $this->loadGradeBands();
    }

    private function loadMarks(): void
    {
        $studentIds = $this->classSection->students()
            ->where('is_active', true)
            ->pluck('id');

        $rows = Mark::query()
            ->where('subject_id', $this->subject->id)
            ->where('term_id', $this->term->id)
            ->whereIn('student_id', $studentIds)
            ->get(['student_id', 'sequence_type', 'score']);

        foreach ($rows as $m) {
            $key = "{$m->student_id}:{$m->sequence_type}";
            $this->marks[$key] = $m->score !== null ? (string) $m->score : '';
            $this->cellStatus[$key] = 'idle';
        }
    }

    private function loadGradeBands(): void
    {
        $this->gradeBands = GradeBand::where('school_id', $this->classSection->level->school_id)
            ->orderBy('display_order')
            ->get(['min_score', 'max_score', 'letter', 'is_pass'])
            ->toArray();
    }

    /**
     * Livewire 3 nested-property hook — fires on each updated marks.{key} entry.
     * This is the autosave path.
     */
    public function updatedMarks($value, $key): void
    {
        // Term-lock guard (admin override)
        if ($this->isLocked && ! $this->isAdmin) {
            $this->cellStatus[$key] = 'error';
            $this->cellErrors[$key] = 'Term is locked. Contact admin.';
            return;
        }

        $this->cellErrors[$key] = null;
        $this->cellStatus[$key] = 'saving';

        // Parse "{student_id}:{sequence_type}"
        if (! str_contains($key, ':')) {
            $this->cellStatus[$key] = 'error';
            $this->cellErrors[$key] = 'Invalid key.';
            return;
        }
        [$studentId, $seqType] = explode(':', $key, 2);
        $studentId = (int) $studentId;

        // Validate
        $value = trim((string) $value);
        $score = null;
        if ($value !== '') {
            if (! is_numeric($value)) {
                $this->cellStatus[$key] = 'error';
                $this->cellErrors[$key] = 'Must be a number.';
                return;
            }
            $score = (float) $value;
            if ($score < 0 || $score > Mark::MAX_SCORE) {
                $this->cellStatus[$key] = 'error';
                $this->cellErrors[$key] = 'Must be between 0 and 20.';
                return;
            }
            // Round to 2 decimals (DB column is decimal(5,2))
            $score = round($score, 2);
        }

        // Persist via the model so LogsActivity fires
        try {
            $mark = Mark::query()
                ->where('student_id',    $studentId)
                ->where('subject_id',    $this->subject->id)
                ->where('term_id',       $this->term->id)
                ->where('sequence_type', $seqType)
                ->first();

            if (! $mark) {
                // Defensive — should not happen since MarkRowSeeder ran in mount()
                $mark = new Mark([
                    'student_id'    => $studentId,
                    'subject_id'    => $this->subject->id,
                    'term_id'       => $this->term->id,
                    'sequence_type' => $seqType,
                ]);
            }

            $mark->score              = $score;
            $mark->entered_by_user_id = auth()->id();
            $mark->entered_at         = now();
            $mark->save();

            $this->cellStatus[$key] = 'saved';
        } catch (\Throwable $e) {
            $this->cellStatus[$key] = 'error';
            $this->cellErrors[$key] = 'Save failed: ' . $e->getMessage();
            \Log::error('Mark save failed', [
                'key'       => $key,
                'student'   => $studentId,
                'subject'   => $this->subject->id,
                'term'      => $this->term->id,
                'sequence'  => $seqType,
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function render()
    {
        $students = $this->classSection->students()
            ->where('is_active', true)
            ->orderBy('last_name')->orderBy('first_name')
            ->get(['id', 'matricule', 'first_name', 'last_name', 'gender']);

        // Stats for the header strip
        $totalCells   = $students->count() * 2;
        $filledCells  = collect($this->marks)->filter(fn ($v) => $v !== '' && is_numeric($v))->count();
        $pctComplete  = $totalCells > 0 ? round($filledCells / $totalCells * 100) : 0;

        return view('livewire.marks.entry-grid', compact('students', 'totalCells', 'filledCells', 'pctComplete'));
    }
}
