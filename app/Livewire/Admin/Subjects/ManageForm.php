<?php

namespace App\Livewire\Admin\Subjects;

use App\Models\Subject;
use App\Traits\RequiresSchool;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Subject · TMERC')]
class ManageForm extends Component
{
    use RequiresSchool;

    public ?int $subjectId = null;
    public string $name = '';
    public ?string $code = null;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $subject = Subject::where('school_id', $this->school->id)->findOrFail($id);
            $this->subjectId = $subject->id;
            $this->name      = $subject->name;
            $this->code      = $subject->code;
        }
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:80',
                Rule::unique('subjects', 'name')
                    ->where('school_id', $this->school->id)
                    ->whereNull('deleted_at')
                    ->ignore($this->subjectId),
            ],
            'code' => [
                'nullable', 'string', 'max:20',
                Rule::unique('subjects', 'code')
                    ->where('school_id', $this->school->id)
                    ->whereNull('deleted_at')
                    ->ignore($this->subjectId),
            ],
        ];
    }

    public function save(): void
    {
        $data = $this->validate() + ['school_id' => $this->school->id];

        if ($this->subjectId) {
            Subject::findOrFail($this->subjectId)->update($data);
            $msg = "Subject “{$this->name}” updated.";
        } else {
            Subject::create($data);
            $msg = "Subject “{$this->name}” created. Attach it to levels with a coefficient via Levels → Subjects.";
        }

        session()->flash('toast', ['type' => 'success', 'message' => $msg]);
        $this->redirect('/admin/subjects', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.subjects.manage-form');
    }
}
