<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('short_name', 40)->nullable();
            $table->string('motto', 200)->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email', 160)->nullable();
            $table->string('region', 40); // Per CHANGE #14 — 10 Cameroon regions
            $table->string('logo_path', 255)->nullable();
            $table->string('principal_name', 120)->nullable();
            $table->unsignedTinyInteger('pass_mark')->default(10);
            $table->unsignedTinyInteger('max_mark')->default(20); // Per CHANGE: hardcoded 20
            $table->timestamps();
        });

        // Region constraint per CHANGE #14: 10 Cameroon regions
        DB::statement("
            ALTER TABLE schools
            ADD CONSTRAINT schools_region_check
            CHECK (region IN (
                'adamawa','centre','east','far-north','littoral',
                'north','north-west','south','south-west','west'
            ))
        ");

        DB::statement("ALTER TABLE schools ADD CONSTRAINT schools_pass_mark_check CHECK (pass_mark >= 1 AND pass_mark <= 19)");
        DB::statement("ALTER TABLE schools ADD CONSTRAINT schools_max_mark_check CHECK (max_mark = 20)");
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
