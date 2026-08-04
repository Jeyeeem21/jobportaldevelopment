<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seminar_registrations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('seminar_id')
                ->constrained('seminars')
                ->cascadeOnDelete();

            $table->foreignId('applicant_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('registration_no')->unique();
            $table->enum('status', [
                'registered',
                'confirmed',
                'attended',
                'absent',
                'cancelled',
            ])->default('registered');

            $table->text('notes')->nullable();
            $table->timestamp('registered_at');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('attended_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['seminar_id', 'applicant_id'],
                'seminar_applicant_unique'
            );

            $table->index(['seminar_id', 'status']);
            $table->index(['applicant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seminar_registrations');
    }
};
