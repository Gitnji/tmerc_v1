<?php

namespace App\Livewire\Admin\TeacherAssignments;

use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Traits\RequiresSchool;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Multi-Assign Teacher · TMERC')]
class MultiAssign extends Component
{
    use RequiresSchool;

    public ?int $teacher_id = null;
    public ?int $academic_year_id = null;

    /**
     * Selected (class_section_id × subject_id) tuples. Stored as
     * "section_id:subject_id" strings for easy Livewire binding.
     *
     * @var array<int, string>
     */
    public array $selected = [];

    public function mount(): void
    {
        $this->academic_year_id = $this->school->currentAcademicYear()?->id;
    }

    public function updatedTeacherId(): void { $this->loadCurrentAssignments(); }
    public function updatedAcademicYearId(): void { $this->loadCurrentAssignments(); }

    private function loadCurrentAssignments(): void
    {
        $this->selected = [];
        if (! $this->teacher_id || ! $this->academic_year_id) return;

        $assignments = TeacherAssignment::where('teacher_id', $this->teacher_id)
            ->where('academic_year_id', $this->academic_year_id)
            ->get(['class_section_id', 'subject_id']);

        foreach ($assignments as $a) {
            $this->selected[] = "{$a->class_section_id}:{$a->subject_id}";
        }
    }

    public function selectAllForSection(int $sectionId, array $subjectIds): void
    {
        foreach ($subjectIds as $sid) {
            $key = "{$sectionId}:{$sid}";
            if (! in_array($key, $this->selected, true)) {
                $this->selected[] = $key;
            }
        }
    }

    public function clearAllForSection(int $sectionId, array $subjectIds): void
    {
        foreach ($subjectIds as $sid) {
            $this->selected = array_values(array_diff($this->selected, ["{$sectionId}:{$sid}"]));
        }
    }

    public function save(): void
    {
        if (! $this->teacher_id || ! $this->academic_year_id) {
            $this->dispatch('toast', type: 'warning', message: 'Pick a teacher and year first.');
            return;
        }

        $teacher = Teacher::where('school_id', $this->school->id)->findOrFail($this->teacher_id);

        // Parse "section:subject" pairs
        $desired = [];
        foreach ($this->selected as $key) {
            [$sectionId, $subjectId] = array_map('intval', explode(':', $key));
            $desired[] = ['section_id' => $sectionId, 'subject_id' => $subjectId];
        }

        $stats = ['attached' => 0, 'detached' => 0];

        DB::transaction(function () use (&$stats, $teacher, $desired) {
            // Current
            $existing = TeacherAssignment::where('teacher_id', $teacher->id)
                ->where('academic_year_id', $this->academic_year_id)
                ->get();

            $existingKeys = $existing->map(fn ($a) => "{$a->class_section_id}:{$a->subject_id}")->all();
            $desiredKeys  = array_map(fn ($d) => "{$d['section_id']}:{$d['subject_id']}", $desired);

            // Detach removed
            $toDetach = array_diff($existingKeys, $desiredKeys);
            foreach ($existing as $a) {
                $key = "{$a->class_section_id}:{$a->subject_id}";
                if (in_array($key, $toDetach, true)) {
                    $a->delete();
                    $stats['detached']++;
                }
            }

            // Attach new
            $toAttach = array_diff($desiredKeys, $existingKeys);
            foreach ($desired as $d) {
                $key = "{$d['section_id']}:{$d['subject_id']}";
                if (in_array($key, $toAttach, true)) {
                    TeacherAssignment::create([
                        'teacher_id'         => $teacher->id,
                        'class_section_id'   => $d['section_id'],
                        'subject_id'         => $d['subject_id'],
                        'academic_year_id'   => $this->academic_year_id,
                        'created_by_user_id' => auth()->id(),
                    ]);
                    $stats['attached']++;
                }
            }
        });

        $this->dispatch('toast', type: 'success',
            message: "Saved. +{$stats['attached']} added, -{$stats['detached']} removed.");
    }

    public function render()
    {
        $years = AcademicYear::where('school_id', $this->school->id)
            ->orderByDesc('start_date')->get();

        $teachers = Teacher::where('school_id', $this->school->id)
            ->where('is_active', true)
            ->with('user:id,name')->get()
            ->sortBy(fn ($t) => $t->name())->values();

        // Build the (class section × subjects-attached-to-its-level) grid
        $sections = collect();
        if ($this->teacher_id && $this->academic_year_id) {
            $sections = ClassSection::query()
                ->whereHas('level', fn ($q) => $q->where('school_id', $this->school->id))
                ->with([
                    'level:id,name,display_order',
                    'level.subjects' => fn ($q) => $q->wherePivot('is_active', true)
                        ->orderBy('subjects.name'),
                ])
                ->orderBy('level_id')->orderBy('name')
                ->get();
        }

        return view('livewire.admin.teacher-assignments.multi-assign',
            compact('years', 'teachers', 'sections'));
    }
}
