<?php

namespace App\Livewire\Admin\ClassSections;

use App\Models\ClassSection;
use App\Models\Level;
use App\Traits\RequiresSchool;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Class Sections · TMERC')]
class Index extends Component
{
    use RequiresSchool, WithPagination;

    #[Url(as: 'level')]
    public ?int $level_id = null;

    public ?int $confirmingDeleteId = null;

    public function confirmDelete(int $id): void
    {
        $this->confirmingDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
    }

    public function delete(): void
    {
        if (! $this->confirmingDeleteId) return;

        $section = ClassSection::with('level')
            ->withCount('students')
            ->findOrFail($this->confirmingDeleteId);

        if ($section->level->school_id !== $this->school->id) abort(403);

        if ($section->students_count > 0) {
            $this->dispatch('toast', type: 'error',
                message: "Cannot delete “{$section->fullName()}” — it has {$section->students_count} student(s). Move them first.");
            $this->confirmingDeleteId = null;
            return;
        }

        $name = $section->fullName();
        $section->delete(); // soft-delete
        $this->confirmingDeleteId = null;
        $this->dispatch('toast', type: 'success', message: "Section “{$name}” deleted.");
    }

    public function render()
    {
        $levels = Level::where('school_id', $this->school->id)
            ->orderBy('display_order')->get();

        $query = ClassSection::query()
            ->whereHas('level', fn ($q) => $q->where('school_id', $this->school->id))
            ->with(['level:id,name,display_order', 'formMaster:id,name'])
            ->withCount('students');

        if ($this->level_id) {
            $query->where('level_id', $this->level_id);
        }

        $sections = $query->orderBy('level_id')->orderBy('name')->paginate(25);

        return view('livewire.admin.class-sections.index', compact('levels', 'sections'));
    }
}
