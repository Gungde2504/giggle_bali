<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductRecipe;
use Illuminate\Database\Seeder;

/**
 * SEEDER-BOM-PRODUKSI.md Bagian 4 & 5: resep/BOM untuk seluruh menu jual
 * (Template A-I) + resep produksi 2 produk semi-finished itu sendiri
 * (Cold Brew Concentrate, Gelato Base Mix - lihat SEEDER-STAFF-GUDANG.md
 * Bagian 0.1 untuk 2 produk sirup yang dibatalkan).
 *
 * Semua angka di sini PLACEHOLDER untuk keperluan seeding/demo (lihat
 * disclaimer di SEEDER-BOM-PRODUKSI.md), bukan resep final dapur - jangan
 * dianggap sumber kebenaran operasional tanpa divalidasi Staff Produksi/Owner.
 *
 * Catatan konversi istilah dokumen -> skema:
 * - "Gelato Base Mix (Batch Pagi)" di Template G/H dokumen merujuk ke nama
 *   PRODUK semi-finished (Bagian 3), tapi recipe_items hanya bisa merujuk
 *   ke tabel ingredients - jadi di sini diarahkan ke ingredient
 *   "Basis Gelato Netral (Gelato Base Mix)" (Bagian 2) yang memang mewakili
 *   bahan baku yang sama (dikonfirmasi user, bukan ditebak).
 * - Template E "Sirup Strawberry 40 g" (Banana/Dragon Strawberry Smoothie)
 *   dikoreksi jadi 40 ml, konsisten dengan satuan dasar ingredient-nya dan
 *   pemakaian di Template A/D (dikonfirmasi user sebagai salah ketik dokumen).
 */
class RecipeSeeder extends Seeder
{
    private const GELATO_BASE = 'Basis Gelato Netral (Gelato Base Mix)';

    public function run(): void
    {
        foreach ($this->recipes() as $productName => $items) {
            $this->createRecipe($productName, $items);
        }
    }

    /**
     * @return array<string, array<int, array{ingredient: string, quantity: float}>>
     */
    private function recipes(): array
    {
        $templateA = [
            ['ingredient' => 'Biji Kopi (Espresso Base)', 'quantity' => 18],
            ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 150],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
            ['ingredient' => 'Tutup Cup', 'quantity' => 1],
        ];
        $templateB = [
            ['ingredient' => 'Biji Kopi (Espresso Base)', 'quantity' => 18],
            ['ingredient' => 'Air Mineral', 'quantity' => 120],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
        ];
        $templateC = [
            ['ingredient' => 'Bubuk Matcha', 'quantity' => 8],
            ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 150],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
        ];
        $templateD = [
            ['ingredient' => 'Air Mineral', 'quantity' => 150],
            ['ingredient' => 'Es Batu', 'quantity' => 120],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
        ];
        $templateE = [
            ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 100],
            ['ingredient' => 'Es Batu', 'quantity' => 150],
            ['ingredient' => 'Cup Minuman 22oz', 'quantity' => 1],
        ];
        $templateF = [
            ['ingredient' => 'Bubuk Cokelat', 'quantity' => 25],
            ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 150],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
        ];
        $ice = [
            ['ingredient' => 'Es Batu', 'quantity' => 100],
            ['ingredient' => 'Sedotan', 'quantity' => 1],
        ];

        return [
            // Template A - Kopi Susu Dasar (Classic Coffee)
            'Piccolo' => $templateA,
            'Cappuccino Hot' => $templateA,
            'Cappuccino Ice' => [...$templateA, ...$ice],
            'Latte Hot' => $templateA,
            'Latte Ice' => [...$templateA, ...$ice],
            'Flat White' => $templateA,

            // Template A - Signature Coffee
            'Giggle Kopi' => $templateA,
            'Vanila Latte' => [...$templateA, ['ingredient' => 'Sirup Vanilla', 'quantity' => 15]],
            'Berry Latte' => [...$templateA, ['ingredient' => 'Sirup Berry Mix', 'quantity' => 15]],
            'Orange Americano' => [...$templateA, ['ingredient' => 'Sirup Orange', 'quantity' => 15]],
            'Blueberry Americano' => [...$templateA, ['ingredient' => 'Sirup Blueberry', 'quantity' => 15]],
            'Strawberry Americano' => [...$templateA, ['ingredient' => 'Sirup Strawberry', 'quantity' => 15]],
            'Americano Coco' => [...$templateA, ['ingredient' => 'Bubuk Cokelat', 'quantity' => 5]],
            'Mocca Ice' => [...$templateA, ...$ice, ['ingredient' => 'Bubuk Cokelat', 'quantity' => 10]],
            'Mocca Hot' => [...$templateA, ['ingredient' => 'Bubuk Cokelat', 'quantity' => 10]],
            'Dirty Latte' => [...$templateA, ['ingredient' => 'Bubuk Cokelat', 'quantity' => 10], ['ingredient' => 'Sirup Caramel', 'quantity' => 10]],
            'Affogato' => $templateA,
            'Mont Blanc' => $templateA,
            'Butterscotch' => [...$templateA, ['ingredient' => 'Sirup Butterscotch', 'quantity' => 15]],
            'Hazelnut' => [...$templateA, ['ingredient' => 'Sirup Hazelnut', 'quantity' => 15]],
            'Seasalt Caramel' => [...$templateA, ['ingredient' => 'Sirup Caramel', 'quantity' => 15], ['ingredient' => 'Garam (Seasalt Caramel)', 'quantity' => 1]],

            // Template B - Americano/Espresso Murni
            'Espresso' => $templateB,
            'Americano Hot' => $templateB,
            'Americano Ice' => [...$templateB, ...$ice],

            // Template C - Matcha
            'Matcha Latte Ice' => [...$templateC, ...$ice],
            'Matcha Latte Hot' => $templateC,
            'Matcha Strawberry' => [...$templateC, ['ingredient' => 'Sirup Strawberry', 'quantity' => 15]],
            // Matcha Cloud: "+ Susu UHT tambahan 50 ml" digabung ke base (150+50=200ml),
            // bukan 2 baris terpisah untuk ingredient yang sama (lihat aturan "duplicate
            // ingredient in same recipe is rejected").
            'Matcha Cloud' => [
                ['ingredient' => 'Bubuk Matcha', 'quantity' => 8],
                ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 200],
                ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
            ],

            // Template D - Soda
            'Blue Berry Soda' => [...$templateD, ['ingredient' => 'Sirup Blueberry', 'quantity' => 30]],
            'Strawberry Soda' => [...$templateD, ['ingredient' => 'Sirup Strawberry', 'quantity' => 30]],

            // Template E - Smoothies
            'Banana Smoothie' => [...$templateE, ['ingredient' => 'Buah Pisang (Smoothie)', 'quantity' => 100]],
            'Mango Smoothie' => [...$templateE, ['ingredient' => 'Buah Mangga (Smoothie)', 'quantity' => 100]],
            'Banana Strawberry Smoothie' => [...$templateE, ['ingredient' => 'Buah Pisang (Smoothie)', 'quantity' => 60], ['ingredient' => 'Sirup Strawberry', 'quantity' => 40]],
            'Dragon Strawberry Smoothie' => [...$templateE, ['ingredient' => 'Buah Naga/Dragon Fruit (Smoothie)', 'quantity' => 60], ['ingredient' => 'Sirup Strawberry', 'quantity' => 40]],
            'Dragon Banana' => [...$templateE, ['ingredient' => 'Buah Naga/Dragon Fruit (Smoothie)', 'quantity' => 60], ['ingredient' => 'Buah Pisang (Smoothie)', 'quantity' => 40]],

            // Template F - Chocolate
            'Chocolate Hot' => $templateF,
            'Chocolate Ice' => [...$templateF, ...$ice],
            'Blue Berry Choco' => [...$templateF, ['ingredient' => 'Sirup Blueberry', 'quantity' => 15]],

            // Template G - Giggle Gelato
            'Small Cup [2 Flavor]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 80],
                ['ingredient' => 'Cup Kecil (Small Cup)', 'quantity' => 1],
            ],
            'Large Cup [4 Flavor]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 160],
                ['ingredient' => 'Cup Besar (Large Cup)', 'quantity' => 1],
            ],
            'Sugar Cone [2 Flavor]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 80],
                ['ingredient' => 'Sugar Cone', 'quantity' => 1],
            ],
            'Maxy Cone [2 Flavor]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 100],
                ['ingredient' => 'Maxy Cone', 'quantity' => 1],
            ],
            // Dokumen tidak mencantumkan item kemasan untuk baris ini (beda dari baris
            // Template G lain yang semua punya kemasan) - diikuti literal, bukan ditambah
            // sendiri; tandai untuk divalidasi Staff Produksi/Owner.
            'Pistachio [1 Scoop]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
                ['ingredient' => 'Pistachio', 'quantity' => 15],
            ],

            // Template H - Pastry & Cookies
            'Almond Croissant' => [
                ['ingredient' => 'Adonan Croissant Beku', 'quantity' => 1],
            ],
            'Pain Au Chocolate' => [
                ['ingredient' => 'Adonan Croissant Beku', 'quantity' => 1],
                ['ingredient' => 'Cokelat Batang (Pain au Chocolate)', 'quantity' => 20],
            ],
            'Cinnamon Roll' => [
                ['ingredient' => 'Adonan Cinnamon Roll Beku', 'quantity' => 1],
            ],
            'Plain Butter Croissant' => [
                ['ingredient' => 'Adonan Croissant Beku', 'quantity' => 1],
            ],
            'Plain Butter Croissant (With Gelato)' => [
                ['ingredient' => 'Adonan Croissant Beku', 'quantity' => 1],
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
            ],
            'Biscof Cookies' => [
                ['ingredient' => 'Adonan Cookies Beku', 'quantity' => 1],
                ['ingredient' => 'Biscof Spread', 'quantity' => 20],
            ],
            'Biscof Cookies (With Gelato)' => [
                ['ingredient' => 'Adonan Cookies Beku', 'quantity' => 1],
                ['ingredient' => 'Biscof Spread', 'quantity' => 20],
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
            ],
            'Double Choco Cookies' => [
                ['ingredient' => 'Adonan Cookies Beku', 'quantity' => 1],
                ['ingredient' => 'Double Choco Chip', 'quantity' => 20],
            ],
            'Double Choco Cookies (With Gelato)' => [
                ['ingredient' => 'Adonan Cookies Beku', 'quantity' => 1],
                ['ingredient' => 'Double Choco Chip', 'quantity' => 20],
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
            ],
            'Matcha White Chocolate' => [
                ['ingredient' => 'Adonan Cookies Beku', 'quantity' => 1],
                ['ingredient' => 'White Chocolate Chip', 'quantity' => 15],
                ['ingredient' => 'Bubuk Matcha', 'quantity' => 5],
            ],
            'Matcha White Chocolate (With Gelato)' => [
                ['ingredient' => 'Adonan Cookies Beku', 'quantity' => 1],
                ['ingredient' => 'White Chocolate Chip', 'quantity' => 15],
                ['ingredient' => 'Bubuk Matcha', 'quantity' => 5],
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
            ],

            // Template I - Add On (1:1 bahan itu sendiri). "Extra Flavor" sengaja TIDAK
            // ada di sini - dicatat manual per dokumen, bukan lewat resep otomatis.
            'Oat Milk' => [['ingredient' => 'Susu Oat', 'quantity' => 150]],
            'Extra Shot - Espresso' => [['ingredient' => 'Biji Kopi (Espresso Base)', 'quantity' => 18]],
            'Vanilla Syrup' => [['ingredient' => 'Sirup Vanilla', 'quantity' => 15]],
            'Palm Sugar' => [['ingredient' => 'Gula Aren/Palm Sugar', 'quantity' => 15]],
            'Caramel Sauce' => [['ingredient' => 'Sirup Caramel', 'quantity' => 15]],
            'Aqua' => [['ingredient' => 'Air Mineral', 'quantity' => 600]],
            'Extra Sugar Cone' => [['ingredient' => 'Sugar Cone', 'quantity' => 1]],
            'Extra Maxy Cone' => [['ingredient' => 'Maxy Cone', 'quantity' => 1]],
            'Extra Small Cup' => [['ingredient' => 'Cup Kecil (Small Cup)', 'quantity' => 1]],

            // Bagian 5 - resep produksi produk semi-finished itu sendiri.
            // "Sirup Vanilla/Caramel (Batch Pagi)" dihapus (SEEDER-STAFF-GUDANG.md
            // Bagian 0.1) - sirup sekarang bahan baku yang dibeli jadi, bukan
            // produksi batch internal.
            'Cold Brew Concentrate (Batch Pagi)' => [
                ['ingredient' => 'Biji Kopi (Espresso Base)', 'quantity' => 250],
                ['ingredient' => 'Air Mineral', 'quantity' => 1000],
            ],
            'Gelato Base Mix (Batch Pagi)' => [
                ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 700],
                ['ingredient' => 'Gula Aren/Palm Sugar', 'quantity' => 300],
            ],
        ];
    }

    /**
     * @param array<int, array{ingredient: string, quantity: float}> $items
     */
    private function createRecipe(string $productName, array $items): void
    {
        $product = Product::where('name', $productName)->first();

        if ($product === null) {
            $this->command?->warn("RecipeSeeder: produk \"{$productName}\" tidak ditemukan, dilewati.");

            return;
        }

        $recipe = ProductRecipe::firstOrCreate(
            ['product_id' => $product->id, 'is_active' => true],
            ['effective_date' => now()->toDateString()],
        );

        foreach ($items as $item) {
            $ingredient = Ingredient::where('name', $item['ingredient'])->first();

            if ($ingredient === null) {
                $this->command?->warn("RecipeSeeder: ingredient \"{$item['ingredient']}\" (untuk \"{$productName}\") tidak ditemukan, dilewati.");

                continue;
            }

            $recipe->items()->firstOrCreate(
                ['ingredient_id' => $ingredient->id],
                ['unit_id' => $ingredient->unit_id, 'quantity' => $item['quantity']],
            );
        }
    }
}
