<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('posted_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('category_id')->constrained('job_categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('job_type_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('work_setup_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('experience_level_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('education_level_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('title', 200);
            $table->string('slug', 230)->unique();
            $table->string('reference_no', 60)->unique();
            $table->longText('description');
            $table->longText('responsibilities')->nullable();
            $table->longText('qualifications')->nullable();
            $table->longText('benefits')->nullable();
            $table->unsignedSmallInteger('number_of_positions')->default(1);
            $table->decimal('salary_min', 14, 2)->nullable();
            $table->decimal('salary_max', 14, 2)->nullable();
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

            $table->index(['company_id', 'status', 'approval_status']);
            $table->index(['category_id', 'status', 'approval_status']);
            $table->index(['city_id', 'work_setup_id', 'status']);
            $table->index(['is_featured', 'published_at']);
            $table->index(['application_deadline', 'status']);
            $table->fullText(['title', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
