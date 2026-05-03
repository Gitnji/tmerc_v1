<?php

namespace App\Livewire\Admin\Students;

use App\Models\ClassSection;
use App\Models\Level;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Traits\RequiresSchool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Student · TMERC')]
class ManageForm extends Component
{
    use RequiresSchool, WithFileUploads;

    public ?int $studentId = null;

    // Cascading level → section
    public ?int $level_id = null;
    public ?int $class_section_id = null;

    public string $matricule = '';
    public string $first_name = '';
    public string $last_name = '';
    public string $gender = '';
    public ?string $date_of_birth = null;
    public ?string $place_of_birth = null;
    public ?string $parent_name = null;
    public ?string $parent_phone = null;
    public ?string $parent_email = null;
    public ?string $enrolled_on = null;
    public bool $is_active = true;
    public $photo = null;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $student = Student::with('classSection.level')->findOrFail($id);
            if ($student->classSection->level->school_id !== $this->school->id) abort(403);

            $this->studentId        = $student->id;
            $this->level_id         = $student->classSection->level_id;
            $this->class_section_id = $student->class_section_id;
            $this->matricule        = $student->matricule;
            $this->first_name       = $student->first_name;
            $this->last_name        = $student->last_name;
            $this->gender           = $student->gender;
            $this->date_of_birth    = $student->date_of_birth?->format('Y-m-d');
            $this->place_of_birth   = $student->place_of_birth;
            $this->parent_name      = $student->parent_name;
            $this->parent_phone     = $student->parent_phone;
            $this->parent_email     = $student->parent_email;
            $this->enrolled_on      = $student->enrolled_on->format('Y-m-d');
            $this->is_active        = $student->is_active;
        } else {
            $this->enrolled_on = now()->format('Y-m-d');
        }
    }

    public function rules(): array
    {
        return [
            'level_id' => [
                'required',
                Rule::exists('levels', 'id')->where('school_id', $this->school->id),
            ],
            'class_section_id' => [
                'required',
                Rule::exists('class_sections', 'id')
                    ->where('level_id', $this->level_id)
                    ->whereNull('deleted_at'),
            ],
            'matricule' => [
                'required', 'string', 'max:40',
                Rule::unique('students', 'matricule')
                    ->whereNull('deleted_at')
                    ->ignore($this->studentId),
            ],
            'first_name'      => ['required', 'string', 'max:80'],
            'last_name'       => ['required', 'string', 'max:80'],
            'gender'          => ['required', Rule::in(['male', 'female'])],
            'date_of_birth'   => ['nullable', 'date', 'before:today', 'after:1990-01-01'],
            'place_of_birth'  => ['nullable', 'string', 'max:120'],
            'parent_name'     => ['nullable', 'string', 'max:120'],
            'parent_phone'    => ['nullable', 'string', 'max:40', 'regex:/^[\d\s\+\-]+$/'],
            'parent_email'    => ['nullable', 'email', 'max:160'],
            'enrolled_on'     => ['required', 'date'],
            'is_active'       => ['boolean'],
            'photo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ];
    }

    public function save(): void
    {
        $data = $this->validate();
        unset($data['photo'], $data['level_id']);

        // Photo upload
        $photoPath = $this->studentId
            ? Student::find($this->studentId)?->photo_path
            : null;
        if ($this->photo) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $this->photo->store('student-photos', 'public');
        }
        $data['photo_path'] = $photoPath;

        DB::transaction(function () use ($data) {
            if ($this->studentId) {
                $student = Student::findOrFail($this->studentId);
                $oldSection = $student->class_section_id;
                $student->update($data);

                // If class changed, create a new transfer enrollment
                if ($oldSection != $data['class_section_id']) {
                    $year = $this->school->currentAcademicYear();
                    if ($year) {
                        StudentEnrollment::create([
                            'student_id'       => $student->id,
                            'class_section_id' => $data['class_section_id'],
                            'academic_year_id' => $year->id,
                            'enrolled_on'     => now(),
                            'reason'           => 'transfer',
                            'is_current'       => true,
                        ]);
                    }
                }
            } else {
                $student = Student::create($data);
                $this->studentId = $student->id;

                // Create initial enrollment if a current academic year exists
                $year = $this->school->currentAcademicYear();
                if ($year) {
                    StudentEnrollment::create([
                        'student_id'       => $student->id,
                        'class_section_id' => $data['class_section_id'],
                        'academic_year_id' => $year->id,
                        'enrolled_on'     => $data['enrolled_on'],
                        'reason'           => 'initial',
                        'is_current'       => true,
                    ]);
                }
            }
        });

        $this->photo = null;
        session()->flash('toast', ['type' => 'success', 'message' => 'Student saved.']);
        $this->redirect('/admin/students', navigate: true);
    }

    public function render()
    {
        $levels = Level::where('school_id', $this->school->id)
            ->orderBy('display_order')->get();

        $sections = $this->level_id
            ? ClassSection::where('level_id', $this->level_id)->orderBy('name')->get()
            : collect();

        $current = $this->studentId
            ? Student::find($this->studentId)
            : null;

        return view('livewire.admin.students.manage-form',
            compact('levels', 'sections', 'current'));
    }
}
