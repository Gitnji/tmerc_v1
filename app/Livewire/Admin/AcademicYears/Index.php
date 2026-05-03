<?php

namespace App\Livewire\Admin\AcademicYears;

use App\Models\AcademicYear;
use App\Traits\RequiresSchool;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Academic Years · TMERC')]
class Index extends Component
{
    use RequiresSchool, WithPagination;

    public ?int $confirmingDeleteId = null;

    public function setCurrent(int $id): void
    {
        $year = AcademicYear::where('school_id', $this->school->id)->findOrFail($id);
        $year->update(['is_current' => true]); // observer flips siblings

        $this->dispatch('toast', type: 'success', message: "“{$year->label}” is now the current academic year.");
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

        $year = AcademicYear::where('school_id', $this->school->id)
            ->withCount('terms', 'studentEnrollments')
            ->findOrFail($this->confirmingDeleteId);

        if ($year->terms_count > 0 || $year->student_enrollments_count > 0) {
            $this->dispatch('toast', type: 'error',
                message: "Cannot delete “{$year->label}” — it has {$year->terms_count} term(s) and {$year->student_enrollments_count} enrollment(s). Remove these first.");
            $this->confirmingDeleteId = null;
            return;
        }

        $label = $year->label;
        $year->delete();
        $this->confirmingDeleteId = null;
        $this->dispatch('toast', type: 'success', message: "“{$label}” deleted.");
    }

    public function render()
    {
        $years = AcademicYear::where('school_id', $this->school->id)
            ->withCount('terms')
            ->orderByDesc('start_date')
            ->paginate(25);

        return view('livewire.admin.academic-years.index', compact('years'));
    }
}
