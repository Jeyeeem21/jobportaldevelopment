<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicant_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('applicant_profiles', 'skills_public')) {
                $table->boolean('skills_public')->default(false)->after('is_searchable');
            }
        });

        Schema::table('resumes', function (Blueprint $table) {
            if (! Schema::hasColumn('resumes', 'is_public')) {
                $table->boolean('is_public')->default(false)->after('is_default');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            if (Schema::hasColumn('resumes', 'is_public')) {
                $table->dropColumn('is_public');
            }
        });

        Schema::table('applicant_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('applicant_profiles', 'skills_public')) {
                $table->dropColumn('skills_public');
            }
        });
    }
};
