<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->foreignId('seminar_id')
                ->nullable()
                ->after('education_level_id')
                ->constrained('seminars')
                ->nullOnDelete();

            $table->enum('seminar_requirement', ['none', 'optional', 'required'])
                ->default('none')
                ->after('seminar_id');
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropForeign(['seminar_id']);
            $table->dropColumn(['seminar_id', 'seminar_requirement']);
        });
    }
};
