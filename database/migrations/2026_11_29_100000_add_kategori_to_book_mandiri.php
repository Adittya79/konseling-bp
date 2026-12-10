<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table($this->bookingTableName(), function (Blueprint $table) {
            $table->string('kategori')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table($this->bookingTableName(), function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }

    private function bookingTableName(): string
    {
        return Schema::hasTable('table_book_mandiri')
            ? 'table_book_mandiri'
            : 'table__book__mandiri';
    }
};
