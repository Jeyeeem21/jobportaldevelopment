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
        Schema::table('job_views', function (Blueprint $table) {
            $table->foreign(['job_id'])->references(['id'])->on('jobs')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('restrict')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_views', function (Blueprint $table) {
            $table->dropForeign('job_views_job_id_foreign');
            $table->dropForeign('job_views_user_id_foreign');
        });
    }
};
