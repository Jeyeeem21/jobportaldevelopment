<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_required')->default(true);
            $table->unsignedTinyInteger('minimum_years')->nullable();
            $table->timestamps();

            $table->unique(['job_id', 'skill_id']);
            $table->index(['skill_id', 'is_required']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_skills');
    }
};
