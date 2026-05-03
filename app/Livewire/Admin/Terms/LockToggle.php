<?php

namespace App\Livewire\Admin\Terms;

use App\Models\Term;
use App\Traits\RequiresSchool;
use Livewire\Component;

/**
 * Inline component used inside Terms/Index. Per Group E.2:
 * confirmation modal; per Group F Rule T1: locking is admin-only and audited.
 */
class LockToggle extends Component
{
    use RequiresSchool;

    public Term $term;
    public bool $confirming = false;

    public function mount(Term $term): void
    {
        $this->term = $term->load('academicYear');
        if ($this->term->academicYear->school_id !== $this->school->id) abort(403);
    }

    public function startConfirm(): void
    {
        $this->confirming = true;
    }

    public function cancel(): void
    {
        $this->confirming = false;
    }

    public function toggle(): void
    {
        if ($this->term->is_locked) {
            $this->term->unlock();
            $this->dispatch('toast', type: 'success', message: "“{$this->term->name}” unlocked.");
        } else {
            $this->term->lock(auth()->user());
            $this->dispatch('toast', type: 'success', message: "“{$this->term->name}” locked. Marks/conduct/remarks are now read-only.");
        }
        $this->confirming = false;
    }

    public function render()
    {
        return view('livewire.admin.terms.lock-toggle');
    }
}
