<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('educations')) {
            return;
        }

        Schema::create('educations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('education_level_id')
                ->nullable()
                ->constrained('education_levels')
                ->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['education_level_id', 'is_active']);
        });
    }

    public function down(): void
    {
        /*
         * Deliberately do not drop an existing educations table because
         * it may have existed before this optional compatibility migration.
         */
    }
};
