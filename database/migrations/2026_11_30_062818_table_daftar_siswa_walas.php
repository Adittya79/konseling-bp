<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_kontak_walas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_walas');
            $table->string('nama_siswa');
            $table->string('kelas', 100);
            $table->string('no_hp', 50);
            $table->string('email')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_kontak_walas');
    }
};
