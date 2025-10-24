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
        Schema::create('order_item', function (Blueprint $table) {
            $table->id();
            // Wajib BIGINT UNSIGNED agar cocok dengan orders.id
            $table->foreignId('order_id')
                  ->constrained('order')
                  ->cascadeOnDelete();

            // Optional: boleh null kalau item bebas
            $table->foreignId('product_id')
                  ->nullable()
                  ->constrained('product')
                  ->nullOnDelete();

            $table->string('name');
            $table->unsignedInteger('price');
            $table->unsignedInteger('qty');
            $table->unsignedInteger('line_total');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item');
    }
};
