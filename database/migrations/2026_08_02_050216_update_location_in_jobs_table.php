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
    Schema::table('jobs', function (Blueprint $table) {

        if (Schema::hasColumn('jobs', 'region_id')) {
            $table->dropForeign(['region_id']);
            $table->dropColumn('region_id');
        }

        if (Schema::hasColumn('jobs', 'province_id')) {
            $table->dropForeign(['province_id']);
            $table->dropColumn('province_id');
        }

        if (Schema::hasColumn('jobs', 'city_id')) {
            $table->dropForeign(['city_id']);
            $table->dropColumn('city_id');
        }

        if (!Schema::hasColumn('jobs', 'location')) {
            $table->string('location')->after('company_id');
        }
    });
}
};
