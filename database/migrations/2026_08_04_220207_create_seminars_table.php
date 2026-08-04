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
        Schema::create('seminars', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('created_by')->nullable()->index('seminars_created_by_foreign');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('speaker_name');
            $table->string('speaker_title')->nullable();
            $table->string('speaker_company')->nullable();
            $table->string('speaker_photo')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description');
            $table->longText('learning_outcomes')->nullable();
            $table->longText('requirements')->nullable();
            $table->date('seminar_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('timezone')->default('Asia/Manila');
            $table->string('platform')->default('Zoom');
            $table->string('meeting_link')->nullable();
            $table->string('meeting_id')->nullable();
            $table->string('meeting_password')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->timestamp('registration_deadline')->nullable();
            $table->boolean('is_free')->default(true);
            $table->decimal('registration_fee', 12)->default(0);
            $table->string('cover_image')->nullable();
            $table->enum('status', ['draft', 'published', 'completed', 'cancelled'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_featured', 'status']);
            $table->index(['status', 'seminar_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminars');
    }
};
