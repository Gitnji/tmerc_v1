<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\Level;
use App\Models\School;
use App\Models\Subject;
use App\Models\Term;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Per Phase 4 success criteria: ability to seed one full demo school.
 *
 * Creates:
 *  - 1 school (Imperial Comprehensive College — based on the reference image)
 *  - 1 academic year (current 2025/2026)
 *  - 3 terms with appropriate dates
 *  - 7 levels (Form 1 through Upper Sixth)
 *  - Sample class sections per level
 *  - Sample subjects with coefficients per level (per official Cameroon Anglophone table)
 *  - 7-band grade scale
 *
 * Students/teachers/marks land in Phase 4b/5/6 respectively.
 */
class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        if (School::exists()) {
            return; // Idempotent
        }

        $school = School::create([
            'name'           => 'Imperial Comprehensive College',
            'short_name'     => 'ICC',
            'motto'          => 'Knowledge, Discipline, Excellence',
            'address'        => 'P.O. Box 1234, Bamenda',
            'phone'          => '+237 670 000 000',
            'email'          => 'info@icc.cm',
            'region'         => 'north-west',
            'principal_name' => 'Mr. Achidi Tanyi',
            'pass_mark'      => 10,
            'max_mark'       => 20,
        ]);

        // Seed 7-band scale for this school
        (new GradeBandsSeeder())->seedForSchool($school);

        // Current academic year
        $year = AcademicYear::create([
            'school_id'  => $school->id,
            'label'      => '2025/2026',
            'start_date' => Carbon::create(2025, 9, 1),
            'end_date'   => Carbon::create(2026, 7, 31),
            'is_current' => true,
        ]);

        // Three terms — typical Cameroonian secondary calendar
        Term::create([
            'academic_year_id' => $year->id, 'term_number' => 1, 'name' => 'First Term',
            'start_date' => Carbon::create(2025, 9, 1),  'end_date' => Carbon::create(2025, 12, 12),
        ]);
        Term::create([
            'academic_year_id' => $year->id, 'term_number' => 2, 'name' => 'Second Term',
            'start_date' => Carbon::create(2026, 1, 6),  'end_date' => Carbon::create(2026, 4, 3),
        ]);
        Term::create([
            'academic_year_id' => $year->id, 'term_number' => 3, 'name' => 'Third Term',
            'start_date' => Carbon::create(2026, 4, 20), 'end_date' => Carbon::create(2026, 7, 31),
        ]);

        // Seven levels — full Anglophone secondary
        $levelData = [
            ['Form 1', 1], ['Form 2', 2], ['Form 3', 3], ['Form 4', 4], ['Form 5', 5],
            ['Lower Sixth', 6], ['Upper Sixth', 7],
        ];
        $levels = [];
        foreach ($levelData as [$name, $order]) {
            $levels[$name] = Level::create([
                'school_id'     => $school->id,
                'name'          => $name,
                'display_order' => $order,
            ]);
        }

        // A few class sections — Form 3 has Science + Commercial + Arts as is typical
        ClassSection::create(['level_id' => $levels['Form 3']->id, 'name' => 'Science A',     'exam_center' => 'NITOP 3']);
        ClassSection::create(['level_id' => $levels['Form 3']->id, 'name' => 'Commercial A',  'exam_center' => 'NITOP 3']);
        ClassSection::create(['level_id' => $levels['Form 3']->id, 'name' => 'Arts A',        'exam_center' => 'NITOP 3']);
        ClassSection::create(['level_id' => $levels['Form 4']->id, 'name' => 'Science A',     'exam_center' => 'NITOP 3']);
        ClassSection::create(['level_id' => $levels['Form 5']->id, 'name' => 'Science A',     'exam_center' => 'NITOP 3']);

        // A few subjects — admin will add more via the UI
        $subjectData = [
            ['Mathematics',           'MATH'],
            ['English Language',      'ENG'],
            ['French',                'FRE'],
            ['Biology',               'BIO'],
            ['Chemistry',             'CHE'],
            ['Physics',               'PHY'],
            ['Citizenship Education', 'CIT'],
            ['Computer Science',      'CSC'],
        ];
        foreach ($subjectData as [$name, $code]) {
            Subject::create([
                'school_id' => $school->id,
                'name'      => $name,
                'code'      => $code,
            ]);
        }

        // Note: per CHANGE #12, level↔subject coefficient assignment is admin's job
        // via the Phase 4b LevelSubjects/Manager UI. We do NOT pre-attach subjects
        // here — admin learns the workflow on the demo data.
    }
}
