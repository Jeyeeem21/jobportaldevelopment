<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('seminar_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('seminar_registrations','certificate_number')) $table->string('certificate_number')->nullable()->unique()->after('status');
            if (!Schema::hasColumn('seminar_registrations','certificate_path')) $table->string('certificate_path')->nullable()->after('certificate_number');
            if (!Schema::hasColumn('seminar_registrations','certificate_generated_at')) $table->timestamp('certificate_generated_at')->nullable()->after('certificate_path');
            if (!Schema::hasColumn('seminar_registrations','certificate_emailed_at')) $table->timestamp('certificate_emailed_at')->nullable()->after('certificate_generated_at');
            if (!Schema::hasColumn('seminar_registrations','certificate_generation_failed_at')) $table->timestamp('certificate_generation_failed_at')->nullable()->after('certificate_emailed_at');
            if (!Schema::hasColumn('seminar_registrations','certificate_generation_error')) $table->text('certificate_generation_error')->nullable()->after('certificate_generation_failed_at');
        });
    }
    public function down(): void {
        Schema::table('seminar_registrations', function (Blueprint $table) {
            foreach (['certificate_number','certificate_path','certificate_generated_at','certificate_emailed_at','certificate_generation_failed_at','certificate_generation_error'] as $column) {
                if (Schema::hasColumn('seminar_registrations',$column)) $table->dropColumn($column);
            }
        });
    }
};
