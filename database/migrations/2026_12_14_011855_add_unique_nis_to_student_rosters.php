<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $duplicateNis = DB::table('table_kontak_walas')
            ->whereNotNull('nis')
            ->where('nis', '!=', '')
            ->groupBy('nis')
            ->havingRaw('COUNT(*) > 1')
            ->value('nis');

        if ($duplicateNis !== null) {
            throw new RuntimeException(
                'Tidak dapat menambahkan batasan NIS unik karena masih ada NIS duplikat. Perbaiki data NIS terlebih dahulu.'
            );
        }

        Schema::table('table_kontak_walas', function (Blueprint $table): void {
            $table->unique('nis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_kontak_walas', function (Blueprint $table): void {
            $table->dropUnique(['nis']);
        });
    }
};
