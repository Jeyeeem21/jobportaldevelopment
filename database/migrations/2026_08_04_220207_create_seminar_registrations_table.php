<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seminar_registrations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('seminar_id');
            $table->unsignedBigInteger('applicant_id');
            $table->string('registration_no')->unique();
            $table->enum('status', ['registered', 'confirmed', 'attended', 'absent', 'cancelled'])->default('registered');
            $table->string('certificate_number')->nullable()->unique();
            $table->string('certificate_path')->nullable();
            $table->timestamp('certificate_generated_at')->nullable();
            $table->timestamp('certificate_emailed_at')->nullable();
            $table->timestamp('certificate_generation_failed_at')->nullable();
            $table->text('certificate_generation_error')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('registered_at')->useCurrentOnUpdate()->useCurrent();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('attended_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->unique(['seminar_id', 'applicant_id'], 'seminar_applicant_unique');
            $table->index(['applicant_id', 'status']);
            $table->index(['seminar_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminar_registrations');
    }
};
