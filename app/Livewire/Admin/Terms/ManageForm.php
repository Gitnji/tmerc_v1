<?php

namespace App\Livewire\Admin\Terms;

use App\Models\AcademicYear;
use App\Models\Term;
use App\Traits\RequiresSchool;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Term · TMERC')]
class ManageForm extends Component
{
    use RequiresSchool;

    public ?int $termId = null;
    public ?int $academic_year_id = null;
    public ?int $term_number = null;
    public string $name = '';
    public ?string $start_date = null;
    public ?string $end_date = null;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $term = Term::with('academicYear')->findOrFail($id);
            if ($term->academicYear->school_id !== $this->school->id) abort(403);

            $this->termId           = $term->id;
            $this->academic_year_id = $term->academic_year_id;
            $this->term_number      = $term->term_number;
            $this->name             = $term->name;
            $this->start_date       = $term->start_date->format('Y-m-d');
            $this->end_date         = $term->end_date->format('Y-m-d');
        } else {
            $this->academic_year_id = $this->school->currentAcademicYear()?->id;
        }
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => [
                'required',
                Rule::exists('academic_years', 'id')->where('school_id', $this->school->id),
            ],
            'term_number' => [
                'required', 'integer', 'between:1,3',
                Rule::unique('terms', 'term_number')
                    ->where('academic_year_id', $this->academic_year_id)
                    ->ignore($this->termId),
            ],
            'name'       => ['required', 'string', 'max:40'],
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after:start_date'],
        ];
    }

    public function save(): void
    {
        $data = $this->validate();

        // Cross-validate term dates fall within parent academic year window
        $year = AcademicYear::findOrFail($data['academic_year_id']);
        if ($data['start_date'] < $year->start_date->format('Y-m-d')
            || $data['end_date'] > $year->end_date->format('Y-m-d')) {
            $this->addError('start_date', 'Term dates must fall within the parent academic year.');
            return;
        }

        $newlyCreated = false;
        if ($this->termId) {
            Term::findOrFail($this->termId)->update($data);
            $msg = "Term “{$this->name}” updated.";
        } else {
            Term::create($data);
            $newlyCreated = true;
            $msg = "Term “{$this->name}” created.";
        }

        // Phase 6 hook — when PreCreateMarkRowsJob lands, dispatch here for newly created terms
        // if ($newlyCreated) PreCreateMarkRowsJob::dispatch($term);

        session()->flash('toast', ['type' => 'success', 'message' => $msg]);
        $this->redirect('/admin/terms?year=' . $this->academic_year_id, navigate: true);
    }

    public function render()
    {
        $years = AcademicYear::where('school_id', $this->school->id)
            ->orderByDesc('start_date')
            ->get();

        return view('livewire.admin.terms.manage-form', compact('years'));
    }
}
