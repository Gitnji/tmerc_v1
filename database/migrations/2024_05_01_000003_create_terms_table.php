<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('term_number'); // 1, 2, or 3
            $table->string('name', 40); // "First Term", "Second Term", "Third Term"
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_locked')->default(false);
            $table->timestamp('locked_at')->nullable();
            $table->foreignId('locked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['academic_year_id', 'term_number']);
            $table->index(['academic_year_id', 'is_locked']);
        });

        DB::statement("ALTER TABLE terms ADD CONSTRAINT terms_term_number_check CHECK (term_number BETWEEN 1 AND 3)");
        DB::statement("ALTER TABLE terms ADD CONSTRAINT terms_dates_check CHECK (end_date > start_date)");
    }

    public function down(): void
    {
        Schema::dropIfExists('terms');
    }
};
