<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function bookingTable(): string
    {
        return Schema::hasTable('table_book_mandiri')
            ? 'table_book_mandiri'
            : 'table__book__mandiri';
    }

    private function referralTable(): string
    {
        return Schema::hasTable('table_rujukan_walas')
            ? 'table_rujukan_walas'
            : 'table__rujukan__walas';
    }

    public function up(): void
    {
        $bookingTable = $this->bookingTable();
        $referralTable = $this->referralTable();

        Schema::create('table_jadwal_konseling', function (Blueprint $table) use ($bookingTable, $referralTable): void {
            $table->id();
            $table->foreignId('id_book_mandiri')->nullable()->unique()->constrained($bookingTable)->cascadeOnDelete();
            $table->foreignId('id_rujukan_walas')->nullable()->unique()->constrained($referralTable)->cascadeOnDelete();
            $table->dateTime('jadwal_konseling');
            $table->timestamps();
        });

        if (Schema::hasTable('table_jadwal_rujukan_walas')) {
            foreach (DB::table('table_jadwal_rujukan_walas')->get() as $schedule) {
                DB::table('table_jadwal_konseling')->insert([
                    'id_rujukan_walas' => $schedule->id_rujukan_walas,
                    'jadwal_konseling' => $schedule->jadwal_konseling,
                    'created_at' => $schedule->created_at,
                    'updated_at' => $schedule->updated_at,
                ]);
            }

            Schema::drop('table_jadwal_rujukan_walas');
        }

        if (Schema::hasColumn($bookingTable, 'jadwal_konseling')) {
            foreach (DB::table($bookingTable)->whereNotNull('jadwal_konseling')->get() as $booking) {
                DB::table('table_jadwal_konseling')->insert([
                    'id_book_mandiri' => $booking->id,
                    'jadwal_konseling' => $booking->jadwal_konseling,
                    'created_at' => $booking->updated_at,
                    'updated_at' => $booking->updated_at,
                ]);
            }
        }

        $bookingColumnsToDrop = array_values(array_filter(
            ['tanggal_booking', 'jadwal_konseling'],
            fn (string $column): bool => Schema::hasColumn($bookingTable, $column)
        ));

        if ($bookingColumnsToDrop !== []) {
            Schema::table($bookingTable, function (Blueprint $table) use ($bookingColumnsToDrop): void {
                $table->dropColumn($bookingColumnsToDrop);
            });
        }
    }

    public function down(): void
    {
        $bookingTable = $this->bookingTable();
        $referralTable = $this->referralTable();

        Schema::table($bookingTable, function (Blueprint $table) use ($bookingTable): void {
            if (! Schema::hasColumn($bookingTable, 'tanggal_booking')) {
                $table->dateTime('tanggal_booking')->nullable();
            }

            if (! Schema::hasColumn($bookingTable, 'jadwal_konseling')) {
                $table->dateTime('jadwal_konseling')->nullable();
            }
        });

        Schema::create('table_jadwal_rujukan_walas', function (Blueprint $table) use ($referralTable): void {
            $table->id();
            $table->foreignId('id_rujukan_walas')->unique()->constrained($referralTable)->cascadeOnDelete();
            $table->dateTime('jadwal_konseling');
            $table->timestamps();
        });

        foreach (DB::table('table_jadwal_konseling')->get() as $schedule) {
            if ($schedule->id_book_mandiri !== null) {
                DB::table($bookingTable)
                    ->where('id', $schedule->id_book_mandiri)
                    ->update(['jadwal_konseling' => $schedule->jadwal_konseling]);
            }

            if ($schedule->id_rujukan_walas !== null) {
                DB::table('table_jadwal_rujukan_walas')->insert([
                    'id_rujukan_walas' => $schedule->id_rujukan_walas,
                    'jadwal_konseling' => $schedule->jadwal_konseling,
                    'created_at' => $schedule->created_at,
                    'updated_at' => $schedule->updated_at,
                ]);
            }
        }

        Schema::drop('table_jadwal_konseling');
    }
};
