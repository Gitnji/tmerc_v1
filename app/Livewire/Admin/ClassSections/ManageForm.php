<?php

namespace App\Livewire\Admin\ClassSections;

use App\Models\ClassSection;
use App\Models\Level;
use App\Models\User;
use App\Traits\RequiresSchool;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Class Section · TMERC')]
class ManageForm extends Component
{
    use RequiresSchool;

    public ?int $sectionId = null;
    public ?int $level_id = null;
    public string $name = '';
    public ?int $form_master_id = null;
    public ?string $exam_center = null;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $section = ClassSection::with('level')->findOrFail($id);
            if ($section->level->school_id !== $this->school->id) abort(403);

            $this->sectionId      = $section->id;
            $this->level_id       = $section->level_id;
            $this->name           = $section->name;
            $this->form_master_id = $section->form_master_id;
            $this->exam_center    = $section->exam_center;
        }
    }

    public function rules(): array
    {
        return [
            'level_id' => [
                'required',
                Rule::exists('levels', 'id')->where('school_id', $this->school->id),
            ],
            'name' => [
                'required', 'string', 'max:40',
                Rule::unique('class_sections', 'name')
                    ->where('level_id', $this->level_id)
                    ->whereNull('deleted_at')
                    ->ignore($this->sectionId),
            ],
            'form_master_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('is_active', true),
            ],
            'exam_center' => ['nullable', 'string', 'max:80'],
        ];
    }

    public function save(): void
    {
        $data = $this->validate();

        if ($this->sectionId) {
            ClassSection::findOrFail($this->sectionId)->update($data);
            $msg = "Section “{$this->name}” updated.";
        } else {
            ClassSection::create($data);
            $msg = "Section “{$this->name}” created.";
        }

        session()->flash('toast', ['type' => 'success', 'message' => $msg]);
        $this->redirect('/admin/class-sections?level=' . $this->level_id, navigate: true);
    }

    public function render()
    {
        $levels = Level::where('school_id', $this->school->id)
            ->orderBy('display_order')->get();

        // Only users with the 'teacher' role; permission-managed via Spatie
        $teachers = User::where('is_active', true)
            ->whereHas('roles', fn ($q) => $q->where('name', 'teacher'))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('livewire.admin.class-sections.manage-form', compact('levels', 'teachers'));
    }
}
