<?php

namespace App\Livewire\Admin\Levels;

use App\Models\Level;
use App\Traits\RequiresSchool;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Level · TMERC')]
class ManageForm extends Component
{
    use RequiresSchool;

    public ?int $levelId = null;
    public string $name = '';
    public int $display_order = 1;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $level = Level::where('school_id', $this->school->id)->findOrFail($id);
            $this->levelId       = $level->id;
            $this->name          = $level->name;
            $this->display_order = $level->display_order;
        } else {
            // Default order = next available
            $this->display_order = (Level::where('school_id', $this->school->id)->max('display_order') ?? 0) + 1;
        }
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:40',
                Rule::unique('levels', 'name')
                    ->where('school_id', $this->school->id)
                    ->ignore($this->levelId),
            ],
            'display_order' => ['required', 'integer', 'between:1,99'],
        ];
    }

    public function save(): void
    {
        $data = $this->validate() + ['school_id' => $this->school->id];

        if ($this->levelId) {
            Level::findOrFail($this->levelId)->update($data);
            $msg = "Level “{$this->name}” updated.";
        } else {
            Level::create($data);
            $msg = "Level “{$this->name}” created.";
        }

        session()->flash('toast', ['type' => 'success', 'message' => $msg]);
        $this->redirect('/admin/levels', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.levels.manage-form');
    }
}
