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
        Schema::create('table_catatan_konseling', function (Blueprint $table) {
            $table->id();
            $table->foreignId("id_guru_bp")->constrained("table_guru_bp")->onDelete("cascade");
            $table->foreignId("id_siswa")->constrained("table_siswa")->onDelete("cascade");
            $table->text("catatan");
            $table->enum("tingkat_masalah", ["rendah", "sedang", "tinggi"])->default("rendah");
            $table->text("tindak_lanjut")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_catatan_konseling');
    }
};
