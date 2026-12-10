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
        Schema::table('table_jadwal_konseling', function (Blueprint $table) {
            $table->dateTime('selesai_pada')->nullable()->after('jadwal_konseling');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_jadwal_konseling', function (Blueprint $table) {
            $table->dropColumn('selesai_pada');
        });
    }
};
