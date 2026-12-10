<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function notesTable(): string
    {
        return Schema::hasTable('table_catatan_konseling')
            ? 'table_catatan_konseling'
            : 'table__catatan__konseling';
    }

    private function rosterTable(): string
    {
        return Schema::hasTable('table_kontak_walas')
            ? 'table_kontak_walas'
            : 'table__kontak__walas';
    }

    public function up(): void
    {
        $notesTable = $this->notesTable();
        $rosterTable = $this->rosterTable();

        Schema::table($notesTable, function (Blueprint $table) use ($rosterTable): void {
            $table->foreignId('id_jadwal_konseling')
                ->nullable()
                ->unique()
                ->constrained('table_jadwal_konseling');
            $table->foreignId('id_daftar_siswa_walas')
                ->nullable()
                ->constrained($rosterTable);
            $table->unsignedBigInteger('id_siswa')->nullable()->change();
        });
    }

    public function down(): void
    {
        $notesTable = $this->notesTable();

        if (DB::table($notesTable)->whereNull('id_siswa')->exists()) {
            throw new \RuntimeException(
                'Catatan dari siswa roster wali kelas harus dipindahkan sebelum migrasi ini dapat dibatalkan.'
            );
        }

        Schema::table($notesTable, function (Blueprint $table): void {
            $table->dropConstrainedForeignId('id_jadwal_konseling');
            $table->dropConstrainedForeignId('id_daftar_siswa_walas');
            $table->unsignedBigInteger('id_siswa')->nullable(false)->change();
        });
    }
};
