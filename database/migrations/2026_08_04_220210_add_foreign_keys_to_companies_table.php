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
        Schema::table('companies', function (Blueprint $table) {
            $table->foreign(['city_id'])->references(['id'])->on('cities')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['company_size_id'])->references(['id'])->on('company_sizes')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['country_id'])->references(['id'])->on('countries')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['created_by'])->references(['id'])->on('users')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['industry_id'])->references(['id'])->on('industries')->onUpdate('restrict')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign('companies_city_id_foreign');
            $table->dropForeign('companies_company_size_id_foreign');
            $table->dropForeign('companies_country_id_foreign');
            $table->dropForeign('companies_created_by_foreign');
            $table->dropForeign('companies_industry_id_foreign');
        });
    }
};
