<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_no', 60)->unique();
            $table->foreignId('job_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('applicant_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('resume_id')->nullable()->constrained()->nullOnDelete();

            $table->longText('cover_letter')->nullable();
            $table->decimal('expected_salary', 14, 2)->nullable();
            $table->date('available_start_date')->nullable();
            $table->enum('status', [
                'submitted',
                'under_review',
                'shortlisted',
                'interview',
                'offered',
                'hired',
                'rejected',
                'withdrawn'
            ])->default('submitted')->index();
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

            $table->unique(['job_id', 'applicant_id']);
            $table->index(['job_id', 'status', 'applied_at']);
            $table->index(['applicant_id', 'status', 'applied_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
