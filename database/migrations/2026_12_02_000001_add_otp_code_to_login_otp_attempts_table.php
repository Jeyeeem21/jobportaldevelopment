<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('login_otp_attempts', function (Blueprint $table) {
            $table->char('otp_code', 6)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('login_otp_attempts', function (Blueprint $table) {
            $table->dropColumn('otp_code');
        });
    }
};
