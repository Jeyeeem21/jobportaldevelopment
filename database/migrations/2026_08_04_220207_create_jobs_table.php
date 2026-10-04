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
        Schema::create('jobs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('company_id');
            $table->string('location');
            $table->unsignedBigInteger('posted_by')->index('jobs_posted_by_foreign');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('job_type_id')->index('jobs_job_type_id_foreign');
            $table->unsignedBigInteger('work_setup_id');
            $table->unsignedBigInteger('experience_level_id')->nullable()->index('jobs_experience_level_id_foreign');
            $table->unsignedBigInteger('education_level_id')->nullable()->index('jobs_education_level_id_foreign');
            $table->unsignedBigInteger('approved_by')->nullable()->index('jobs_approved_by_foreign');
            $table->string('title', 200);
            $table->string('slug', 230)->unique();
            $table->string('reference_no', 60)->unique();
            $table->longText('description');
            $table->longText('responsibilities')->nullable();
            $table->longText('qualifications')->nullable();
            $table->longText('benefits')->nullable();
            $table->unsignedSmallInteger('number_of_positions')->default(1);
            $table->decimal('salary_min', 14)->nullable();
            $table->decimal('salary_max', 14)->nullable();
            $table->char('salary_currency', 3)->default('PHP');
            $table->enum('salary_period', ['hourly', 'daily', 'weekly', 'monthly', 'yearly'])->default('monthly');
            $table->boolean('show_salary')->default(true);
            $table->date('application_deadline')->nullable();
            $table->date('start_date')->nullable();
            $table->enum('status', ['draft', 'published', 'closed', 'expired', 'archived'])->default('draft')->index();
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_urgent')->default(false)->index();
            $table->boolean('is_confidential')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('applications_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['application_deadline', 'status']);
            $table->index(['category_id', 'status', 'approval_status']);
            $table->index(['work_setup_id', 'status'], 'jobs_city_id_work_setup_id_status_index');
            $table->index(['company_id', 'status', 'approval_status']);
            $table->index(['is_featured', 'published_at']);
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->fullText(['title', 'description']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
