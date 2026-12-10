<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function referralTable(): string
    {
        return Schema::hasTable('table_rujukan_walas')
            ? 'table_rujukan_walas'
            : 'table__rujukan__walas';
    }

    public function up(): void
    {
        $referralTable = $this->referralTable();
        $walasTable = Schema::hasTable('table_walas') ? 'table_walas' : 'table__walas';

        if (DB::table($referralTable)->whereNull('id_daftar_siswa_walas')->exists()) {
            throw new \RuntimeException(
                'Rujukan lama belum terhubung ke daftar siswa wali kelas; hubungkan data tersebut sebelum migrasi.'
            );
        }

        Schema::table($referralTable, function (Blueprint $table): void {
            $table->string('nama_walas_pengirim')->nullable();
            $table->string('kelas_walas_pengirim', 100)->nullable();
        });

        Schema::create('table_jadwal_rujukan_walas', function (Blueprint $table) use ($referralTable): void {
            $table->id();
            $table->foreignId('id_rujukan_walas')
                ->unique()
                ->constrained($referralTable)
                ->cascadeOnDelete();
            $table->dateTime('jadwal_konseling');
            $table->timestamps();
        });

        foreach (DB::table($referralTable)->get() as $referral) {
            $walas = DB::table($walasTable)->where('id', $referral->id_walas)->first();
            if ($walas === null) {
                throw new \RuntimeException('Nama atau kelas wali pengirim tidak ditemukan untuk salah satu rujukan.');
            }

            $kelas = $walas->kelas_yang_diwalikelasi
                ?? $walas->{'Kelas Yang Di Walikelasi'}
                ?? null;
            if ($kelas === null) {
                throw new \RuntimeException('Nama atau kelas wali pengirim tidak ditemukan untuk salah satu rujukan.');
            }

            DB::table($referralTable)->where('id', $referral->id)->update([
                'nama_walas_pengirim' => $walas->nama_lengkap,
                'kelas_walas_pengirim' => $kelas,
            ]);

            if ($referral->jadwal_konseling !== null) {
                DB::table('table_jadwal_rujukan_walas')->insert([
                    'id_rujukan_walas' => $referral->id,
                    'jadwal_konseling' => $referral->jadwal_konseling,
                    'created_at' => $referral->updated_at,
                    'updated_at' => $referral->updated_at,
                ]);
            }
        }

        Schema::table($referralTable, function (Blueprint $table): void {
            $table->dropConstrainedForeignId('id_siswa');
            $table->dropColumn(['tanggal_rujukan', 'jadwal_konseling']);
        });
    }

    public function down(): void
    {
        $referralTable = $this->referralTable();

        Schema::table($referralTable, function (Blueprint $table): void {
            $table->unsignedBigInteger('id_siswa')->nullable();
            $table->dateTime('tanggal_rujukan')->nullable();
            $table->dateTime('jadwal_konseling')->nullable();
        });

        foreach (DB::table('table_jadwal_rujukan_walas')->get() as $schedule) {
            DB::table($referralTable)
                ->where('id', $schedule->id_rujukan_walas)
                ->update(['jadwal_konseling' => $schedule->jadwal_konseling]);
        }

        Schema::table($referralTable, function (Blueprint $table): void {
            $table->dropColumn(['nama_walas_pengirim', 'kelas_walas_pengirim']);
        });

        Schema::dropIfExists('table_jadwal_rujukan_walas');
    }
};
