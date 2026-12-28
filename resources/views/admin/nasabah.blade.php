<x-layouts.admin title="Data Nasabah">
    <h1 class="mb-1 text-2xl font-bold text-slate-900">Data Nasabah</h1>
    <p class="mb-6 text-sm text-slate-500">Daftar dan kelola akun nasabah yang terdaftar.</p>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <details class="mb-6 rounded-xl border border-slate-200 bg-white p-4">
        <summary class="cursor-pointer text-sm font-semibold text-blue-700">+ Tambah Nasabah Baru</summary>
        <form method="POST" action="{{ route('admin.nasabah.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @csrf
            <input name="name" value="{{ old('name') }}" required placeholder="Nama lengkap" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="email" type="email" value="{{ old('email') }}" required placeholder="Email" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="password" type="password" required minlength="8" placeholder="Password (min. 8 karakter)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="no_telepon" value="{{ old('no_telepon') }}" placeholder="No. telepon (opsional)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="alamat" value="{{ old('alamat') }}" placeholder="Alamat (opsional)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
            <div class="flex justify-end sm:col-span-2 lg:col-span-3">
                <button class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Simpan Nasabah</button>
            </div>
        </form>
    </details>

    <form method="GET" class="mb-5 flex gap-2">
        <input name="q" value="{{ $search }}" type="search" placeholder="Cari nama, email, atau nomor anggota" class="w-full max-w-lg rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="p-3">No. Anggota</th><th class="p-3">Nama</th><th class="p-3">Email</th><th class="p-3">Telepon</th><th class="p-3">Status Verifikasi</th><th class="p-3">Terdaftar</th><th class="p-3">Tindakan</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($members as $member)
                    <tr>
                        <td class="p-3">{{ data_get($member, 'no_anggota') ?: '-' }}</td>
                        <td class="p-3 font-medium">{{ $member->name }}</td>
                        <td class="p-3">{{ $member->email }}</td>
                        <td class="p-3">{{ data_get($member, 'no_telepon') ?: '-' }}</td>
                        <td class="p-3">{{ $member->email_verified_at ? 'Terverifikasi' : 'Belum verifikasi' }}</td>
                        <td class="p-3">{{ $member->created_at }}</td>
                        <td class="p-3">
                            <div class="flex flex-wrap items-start gap-2">
                                <details>
                                    <summary class="cursor-pointer rounded bg-blue-700 px-2 py-1 text-xs font-semibold text-white">Edit</summary>
                                    <form method="POST" action="{{ route('admin.nasabah.update', $member->id) }}" class="mt-2 grid w-72 gap-2 rounded-lg border border-slate-200 bg-slate-50 p-3">
                                        @csrf
                                        @method('PUT')
                                        <input name="name" value="{{ $member->name }}" required placeholder="Nama" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <input name="email" type="email" value="{{ $member->email }}" required placeholder="Email" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <input name="password" type="password" minlength="8" placeholder="Password baru (kosongkan jika tidak ubah)" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <input name="no_telepon" value="{{ data_get($member, 'no_telepon') }}" placeholder="No. telepon" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <input name="alamat" value="{{ data_get($member, 'alamat') }}" placeholder="Alamat" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                        <button class="rounded bg-blue-700 px-2 py-1 text-xs font-semibold text-white">Simpan</button>
                                    </form>
                                </details>
                                <form method="POST" action="{{ route('admin.nasabah.destroy', $member->id) }}" onsubmit="return confirm('Hapus nasabah ini beserta datanya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded bg-rose-700 px-2 py-1 text-xs font-semibold text-white">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-slate-500">Nasabah tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $members->links() }}</div>
</x-layouts.admin>
