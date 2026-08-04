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
        Schema::table('application_answers', function (Blueprint $table) {
            $table->foreign(['job_application_id'])->references(['id'])->on('job_applications')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['job_question_id'])->references(['id'])->on('job_questions')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_answers', function (Blueprint $table) {
            $table->dropForeign('application_answers_job_application_id_foreign');
            $table->dropForeign('application_answers_job_question_id_foreign');
        });
    }
};
