<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_question_id')->constrained()->cascadeOnDelete();
            $table->string('option_text', 255);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['job_question_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_question_options');
    }
};
