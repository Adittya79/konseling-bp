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
        if (Schema::hasTable('table_jadwal_konseling')
            && ! Schema::hasColumn('table_jadwal_konseling', 'selesai_pada')) {
            Schema::table('table_jadwal_konseling', function (Blueprint $table): void {
                $table->dateTime('selesai_pada')->nullable()->after('jadwal_konseling');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('table_jadwal_konseling')
            && Schema::hasColumn('table_jadwal_konseling', 'selesai_pada')) {
            Schema::table('table_jadwal_konseling', function (Blueprint $table): void {
                $table->dropColumn('selesai_pada');
            });
        }
    }
};
