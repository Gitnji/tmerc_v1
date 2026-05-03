<?php

namespace App\Services\Marks;

use App\Models\ClassSection;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\Term;
use App\Models\User;

/**
 * Authorization gates for the marks-entry workflow.
 * Per the locked plan, both teacher and admin can enter marks; admin overrides
 * the assignment requirement and the term-lock.
 */
class MarkAuthorizationService
{
    /**
     * Can this user open the entry grid for this tuple?
     *
     * Admin: yes (override).
     * Teacher: only if a TeacherAssignment exists for (teacher, class, subject, year).
     */
    public function canEnter(User $user, ClassSection $section, Subject $subject, Term $term): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if (! $user->hasRole('teacher')) {
            return false;
        }

        $teacher = $user->teacher;
        if (! $teacher || ! $teacher->is_active) {
            return false;
        }

        return TeacherAssignment::query()
            ->where('teacher_id',       $teacher->id)
            ->where('class_section_id', $section->id)
            ->where('subject_id',       $subject->id)
            ->where('academic_year_id', $term->academic_year_id)
            ->exists();
    }

    /**
     * Can this user actually save a mark for this term right now?
     *
     * Admin: always yes (override).
     * Teacher: only if term is not locked.
     */
    public function canSave(User $user, Term $term): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }
        return ! $term->is_locked;
    }
}
