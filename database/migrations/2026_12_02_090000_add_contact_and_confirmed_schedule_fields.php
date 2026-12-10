<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $studentTable = Schema::hasTable('table_siswa') ? 'table_siswa' : 'table__siswa';
        $bookingTable = Schema::hasTable('table_book_mandiri')
            ? 'table_book_mandiri'
            : 'table__book__mandiri';
        $referralTable = Schema::hasTable('table_rujukan_walas')
            ? 'table_rujukan_walas'
            : 'table__rujukan__walas';

        Schema::table($studentTable, function (Blueprint $table): void {
            $table->string('no_wa', 50)->nullable();
        });

        Schema::table($bookingTable, function (Blueprint $table): void {
            $table->string('no_wa', 50)->nullable();
            $table->dateTime('jadwal_konseling')->nullable();
        });

        Schema::table($referralTable, function (Blueprint $table): void {
            $table->string('no_wa', 50)->nullable();
            $table->dateTime('jadwal_konseling')->nullable();
            $table->string('status', 20)->default('pending');
        });
    }

    public function down(): void
    {
        $studentTable = Schema::hasTable('table_siswa') ? 'table_siswa' : 'table__siswa';
        $bookingTable = Schema::hasTable('table_book_mandiri')
            ? 'table_book_mandiri'
            : 'table__book__mandiri';
        $referralTable = Schema::hasTable('table_rujukan_walas')
            ? 'table_rujukan_walas'
            : 'table__rujukan__walas';

        Schema::table($studentTable, function (Blueprint $table): void {
            $table->dropColumn('no_wa');
        });

        Schema::table($bookingTable, function (Blueprint $table): void {
            $table->dropColumn(['no_wa', 'jadwal_konseling']);
        });

        Schema::table($referralTable, function (Blueprint $table): void {
            $table->dropColumn(['no_wa', 'jadwal_konseling', 'status']);
        });
    }
};
