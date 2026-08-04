<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_question_id')->constrained()->cascadeOnDelete();
            $table->longText('answer_text')->nullable();
            $table->timestamps();

            $table->unique(['job_application_id', 'job_question_id'], 'application_question_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_answers');
    }
};
