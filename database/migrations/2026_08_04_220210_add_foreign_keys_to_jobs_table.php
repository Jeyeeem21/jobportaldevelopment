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
        Schema::table('jobs', function (Blueprint $table) {
            $table->foreign(['approved_by'])->references(['id'])->on('users')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['category_id'])->references(['id'])->on('job_categories')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign(['company_id'])->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign(['education_level_id'])->references(['id'])->on('education_levels')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['experience_level_id'])->references(['id'])->on('experience_levels')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['job_type_id'])->references(['id'])->on('job_types')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign(['posted_by'])->references(['id'])->on('users')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign(['work_setup_id'])->references(['id'])->on('work_setups')->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropForeign('jobs_approved_by_foreign');
            $table->dropForeign('jobs_category_id_foreign');
            $table->dropForeign('jobs_company_id_foreign');
            $table->dropForeign('jobs_education_level_id_foreign');
            $table->dropForeign('jobs_experience_level_id_foreign');
            $table->dropForeign('jobs_job_type_id_foreign');
            $table->dropForeign('jobs_posted_by_foreign');
            $table->dropForeign('jobs_work_setup_id_foreign');
        });
    }
};
