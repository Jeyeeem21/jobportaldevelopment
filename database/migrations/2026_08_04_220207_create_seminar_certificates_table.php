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
        Schema::create('seminar_certificates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('seminar_id')->unique();
            $table->string('title')->default('Certificate of Attendance');
            $table->text('certificate_text')->nullable();
            $table->string('background_image')->nullable();
            $table->string('signature_image')->nullable();
            $table->string('seal_image')->nullable();
            $table->string('logo_image')->nullable();
            $table->string('signatory_name')->nullable();
            $table->string('signatory_position')->nullable();
            $table->date('issued_date')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->json('layout_settings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminar_certificates');
    }
};
