<?php

namespace App\Livewire\Admin\Terms;

use App\Models\AcademicYear;
use App\Models\Term;
use App\Traits\RequiresSchool;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Terms · TMERC')]
class Index extends Component
{
    use RequiresSchool;

    #[Url(as: 'year')]
    public ?int $academic_year_id = null;

    public ?int $confirmingDeleteId = null;

    public function mount(): void
    {
        if (! $this->academic_year_id) {
            $this->academic_year_id = $this->school->currentAcademicYear()?->id;
        }
    }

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

        $term = Term::with('academicYear')->findOrFail($this->confirmingDeleteId);
        if ($term->academicYear->school_id !== $this->school->id) {
            abort(403);
        }
        if ($term->is_locked) {
            $this->dispatch('toast', type: 'error', message: 'Cannot delete a locked term. Unlock it first.');
            $this->confirmingDeleteId = null;
            return;
        }

        $name = $term->name;
        $term->delete();
        $this->confirmingDeleteId = null;
        $this->dispatch('toast', type: 'success', message: "“{$name}” deleted.");
    }

    public function render()
    {
        $years = AcademicYear::where('school_id', $this->school->id)
            ->orderByDesc('start_date')
            ->get();

        $terms = collect();
        if ($this->academic_year_id) {
            $terms = Term::where('academic_year_id', $this->academic_year_id)
                ->with('lockedBy:id,name')
                ->orderBy('term_number')
                ->get();
        }

        return view('livewire.admin.terms.index', compact('years', 'terms'));
    }
}
