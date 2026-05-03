<?php

namespace App\Livewire\Admin\Students;

use App\Models\ClassSection;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Traits\RequiresSchool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Bulk Import Students · TMERC')]
class BulkImport extends Component
{
    use RequiresSchool, WithFileUploads;

    public $csv_file = null;
    public ?int $class_section_id = null;
    public bool $dry_run = true;
    public array $previewRows = [];
    public bool $hasParsed = false;

    public function rules(): array
    {
        return [
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            'class_section_id' => ['required', Rule::exists('class_sections', 'id')->whereNull('deleted_at')],
        ];
    }

    public function parse(): void
    {
        $this->validate();

        $handle = fopen($this->csv_file->getRealPath(), 'r');
        if (! $handle) { $this->addError('csv_file', 'Could not open CSV file.'); return; }

        $headerRow = fgetcsv($handle);
        if (! $headerRow) { $this->addError('csv_file', 'CSV is empty.'); fclose($handle); return; }

        $required = ['matricule', 'first_name', 'last_name', 'gender', 'date_of_birth'];
        $headerRow = array_map(fn ($h) => trim(strtolower((string) $h)), $headerRow);
        $missing = array_diff($required, $headerRow);
        if ($missing) {
            $this->addError('csv_file', 'Missing columns: '.implode(', ', $missing));
            fclose($handle); return;
        }

        $this->previewRows = [];
        $rowNum = 1;
        $matriculesInBatch = [];

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            $assoc = array_combine($headerRow, array_pad($row, count($headerRow), null));
            $errors = [];

            $validator = Validator::make($assoc, [
                'matricule' => ['required', 'string', 'max:40',
                    Rule::unique('students', 'matricule')->whereNull('deleted_at')],
                'first_name' => ['required', 'string', 'max:80'],
                'last_name'  => ['required', 'string', 'max:80'],
                'gender'     => ['required', 'in:male,female'],
                'date_of_birth' => ['nullable', 'date'],
            ]);

            if ($validator->fails()) {
                $errors = collect($validator->errors()->all())->implode(' · ');
            }

            if (! empty($assoc['matricule'])) {
                if (in_array($assoc['matricule'], $matriculesInBatch, true)) {
                    $errors = ($errors ? $errors.' · ' : '').'Duplicate matricule within CSV.';
                }
                $matriculesInBatch[] = $assoc['matricule'];
            }

            $this->previewRows[] = ['row' => $rowNum, 'raw' => $assoc, 'errors' => $errors];
        }

        fclose($handle);
        $this->hasParsed = true;
        $this->dispatch('toast', type: 'success',
            message: 'Parsed ' . count($this->previewRows) . ' row(s). Review below.');
    }

    public function commit(): void
    {
        if (! $this->hasParsed) return;

        $valid = collect($this->previewRows)->filter(fn ($r) => empty($r['errors']));
        $invalid = count($this->previewRows) - $valid->count();

        if ($valid->isEmpty()) {
            $this->dispatch('toast', type: 'error', message: 'No valid rows to import.');
            return;
        }

        $section = ClassSection::with('level')->findOrFail($this->class_section_id);
        if ($section->level->school_id !== $this->school->id) abort(403);

        $currentYear = $this->school->currentAcademicYear();

        DB::transaction(function () use ($valid, $section, $currentYear) {
            foreach ($valid as $r) {
                $row = $r['raw'];
                $student = Student::create([
                    'class_section_id' => $section->id,
                    'matricule'        => $row['matricule'],
                    'first_name'       => $row['first_name'],
                    'last_name'        => $row['last_name'],
                    'gender'           => strtolower($row['gender']),
                    'date_of_birth'    => $row['date_of_birth'] ?: null,
                    'enrolled_on'      => now()->toDateString(),
                    'is_active'        => true,
                ]);

                if ($currentYear) {
                    StudentEnrollment::create([
                        'student_id'       => $student->id,
                        'class_section_id' => $section->id,
                        'academic_year_id' => $currentYear->id,
                        'enrolled_on'      => now()->toDateString(),
                        'reason'           => 'initial',
                        'is_current'       => true,
                    ]);
                }
            }
        });

        $msg = "Imported {$valid->count()} student(s).";
        if ($invalid > 0) $msg .= " {$invalid} skipped due to errors.";

        session()->flash('toast', ['type' => 'success', 'message' => $msg]);
        $this->redirect('/admin/students?class=' . $section->id, navigate: true);
    }

    public function render()
    {
        $sections = ClassSection::query()
            ->whereHas('level', fn ($q) => $q->where('school_id', $this->school->id))
            ->with('level:id,name')
            ->orderBy('level_id')->orderBy('name')->get();

        return view('livewire.admin.students.bulk-import', compact('sections'));
    }
}
