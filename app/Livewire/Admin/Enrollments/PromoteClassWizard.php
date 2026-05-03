<?php

namespace App\Livewire\Admin\Enrollments;

use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Traits\RequiresSchool;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Promote Class · TMERC')]
class PromoteClassWizard extends Component
{
    use RequiresSchool;

    public int $step = 1;
    public ?int $source_academic_year_id = null;
    public ?int $source_class_section_id = null;
    public ?int $target_academic_year_id = null;
    public ?int $target_class_section_id = null;
    public array $actions = [];
    public array $customSections = [];

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validate([
                'source_academic_year_id' => ['required', 'exists:academic_years,id'],
                'source_class_section_id' => ['required', 'exists:class_sections,id'],
            ]);
        }
        if ($this->step === 2) {
            $this->validate([
                'target_academic_year_id' => ['required', 'exists:academic_years,id', 'different:source_academic_year_id'],
                'target_class_section_id' => ['required', 'exists:class_sections,id'],
            ], ['target_academic_year_id.different' => 'Target year must differ from source year.']);

            $this->actions = $this->sourceStudents()->mapWithKeys(fn ($s) => [$s->id => 'promote'])->toArray();
            $this->customSections = [];
        }
        $this->step++;
    }

    public function prevStep(): void { if ($this->step > 1) $this->step--; }

    public function commit(): void
    {
        foreach ($this->actions as $studentId => $action) {
            if ($action === 'custom' && empty($this->customSections[$studentId])) {
                $this->dispatch('toast', type: 'error',
                    message: 'Some custom-routed students have no target section.');
                return;
            }
        }

        $stats = ['promote' => 0, 'repeat' => 0, 'withdraw' => 0, 'custom' => 0];

        DB::transaction(function () use (&$stats) {
            $students = Student::whereIn('id', array_keys($this->actions))->get();

            foreach ($students as $student) {
                $action = $this->actions[$student->id] ?? 'promote';

                $current = StudentEnrollment::where('student_id', $student->id)
                    ->where('is_current', true)->first();
                if ($current) {
                    $current->update(['is_current' => false, 'ended_on' => now()->toDateString()]);
                }

                if ($action === 'withdraw') {
                    $student->update(['is_active' => false]);
                    $stats['withdraw']++;
                    continue;
                }

                $targetSectionId = match ($action) {
                    'repeat' => $this->source_class_section_id,
                    'custom' => $this->customSections[$student->id],
                    default  => $this->target_class_section_id,
                };

                StudentEnrollment::create([
                    'student_id'       => $student->id,
                    'class_section_id' => $targetSectionId,
                    'academic_year_id' => $this->target_academic_year_id,
                    'enrolled_on'      => now()->toDateString(),
                    'reason'           => $action === 'repeat' ? 'repeat' : ($action === 'promote' ? 'promotion' : 'transfer'),
                    'is_current'       => true,
                ]);

                $stats[$action]++;
            }
        });

        $msg = "Wizard complete: {$stats['promote']} promoted, {$stats['repeat']} repeating, {$stats['custom']} re-routed, {$stats['withdraw']} withdrawn.";
        session()->flash('toast', ['type' => 'success', 'message' => $msg]);
        $this->redirect('/admin/students', navigate: true);
    }

    public function sourceStudents()
    {
        if (! $this->source_class_section_id || ! $this->source_academic_year_id) {
            return collect();
        }

        $studentIds = StudentEnrollment::where('class_section_id', $this->source_class_section_id)
            ->where('academic_year_id', $this->source_academic_year_id)
            ->pluck('student_id');

        return Student::whereIn('id', $studentIds)
            ->where('is_active', true)
            ->orderBy('last_name')->orderBy('first_name')
            ->get();
    }

    public function render()
    {
        $years = AcademicYear::where('school_id', $this->school->id)
            ->orderByDesc('start_date')->get();

        $sections = ClassSection::query()
            ->whereHas('level', fn ($q) => $q->where('school_id', $this->school->id))
            ->with('level:id,name,display_order')
            ->orderBy('level_id')->orderBy('name')->get();

        $sourceStudents = $this->step >= 3 ? $this->sourceStudents() : collect();
        $sourceSection = $this->source_class_section_id
            ? ClassSection::with('level')->find($this->source_class_section_id) : null;
        $targetSection = $this->target_class_section_id
            ? ClassSection::with('level')->find($this->target_class_section_id) : null;

        return view('livewire.admin.enrollments.promote-class-wizard', compact(
            'years', 'sections', 'sourceStudents', 'sourceSection', 'targetSection'
        ));
    }
}
