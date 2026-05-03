<?php

namespace App\Livewire\Admin\Students;

use App\Models\ClassSection;
use App\Models\Student;
use App\Traits\RequiresSchool;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Students · TMERC')]
class Index extends Component
{
    use RequiresSchool, WithPagination;

    #[Url]
    public string $search = '';

    #[Url(as: 'class')]
    public ?int $class_section_id = null;

    public ?int $confirmingDeleteId = null;

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedClassSectionId(): void { $this->resetPage(); }

    public function confirmDelete(int $id): void { $this->confirmingDeleteId = $id; }
    public function cancelDelete(): void { $this->confirmingDeleteId = null; }

    public function delete(): void
    {
        if (! $this->confirmingDeleteId) return;

        $student = Student::with('classSection.level')->findOrFail($this->confirmingDeleteId);
        if ($student->classSection->level->school_id !== $this->school->id) abort(403);

        $name = $student->fullName();
        $student->delete(); // soft-delete
        $this->confirmingDeleteId = null;

        $this->dispatch('toast', type: 'success',
            message: "Student “{$name}” soft-deleted. Marks history is preserved.");
    }

    public function render()
    {
        $sections = ClassSection::query()
            ->whereHas('level', fn ($q) => $q->where('school_id', $this->school->id))
            ->with('level:id,name,display_order')
            ->orderBy('level_id')->orderBy('name')->get();

        $query = Student::query()
            ->whereHas('classSection.level', fn ($q) => $q->where('school_id', $this->school->id))
            ->with(['classSection.level:id,name'])
            ->when($this->class_section_id, fn ($q) =>
                $q->where('class_section_id', $this->class_section_id))
            ->when($this->search, fn ($q) => $q->where(function ($q2) {
                $q2->where('first_name', 'ilike', "%{$this->search}%")
                   ->orWhere('last_name',  'ilike', "%{$this->search}%")
                   ->orWhere('matricule',  'ilike', "%{$this->search}%");
            }));

        $students = $query->orderBy('last_name')->orderBy('first_name')->paginate(25);

        return view('livewire.admin.students.index', compact('sections', 'students'));
    }
}
