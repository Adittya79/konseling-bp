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
        $rosterTable = Schema::hasTable('table_kontak_walas')
            ? 'table_kontak_walas'
            : 'table__kontak__walas';
        $referralTable = Schema::hasTable('table_rujukan_walas')
            ? 'table_rujukan_walas'
            : 'table__rujukan__walas';

        Schema::table($rosterTable, function (Blueprint $table) use ($rosterTable): void {
            if (! Schema::hasColumn($rosterTable, 'no_hp_siswa')) {
                $table->string('no_hp_siswa', 50)->nullable();
            }
        });

        Schema::table($referralTable, function (Blueprint $table) use ($referralTable): void {
            if (! Schema::hasColumn($referralTable, 'no_hp_siswa')) {
                $table->string('no_hp_siswa', 50)->nullable();
            }

            if (! Schema::hasColumn($referralTable, 'no_hp_orang_tua')) {
                $table->string('no_hp_orang_tua', 50)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $rosterTable = Schema::hasTable('table_kontak_walas')
            ? 'table_kontak_walas'
            : 'table__kontak__walas';
        $referralTable = Schema::hasTable('table_rujukan_walas')
            ? 'table_rujukan_walas'
            : 'table__rujukan__walas';

        Schema::table($referralTable, function (Blueprint $table) use ($referralTable): void {
            $columns = array_values(array_filter(
                ['no_hp_siswa', 'no_hp_orang_tua'],
                fn (string $column): bool => Schema::hasColumn($referralTable, $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table($rosterTable, function (Blueprint $table) use ($rosterTable): void {
            if (Schema::hasColumn($rosterTable, 'no_hp_siswa')) {
                $table->dropColumn('no_hp_siswa');
            }
        });
    }
};
