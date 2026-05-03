<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('name', 40); // "Form 3", "Lower Sixth"
            $table->unsignedSmallInteger('display_order');
            $table->timestamps();

            $table->unique(['school_id', 'name']);
            $table->index(['school_id', 'display_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};
