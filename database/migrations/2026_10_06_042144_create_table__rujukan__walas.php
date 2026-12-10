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
        Schema::create('table_rujukan_walas', function (Blueprint $table) {
            $table->id();
            $table->foreignId("id_walas")->constrained("table_walas")->onDelete("cascade");
            $table->foreignId("id_siswa")->constrained("table_siswa")->onDelete("cascade");
            $table->text("alasan");
            $table->dateTime("tanggal_rujukan")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_rujukan_walas');
    }
};
