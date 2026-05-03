<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('employee_id', 40);
            $table->date('date_hired')->nullable();
            $table->string('qualification', 160)->nullable();
            $table->string('specialty', 160)->nullable();
            $table->string('phone', 40)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // employee_id unique within school, ignoring soft-deleted rows
            // (Postgres partial unique index — supported by Laravel 13's $table->unique with whereNull)
        });

        // Postgres partial unique index for employee_id within school (active rows only)
        \DB::statement(<<<SQL
            CREATE UNIQUE INDEX teachers_school_employee_unique
            ON teachers (school_id, employee_id)
            WHERE deleted_at IS NULL
        SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
