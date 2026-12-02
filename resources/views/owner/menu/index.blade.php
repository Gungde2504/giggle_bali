<x-app-layout title="Menu" description="Kelola produk dan kategori menu kafe.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="rounded-lg bg-danger/10 px-4 py-3 text-sm font-medium text-danger">{{ session('error') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Filter kategori menu" class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('owner.menu.index') }}"
                    @if (! $activeCategoryId) aria-current="page" @endif
                    class="focus-ring rounded-lg px-4 py-2 text-sm font-semibold transition-all duration-150 {{ ! $activeCategoryId ? 'bg-gradient-primary text-white shadow-glow-sm' : 'text-subtle hover:bg-page hover:text-ink' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('owner.menu.index', ['category' => $category->id]) }}"
                        @if ($activeCategoryId === $category->id) aria-current="page" @endif
                        class="focus-ring rounded-lg px-4 py-2 text-sm font-semibold transition-all duration-150 {{ $activeCategoryId === $category->id ? 'bg-gradient-primary text-white shadow-glow-sm' : 'text-subtle hover:bg-page hover:text-ink' }}"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <x-export-buttons :excel-url="route('owner.menu.export.excel', request()->only('category'))" />
                <x-secondary-button type="button" x-on:click="$dispatch('open-modal', 'categories')">
                    <x-icon name="clipboard-list" class="h-4 w-4" />
                    Kelola Kategori
                </x-secondary-button>
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-menu')">
                    <x-icon name="shopping-bag" class="h-4 w-4" />
                    Tambah Menu
                </x-primary-button>
            </div>
        </div>

        <x-data-table
            :headers="['Nama', 'Kategori', 'Harga', 'Status', ['label' => 'Aksi', 'align' => 'center']]"
            :empty="$products->isEmpty()"
            :empty-title="$activeCategoryId ? 'Belum ada menu di kategori ini' : 'Belum ada menu'"
            :empty-description="$activeCategoryId ? 'Tambahkan menu baru di kategori ini atau pilih tab Semua.' : 'Tambahkan menu pertama agar bisa mulai dijual dan dipakai di resep.'"
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-menu')">Tambah Menu</x-primary-button>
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
                        <div class="flex items-center justify-center gap-2">
                            <button
                                type="button"
                                x-data=""
                                x-on:click="$dispatch('open-modal', 'edit-menu-{{ $product->id }}')"
                                class="focus-ring group flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)] transition-all duration-150 hover:scale-105 hover:shadow-[0_6px_16px_-3px_rgba(37,99,235,0.55)] active:scale-95"
                                aria-label="Edit {{ $product->name }}"
                                title="Edit"
                            >
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                            <form method="POST" action="{{ route('owner.menu.toggle-active', $product) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="focus-ring inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-white transition-all duration-150 hover:scale-105 active:scale-95 {{ $product->is_active ? 'bg-gradient-danger shadow-[0_4px_12px_-3px_rgba(220,38,38,0.4)]' : 'bg-gradient-add shadow-[0_4px_12px_-3px_rgba(5,150,105,0.4)]' }}"
                                    aria-label="{{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $product->name }}"
                                >
                                    <x-icon name="power" class="h-3.5 w-3.5" />
                                    {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Modal edit per baris - form sama dengan owner/menu/edit.blade.php, dipindah ke
                     pop up supaya tidak perlu pindah halaman (lihat juga catatan _form/
                     _edit_product_id di bawah untuk auto-buka modal saat validasi gagal). --}}
                <x-modal :name="'edit-menu-' . $product->id" max-width="md" :show="old('_form') === 'edit-menu' && (int) old('_edit_product_id') === $product->id" focusable>
                    <form method="POST" action="{{ route('owner.menu.update', $product) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_form" value="edit-menu">
                        <input type="hidden" name="_edit_product_id" value="{{ $product->id }}">

                        <div class="flex items-start gap-4 border-b border-line p-6">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)]">
                                <x-icon name="pencil" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <h2 class="truncate text-base font-semibold text-ink">Edit Menu</h2>
                                <p class="mt-0.5 truncate text-sm text-subtle">{{ $product->name }}</p>
                            </div>
                            <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                                <x-icon name="x-mark" class="h-5 w-5" />
                            </button>
                        </div>

                        <div class="space-y-4 p-6">
                            <div class="flex items-center justify-between rounded-lg bg-page px-3 py-2.5">
                                <p class="text-sm text-subtle">Status saat ini</p>
                                <x-status-badge :status="$product->is_active ? 'success' : 'neutral'" :label="$product->is_active ? 'Aktif' : 'Nonaktif'" />
                            </div>

                            <div>
                                <x-input-label for="edit_name_{{ $product->id }}" value="Nama Menu" :required="true" />
                                <x-text-input id="edit_name_{{ $product->id }}" name="name" type="text" class="mt-1" :value="old('_edit_product_id') == $product->id ? old('name') : $product->name" required />
                                @if (old('_edit_product_id') == $product->id)
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                @endif
                            </div>

                            <div>
                                <x-input-label for="edit_category_{{ $product->id }}" value="Kategori" :required="true" />
                                @php $selectedCategoryId = old('_edit_product_id') == $product->id ? old('category_id') : $product->category_id; @endphp
                                <div class="mt-1">
                                    <x-select-dropdown
                                        id="edit_category_{{ $product->id }}"
                                        name="category_id"
                                        :options="$categories->map(fn ($category) => ['value' => $category->id, 'label' => $category->name])->all()"
                                        :selected="$selectedCategoryId"
                                        placeholder="Pilih kategori"
                                        :required="true"
                                    />
                                </div>
                                @if (old('_edit_product_id') == $product->id)
                                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                                @endif
                            </div>

                            <div>
                                <x-input-label for="edit_price_{{ $product->id }}" value="Harga" :required="true" />
                                <div class="relative mt-1">
                                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-subtle">Rp</span>
                                    <x-text-input id="edit_price_{{ $product->id }}" name="price" type="number" min="0" step="100" class="pl-9" :value="old('_edit_product_id') == $product->id ? old('price') : $product->price" required />
                                </div>
                                @if (old('_edit_product_id') == $product->id)
                                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                                @endif
                            </div>

                            <div>
                                <label for="edit_is_semi_finished_{{ $product->id }}" class="flex items-start gap-2.5 rounded-lg border border-line bg-surface px-3 py-2.5">
                                    <input
                                        id="edit_is_semi_finished_{{ $product->id }}"
                                        type="checkbox"
                                        name="is_semi_finished"
                                        value="1"
                                        class="mt-0.5 rounded border-line text-brand focus:ring-brand"
                                        @checked(old('_edit_product_id') == $product->id ? old('is_semi_finished') : $product->is_semi_finished)
                                    >
                                    <span>
                                        <span class="block text-sm font-medium text-ink">Bahan Setengah Jadi (Batch Internal)</span>
                                        <span class="block text-xs text-subtle">Tidak dijual ke pelanggan dan tidak muncul di simulasi transaksi - hanya dipakai internal oleh Staff Produksi.</span>
                                    </span>
                                </label>
                                @if (old('_edit_product_id') == $product->id)
                                    <x-input-error :messages="$errors->get('is_semi_finished')" class="mt-2" />
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                            <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                            <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan Perubahan</x-primary-button>
                        </div>
                    </form>
                </x-modal>
            @endforeach

            <x-slot name="pagination">
                {{ $products->links() }}
            </x-slot>
        </x-data-table>
    </div>

    {{-- Modal tambah menu - form sama dengan owner/menu/create.blade.php, dipindah ke pop up. --}}
    <x-modal name="create-menu" max-width="md" :show="old('_form') === 'create-menu'" focusable>
        <form method="POST" action="{{ route('owner.menu.store') }}">
            @csrf
            <input type="hidden" name="_form" value="create-menu">

            <div class="flex items-start gap-4 border-b border-line p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                    <x-icon name="shopping-bag" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink">Tambah Menu</h2>
                    <p class="mt-0.5 text-sm text-subtle">Buat produk baru untuk dijual.</p>
                </div>
                <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            <div class="space-y-4 p-6">
                <div>
                    <x-input-label for="create_name" value="Nama Menu" :required="true" />
                    <x-text-input id="create_name" name="name" type="text" class="mt-1" :value="old('_form') === 'create-menu' ? old('name') : null" placeholder="Mis. Es Kopi Susu" required />
                    @if (old('_form') === 'create-menu')
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    @endif
                </div>

                <div>
                    <x-input-label for="create_category_id" value="Kategori" :required="true" />
                    <div class="mt-1">
                        <x-select-dropdown
                            id="create_category_id"
                            name="category_id"
                            :options="$categories->map(fn ($category) => ['value' => $category->id, 'label' => $category->name])->all()"
                            :selected="old('_form') === 'create-menu' ? old('category_id') : null"
                            placeholder="Pilih kategori"
                            :required="true"
                        />
                    </div>
                    @if (old('_form') === 'create-menu')
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    @endif
                </div>

                <div>
                    <x-input-label for="create_price" value="Harga" :required="true" />
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-subtle">Rp</span>
                        <x-text-input id="create_price" name="price" type="number" min="0" step="100" class="pl-9" :value="old('_form') === 'create-menu' ? old('price') : null" placeholder="0" required />
                    </div>
                    @if (old('_form') === 'create-menu')
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    @endif
                </div>

                <div>
                    <label for="create_is_semi_finished" class="flex items-start gap-2.5 rounded-lg border border-line bg-page px-3 py-2.5">
                        <input id="create_is_semi_finished" type="checkbox" name="is_semi_finished" value="1" class="mt-0.5 rounded border-line text-brand focus:ring-brand" @checked(old('_form') === 'create-menu' && old('is_semi_finished'))>
                        <span>
                            <span class="block text-sm font-medium text-ink">Bahan Setengah Jadi (Batch Internal)</span>
                            <span class="block text-xs text-subtle">Tidak dijual ke pelanggan dan tidak muncul di simulasi transaksi - hanya dipakai internal oleh Staff Produksi (mis. sirup, cold brew, gelato base).</span>
                        </span>
                    </label>
                    @if (old('_form') === 'create-menu')
                        <x-input-error :messages="$errors->get('is_semi_finished')" class="mt-2" />
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
            </div>
        </form>
    </x-modal>

    <x-modal name="categories" max-width="md" :show="$errors->has('name') && !in_array(old('_form'), ['create-menu', 'edit-menu'])">
        <div class="p-6">
            <h2 class="text-base font-semibold text-ink">Kelola Kategori Menu</h2>
            <p class="mt-1 text-sm text-subtle">Kategori dipakai untuk mengelompokkan produk menu.</p>

            <ul class="mt-4 max-h-64 space-y-2 overflow-y-auto">
                @forelse ($categories as $category)
                    <li class="flex items-center gap-2">
                        <form method="POST" action="{{ route('owner.menu-categories.update', $category) }}" class="flex flex-1 items-center gap-2">
                            @csrf
                            @method('PUT')
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $category->name) }}"
                                class="focus-ring w-full rounded-lg border border-line bg-surface px-3 py-1.5 text-sm text-ink focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                            >
                            <button
                                type="submit"
                                class="focus-ring flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)] transition-all duration-150 hover:scale-105 active:scale-95"
                                aria-label="Simpan kategori {{ $category->name }}"
                                title="Simpan"
                            >
                                <x-icon name="clipboard-check" class="h-4 w-4" />
                            </button>
                        </form>
                        <form method="POST" action="{{ route('owner.menu-categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-danger text-white shadow-[0_4px_12px_-3px_rgba(220,38,38,0.4)] transition-all duration-150 hover:scale-105 active:scale-95"
                                aria-label="Hapus kategori {{ $category->name }}"
                                title="Hapus"
                            >
                                <x-icon name="trash" class="h-4 w-4" />
                            </button>
                        </form>
                    </li>
                @empty
                    <li class="text-sm text-subtle">Belum ada kategori.</li>
                @endforelse
            </ul>

            <form method="POST" action="{{ route('owner.menu-categories.store') }}" class="mt-4 border-t border-line pt-4">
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

        <div class="flex justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
            <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'categories')">Tutup</x-secondary-button>
        </div>
    </x-modal>
</x-app-layout>
