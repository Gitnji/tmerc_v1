<?php

namespace App\Traits;

use App\Models\School;

/**
 * Most admin CRUD requires a School row to exist (FK constraints).
 * This trait gives any Livewire component a clean way to redirect to the
 * school setup page if the user lands on, say, /admin/academic-years
 * before they've created a school.
 */
trait RequiresSchool
{
    public ?School $school = null;

    public function bootRequiresSchool(): void
    {
        $this->school = School::first();

        if (! $this->school) {
            $this->redirect('/admin/school', navigate: true);
        }
    }
}
