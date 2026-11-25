<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicant_profiles', function (Blueprint $table) {
            $table->string('civil_status', 30)->nullable();
            $table->string('nationality', 100)->nullable();
        });
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dateTime('interview_at')->nullable();
            $table->string('interview_mode', 30)->nullable();
            $table->text('interview_location')->nullable();
            $table->text('interview_meeting_link')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', fn (Blueprint $table) => $table->dropColumn(['interview_at', 'interview_mode', 'interview_location', 'interview_meeting_link']));
        Schema::table('applicant_profiles', fn (Blueprint $table) => $table->dropColumn(['civil_status', 'nationality']));
    }
};
