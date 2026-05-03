<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_bands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->decimal('min_score', 5, 2);
            $table->decimal('max_score', 5, 2);
            $table->string('letter', 4);
            $table->string('mention', 40);
            $table->boolean('is_pass');
            $table->unsignedSmallInteger('display_order');
            $table->timestamps();

            $table->index(['school_id', 'min_score', 'max_score']);
        });

        DB::statement("
            ALTER TABLE grade_bands
            ADD CONSTRAINT grade_bands_score_range_check
            CHECK (min_score >= 0 AND max_score <= 20 AND min_score <= max_score)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_bands');
    }
};
