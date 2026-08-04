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
        Schema::table('job_applications', function (Blueprint $table) {
            $table->foreign(['applicant_id'])->references(['id'])->on('users')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign(['job_id'])->references(['id'])->on('jobs')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign(['resume_id'])->references(['id'])->on('resumes')->onUpdate('restrict')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropForeign('job_applications_applicant_id_foreign');
            $table->dropForeign('job_applications_job_id_foreign');
            $table->dropForeign('job_applications_resume_id_foreign');
        });
    }
};
