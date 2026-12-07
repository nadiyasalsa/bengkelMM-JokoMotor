<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_stocks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            $table->foreignId('location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            $table->foreignId('rack_id')
                ->nullable()
                ->constrained('racks')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity')->default(0);

            $table->unsignedInteger('minimum_stock')->default(0);

            $table->timestamps();

            // Satu barang memiliki satu catatan stok
            // untuk setiap lokasi.
            $table->unique(['item_id', 'location_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_stocks');
    }
};
