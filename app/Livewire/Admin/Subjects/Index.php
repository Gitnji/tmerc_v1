<?php

namespace App\Livewire\Admin\Subjects;

use App\Models\Subject;
use App\Traits\RequiresSchool;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Subjects · TMERC')]
class Index extends Component
{
    use RequiresSchool, WithPagination;

    public string $search = '';
    public ?int $confirmingDeleteId = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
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

        $subject = Subject::where('school_id', $this->school->id)
            ->withCount('levels')
            ->findOrFail($this->confirmingDeleteId);

        // Soft-delete OK; per Group G EC-10, existing marks remain.
        // We warn if the subject is in use though.
        $name = $subject->name;
        $subject->delete();
        $this->confirmingDeleteId = null;

        $msg = $subject->levels_count > 0
            ? "Subject “{$name}” soft-deleted. It was attached to {$subject->levels_count} level(s); historical marks preserved."
            : "Subject “{$name}” deleted.";
        $this->dispatch('toast', type: 'success', message: $msg);
    }

    public function render()
    {
        $subjects = Subject::where('school_id', $this->school->id)
            ->withCount('levels')
            ->when($this->search, fn ($q) => $q->where(function ($q2) {
                $q2->where('name', 'ilike', "%{$this->search}%")
                   ->orWhere('code', 'ilike', "%{$this->search}%");
            }))
            ->orderBy('name')
            ->paginate(25);

        return view('livewire.admin.subjects.index', compact('subjects'));
    }
}
