<?php

namespace App\Livewire\Teacher;

use App\Models\AcademicYear;
use App\Models\TeacherAssignment;
use App\Models\Term;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.teacher')]
#[Title('My Classes · TMERC')]
class Dashboard extends Component
{
    public ?int $term_id = null;

    public function mount(): void
    {
        // Default: any open (unlocked) term in the most recent academic year
        $year = AcademicYear::orderByDesc('is_current')->orderByDesc('start_date')->first();
        if ($year) {
            $this->term_id = $year->terms()
                ->where('is_locked', false)
                ->orderBy('term_number')
                ->first()?->id ?? $year->terms()->orderBy('term_number')->first()?->id;
        }
    }

    public function render()
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher) {
            return view('livewire.teacher.dashboard', [
                'teacher'     => null,
                'assignments' => collect(),
                'term'        => null,
                'allTerms'    => collect(),
            ]);
        }

        $term = $this->term_id ? Term::with('academicYear')->find($this->term_id) : null;

        $assignments = collect();
        if ($term) {
            $assignments = TeacherAssignment::query()
                ->where('teacher_id', $teacher->id)
                ->where('academic_year_id', $term->academic_year_id)
                ->with([
                    'classSection:id,name,level_id',
                    'classSection.level:id,name,display_order',
                    'subject:id,name,code',
                ])
                ->get()
                ->sortBy(fn ($a) => $a->classSection->level->display_order . $a->classSection->name . $a->subject->name)
                ->values()
                ->groupBy(fn ($a) => $a->classSection->level->name . ' — ' . $a->classSection->name);
        }

        $allTerms = Term::query()
            ->whereHas('academicYear', fn ($q) => $q->orderByDesc('is_current')->orderByDesc('start_date'))
            ->with('academicYear:id,label,is_current')
            ->orderByDesc('id')
            ->get();

        return view('livewire.teacher.dashboard',
            compact('teacher', 'assignments', 'term', 'allTerms'));
    }
}
