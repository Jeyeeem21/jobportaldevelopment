<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->timestamp('applicant_deleted_at')->nullable();
            $table->timestamp('employer_deleted_at')->nullable();
            $table->text('interview_notes')->nullable();
        });
        Schema::table('seminars', fn (Blueprint $table) => $table->json('additional_speakers')->nullable());
    }
    public function down(): void {
        Schema::table('seminars', fn (Blueprint $table) => $table->dropColumn('additional_speakers'));
        Schema::table('job_applications', fn (Blueprint $table) => $table->dropColumn(['applicant_deleted_at', 'employer_deleted_at', 'interview_notes']));
    }
};
