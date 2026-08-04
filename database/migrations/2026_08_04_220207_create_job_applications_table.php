<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('application_no', 60)->unique();
            $table->unsignedBigInteger('job_id');
            $table->unsignedBigInteger('applicant_id');
            $table->unsignedBigInteger('resume_id')->nullable()->index('job_applications_resume_id_foreign');
            $table->longText('cover_letter')->nullable();
            $table->decimal('expected_salary', 14)->nullable();
            $table->date('available_start_date')->nullable();
            $table->enum('status', ['submitted', 'under_review', 'shortlisted', 'interview', 'offered', 'hired', 'rejected', 'withdrawn'])->default('submitted')->index();
            $table->string('source', 100)->nullable();
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('shortlisted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('hired_at')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->longText('employer_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['applicant_id', 'status', 'applied_at']);
            $table->unique(['job_id', 'applicant_id'], 'job_applications_job_applicant_unique');
            $table->unique(['job_id', 'applicant_id']);
            $table->index(['job_id', 'status', 'applied_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
