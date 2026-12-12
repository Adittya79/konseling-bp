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
        Schema::table('table_kontak_walas', function (Blueprint $table): void {
            $table->renameColumn('no_hp', 'no_hp_orang_tua');
            $table->string('nis', 50)->nullable();
            $table->string('nisn', 50)->nullable();
            $table->dropColumn('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_kontak_walas', function (Blueprint $table): void {
            $table->string('email')->nullable();
            $table->renameColumn('no_hp_orang_tua', 'no_hp');
            $table->dropColumn(['nis', 'nisn']);
        });
    }
};
