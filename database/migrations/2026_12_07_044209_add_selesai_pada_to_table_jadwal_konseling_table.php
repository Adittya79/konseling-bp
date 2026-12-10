<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('table_jadwal_konseling')) {
            Schema::table('table_jadwal_konseling', function (Blueprint $table) {
                if (!Schema::hasColumn('table_jadwal_konseling', 'selesai_pada')) {
                    $table->timestamp('selesai_pada')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('table_jadwal_konseling')) {
            Schema::table('table_jadwal_konseling', function (Blueprint $table) {
                if (Schema::hasColumn('table_jadwal_konseling', 'selesai_pada')) {
                    $table->dropColumn('selesai_pada');
                }
            });
        }
    }
};
