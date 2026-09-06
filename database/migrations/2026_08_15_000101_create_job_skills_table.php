<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('job_skills')) {
            Schema::create('job_skills', function (Blueprint $table) {
                $table->id();
                $table->foreignId('job_id')->constrained('jobs')->cascadeOnDelete();
                $table->foreignId('skill_id')->constrained('skills')->cascadeOnDelete();
                $table->boolean('is_required')->default(true);
                $table->unsignedTinyInteger('weight')->default(3);
                $table->enum('minimum_proficiency', ['beginner','intermediate','advanced','expert'])->default('beginner');
                $table->decimal('minimum_years_experience', 5, 2)->nullable();
                $table->timestamps();
                $table->unique(['job_id','skill_id']);
            });
        }

        if (Schema::hasTable('applicant_skills')) {
            Schema::table('applicant_skills', function (Blueprint $table) {
                if (!Schema::hasColumn('applicant_skills','proficiency_level')) {
                    $table->enum('proficiency_level', ['beginner','intermediate','advanced','expert'])->default('beginner');
                }
                if (!Schema::hasColumn('applicant_skills','years_experience')) {
                    $table->decimal('years_experience', 5, 2)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('job_skills');
    }
};
