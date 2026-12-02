<x-app-layout title="Bahan Baku" description="Data master bahan baku, satuan, dan batas minimum stok.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Filter kategori bahan baku" class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('warehouse.ingredients.index') }}"
                    @if (! $activeCategoryId) aria-current="page" @endif
                    class="focus-ring rounded-lg px-4 py-2 text-sm font-semibold transition-all duration-150 {{ ! $activeCategoryId ? 'bg-gradient-primary text-white shadow-glow-sm' : 'text-subtle hover:bg-page hover:text-ink' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('warehouse.ingredients.index', ['category' => $category->id]) }}"
                        @if ($activeCategoryId === $category->id) aria-current="page" @endif
                        class="focus-ring rounded-lg px-4 py-2 text-sm font-semibold transition-all duration-150 {{ $activeCategoryId === $category->id ? 'bg-gradient-primary text-white shadow-glow-sm' : 'text-subtle hover:bg-page hover:text-ink' }}"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <x-export-buttons :excel-url="route('warehouse.ingredients.export.excel', request()->only('category'))" />
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-ingredient')">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Bahan
                </x-primary-button>
            </div>
        </div>

        <x-data-table
            :headers="['Nama', 'Kategori', 'Stok', 'Batas Minimum', 'Kedaluwarsa', 'Status', ['label' => 'Aksi', 'align' => 'center']]"
            :empty="$ingredients->isEmpty()"
            :empty-title="$activeCategoryId ? 'Belum ada bahan baku di kategori ini' : 'Belum ada bahan baku'"
            :empty-description="$activeCategoryId ? 'Tambahkan bahan baku baru di kategori ini atau pilih tab Semua.' : 'Tambahkan bahan baku agar bisa dipakai di resep dan pembelian.'"
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-ingredient')">Tambah Bahan</x-primary-button>
            </x-slot>

            @foreach ($ingredients as $ingredient)
                @php $lowStock = $ingredient->current_stock <= $ingredient->minimum_stock; @endphp
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $ingredient->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $ingredient->category->name ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">
                        {{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ number_format($ingredient->minimum_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ $ingredient->expiry_date?->format('d/m/Y') ?? '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex flex-wrap gap-1.5">
                            <x-status-badge :status="$ingredient->is_active ? 'success' : 'neutral'" :label="$ingredient->is_active ? 'Aktif' : 'Nonaktif'" />
                            @if ($lowStock)
                                <x-status-badge status="warning" label="Stok Rendah" />
                            @endif
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-center gap-2">
                            <button
                                type="button"
                                x-data=""
                                x-on:click="$dispatch('open-modal', 'edit-ingredient-{{ $ingredient->id }}')"
                                class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)] transition-all duration-150 hover:scale-105 active:scale-95"
                                aria-label="Edit {{ $ingredient->name }}"
                                title="Edit"
                            >
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                            <form method="POST" action="{{ route('warehouse.ingredients.toggle-active', $ingredient) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="focus-ring inline-flex h-8 w-8 items-center justify-center rounded-lg text-white transition-all duration-150 hover:scale-105 active:scale-95 {{ $ingredient->is_active ? 'bg-gradient-danger shadow-[0_4px_12px_-3px_rgba(220,38,38,0.4)]' : 'bg-gradient-add shadow-[0_4px_12px_-3px_rgba(5,150,105,0.4)]' }}"
                                    aria-label="{{ $ingredient->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $ingredient->name }}"
                                    title="{{ $ingredient->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                >
                                    <x-icon name="power" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                <x-modal :name="'edit-ingredient-' . $ingredient->id" max-width="lg" :show="old('_form') === 'edit-ingredient' && (int) old('_edit_ingredient_id') === $ingredient->id" focusable>
                    <form method="POST" action="{{ route('warehouse.ingredients.update', $ingredient) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_form" value="edit-ingredient">
                        <input type="hidden" name="_edit_ingredient_id" value="{{ $ingredient->id }}">

                        <div class="flex items-start gap-4 border-b border-line p-6">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)]">
                                <x-icon name="pencil" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <h2 class="truncate text-base font-semibold text-ink">Ubah Bahan Baku</h2>
                                <p class="mt-0.5 truncate text-sm text-subtle">{{ $ingredient->name }}</p>
                            </div>
                            <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                                <x-icon name="x-mark" class="h-5 w-5" />
                            </button>
                        </div>

                        @php $editingThis = old('_edit_ingredient_id') == $ingredient->id; @endphp

                        <div class="space-y-4 p-6">
                            <div class="rounded-lg bg-brand/10 px-4 py-3 text-sm text-brand">
                                Stok saat ini: <span class="font-semibold">{{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</span>
                                — saldo stok hanya bisa berubah lewat pembelian, pemakaian, atau stock opname, bukan dari form ini.
                            </div>

                            <div>
                                <x-input-label for="edit_name_{{ $ingredient->id }}" value="Nama Bahan" :required="true" />
                                <x-text-input id="edit_name_{{ $ingredient->id }}" name="name" type="text" class="mt-1" :value="$editingThis ? old('name') : $ingredient->name" required />
                                @if ($editingThis)
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                @endif
                            </div>

                            <div>
                                <x-input-label for="edit_category_{{ $ingredient->id }}" value="Kategori" />
                                <div class="mt-1">
                                    <x-select-dropdown
                                        id="edit_category_{{ $ingredient->id }}"
                                        name="category_id"
                                        :options="$categories->map(fn ($c) => ['value' => $c->id, 'label' => $c->name])->all()"
                                        :selected="$editingThis ? old('category_id') : $ingredient->category_id"
                                        placeholder="Tanpa kategori"
                                    />
                                </div>
                                @if ($editingThis)
                                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                                @endif
                            </div>

                            <div>
                                <x-input-label for="edit_unit_{{ $ingredient->id }}" value="Satuan Dasar" :required="true" />
                                <div class="mt-1">
                                    <x-select-dropdown
                                        id="edit_unit_{{ $ingredient->id }}"
                                        name="unit_id"
                                        :options="$units->map(fn ($u) => ['value' => $u->id, 'label' => $u->name.' ('.$u->symbol.')'])->all()"
                                        :selected="$editingThis ? old('unit_id') : $ingredient->unit_id"
                                        placeholder="Pilih satuan"
                                        :required="true"
                                    />
                                </div>
                                @if ($editingThis)
                                    <x-input-error :messages="$errors->get('unit_id')" class="mt-2" />
                                @endif
                            </div>

                            <div>
                                <x-input-label for="edit_minimum_stock_{{ $ingredient->id }}" value="Batas Minimum" :required="true" />
                                <x-text-input id="edit_minimum_stock_{{ $ingredient->id }}" name="minimum_stock" type="number" step="0.001" min="0" class="mt-1" :value="$editingThis ? old('minimum_stock') : $ingredient->minimum_stock" required />
                                @if ($editingThis)
                                    <x-input-error :messages="$errors->get('minimum_stock')" class="mt-2" />
                                @endif
                            </div>

                            <div>
                                <x-input-label for="edit_expiry_{{ $ingredient->id }}" value="Tanggal Kedaluwarsa" />
                                <div class="mt-1">
                                    <x-date-picker
                                        id="edit_expiry_{{ $ingredient->id }}"
                                        name="expiry_date"
                                        size="md"
                                        :value="$editingThis ? old('expiry_date') : $ingredient->expiry_date?->format('Y-m-d')"
                                    />
                                </div>
                                @if ($editingThis)
                                    <x-input-error :messages="$errors->get('expiry_date')" class="mt-2" />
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
                {{ $ingredients->links() }}
            </x-slot>
        </x-data-table>
    </div>

    <x-modal name="create-ingredient" max-width="lg" :show="old('_form') === 'create-ingredient'" focusable>
        <form method="POST" action="{{ route('warehouse.ingredients.store') }}">
            @csrf
            <input type="hidden" name="_form" value="create-ingredient">

            <div class="flex items-start gap-4 border-b border-line p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                    <x-icon name="cube" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink">Tambah Bahan Baku</h2>
                    <p class="mt-0.5 text-sm text-subtle">Stok awal hanya dipakai sekali saat bahan pertama kali didaftarkan.</p>
                </div>
                <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            <div class="space-y-4 p-6">
                <div>
                    <x-input-label for="create_name" value="Nama Bahan" :required="true" />
                    <x-text-input id="create_name" name="name" type="text" class="mt-1" :value="old('_form') === 'create-ingredient' ? old('name') : null" placeholder="Mis. Biji Kopi Arabika" required />
                    @if (old('_form') === 'create-ingredient')
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    @endif
                </div>

                <div>
                    <x-input-label for="create_category_id" value="Kategori" />
                    <div class="mt-1">
                        <x-select-dropdown
                            id="create_category_id"
                            name="category_id"
                            :options="$categories->map(fn ($c) => ['value' => $c->id, 'label' => $c->name])->all()"
                            :selected="old('_form') === 'create-ingredient' ? old('category_id') : null"
                            placeholder="Tanpa kategori"
                        />
                    </div>
                    @if (old('_form') === 'create-ingredient')
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    @endif
                </div>

                <div>
                    <x-input-label for="create_unit_id" value="Satuan Dasar" :required="true" />
                    <div class="mt-1">
                        <x-select-dropdown
                            id="create_unit_id"
                            name="unit_id"
                            :options="$units->map(fn ($u) => ['value' => $u->id, 'label' => $u->name.' ('.$u->symbol.')'])->all()"
                            :selected="old('_form') === 'create-ingredient' ? old('unit_id') : null"
                            placeholder="Pilih satuan"
                            :required="true"
                        />
                    </div>
                    @if (old('_form') === 'create-ingredient')
                        <x-input-error :messages="$errors->get('unit_id')" class="mt-2" />
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="create_current_stock" value="Stok Awal" :required="true" />
                        <x-text-input id="create_current_stock" name="current_stock" type="number" step="0.001" min="0" class="mt-1" :value="old('current_stock')" required />
                        @if (old('_form') === 'create-ingredient')
                            <x-input-error :messages="$errors->get('current_stock')" class="mt-2" />
                        @endif
                    </div>
                    <div>
                        <x-input-label for="create_minimum_stock" value="Batas Minimum" :required="true" />
                        <x-text-input id="create_minimum_stock" name="minimum_stock" type="number" step="0.001" min="0" class="mt-1" :value="old('minimum_stock')" required />
                        @if (old('_form') === 'create-ingredient')
                            <x-input-error :messages="$errors->get('minimum_stock')" class="mt-2" />
                        @endif
                    </div>
                </div>

                <div>
                    <x-input-label for="create_expiry_date" value="Tanggal Kedaluwarsa" />
                    <div class="mt-1">
                        <x-date-picker id="create_expiry_date" name="expiry_date" size="md" :value="old('expiry_date')" />
                    </div>
                    @if (old('_form') === 'create-ingredient')
                        <x-input-error :messages="$errors->get('expiry_date')" class="mt-2" />
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
