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
        // Bagian B.1: "Stiker Label Cup" ditambahkan langsung di templateA-F (bukan
        // per produk) supaya otomatis cascade ke SEMUA minuman yang pakai Cup Minuman
        // 16oz/22oz - sesuai aturan dokumen "branding standar coffee shop".
        $templateA = [
            ['ingredient' => 'Biji Kopi (Espresso Base)', 'quantity' => 18],
            ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 150],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
            ['ingredient' => 'Tutup Cup', 'quantity' => 1],
            ['ingredient' => 'Stiker Label Cup', 'quantity' => 1],
        ];
        $templateB = [
            ['ingredient' => 'Biji Kopi (Espresso Base)', 'quantity' => 18],
            ['ingredient' => 'Air Mineral', 'quantity' => 120],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
            ['ingredient' => 'Stiker Label Cup', 'quantity' => 1],
        ];
        $templateC = [
            ['ingredient' => 'Bubuk Matcha', 'quantity' => 8],
            ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 150],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
            ['ingredient' => 'Stiker Label Cup', 'quantity' => 1],
        ];
        $templateD = [
            ['ingredient' => 'Air Mineral', 'quantity' => 150],
            ['ingredient' => 'Es Batu', 'quantity' => 120],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
            ['ingredient' => 'Stiker Label Cup', 'quantity' => 1],
        ];
        $templateE = [
            ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 100],
            ['ingredient' => 'Es Batu', 'quantity' => 150],
            ['ingredient' => 'Cup Minuman 22oz', 'quantity' => 1],
            ['ingredient' => 'Stiker Label Cup', 'quantity' => 1],
        ];
        $templateF = [
            ['ingredient' => 'Bubuk Cokelat', 'quantity' => 25],
            ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 150],
            ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
            ['ingredient' => 'Stiker Label Cup', 'quantity' => 1],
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
            // Dirty Latte: Bagian B.2 menandai "Krim Kocok: 15 g" sebagai topping
            // OPSIONAL untuk kategori "indulgent drink" ini (sama seperti Mont
            // Blanc/Butterscotch) - sengaja TIDAK ditambahkan, tunggu keputusan Owner.
            'Dirty Latte' => [...$templateA, ['ingredient' => 'Bubuk Cokelat', 'quantity' => 10], ['ingredient' => 'Sirup Caramel', 'quantity' => 10]],
            // Affogato: SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian B.2 - definisi asli
            // espresso dituang di atas gelato vanilla, BUKAN espresso+susu seperti
            // templateA. Resep diganti TOTAL (bukan nambah), Susu UHT Full Cream dan
            // Tutup Cup dihapus. "Sendok Gelato" (sempat TODO di Bagian B.2 - ingredient
            // belum ada) + "Stiker Label Cup" ditambahkan sekarang karena Bagian B.1
            // sudah selesai.
            'Affogato' => [
                ['ingredient' => 'Biji Kopi (Espresso Base)', 'quantity' => 18],
                ['ingredient' => self::GELATO_BASE, 'quantity' => 28],
                ['ingredient' => 'Vanilla', 'quantity' => 12],
                ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
                ['ingredient' => 'Sendok Gelato', 'quantity' => 1],
                ['ingredient' => 'Stiker Label Cup', 'quantity' => 1],
            ],
            // Mont Blanc: nama ini berarti kopi + krim kastanye + whipped cream, bukan
            // sekadar latte biasa - tambah 2 topping ke templateA (Bagian B.2).
            'Mont Blanc' => [
                ...$templateA,
                ['ingredient' => 'Krim Kastanye (Chestnut Cream)', 'quantity' => 20],
                ['ingredient' => 'Krim Kocok (Whipped Cream)', 'quantity' => 15],
            ],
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
            // Bagian B.2: nama "cloud" berarti ada lapisan foam/krim di atas - tambah
            // Krim Kocok, resep sebelumnya tidak punya bahan topping apa pun.
            'Matcha Cloud' => [
                ['ingredient' => 'Bubuk Matcha', 'quantity' => 8],
                ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 200],
                ['ingredient' => 'Cup Minuman 16oz', 'quantity' => 1],
                ['ingredient' => 'Krim Kocok (Whipped Cream)', 'quantity' => 20],
                ['ingredient' => 'Stiker Label Cup', 'quantity' => 1],
            ],

            // Template D - Soda
            // Bagian B.3: + Sirup Gula Dasar (Simple Syrup) 15 ml - pemanis netral
            // dasar, terpisah dari sirup rasa. Sengaja TIDAK ditambahkan ke resep kopi
            // dasar (Americano Ice, dll) - menu sudah punya Palm Sugar/Vanilla Syrup
            // sebagai Add On berbayar terpisah, kopi dasar memang didesain tawar.
            'Blue Berry Soda' => [...$templateD, ['ingredient' => 'Sirup Blueberry', 'quantity' => 30], ['ingredient' => 'Sirup Gula Dasar (Simple Syrup)', 'quantity' => 15]],
            'Strawberry Soda' => [...$templateD, ['ingredient' => 'Sirup Strawberry', 'quantity' => 30], ['ingredient' => 'Sirup Gula Dasar (Simple Syrup)', 'quantity' => 15]],

            // Template E - Smoothies
            'Banana Smoothie' => [...$templateE, ['ingredient' => 'Buah Pisang (Smoothie)', 'quantity' => 100], ['ingredient' => 'Sirup Gula Dasar (Simple Syrup)', 'quantity' => 15]],
            'Mango Smoothie' => [...$templateE, ['ingredient' => 'Buah Mangga (Smoothie)', 'quantity' => 100], ['ingredient' => 'Sirup Gula Dasar (Simple Syrup)', 'quantity' => 15]],
            'Banana Strawberry Smoothie' => [...$templateE, ['ingredient' => 'Buah Pisang (Smoothie)', 'quantity' => 60], ['ingredient' => 'Sirup Strawberry', 'quantity' => 40], ['ingredient' => 'Sirup Gula Dasar (Simple Syrup)', 'quantity' => 15]],
            'Dragon Strawberry Smoothie' => [...$templateE, ['ingredient' => 'Buah Naga/Dragon Fruit (Smoothie)', 'quantity' => 60], ['ingredient' => 'Sirup Strawberry', 'quantity' => 40], ['ingredient' => 'Sirup Gula Dasar (Simple Syrup)', 'quantity' => 15]],
            'Dragon Banana' => [...$templateE, ['ingredient' => 'Buah Naga/Dragon Fruit (Smoothie)', 'quantity' => 60], ['ingredient' => 'Buah Pisang (Smoothie)', 'quantity' => 40], ['ingredient' => 'Sirup Gula Dasar (Simple Syrup)', 'quantity' => 15]],

            // Template F - Chocolate
            'Chocolate Hot' => $templateF,
            'Chocolate Ice' => [...$templateF, ...$ice],
            'Blue Berry Choco' => [...$templateF, ['ingredient' => 'Sirup Blueberry', 'quantity' => 15]],

            // Template G - Giggle Gelato
            // Bagian B.1: "Sendok Gelato" untuk gelato dalam cup (dimakan pakai sendok,
            // bukan cone); "Tisu" untuk gelato dalam cone (dimakan tangan).
            'Small Cup [2 Flavor]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 80],
                ['ingredient' => 'Cup Kecil (Small Cup)', 'quantity' => 1],
                ['ingredient' => 'Sendok Gelato', 'quantity' => 1],
            ],
            'Large Cup [4 Flavor]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 160],
                ['ingredient' => 'Cup Besar (Large Cup)', 'quantity' => 1],
                ['ingredient' => 'Sendok Gelato', 'quantity' => 1],
            ],
            'Sugar Cone [2 Flavor]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 80],
                ['ingredient' => 'Sugar Cone', 'quantity' => 1],
                ['ingredient' => 'Tisu', 'quantity' => 1],
            ],
            'Maxy Cone [2 Flavor]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 100],
                ['ingredient' => 'Maxy Cone', 'quantity' => 1],
                ['ingredient' => 'Tisu', 'quantity' => 1],
            ],
            // Dokumen menandai baris ini "belum jelas kemasannya, jangan ditebak" -
            // dikonfirmasi user (2026-12-02): diperlakukan sama seperti gelato dalam
            // cup lain (Small Cup/Large Cup) - Cup Kecil (Small Cup) + Sendok Gelato,
            // bukan Stiker Label Cup (bukan Cup Minuman).
            'Pistachio [1 Scoop]' => [
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
                ['ingredient' => 'Pistachio', 'quantity' => 15],
                ['ingredient' => 'Cup Kecil (Small Cup)', 'quantity' => 1],
                ['ingredient' => 'Sendok Gelato', 'quantity' => 1],
            ],

            // Template H - Pastry & Cookies
            // SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian A.4: ingredient "Adonan
            // .../.Beku" diganti ke ingredient hasil adonan buatan sendiri (Bagian
            // A.2) - "Adonan Croissant Beku"/dst sudah dinonaktifkan
            // (LegacyIngredientCleanupSeeder), jangan dipakai lagi di sini.
            // Bagian B.1: "Kantong Kertas Pastry" untuk semua Pastry, "Tisu" untuk
            // semua Premium Soft Cookies (dimakan tangan).
            'Almond Croissant' => [
                ['ingredient' => 'Lembaran Adonan Croissant', 'quantity' => 1],
                ['ingredient' => 'Kantong Kertas Pastry', 'quantity' => 1],
            ],
            'Pain Au Chocolate' => [
                ['ingredient' => 'Lembaran Adonan Croissant', 'quantity' => 1],
                ['ingredient' => 'Cokelat Batang (Pain au Chocolate)', 'quantity' => 20],
                ['ingredient' => 'Kantong Kertas Pastry', 'quantity' => 1],
            ],
            'Cinnamon Roll' => [
                ['ingredient' => 'Gulungan Adonan Cinnamon', 'quantity' => 1],
                ['ingredient' => 'Kantong Kertas Pastry', 'quantity' => 1],
            ],
            'Plain Butter Croissant' => [
                ['ingredient' => 'Lembaran Adonan Croissant', 'quantity' => 1],
                ['ingredient' => 'Kantong Kertas Pastry', 'quantity' => 1],
            ],
            'Plain Butter Croissant (With Gelato)' => [
                ['ingredient' => 'Lembaran Adonan Croissant', 'quantity' => 1],
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
                ['ingredient' => 'Kantong Kertas Pastry', 'quantity' => 1],
            ],
            'Biscof Cookies' => [
                ['ingredient' => 'Adonan Cookies Siap Panggang', 'quantity' => 1],
                ['ingredient' => 'Biscof Spread', 'quantity' => 20],
                ['ingredient' => 'Tisu', 'quantity' => 1],
            ],
            'Biscof Cookies (With Gelato)' => [
                ['ingredient' => 'Adonan Cookies Siap Panggang', 'quantity' => 1],
                ['ingredient' => 'Biscof Spread', 'quantity' => 20],
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
                ['ingredient' => 'Tisu', 'quantity' => 1],
            ],
            'Double Choco Cookies' => [
                ['ingredient' => 'Adonan Cookies Siap Panggang', 'quantity' => 1],
                ['ingredient' => 'Double Choco Chip', 'quantity' => 20],
                ['ingredient' => 'Tisu', 'quantity' => 1],
            ],
            'Double Choco Cookies (With Gelato)' => [
                ['ingredient' => 'Adonan Cookies Siap Panggang', 'quantity' => 1],
                ['ingredient' => 'Double Choco Chip', 'quantity' => 20],
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
                ['ingredient' => 'Tisu', 'quantity' => 1],
            ],
            'Matcha White Chocolate' => [
                ['ingredient' => 'Adonan Cookies Siap Panggang', 'quantity' => 1],
                ['ingredient' => 'White Chocolate Chip', 'quantity' => 15],
                ['ingredient' => 'Bubuk Matcha', 'quantity' => 5],
                ['ingredient' => 'Tisu', 'quantity' => 1],
            ],
            'Matcha White Chocolate (With Gelato)' => [
                ['ingredient' => 'Adonan Cookies Siap Panggang', 'quantity' => 1],
                ['ingredient' => 'White Chocolate Chip', 'quantity' => 15],
                ['ingredient' => 'Bubuk Matcha', 'quantity' => 5],
                ['ingredient' => self::GELATO_BASE, 'quantity' => 50],
                ['ingredient' => 'Tisu', 'quantity' => 1],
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

            // SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian A.3: resep produksi adonan
            // pastry (dari bahan dasar) - placeholder, wajib divalidasi Staff Produksi.
            'Adonan Croissant (Batch Pagi)' => [
                ['ingredient' => 'Tepung Terigu Protein Tinggi', 'quantity' => 1000],
                ['ingredient' => 'Mentega Tawar (Unsalted Butter)', 'quantity' => 600],
                ['ingredient' => 'Gula Pasir', 'quantity' => 100],
                ['ingredient' => 'Ragi Instan', 'quantity' => 15],
                ['ingredient' => 'Garam', 'quantity' => 15],
                ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 300],
                ['ingredient' => 'Air Mineral', 'quantity' => 200],
                ['ingredient' => 'Telur Ayam (Kocok Lepas)', 'quantity' => 100],
            ],
            'Adonan Cinnamon Roll (Batch Pagi)' => [
                ['ingredient' => 'Tepung Terigu Protein Tinggi', 'quantity' => 900],
                ['ingredient' => 'Mentega Tawar (Unsalted Butter)', 'quantity' => 300],
                ['ingredient' => 'Gula Pasir', 'quantity' => 150],
                ['ingredient' => 'Gula Coklat/Brown Sugar', 'quantity' => 150],
                ['ingredient' => 'Ragi Instan', 'quantity' => 12],
                ['ingredient' => 'Garam', 'quantity' => 10],
                ['ingredient' => 'Susu UHT Full Cream', 'quantity' => 350],
                ['ingredient' => 'Telur Ayam (Kocok Lepas)', 'quantity' => 100],
                ['ingredient' => 'Bubuk Kayu Manis', 'quantity' => 30],
            ],
            'Adonan Cookies (Batch Pagi)' => [
                ['ingredient' => 'Tepung Terigu Protein Tinggi', 'quantity' => 750],
                ['ingredient' => 'Mentega Tawar (Unsalted Butter)', 'quantity' => 450],
                ['ingredient' => 'Gula Pasir', 'quantity' => 300],
                ['ingredient' => 'Gula Coklat/Brown Sugar', 'quantity' => 200],
                ['ingredient' => 'Telur Ayam (Kocok Lepas)', 'quantity' => 100],
                ['ingredient' => 'Baking Soda', 'quantity' => 5],
                ['ingredient' => 'Baking Powder', 'quantity' => 5],
                ['ingredient' => 'Garam', 'quantity' => 8],
                ['ingredient' => 'Bubuk Vanili', 'quantity' => 10],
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
