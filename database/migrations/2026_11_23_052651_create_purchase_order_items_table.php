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
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained('ingredients')->restrictOnDelete();
            $table->decimal('quantity_ordered', 14, 3);
            // quantity_received dipakai GoodsReceiptService untuk FR-35/36 (stok bertambah
            // sesuai jumlah diterima, bisa parsial) — tidak ada tabel goods_receipts terpisah
            // karena tidak tercantum di struktur-folder-giggle-bali.md Bagian 3.
            $table->decimal('quantity_received', 14, 3)->default(0);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
    }
};
