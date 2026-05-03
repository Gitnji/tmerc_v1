<?php

namespace Database\Seeders;

use App\Models\GradeBand;
use App\Models\School;
use Illuminate\Database\Seeder;

/**
 * Per CHANGE #10 — 7-band Cameroon secondary scale.
 * This seeder is idempotent: running again does nothing if bands exist.
 *
 * It can be invoked ad-hoc for any school by passing a $school in:
 *   (new GradeBandsSeeder())->seedForSchool($school);
 */
class GradeBandsSeeder extends Seeder
{
    public const BANDS = [
        ['min' => 18.00, 'max' => 20.00, 'letter' => 'A+', 'mention' => 'Excellent',   'pass' => true,  'order' => 1],
        ['min' => 16.00, 'max' => 17.99, 'letter' => 'A',  'mention' => 'Very Good',   'pass' => true,  'order' => 2],
        ['min' => 14.00, 'max' => 15.99, 'letter' => 'B',  'mention' => 'Good',        'pass' => true,  'order' => 3],
        ['min' => 12.00, 'max' => 13.99, 'letter' => 'C',  'mention' => 'Fairly Good', 'pass' => true,  'order' => 4],
        ['min' => 10.00, 'max' => 11.99, 'letter' => 'D',  'mention' => 'Pass',        'pass' => true,  'order' => 5],
        ['min' =>  8.00, 'max' =>  9.99, 'letter' => 'E',  'mention' => 'Weak',        'pass' => false, 'order' => 6],
        ['min' =>  0.00, 'max' =>  7.99, 'letter' => 'F',  'mention' => 'Fail',        'pass' => false, 'order' => 7],
    ];

    public function run(): void
    {
        // No school? Nothing to seed.
        School::all()->each(fn (School $s) => $this->seedForSchool($s));
    }

    public function seedForSchool(School $school): void
    {
        if ($school->gradeBands()->exists()) {
            return;
        }

        foreach (self::BANDS as $b) {
            GradeBand::create([
                'school_id'     => $school->id,
                'min_score'     => $b['min'],
                'max_score'     => $b['max'],
                'letter'        => $b['letter'],
                'mention'       => $b['mention'],
                'is_pass'       => $b['pass'],
                'display_order' => $b['order'],
            ]);
        }
    }
}
