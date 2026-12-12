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

        if (Schema::hasColumn($rosterTable, 'nisn')) {
            Schema::table($rosterTable, function (Blueprint $table): void {
                $table->dropColumn('nisn');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $rosterTable = Schema::hasTable('table_kontak_walas')
            ? 'table_kontak_walas'
            : 'table__kontak__walas';

        if (! Schema::hasColumn($rosterTable, 'nisn')) {
            Schema::table($rosterTable, function (Blueprint $table): void {
                $table->string('nisn', 50)->nullable();
            });
        }
    }
};
