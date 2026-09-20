<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            if (! Schema::hasColumn('jobs', 'seminar_id')) {
                $table->foreignId('seminar_id')
                    ->nullable()
                    ->after('education_level_id')
                    ->constrained('seminars')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('jobs', 'seminar_requirement')) {
                $table->string('seminar_requirement', 20)
                    ->default('none')
                    ->after('seminar_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            if (Schema::hasColumn('jobs', 'seminar_id')) {
                $table->dropForeign(['seminar_id']);
            }

            $columns = [];

            if (Schema::hasColumn('jobs', 'seminar_requirement')) {
                $columns[] = 'seminar_requirement';
            }

            if (Schema::hasColumn('jobs', 'seminar_id')) {
                $columns[] = 'seminar_id';
            }

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};