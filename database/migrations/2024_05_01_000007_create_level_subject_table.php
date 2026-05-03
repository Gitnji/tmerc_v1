<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('level_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('coefficient')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['level_id', 'subject_id']);
        });

        DB::statement("ALTER TABLE level_subject ADD CONSTRAINT level_subject_coefficient_check CHECK (coefficient BETWEEN 1 AND 10)");
    }

    public function down(): void
    {
        Schema::dropIfExists('level_subject');
    }
};
