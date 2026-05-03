<?php

namespace App\Livewire\Admin\LevelSubjects;

use App\Models\Level;
use App\Models\Subject;
use App\Traits\RequiresSchool;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Level Subjects · TMERC')]
class Manager extends Component
{
    use RequiresSchool;

    public Level $level;

    /** Per-attached-row state: subject_id => ['coefficient' => int, 'is_active' => bool] */
    public array $attached = [];

    /** Pending new attachments from the left panel: subject_id => coefficient (default 1) */
    public array $pendingAttach = [];

    /** Modal state for "Add custom subject" */
    public bool $showAddCustom = false;
    public string $newSubjectName = '';
    public ?string $newSubjectCode = null;
    public int $newSubjectCoefficient = 1;

    public function mount(int $levelId): void
    {
        $this->level = Level::where('school_id', $this->school->id)->findOrFail($levelId);
        $this->loadAttached();
    }

    private function loadAttached(): void
    {
        $this->attached = [];
        foreach ($this->level->subjects()->get() as $subject) {
            $this->attached[$subject->id] = [
                'name'        => $subject->name,
                'code'        => $subject->code,
                'coefficient' => $subject->pivot->coefficient,
                'is_active'   => (bool) $subject->pivot->is_active,
            ];
        }
    }

    public function toggleAttach(int $subjectId): void
    {
        if (isset($this->pendingAttach[$subjectId])) {
            unset($this->pendingAttach[$subjectId]);
        } else {
            $this->pendingAttach[$subjectId] = 1; // default coefficient
        }
    }

    public function detach(int $subjectId): void
    {
        unset($this->attached[$subjectId]);
        $this->dispatch('toast', type: 'warning',
            message: 'Subject removed. Click Save to apply.');
    }

    public function rules(): array
    {
        return [
            'attached.*.coefficient'      => ['required', 'integer', 'between:1,10'],
            'attached.*.is_active'        => ['boolean'],
            'pendingAttach.*'             => ['required', 'integer', 'between:1,10'],
            'newSubjectName'              => [
                'required_if:showAddCustom,true', 'string', 'max:80',
                Rule::unique('subjects', 'name')
                    ->where('school_id', $this->school->id)
                    ->whereNull('deleted_at'),
            ],
            'newSubjectCode'              => [
                'nullable', 'string', 'max:20',
                Rule::unique('subjects', 'code')
                    ->where('school_id', $this->school->id)
                    ->whereNull('deleted_at'),
            ],
            'newSubjectCoefficient'       => ['required', 'integer', 'between:1,10'],
        ];
    }

    public function save(): void
    {
        // Validate only the attached + pendingAttach segments (not the modal fields)
        $this->validate([
            'attached.*.coefficient' => ['required', 'integer', 'between:1,10'],
            'attached.*.is_active'   => ['boolean'],
            'pendingAttach.*'        => ['required', 'integer', 'between:1,10'],
        ]);

        DB::transaction(function () {
            // 1. Determine current attached IDs in DB
            $currentIds = $this->level->subjects()->pluck('subjects.id')->toArray();
            $keepIds    = array_keys($this->attached);

            // 2. Detach removed
            $toDetach = array_diff($currentIds, $keepIds);
            if ($toDetach) {
                $this->level->subjects()->detach($toDetach);
            }

            // 3. Update kept (coefficient + is_active)
            foreach ($this->attached as $subjectId => $data) {
                $this->level->subjects()->updateExistingPivot($subjectId, [
                    'coefficient' => (int) $data['coefficient'],
                    'is_active'   => (bool) $data['is_active'],
                ]);
            }

            // 4. Attach new (from pendingAttach left panel)
            foreach ($this->pendingAttach as $subjectId => $coef) {
                if (in_array($subjectId, $keepIds, true)) continue; // already in attached
                $this->level->subjects()->attach($subjectId, [
                    'coefficient' => (int) $coef,
                    'is_active'   => true,
                ]);
            }
        });

        $this->pendingAttach = [];
        $this->loadAttached();

        $this->dispatch('toast', type: 'success',
            message: "Subjects for {$this->level->name} updated.");
    }

    public function addCustomSubject(): void
    {
        $this->validate([
            'newSubjectName' => [
                'required', 'string', 'max:80',
                Rule::unique('subjects', 'name')
                    ->where('school_id', $this->school->id)
                    ->whereNull('deleted_at'),
            ],
            'newSubjectCode' => [
                'nullable', 'string', 'max:20',
                Rule::unique('subjects', 'code')
                    ->where('school_id', $this->school->id)
                    ->whereNull('deleted_at'),
            ],
            'newSubjectCoefficient' => ['required', 'integer', 'between:1,10'],
        ]);

        DB::transaction(function () {
            $subject = Subject::create([
                'school_id' => $this->school->id,
                'name'      => $this->newSubjectName,
                'code'      => $this->newSubjectCode,
            ]);

            $this->level->subjects()->attach($subject->id, [
                'coefficient' => $this->newSubjectCoefficient,
                'is_active'   => true,
            ]);
        });

        $this->reset(['newSubjectName', 'newSubjectCode', 'newSubjectCoefficient', 'showAddCustom']);
        $this->newSubjectCoefficient = 1;
        $this->loadAttached();

        $this->dispatch('toast', type: 'success', message: 'Custom subject created and attached.');
    }

    public function render()
    {
        // Available subjects = all school subjects not in attached map
        $available = Subject::where('school_id', $this->school->id)
            ->whereNotIn('id', array_keys($this->attached))
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return view('livewire.admin.level-subjects.manager', compact('available'));
    }
}
