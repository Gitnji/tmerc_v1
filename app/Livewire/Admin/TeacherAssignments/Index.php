<?php

namespace App\Livewire\Admin\TeacherAssignments;

use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Traits\RequiresSchool;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Teacher Assignments · TMERC')]
class Index extends Component
{
    use RequiresSchool, WithPagination;

    #[Url]
    public ?int $academic_year_id = null;

    #[Url]
    public ?int $teacher_id = null;

    #[Url]
    public ?int $class_section_id = null;

    public function mount(): void
    {
        if (! $this->academic_year_id) {
            $this->academic_year_id = $this->school->currentAcademicYear()?->id;
        }
    }

    public function updatedAcademicYearId(): void { $this->resetPage(); }
    public function updatedTeacherId(): void { $this->resetPage(); }
    public function updatedClassSectionId(): void { $this->resetPage(); }

    public function deleteAssignment(int $id): void
    {
        $assignment = TeacherAssignment::with('teacher.school')->findOrFail($id);
        if ($assignment->teacher->school_id !== $this->school->id) abort(403);

        $assignment->delete();
        $this->dispatch('toast', type: 'success', message: 'Assignment removed.');
    }

    public function render()
    {
        $years = AcademicYear::where('school_id', $this->school->id)
            ->orderByDesc('start_date')->get();

        $teachers = Teacher::where('school_id', $this->school->id)
            ->where('is_active', true)
            ->with('user:id,name')
            ->get()->sortBy(fn ($t) => $t->name())->values();

        $sections = ClassSection::query()
            ->whereHas('level', fn ($q) => $q->where('school_id', $this->school->id))
            ->with('level:id,name,display_order')
            ->orderBy('level_id')->orderBy('name')->get();

        $assignments = collect();
        if ($this->academic_year_id) {
            $assignments = TeacherAssignment::query()
                ->where('academic_year_id', $this->academic_year_id)
                ->whereHas('teacher', fn ($q) => $q->where('school_id', $this->school->id))
                ->with([
                    'teacher.user:id,name,email',
                    'classSection:id,name,level_id',
                    'classSection.level:id,name',
                    'subject:id,name,code',
                ])
                ->when($this->teacher_id, fn ($q) => $q->where('teacher_id', $this->teacher_id))
                ->when($this->class_section_id, fn ($q) => $q->where('class_section_id', $this->class_section_id))
                ->orderBy('class_section_id')
                ->orderBy('subject_id')
                ->paginate(50);
        }

        return view('livewire.admin.teacher-assignments.index',
            compact('years', 'teachers', 'sections', 'assignments'));
    }
}
