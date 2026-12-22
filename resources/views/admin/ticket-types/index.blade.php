<x-layouts.admin title="Manajemen Tipe Tiket">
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
            <h2 class="text-lg font-semibold mb-3">{{ $editing ? 'Edit tipe tiket · '.$editing->nama : 'Tambah tipe tiket' }}</h2>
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

        @if ($editing)
            <section class="rounded-box bg-base-100 shadow-sm mb-6 p-5">
                <h2 class="font-semibold text-lg">Tiket per event</h2>
                <p class="text-sm mb-3">Pilih tipe atau isi tambahan stok untuk satu event. Isi 0 jika stok tetap.</p>
                @if ($errors->hasAny(['tambahan', 'tipe_tiket_id']))
                    <p role="alert" class="text-error">{{ $errors->first() }}</p>
                @endif
                @forelse ($editing->tikets as $ticket)
                    <form method="POST" action="{{ route('admin.ticket-types.ticket', $ticket) }}"
                          class="flex flex-wrap items-end gap-3 py-4 border-t border-base-200">
                        @csrf
                        @method('PATCH')
                        <div class="flex-1 min-w-44">
                            <h3 class="font-semibold">{{ $ticket->event->judul }}</h3>
                            <p class="text-sm">Rp {{ number_format($ticket->harga, 0, ',', '.') }} · Stok {{ $ticket->stok }}</p>
                        </div>
                        <label class="flex flex-col gap-1 text-sm">Tipe tiket
                            <select name="tipe_tiket_id" class="select w-40"
                                    style="height: 40px; line-height: 20px; padding-block: 9px;" required>
                                @foreach ($types as $option)
                                    <option value="{{ $option->id }}" @selected($ticket->tipe_tiket_id == $option->id)>{{ $option->nama }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-sm">Tambahan stok
                            <input type="number" class="input block w-32" name="tambahan" min="0" value="0" required>
                        </label>
                        <button class="btn btn-primary">Simpan tiket</button>
                    </form>
                @empty
                    <p>Belum ada event yang memakai tipe ini.</p>
                @endforelse
            </section>
        @endif
        <section class="rounded-box bg-base-100 shadow-sm overflow-x-auto">
            <h2 class="p-5 text-lg font-semibold">Daftar tipe tiket <span class="badge badge-neutral">{{ $types->count() }}</span></h2>
            <table class="table">
                <thead class="bg-base-200">
                    <tr><th>Nama tipe tiket</th><th>Penggunaan</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($types as $type)
                        <tr>
                            <th class="break-all">{{ $type->nama }}</th>
                            <td>{{ $type->tikets_count ? $type->tikets_count.' tiket' : 'Belum digunakan' }}</td>
                            <td>
                                <div class="flex items-center justify-center gap-3">
                                    <a class="btn btn-sm btn-primary" href="{{ route('admin.ticket-types.index', ['edit' => $type->id]) }}#form-tipe">Edit</a>
                                    <form method="POST" action="{{ route('admin.ticket-types.destroy', $type) }}"
                                          onsubmit="return confirm('Hapus tipe tiket ' + this.dataset.nama + '?')" data-nama="{{ $type->nama }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm bg-red-500 text-white disabled:opacity-40" @disabled($type->tikets_count)>Hapus</button>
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
