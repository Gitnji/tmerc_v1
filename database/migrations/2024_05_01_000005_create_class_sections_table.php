<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->cascadeOnDelete();
            $table->string('name', 40); // "A", "Commercial A"
            $table->foreignId('form_master_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('exam_center', 80)->nullable(); // Per CHANGE #14
            $table->softDeletes();
            $table->timestamps();

            $table->index('form_master_id');
        });

        // Partial unique: name unique per level only when not soft-deleted (PostgreSQL)
        DB::statement("
            CREATE UNIQUE INDEX class_sections_level_name_active_unique
            ON class_sections (level_id, name)
            WHERE deleted_at IS NULL
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('class_sections');
    }
};
