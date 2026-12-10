<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'table_guru_bp' => 'table__guru_bp',
            'table_walas' => 'table__walas',
            'table_siswa' => 'table__siswa',
        ] as $canonicalName => $legacyName) {
            $tableName = Schema::hasTable($canonicalName) ? $canonicalName : $legacyName;

            Schema::table($tableName, function (Blueprint $table) {
                $table->rememberToken();
                $table->timestamp('email_verified_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'table_guru_bp' => 'table__guru_bp',
            'table_walas' => 'table__walas',
            'table_siswa' => 'table__siswa',
        ] as $canonicalName => $legacyName) {
            $tableName = Schema::hasTable($canonicalName) ? $canonicalName : $legacyName;

            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('email_verified_at');
                $table->dropRememberToken();
            });
        }
    }
};
