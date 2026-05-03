<?php

namespace App\Livewire\Admin\Teachers;

use App\Models\Teacher;
use App\Traits\RequiresSchool;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Teachers · TMERC')]
class Index extends Component
{
    use RequiresSchool, WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = 'active'; // active | inactive | all

    public ?int $confirmingDeleteId = null;

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedStatus(): void { $this->resetPage(); }

    public function toggleActive(int $id): void
    {
        $teacher = Teacher::with('user')
            ->where('school_id', $this->school->id)
            ->findOrFail($id);

        $newState = ! $teacher->is_active;
        $teacher->update(['is_active' => $newState]);
        // Per CHANGE EC-1 — propagate to user record so EnsureUserActive blocks login
        $teacher->user?->update(['is_active' => $newState]);

        $this->dispatch('toast',
            type: $newState ? 'success' : 'warning',
            message: $newState
                ? "Teacher {$teacher->name()} reactivated."
                : "Teacher {$teacher->name()} deactivated. Login is now blocked. Existing assignments and marks history are preserved.");
    }

    public function confirmDelete(int $id): void { $this->confirmingDeleteId = $id; }
    public function cancelDelete(): void { $this->confirmingDeleteId = null; }

    public function delete(): void
    {
        if (! $this->confirmingDeleteId) return;

        $teacher = Teacher::with('user')
            ->where('school_id', $this->school->id)
            ->findOrFail($this->confirmingDeleteId);

        $name = $teacher->name();
        // Soft-delete teacher only; user record preserved (per CHANGE EC-1).
        // Set user inactive so login is locked out.
        $teacher->user?->update(['is_active' => false]);
        $teacher->delete();

        $this->confirmingDeleteId = null;
        $this->dispatch('toast', type: 'success',
            message: "Teacher {$name} soft-deleted. User account locked. Marks history preserved.");
    }

    public function render()
    {
        $query = Teacher::query()
            ->where('school_id', $this->school->id)
            ->with(['user:id,name,email,is_active'])
            ->withCount('assignments')
            ->when($this->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($this->search, fn ($q) => $q->where(function ($q2) {
                $q2->where('employee_id', 'ilike', "%{$this->search}%")
                   ->orWhereHas('user', fn ($q3) => $q3->where(function ($q4) {
                       $q4->where('name',  'ilike', "%{$this->search}%")
                          ->orWhere('email', 'ilike', "%{$this->search}%");
                   }));
            }));

        $teachers = $query->orderBy('id')->paginate(25);

        return view('livewire.admin.teachers.index', compact('teachers'));
    }
}
