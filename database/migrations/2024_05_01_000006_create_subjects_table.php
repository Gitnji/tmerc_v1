<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);  // "Mathematics", "Business Mathematics"
            $table->string('code', 20)->nullable(); // "MATH", "8120"
            $table->softDeletes();
            $table->timestamps();
        });

        DB::statement("
            CREATE UNIQUE INDEX subjects_school_name_active_unique
            ON subjects (school_id, name)
            WHERE deleted_at IS NULL
        ");

        DB::statement("
            CREATE UNIQUE INDEX subjects_school_code_active_unique
            ON subjects (school_id, code)
            WHERE deleted_at IS NULL AND code IS NOT NULL
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
