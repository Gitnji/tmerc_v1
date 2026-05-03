<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_section_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->date('enrolled_on');
            $table->date('ended_on')->nullable();
            $table->string('reason', 20); // initial / promotion / repeat / transfer
            $table->boolean('is_current')->default(true);
            $table->timestamps();

            $table->unique(['student_id', 'academic_year_id']);
            $table->index(['class_section_id', 'academic_year_id']);
        });

        DB::statement("ALTER TABLE student_enrollments ADD CONSTRAINT student_enrollments_reason_check CHECK (reason IN ('initial','promotion','repeat','transfer'))");

        // Only one current enrollment per student
        DB::statement("
            CREATE UNIQUE INDEX student_enrollments_one_current_per_student
            ON student_enrollments (student_id)
            WHERE is_current = true
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('student_enrollments');
    }
};
