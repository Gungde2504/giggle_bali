<?php

/**
 * Konfigurasi simulasi transaksi POS (FR-09-FR-11, ALUR §3).
 * Nilai batas item/kuantitas bisa diubah lewat .env tanpa migrasi.
 */
return [
    'enabled' => env('SIMULATION_ENABLED', true),
    'min_items_per_transaction' => env('SIMULATION_MIN_ITEMS', 1),
    'max_items_per_transaction' => env('SIMULATION_MAX_ITEMS', 4),
    'min_quantity_per_item' => env('SIMULATION_MIN_QTY', 1),
    'max_quantity_per_item' => env('SIMULATION_MAX_QTY', 5),
];