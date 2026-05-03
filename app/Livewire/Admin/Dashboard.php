<?php

namespace App\Livewire\Admin;

use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\Level;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Admin Dashboard · TMERC')]
class Dashboard extends Component
{
    public function render()
    {
        $school = School::first();
        $stats = null;

        if ($school) {
            $currentYear = $school->currentAcademicYear();
            $currentTerm = $currentYear
                ? $currentYear->terms()->where('is_locked', false)->orderBy('term_number')->first()
                : null;

            $stats = [
                'school'        => $school,
                'currentYear'   => $currentYear,
                'currentTerm'   => $currentTerm,
                'levelsCount'   => Level::where('school_id', $school->id)->count(),
                'sectionsCount' => ClassSection::whereHas('level', fn ($q) => $q->where('school_id', $school->id))->count(),
                'subjectsCount' => Subject::where('school_id', $school->id)->count(),
                'studentsCount' => Student::where('is_active', true)
                    ->whereHas('classSection.level', fn ($q) => $q->where('school_id', $school->id))
                    ->count(),
                'termsCount'    => Term::whereHas('academicYear', fn ($q) => $q->where('school_id', $school->id))->count(),
            ];
        }

        return view('livewire.admin.dashboard', compact('school', 'stats'));
    }
}
