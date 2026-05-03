<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('remarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('term_id')->constrained()->cascadeOnDelete();

            // For v1, subject_id is always null (principal-level remark only).
            // Future v2 may add per-subject teacher remarks; the column is here
            // ready for that without another migration.
            $table->foreignId('subject_id')->nullable()->constrained()->cascadeOnDelete();

            $table->text('body');
            $table->foreignId('author_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_role', 20)->nullable(); // denormalized: 'principal' | 'teacher'
            $table->timestamps();

            $table->index(['student_id', 'term_id'], 'remarks_student_term_idx');
        });

        // Postgres: partial unique index — one principal remark (subject_id IS NULL)
        // per (student, term). Per-subject remarks (Phase v2) will need a separate
        // partial unique on (student, term, subject_id) WHERE subject_id IS NOT NULL.
        \DB::statement(<<<SQL
            CREATE UNIQUE INDEX remarks_principal_unique
            ON remarks (student_id, term_id)
            WHERE subject_id IS NULL
        SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('remarks');
    }
};
