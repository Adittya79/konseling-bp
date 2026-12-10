<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $referralTable = Schema::hasTable('table_rujukan_walas')
            ? 'table_rujukan_walas'
            : 'table__rujukan__walas';

        Schema::table($referralTable, function (Blueprint $table): void {
            $table->unsignedBigInteger('id_siswa')->nullable()->change();
            $table->foreignId('id_daftar_siswa_walas')
                ->nullable()
                ->constrained('table_kontak_walas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        $referralTable = Schema::hasTable('table_rujukan_walas')
            ? 'table_rujukan_walas'
            : 'table__rujukan__walas';

        if (DB::table($referralTable)->whereNull('id_siswa')->exists()) {
            throw new \RuntimeException('Cannot roll back while roster-based referrals exist.');
        }

        Schema::table($referralTable, function (Blueprint $table): void {
            $table->dropConstrainedForeignId('id_daftar_siswa_walas');
            $table->unsignedBigInteger('id_siswa')->nullable(false)->change();
        });
    }
};
