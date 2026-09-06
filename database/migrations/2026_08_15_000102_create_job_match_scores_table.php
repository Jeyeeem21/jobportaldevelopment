<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('job_match_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('jobs')->cascadeOnDelete();
            $table->foreignId('applicant_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('match_score',5,2)->default(0);
            $table->unsignedInteger('matched_skills')->default(0);
            $table->unsignedInteger('total_job_skills')->default(0);
            $table->unsignedInteger('matched_required_skills')->default(0);
            $table->unsignedInteger('total_required_skills')->default(0);
            $table->json('matched_skill_ids')->nullable();
            $table->json('missing_required_skill_ids')->nullable();
            $table->json('missing_preferred_skill_ids')->nullable();
            $table->string('match_level',40)->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();
            $table->unique(['job_id','applicant_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_match_scores');
    }
};
