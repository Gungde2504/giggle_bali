<x-app-layout title="Menu" description="Kelola produk dan kategori menu kafe.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="rounded-lg bg-danger/10 px-4 py-3 text-sm font-medium text-danger">{{ session('error') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-end gap-2">
            <x-secondary-button type="button" x-on:click="$dispatch('open-modal', 'categories')">
                <x-icon name="clipboard-list" class="h-4 w-4" />
                Kelola Kategori
            </x-secondary-button>
            <a href="{{ route('admin.menu.create') }}">
                <x-primary-button type="button">
                    <x-icon name="shopping-bag" class="h-4 w-4" />
                    Tambah Menu
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['Nama', 'Kategori', 'Harga', 'Status', '']"
            :empty="$products->isEmpty()"
            empty-title="Belum ada menu"
            empty-description="Tambahkan menu pertama agar bisa mulai dijual dan dipakai di resep."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('admin.menu.create') }}">
                    <x-primary-button type="button">Tambah Menu</x-primary-button>
                </a>
            </x-slot>

            @foreach ($products as $product)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $product->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $product->category->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <x-status-badge :status="$product->is_active ? 'success' : 'neutral'" :label="$product->is_active ? 'Aktif' : 'Nonaktif'" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-end gap-2">
                            <a
                                href="{{ route('admin.menu.edit', $product) }}"
                                class="focus-ring rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink"
                                aria-label="Edit {{ $product->name }}"
                                title="Edit"
                            >
                                <x-icon name="pencil" class="h-4 w-4" />
                            </a>
                            <form method="POST" action="{{ route('admin.menu.toggle-active', $product) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="focus-ring rounded-lg px-2 py-1 text-xs font-medium {{ $product->is_active ? 'text-warning hover:bg-warning/10' : 'text-success hover:bg-success/10' }}">
                                    {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $products->links() }}
            </x-slot>
        </x-data-table>
    </div>

    <x-modal name="categories" max-width="md" :show="$errors->has('name')">
        <div class="p-6">
            <h2 class="text-base font-semibold text-ink">Kelola Kategori Menu</h2>
            <p class="mt-1 text-sm text-subtle">Kategori dipakai untuk mengelompokkan produk menu.</p>

            <ul class="mt-4 max-h-64 space-y-2 overflow-y-auto">
                @forelse ($categories as $category)
                    <li class="flex items-center gap-2">
                        <form method="POST" action="{{ route('admin.menu-categories.update', $category) }}" class="flex flex-1 items-center gap-2">
                            @csrf
                            @method('PUT')
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $category->name) }}"
                                class="focus-ring w-full rounded-lg border border-line bg-surface px-3 py-1.5 text-sm text-ink focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                            >
                            <button type="submit" class="focus-ring shrink-0 rounded-lg border border-line px-2.5 py-1.5 text-xs font-medium text-ink hover:bg-page">
                                Simpan
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.menu-categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="focus-ring rounded-lg p-1.5 text-danger hover:bg-danger/10" aria-label="Hapus kategori {{ $category->name }}" title="Hapus">
                                <x-icon name="trash" class="h-4 w-4" />
                            </button>
                        </form>
                    </li>
                @empty
                    <li class="text-sm text-subtle">Belum ada kategori.</li>
                @endforelse
            </ul>

            <form method="POST" action="{{ route('admin.menu-categories.store') }}" class="mt-4 border-t border-line pt-4">
                @csrf
                <x-input-label for="new_category_name" value="Kategori Baru" />
                <div class="mt-1 flex items-center gap-2">
                    <input
                        id="new_category_name"
                        type="text"
                        name="name"
                        placeholder="Mis. Minuman Dingin"
                        required
                        class="focus-ring w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                    >
                    <x-primary-button class="shrink-0">Tambah</x-primary-button>
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </form>
        </div>

        <div class="flex justify-end gap-2 border-t border-line bg-page px-6 py-4">
            <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'categories')">Tutup</x-secondary-button>
        </div>
    </x-modal>
</x-app-layout>
