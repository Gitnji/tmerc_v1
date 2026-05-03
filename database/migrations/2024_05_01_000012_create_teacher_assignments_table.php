<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('teacher_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Composite unique — a teacher cannot be assigned the same class+subject+year twice
            $table->unique(
                ['teacher_id', 'class_section_id', 'subject_id', 'academic_year_id'],
                'teacher_assignments_unique'
            );

            // Indexes for common queries
            $table->index(['academic_year_id', 'class_section_id'],
                'teacher_assignments_year_section_idx');
            $table->index(['academic_year_id', 'subject_id'],
                'teacher_assignments_year_subject_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_assignments');
    }
};
