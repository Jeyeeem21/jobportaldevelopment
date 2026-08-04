<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicant_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();

            $table->string('headline', 180)->nullable();
            $table->longText('professional_summary')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other', 'prefer_not_to_say'])->nullable();
            $table->text('address')->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->decimal('current_salary', 14, 2)->nullable();
            $table->decimal('expected_salary', 14, 2)->nullable();
            $table->unsignedTinyInteger('years_of_experience')->default(0);
            $table->enum('employment_status', [
                'employed',
                'unemployed',
                'self_employed',
                'student',
                'notice_period'
            ])->nullable();
            $table->enum('preferred_work_setup', ['onsite', 'hybrid', 'remote', 'any'])->default('any');
            $table->enum('preferred_job_type', [
                'full_time',
                'part_time',
                'contract',
                'internship',
                'temporary',
                'freelance',
                'any'
            ])->default('any');
            $table->boolean('willing_to_relocate')->default(false);
            $table->unsignedTinyInteger('profile_completion')->default(0);
            $table->boolean('is_searchable')->default(true)->index();
            $table->timestamps();

            $table->index(['city_id', 'is_searchable']);
            $table->index(['years_of_experience', 'is_searchable']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicant_profiles');
    }
};
