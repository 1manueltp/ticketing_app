<x-layouts.admin title="Manajemen Tipe Tiket">
    @php
        $editing = $types->firstWhere('id', request()->integer('edit'));
    @endphp
    <main class="mx-auto max-w-5xl p-4 md:p-10">
        <h1 class="text-3xl font-semibold">Manajemen Tipe Tiket</h1>
        <p class="mt-2 mb-6 text-sm text-gray-600">Tipe tiket yang disimpan bisa dipilih saat mengatur tiket di setiap event.</p>

        @if (session('success'))
            <div class="alert alert-success mb-4" role="status">{{ session('success') }}</div>
        @endif
        @error('hapus')
            <div role="alert" class="alert alert-error mb-4">{{ $message }}</div>
        @enderror

        <form id="form-tipe" class="rounded-box bg-base-100 shadow-sm p-5 mb-6" method="POST"
              action="{{ $editing ? route('admin.ticket-types.update', $editing) : route('admin.ticket-types.store') }}">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif
            <h2 class="text-lg font-semibold mb-3">{{ $editing ? 'Edit tipe tiket' : 'Tambah tipe tiket' }}</h2>
            <label for="nama" class="block text-sm font-medium mb-2">Nama tipe tiket</label>
            <div class="flex flex-wrap gap-2">
                <input class="input flex-1 min-w-40" id="nama" name="nama" required maxlength="100"
                       placeholder="Contoh: VIP atau Early Bird" value="{{ old('nama', $editing?->nama) }}">
                <button class="btn btn-primary">{{ $editing ? 'Simpan perubahan' : 'Tambah tipe' }}</button>
                @if ($editing)
                    <a class="btn btn-ghost" href="{{ route('admin.ticket-types.index') }}">Batal</a>
                @endif
            </div>
            @error('nama')
                <p class="text-error text-sm mt-2" role="alert">{{ $message }}</p>
            @enderror
            @if ($editing?->tikets_count)
                <p class="text-sm mt-3">Nama baru juga akan tampil di tiket dan riwayat pembelian yang menggunakan tipe ini.</p>
            @endif
        </form>

        <section class="rounded-box bg-base-100 shadow-sm overflow-x-auto">
            <h2 class="p-5 text-lg font-semibold">Daftar tipe tiket <span class="badge badge-neutral">{{ $types->count() }}</span></h2>
            <table class="table">
                <thead class="bg-base-200">
                    <tr><th>Nama tipe tiket</th><th>Penggunaan</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($types as $type)
                        <tr>
                            <th class="break-all">{{ $type->nama }}</th>
                            <td>{{ $type->tikets_count ? $type->tikets_count.' tiket' : 'Belum digunakan' }}</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a class="btn btn-sm btn-outline" href="{{ route('admin.ticket-types.index', ['edit' => $type->id]) }}#form-tipe">Edit</a>
                                    <form method="POST" action="{{ route('admin.ticket-types.destroy', $type) }}"
                                          onsubmit="return confirm('Hapus tipe tiket ' + this.dataset.nama + '?')" data-nama="{{ $type->nama }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline btn-error" @disabled($type->tikets_count)>Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center py-8">Belum ada tipe tiket. Tambahkan tipe pertama di atas.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <p class="text-sm p-5">Tipe tiket dapat dihapus jika tidak digunakan oleh tiket mana pun.</p>
        </section>
    </main>
</x-layouts.admin>
