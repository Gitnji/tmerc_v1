<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds 3 demo teachers tied to the demo school + sample assignments.
 * Idempotent: skips if employee_id already exists.
 *
 * Outside production only — gated in DatabaseSeeder.
 */
class DemoTeachersSeeder extends Seeder
{
    public function run(): void
    {
        $school = \App\Models\School::first();
        if (! $school) {
            $this->command->warn('No school exists. Run DemoSchoolSeeder first.');
            return;
        }

        $demoData = [
            [
                'name' => 'Mr. Afanyu Lionel',  'email' => 'afanyu@tmerc.local',
                'employee_id' => 'ICC-TCH-014', 'specialty' => 'Computer Science',
                'qualification' => 'M.Sc. Computer Science (UB)',
                'phone' => '+237 670111201',
                'subjects_taught' => ['Computer Science', 'Mathematics'],
            ],
            [
                'name' => 'Mrs. Tanyi Mary',    'email' => 'tanyi.mary@tmerc.local',
                'employee_id' => 'ICC-TCH-007', 'specialty' => 'English Language',
                'qualification' => 'B.A. English (UY1)',
                'phone' => '+237 670111202',
                'subjects_taught' => ['English Language'],
            ],
            [
                'name' => 'Mr. Achidi Peter',   'email' => 'achidi.peter@tmerc.local',
                'employee_id' => 'ICC-TCH-021', 'specialty' => 'Sciences',
                'qualification' => 'B.Sc. Biology (UB)',
                'phone' => '+237 670111203',
                'subjects_taught' => ['Biology', 'Chemistry'],
            ],
        ];

        $year = $school->currentAcademicYear() ?: AcademicYear::where('school_id', $school->id)->first();

        foreach ($demoData as $row) {
            // Skip if exists
            if (Teacher::where('school_id', $school->id)->where('employee_id', $row['employee_id'])->exists()) {
                continue;
            }

            $user = User::firstOrCreate(
                ['email' => $row['email']],
                [
                    'name'      => $row['name'],
                    'password'  => Hash::make('password'),
                    'is_active' => true,
                ]
            );
            $user->assignRole('teacher');

            $teacher = Teacher::create([
                'school_id'     => $school->id,
                'user_id'       => $user->id,
                'employee_id'   => $row['employee_id'],
                'date_hired'    => now()->subYears(rand(1, 8))->format('Y-m-d'),
                'qualification' => $row['qualification'],
                'specialty'     => $row['specialty'],
                'phone'         => $row['phone'],
                'is_active'     => true,
            ]);

            // Sample assignments — for each subject this teacher teaches,
            // assign them to ALL class sections whose level has that subject
            if ($year) {
                foreach ($row['subjects_taught'] as $subjectName) {
                    $subject = Subject::where('school_id', $school->id)
                        ->where('name', $subjectName)
                        ->first();
                    if (! $subject) continue;

                    // Find classes whose level has this subject attached
                    $sections = ClassSection::query()
                        ->whereHas('level', function ($q) use ($school, $subject) {
                            $q->where('school_id', $school->id)
                              ->whereHas('subjects', fn ($q2) => $q2->where('subjects.id', $subject->id));
                        })
                        ->get();

                    foreach ($sections as $section) {
                        TeacherAssignment::firstOrCreate([
                            'teacher_id'       => $teacher->id,
                            'class_section_id' => $section->id,
                            'subject_id'       => $subject->id,
                            'academic_year_id' => $year->id,
                        ]);
                    }
                }
            }
        }

        $this->command->info('DemoTeachersSeeder: 3 teachers + sample assignments seeded.');
    }
}
