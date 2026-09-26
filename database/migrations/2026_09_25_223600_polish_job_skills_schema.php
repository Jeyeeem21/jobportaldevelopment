<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('job_skills', function (Blueprint $table) {
            if (! Schema::hasColumn('job_skills', 'weight')) {
                $table->unsignedTinyInteger('weight')->default(3)->after('is_required');
            }
            if (! Schema::hasColumn('job_skills', 'minimum_proficiency')) {
                $table->enum('minimum_proficiency', ['beginner','intermediate','advanced','expert'])->default('beginner')->after('weight');
            }
            if (! Schema::hasColumn('job_skills', 'minimum_years_experience')) {
                $table->decimal('minimum_years_experience', 5, 2)->nullable()->after('minimum_proficiency');
            }
        });
    }

    public function down(): void
    {
        Schema::table('job_skills', function (Blueprint $table) {
            $drop = [];
            foreach (['weight','minimum_proficiency','minimum_years_experience'] as $column) {
                if (Schema::hasColumn('job_skills', $column)) $drop[] = $column;
            }
            if ($drop) $table->dropColumn($drop);
        });
    }
};
