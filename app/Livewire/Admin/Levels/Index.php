<?php

namespace App\Livewire\Admin\Levels;

use App\Models\Level;
use App\Traits\RequiresSchool;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Levels · TMERC')]
class Index extends Component
{
    use RequiresSchool;

    public ?int $confirmingDeleteId = null;

    /** Per Group G.2 empty-state CTA. */
    public function seedStandardLevels(): void
    {
        if (Level::where('school_id', $this->school->id)->exists()) {
            return;
        }

        $standard = [
            ['Form 1', 1], ['Form 2', 2], ['Form 3', 3], ['Form 4', 4], ['Form 5', 5],
            ['Lower Sixth', 6], ['Upper Sixth', 7],
        ];
        foreach ($standard as [$name, $order]) {
            Level::create([
                'school_id'     => $this->school->id,
                'name'          => $name,
                'display_order' => $order,
            ]);
        }

        $this->dispatch('toast', type: 'success', message: 'Standard 7 levels seeded (Form 1 → Upper Sixth).');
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

        $level = Level::where('school_id', $this->school->id)
            ->withCount('classSections')
            ->findOrFail($this->confirmingDeleteId);

        if ($level->class_sections_count > 0) {
            $this->dispatch('toast', type: 'error',
                message: "Cannot delete “{$level->name}” — it has {$level->class_sections_count} class section(s).");
            $this->confirmingDeleteId = null;
            return;
        }

        $name = $level->name;
        $level->delete();
        $this->confirmingDeleteId = null;
        $this->dispatch('toast', type: 'success', message: "Level “{$name}” deleted.");
    }

    public function render()
    {
        $levels = Level::where('school_id', $this->school->id)
            ->withCount('classSections', 'subjects')
            ->orderBy('display_order')
            ->get();

        return view('livewire.admin.levels.index', compact('levels'));
    }
}
