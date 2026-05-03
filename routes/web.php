<?php

use App\Http\Controllers\ReportCardController;
use App\Livewire\Admin\AcademicYears\Index as AcademicYearsIndex;
use App\Livewire\Admin\AcademicYears\ManageForm as AcademicYearsForm;
use App\Livewire\Admin\ClassSections\Index as ClassSectionsIndex;
use App\Livewire\Admin\ClassSections\ManageForm as ClassSectionsForm;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Enrollments\PromoteClassWizard;
use App\Livewire\Admin\GradeBands\Editor as GradeBandsEditor;
use App\Livewire\Admin\Levels\Index as LevelsIndex;
use App\Livewire\Admin\Levels\ManageForm as LevelsForm;
use App\Livewire\Admin\LevelSubjects\Manager as LevelSubjectsManager;
use App\Livewire\Admin\ReportCards\ClassRoster as ReportCardsClassRoster;
use App\Livewire\Admin\School\ProfileSettings as SchoolProfile;
use App\Livewire\Admin\Students\BulkImport as StudentsBulkImport;
use App\Livewire\Admin\Students\Index as StudentsIndex;
use App\Livewire\Admin\Students\ManageForm as StudentsForm;
use App\Livewire\Admin\Subjects\Index as SubjectsIndex;
use App\Livewire\Admin\Subjects\ManageForm as SubjectsForm;
use App\Livewire\Admin\TeacherAssignments\Index as TeacherAssignmentsIndex;
use App\Livewire\Admin\TeacherAssignments\MultiAssign as TeacherAssignmentsMultiAssign;
use App\Livewire\Admin\Teachers\Index as TeachersIndex;
use App\Livewire\Admin\Teachers\ManageForm as TeachersForm;
use App\Livewire\Admin\Terms\Index as TermsIndex;
use App\Livewire\Admin\Terms\ManageForm as TermsForm;
use App\Livewire\Auth\LoginForm;
use App\Livewire\Marks\EntryGrid as MarksEntryGrid;
use App\Livewire\Principal\Dashboard as PrincipalDashboard;
use App\Livewire\Teacher\Dashboard as TeacherDashboard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect(Auth::user()->dashboardRoute());
    }
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', LoginForm::class)->name('login');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {

    // ── Admin ────────────────────────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
        Route::get('/school',    SchoolProfile::class)->name('school');

        Route::get('/academic-years',           AcademicYearsIndex::class)->name('academic-years.index');
        Route::get('/academic-years/create',    AcademicYearsForm::class)->name('academic-years.create');
        Route::get('/academic-years/{id}/edit', AcademicYearsForm::class)->name('academic-years.edit');

        Route::get('/terms',           TermsIndex::class)->name('terms.index');
        Route::get('/terms/create',    TermsForm::class)->name('terms.create');
        Route::get('/terms/{id}/edit', TermsForm::class)->name('terms.edit');

        Route::get('/levels',                    LevelsIndex::class)->name('levels.index');
        Route::get('/levels/create',             LevelsForm::class)->name('levels.create');
        Route::get('/levels/{id}/edit',          LevelsForm::class)->name('levels.edit');
        Route::get('/levels/{levelId}/subjects', LevelSubjectsManager::class)->name('levels.subjects');

        Route::get('/class-sections',           ClassSectionsIndex::class)->name('class-sections.index');
        Route::get('/class-sections/create',    ClassSectionsForm::class)->name('class-sections.create');
        Route::get('/class-sections/{id}/edit', ClassSectionsForm::class)->name('class-sections.edit');

        Route::get('/subjects',           SubjectsIndex::class)->name('subjects.index');
        Route::get('/subjects/create',    SubjectsForm::class)->name('subjects.create');
        Route::get('/subjects/{id}/edit', SubjectsForm::class)->name('subjects.edit');

        Route::get('/students',             StudentsIndex::class)->name('students.index');
        Route::get('/students/create',      StudentsForm::class)->name('students.create');
        Route::get('/students/bulk-import', StudentsBulkImport::class)->name('students.bulk-import');
        Route::get('/students/{id}/edit',   StudentsForm::class)->name('students.edit');

        Route::get('/enrollments/promote', PromoteClassWizard::class)->name('enrollments.promote');
        Route::get('/grade-bands',         GradeBandsEditor::class)->name('grade-bands');

        Route::get('/teachers',           TeachersIndex::class)->name('teachers.index');
        Route::get('/teachers/create',    TeachersForm::class)->name('teachers.create');
        Route::get('/teachers/{id}/edit', TeachersForm::class)->name('teachers.edit');

        Route::get('/teacher-assignments',              TeacherAssignmentsIndex::class)->name('teacher-assignments.index');
        Route::get('/teacher-assignments/multi-assign', TeacherAssignmentsMultiAssign::class)->name('teacher-assignments.multi-assign');

        Route::get('/marks/entry/{classId}/{subjectId}/{termId}', MarksEntryGrid::class)
            ->name('marks.entry');

        // Phase 8 — Report Cards
        Route::get('/report-cards', ReportCardsClassRoster::class)->name('report-cards.roster');
        Route::get('/report-cards/preview-html/{studentId}/{termId}', [ReportCardController::class, 'previewHtml'])
            ->name('report-cards.preview');
        Route::get('/report-cards/download/{id}', [ReportCardController::class, 'download'])
            ->name('report-cards.download');
    });

    // ── Principal ────────────────────────────────────────────────────────────
    Route::middleware('role:principal')->prefix('principal')->name('principal.')->group(function () {
        Route::get('/dashboard', PrincipalDashboard::class)->name('dashboard');
    });

    // ── Teacher ──────────────────────────────────────────────────────────────
    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', TeacherDashboard::class)->name('dashboard');
        Route::get('/marks/entry/{classId}/{subjectId}/{termId}', MarksEntryGrid::class)
            ->name('marks.entry');
    });
});
