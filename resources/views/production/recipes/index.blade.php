<x-app-layout title="Resep / BOM" description="Kelola resep (bill of materials) untuk setiap produk menu.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <x-data-table
            :headers="['Produk', 'Kategori', 'Jumlah Bahan', 'Status Resep', '']"
            :empty="$products->isEmpty()"
            empty-title="Belum ada produk menu"
            empty-description="Tambahkan menu di modul Menu terlebih dahulu sebelum membuat resep."
        >
            @foreach ($products as $product)
                @php $recipe = $product->recipes->first(); @endphp
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $product->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $product->category->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $recipe ? $recipe->items->count().' bahan' : '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <x-status-badge :status="$recipe ? 'success' : 'neutral'" :label="$recipe ? 'Ada Resep' : 'Belum Ada Resep'" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        @if ($recipe)
                            <a href="{{ route('production.recipes.edit', $product) }}" class="focus-ring rounded text-sm font-medium text-brand hover:text-brand/80">Ubah Resep</a>
                        @else
                            <a href="{{ route('production.recipes.create', $product) }}" class="focus-ring rounded text-sm font-medium text-brand hover:text-brand/80">Buat Resep</a>
                        @endif
                    </td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $products->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
