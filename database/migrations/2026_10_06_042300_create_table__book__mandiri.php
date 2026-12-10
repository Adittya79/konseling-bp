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
        Schema::create('table_book_mandiri', function (Blueprint $table) {
            $table->id();
            $table->foreignId("id_siswa")->constrained("table_siswa")->onDelete("cascade");
            $table->dateTime("tanggal_booking")->nullable();
            $table->text("alasan");
            $table->enum("status", ["pending", "approved", "rejected"])->default("pending");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_book_mandiri');
    }
};
