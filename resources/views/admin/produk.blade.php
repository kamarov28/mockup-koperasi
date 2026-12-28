<x-layouts.admin title="Produk Toko">
    <h1 class="mb-1 text-2xl font-bold text-slate-900">Produk Toko</h1>
    <p class="mb-6 text-sm text-slate-500">Kelola katalog produk, harga, dan stok toko koperasi.</p>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <details class="mb-6 rounded-xl border border-slate-200 bg-white p-4">
        <summary class="cursor-pointer text-sm font-semibold text-blue-700">+ Tambah Produk Baru</summary>
        <form method="POST" action="{{ route('admin.produk.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @csrf
            <input name="sku" value="{{ old('sku') }}" required placeholder="SKU (cth: ATK-001)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="name" value="{{ old('name') }}" required placeholder="Nama produk" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="category" value="{{ old('category') }}" required placeholder="Kategori" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="unit" value="{{ old('unit', 'Unit') }}" required placeholder="Satuan (Pcs/Pak/Unit)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" required placeholder="Harga (Rp)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required placeholder="Stok" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="description" value="{{ old('description') }}" placeholder="Deskripsi (opsional)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
            <div class="flex items-center justify-between sm:col-span-2 lg:col-span-4">
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                    Aktif / tampil di toko
                </label>
                <button class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Simpan Produk</button>
            </div>
        </form>
    </details>

    <form method="GET" class="mb-5 flex gap-2">
        <input name="q" value="{{ $search }}" type="search" placeholder="Cari SKU, nama, atau kategori" class="w-full max-w-lg rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="p-3">SKU</th>
                    <th class="p-3">Produk</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3">Stok</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr>
                        <td class="p-3 font-mono text-xs">{{ $product->sku }}</td>
                        <td class="p-3 font-medium">
                            {{ $product->name }}
                            @if ($product->description)
                                <span class="block text-xs font-normal text-slate-500">{{ $product->description }}</span>
                            @endif
                        </td>
                        <td class="p-3">{{ $product->category }}</td>
                        <td class="p-3">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                        <td class="p-3">{{ $product->stock }} {{ $product->unit }}</td>
                        <td class="p-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex flex-wrap items-start gap-2">
                                <details>
                                    <summary class="cursor-pointer rounded bg-blue-700 px-2 py-1 text-xs font-semibold text-white">Edit</summary>
                                    <form method="POST" action="{{ route('admin.produk.update', $product->id) }}" class="mt-2 grid w-72 gap-2 rounded-lg border border-slate-200 bg-slate-50 p-3">
                                        @csrf
                                        @method('PUT')
                                        <input name="sku" value="{{ $product->sku }}" required placeholder="SKU" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <input name="name" value="{{ $product->name }}" required placeholder="Nama" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <input name="category" value="{{ $product->category }}" required placeholder="Kategori" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <div class="grid grid-cols-2 gap-2">
                                            <input name="price" type="number" step="0.01" min="0" value="{{ $product->price }}" required placeholder="Harga" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                            <input name="stock" type="number" min="0" value="{{ $product->stock }}" required placeholder="Stok" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        </div>
                                        <input name="unit" value="{{ $product->unit }}" required placeholder="Satuan" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <input name="description" value="{{ $product->description }}" placeholder="Deskripsi" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="checkbox" name="is_active" value="1" @checked($product->is_active) class="rounded border-slate-300">
                                            Aktif
                                        </label>
                                        <button class="rounded bg-blue-700 px-2 py-1 text-xs font-semibold text-white">Simpan</button>
                                    </form>
                                </details>
                                <form method="POST" action="{{ route('admin.produk.destroy', $product->id) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded bg-rose-700 px-2 py-1 text-xs font-semibold text-white">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-slate-500">Belum ada produk toko.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</x-layouts.admin>
