<x-layouts.admin title="Manajemen Tipe Pembayaran">
    @php
        $editing = $types->firstWhere('id', request()->integer('edit'));
    @endphp
    <main class="mx-auto max-w-5xl p-4 md:p-10">
        <h1 class="text-3xl font-semibold">Manajemen Tipe Pembayaran</h1>
        <p class="mt-2 mb-6 text-sm text-gray-600">Pembeli dapat memilih metode ini saat mengonfirmasi pesanan.</p>

        @if (session('success'))
            <div class="alert alert-success mb-4" role="status">{{ session('success') }}</div>
        @endif
        @error('hapus')
            <div role="alert" class="alert alert-error mb-4">{{ $message }}</div>
        @enderror

        @unless ($editing)
        <form class="rounded-box bg-base-100 shadow-sm p-5 mb-6" method="POST"
              action="{{ route('admin.payment-types.store') }}">
            @csrf
            <h2 class="text-lg font-semibold mb-3">Tambah tipe pembayaran</h2>
            <label for="nama" class="block text-sm font-medium mb-2">Nama tipe pembayaran</label>
            <div class="flex flex-wrap gap-2">
                <input class="input flex-1 min-w-40" id="nama" name="nama" required maxlength="100"
                       placeholder="Contoh: Transfer Bank atau E-Wallet" value="{{ old('nama') }}">
                <button class="btn btn-primary">Tambah tipe</button>
            </div>
            @error('nama')
                <p class="text-error text-sm mt-2" role="alert">{{ $message }}</p>
            @enderror
        </form>
        @endunless

        <section class="rounded-box bg-base-100 shadow-sm overflow-x-auto">
            <h2 class="p-5 text-lg font-semibold">Daftar tipe pembayaran <span class="badge badge-neutral">{{ $types->count() }}</span></h2>
            <table class="table">
                <thead class="bg-base-200">
                    <tr><th>Nama tipe pembayaran</th><th>Penggunaan</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($types as $type)
                        @if ($editing?->is($type))
                            <tr class="bg-base-200">
                                <td colspan="3">
                                    <form method="POST" action="{{ route('admin.payment-types.update', $type) }}">
                                        @csrf
                                        @method('PUT')
                                        <label for="edit-nama" class="block mb-2 font-semibold">Ganti nama {{ $type->nama }}</label>
                                        <div class="flex flex-wrap gap-2">
                                            <input id="edit-nama" class="input flex-1" name="nama" maxlength="100"
                                                   value="{{ old('nama', $type->nama) }}" required autofocus>
                                            <button class="btn btn-primary">Simpan perubahan</button>
                                            <a href="{{ route('admin.payment-types.index') }}" class="btn btn-ghost">Batal</a>
                                        </div>
                                        @error('nama')
                                            <p class="text-error mt-2" role="alert">{{ $message }}</p>
                                        @enderror
                                        @if ($type->orders_count)
                                            <p class="mt-2">Nama baru juga akan tampil pada {{ $type->orders_count }} pesanan sebelumnya.</p>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                            @continue
                        @endif
                        <tr>
                            <th class="break-all">{{ $type->nama }}</th>
                            <td>{{ $type->orders_count ? $type->orders_count.' pesanan' : 'Belum digunakan' }}</td>
                            <td>
                                <div class="flex items-center justify-center gap-3">
                                    <a class="btn btn-sm btn-primary" href="{{ route('admin.payment-types.index', ['edit' => $type->id]) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.payment-types.destroy', $type) }}"
                                          onsubmit="return confirm('Hapus tipe pembayaran ' + this.dataset.nama + '?')" data-nama="{{ $type->nama }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm bg-red-500 text-white disabled:opacity-40" @disabled($type->orders_count)>Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center py-8">Belum ada tipe pembayaran. Tambahkan tipe pertama di atas.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <p class="text-sm p-5">Tipe pembayaran dapat dihapus selama belum digunakan dalam pesanan.</p>
        </section>
    </main>
</x-layouts.admin>
