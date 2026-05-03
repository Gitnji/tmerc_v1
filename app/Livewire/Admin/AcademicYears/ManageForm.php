<?php

namespace App\Livewire\Admin\AcademicYears;

use App\Models\AcademicYear;
use App\Traits\RequiresSchool;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Academic Year · TMERC')]
class ManageForm extends Component
{
    use RequiresSchool;

    public ?int $yearId = null;
    public string $label = '';
    public ?string $start_date = null;
    public ?string $end_date = null;
    public bool $is_current = false;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $year = AcademicYear::where('school_id', $this->school->id)->findOrFail($id);
            $this->yearId     = $year->id;
            $this->label      = $year->label;
            $this->start_date = $year->start_date->format('Y-m-d');
            $this->end_date   = $year->end_date->format('Y-m-d');
            $this->is_current = $year->is_current;
        }
    }

    public function rules(): array
    {
        return [
            'label' => [
                'required', 'string', 'max:20',
                'regex:/^\d{4}\/\d{4}$/',
                Rule::unique('academic_years', 'label')
                    ->where('school_id', $this->school->id)
                    ->ignore($this->yearId),
            ],
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after:start_date',
                             'before:'.now()->addMonths(18)->format('Y-m-d')],
            'is_current' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.regex' => 'Format must be YYYY/YYYY (e.g. 2025/2026).',
            'end_date.before' => 'End date must be within 18 months of start date (sanity check).',
        ];
    }

    public function save(): void
    {
        $data = $this->validate() + ['school_id' => $this->school->id];

        if ($this->yearId) {
            AcademicYear::findOrFail($this->yearId)->update($data);
            $msg = "Academic year “{$this->label}” updated.";
        } else {
            $year = AcademicYear::create($data);
            $this->yearId = $year->id;
            $msg = "Academic year “{$this->label}” created.";
        }

        session()->flash('toast', ['type' => 'success', 'message' => $msg]);
        $this->redirect('/admin/academic-years', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.academic-years.manage-form');
    }
}
