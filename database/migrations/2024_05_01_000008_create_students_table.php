<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_section_id')->constrained()->restrictOnDelete();
            $table->string('matricule', 40);
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('gender', 10);
            $table->date('date_of_birth')->nullable();
            $table->string('place_of_birth', 120)->nullable();
            $table->string('parent_name', 120)->nullable();
            $table->string('parent_phone', 40)->nullable();
            $table->string('parent_email', 160)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->date('enrolled_on');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index('class_section_id');
            $table->index(['last_name', 'first_name']); // Per Group B for name search
        });

        DB::statement("ALTER TABLE students ADD CONSTRAINT students_gender_check CHECK (gender IN ('male','female'))");

        // Matricule unique only among non-deleted
        DB::statement("
            CREATE UNIQUE INDEX students_matricule_active_unique
            ON students (matricule)
            WHERE deleted_at IS NULL
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
