<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('label', 20); // e.g. "2025/2026"
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->timestamps();

            $table->unique(['school_id', 'label']);
            $table->index(['school_id', 'is_current']);
        });

        DB::statement("ALTER TABLE academic_years ADD CONSTRAINT academic_years_dates_check CHECK (end_date > start_date)");
        DB::statement("ALTER TABLE academic_years ADD CONSTRAINT academic_years_label_format_check CHECK (label ~ '^[0-9]{4}/[0-9]{4}$')");
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_years');
    }
};
