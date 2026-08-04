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
        Schema::table('application_status_histories', function (Blueprint $table) {
            $table->foreign(['changed_by'])->references(['id'])->on('users')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['job_application_id'])->references(['id'])->on('job_applications')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_status_histories', function (Blueprint $table) {
            $table->dropForeign('application_status_histories_changed_by_foreign');
            $table->dropForeign('application_status_histories_job_application_id_foreign');
        });
    }
};
