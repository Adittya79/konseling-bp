<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function guruBpTable(): string
    {
        return Schema::hasTable('table_guru_bp')
            ? 'table_guru_bp'
            : 'table__guru_bp';
    }

    public function up(): void
    {
        Schema::table($this->guruBpTable(), function (Blueprint $table): void {
            $table->string('tingkat', 2)->nullable();
            $table->string('no_wa', 50)->nullable();
        });

        Schema::table('table_jadwal_konseling', function (Blueprint $table): void {
            $table->dateTime('jadwal_diajukan')->nullable()->after('id_rujukan_walas');
            $table->foreignId('id_guru_bp')
                ->nullable()
                ->after('jadwal_diajukan')
                ->constrained($this->guruBpTable())
                ->nullOnDelete();
            $table->dateTime('jadwal_konseling')->nullable()->change();
        });

        DB::table('table_jadwal_konseling')
            ->whereNotNull('jadwal_konseling')
            ->update(['jadwal_diajukan' => DB::raw('jadwal_konseling')]);
    }

    public function down(): void
    {
        if (DB::table('table_jadwal_konseling')->whereNull('jadwal_konseling')->exists()) {
            throw new RuntimeException(
                'Pengajuan jadwal yang belum dikonfirmasi harus diselesaikan sebelum migrasi ini dibatalkan.'
            );
        }

        Schema::table('table_jadwal_konseling', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('id_guru_bp');
            $table->dropColumn('jadwal_diajukan');
            $table->dateTime('jadwal_konseling')->nullable(false)->change();
        });

        Schema::table($this->guruBpTable(), function (Blueprint $table): void {
            $table->dropColumn(['tingkat', 'no_wa']);
        });
    }
};
