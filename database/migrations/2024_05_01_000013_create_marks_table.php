<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('term_id')->constrained()->cascadeOnDelete();

            // Per CHANGE #1 — 2 assessments per term: 'sequence' + 'examination'.
            $table->string('sequence_type', 20);

            $table->decimal('score', 5, 2)->nullable();
            $table->foreignId('entered_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('entered_at')->nullable();
            $table->timestamps();

            // Composite unique — one mark per student × subject × term × sequence
            $table->unique(
                ['student_id', 'subject_id', 'term_id', 'sequence_type'],
                'marks_student_subject_term_seq_unique'
            );

            // Hot path: load full grid for one (term, subject) pair
            $table->index(['term_id', 'subject_id'], 'marks_term_subject_idx');
        });

        // Score range 0..20 (Cameroon 20-point scale)
        DB::statement(<<<SQL
            ALTER TABLE marks
            ADD CONSTRAINT marks_score_range_check
            CHECK (score IS NULL OR (score >= 0 AND score <= 20))
        SQL);

        // Sequence type constraint
        DB::statement(<<<SQL
            ALTER TABLE marks
            ADD CONSTRAINT marks_sequence_type_check
            CHECK (sequence_type IN ('sequence', 'examination'))
        SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('marks');
    }
};
