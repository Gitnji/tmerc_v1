<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('conduct_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('term_id')->constrained()->cascadeOnDelete();

            // Per CHANGE #18 — 4 levels (overrides reference image's 3)
            $table->string('conduct_rating', 20);

            // Per CHANGE #13 — hours-based, not days
            $table->integer('absences_hours')->default(0);
            $table->integer('lateness_count')->default(0);
            $table->text('discipline_notes')->nullable();

            $table->foreignId('recorded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // One conduct record per student × term
            $table->unique(['student_id', 'term_id'], 'conduct_records_unique');
        });

        DB::statement(<<<SQL
            ALTER TABLE conduct_records
            ADD CONSTRAINT conduct_records_rating_check
            CHECK (conduct_rating IN ('excellent', 'good', 'average', 'poor'))
        SQL);

        DB::statement(<<<SQL
            ALTER TABLE conduct_records
            ADD CONSTRAINT conduct_records_absences_nonneg
            CHECK (absences_hours >= 0 AND lateness_count >= 0)
        SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('conduct_records');
    }
};
