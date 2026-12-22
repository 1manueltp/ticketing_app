<x-layouts.app>
  <style>
    input.ticket-quantity[type="number"],
    input.ticket-quantity[type="number"]:focus {
      appearance: textfield;
      border: none !important;
      outline: none !important;
      box-shadow: none !important;
      background: transparent;
      padding: 0;
    }
    input.ticket-quantity:focus-visible {
      text-decoration: underline 2px #2563eb;
      text-underline-offset: 3px;
    }
    input.ticket-quantity::-webkit-inner-spin-button,
    input.ticket-quantity::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
  </style>
  <section class="max-w-7xl mx-auto py-12 px-6">
    <nav class="mb-6">
      <div class="breadcrumbs">
        <ul>
          <li><a href="{{ route('home') }}" class="link link-neutral">Beranda</a></li>
          <li><a href="#" class="link link-neutral">Event</a></li>
          <li>{{ $event->judul }}</li>
        </ul>
      </div>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Left / Main area -->
      <div class="lg:col-span-2">
        <div class="card bg-base-100 shadow">
          <figure>
            <img src="{{ $event->gambar
  ? asset($event->gambar)
  : 'https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp'
  }}" alt="{{ $event->judul }}" class="w-full h-96 object-cover" />
          </figure>
          <div class="card-body">
            <div class="flex justify-between items-start gap-4">
              <div>
                <h1 class="text-3xl font-extrabold">{{ $event->judul }}</h1>
                <p class="text-sm text-gray-500 mt-1">
                  {{ \Carbon\Carbon::parse($event->tanggal_waktu)->locale('id')->translatedFormat('d F Y, H:i') }} • 📍
                  {{ $event->lokasi }}
                </p>

                <div class="mt-3 flex gap-2 items-center">
                  <span class="badge badge-primary">{{ $event->kategori?->nama ?? 'Tanpa Kategori' }}</span>
                </div>
              </div>

            </div>

            <p class="mt-4 text-gray-700 leading-relaxed">{{ $event->deskripsi }}</p>

            <div class="divider"></div>

            <h3 id="ticketSelection" tabindex="-1" class="scroll-mt-6 text-xl font-bold">Pilih Tiket</h3>
            <p id="ticketWarning" role="alert" class="hidden mt-3 rounded-lg bg-amber-100 px-4 py-3 text-sm font-medium text-amber-950">
              {{ $event->tikets->contains('stok', '>', 0)
                  ? 'Pilih minimal satu tiket dengan tombol + sebelum checkout.'
                  : 'Saat ini tidak ada tiket yang tersedia untuk event ini.' }}
            </p>

            <div class="mt-4 space-y-4">
              @forelse($event->tikets as $tiket)
                <div class="flex flex-wrap gap-2 shadow-sm rounded-xl p-3 items-center justify-between">
                  <div class="flex-1">
                    <h4 class="font-bold">{{ $tiket->tipe }}</h4>
                    <p class="text-sm text-gray-500">Stok: <span id="stock-{{ $tiket->id }}">{{ $tiket->stok }}</span></p>
                    <p class="text-sm mt-2">{{ $tiket->keterangan ?? '' }}</p>
                  </div>

                  <div class="w-44 text-right">
                    <div class="text-lg font-bold">
                      {{ $tiket->harga ? 'Rp ' . number_format($tiket->harga, 0, ',', '.') : 'Gratis' }}
                    </div>

                    <div class="mt-3 flex items-center justify-end gap-0">
                      <button type="button" class="size-10 cursor-pointer rounded-full text-2xl text-blue-900 hover:bg-blue-50" data-action="dec" data-id="{{ $tiket->id }}"
                        aria-label="Kurangi satu">−</button>
                      <input id="qty-{{ $tiket->id }}" type="number" min="0" max="{{ $tiket->stok }}" value="0"
                        aria-label="Jumlah tiket {{ $tiket->tipe }}" inputmode="numeric"
                        class="ticket-quantity w-8 text-center text-sm font-semibold tabular-nums" data-id="{{ $tiket->id }}" />
                      <button type="button" class="size-10 cursor-pointer rounded-full text-2xl text-blue-900 hover:bg-blue-50" data-action="inc" data-id="{{ $tiket->id }}"
                        aria-label="Tambah satu">+</button>
                    </div>

                    <div class="text-sm text-gray-500 mt-2">Subtotal: <span id="subtotal-{{ $tiket->id }}">Rp 0</span>
                    </div>
                  </div>
                </div>
              @empty
                <div class="alert alert-info">Tiket belum tersedia untuk acara ini.</div>
              @endforelse
            </div>

          </div>
        </div>
      </div>

      <!-- Right / Summary -->
      <aside class="lg:col-span-1">
        <div class="card sticky top-24 p-4 bg-base-100 shadow">
          <h4 class="font-bold text-lg">Ringkasan Pembelian</h4>

          <div class="mt-4">
            <div class="flex justify-between text-sm text-gray-500"><span>Item</span><span id="summaryItems">0</span>
            </div>
            <div class="flex justify-between text-xl font-bold mt-1"><span>Total</span><span id="summaryTotal">Rp
                0</span></div>
          </div>

          <div class="divider"></div>

          <div id="selectedList" class="space-y-2 text-sm text-gray-700">
            <p class="text-gray-500">Belum ada tiket dipilih</p>
          </div>

          @auth
            <button type="button" id="checkoutButton" class="btn btn-primary !bg-blue-900 text-white btn-block mt-6"
              onclick="openCheckout()">Checkout</button>
          @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-block mt-6 text-white">Login untuk Checkout</a>
          @endauth

        </div>
      </aside>
    </div>

    <!-- Checkout Modal -->
    <dialog id="checkout_modal" class="modal">
      <form method="dialog" class="modal-box">
        <h3 class="font-bold text-lg">Konfirmasi Pembelian</h3>
        <div class="mt-4 space-y-2 text-sm">
          <div id="modalItems">
            <p class="text-gray-500">Belum ada item.</p>
          </div>

          <div class="divider"></div>
          <div class="flex justify-between items-center">
            <span class="font-bold">Total</span>
            <span class="font-bold text-lg" id="modalTotal">Rp 0</span>
          </div>
        </div>

        <label class="block mt-5 mb-2 font-semibold" for="paymentType">Metode pembayaran</label>
        <select id="paymentType" name="tipe_pembayaran_id" class="select select-bordered w-full" required @disabled($paymentTypes->isEmpty())>
          <option value="" disabled selected>Pilih metode pembayaran</option>
          @foreach ($paymentTypes as $paymentType)
            <option value="{{ $paymentType->id }}">{{ $paymentType->nama }}</option>
          @endforeach
        </select>
        @if ($paymentTypes->isEmpty())
          <p class="text-error mt-2">Belum ada metode pembayaran. Hubungi admin untuk melanjutkan pemesanan.</p>
        @endif
        <div class="modal-action">
          <button class="btn" formnovalidate>Tutup</button>
          <button type="button" class="btn btn-primary px-4 !bg-blue-900 text-white"
            id="confirmCheckout" @disabled($paymentTypes->isEmpty())>Konfirmasi</button>
        </div>
      </form>
    </dialog>

  </section>

  <script>
    (function () {
      // Helper to format Indonesian currency
      const formatRupiah = (value) => {
        return 'Rp ' + Number(value).toLocaleString('id-ID');
      }

      const tickets = {
        @foreach($event->tikets as $tiket)
                {{ $tiket->id }}: {
            id: {{ $tiket->id }},
            price: {{ $tiket->harga ?? 0 }},
            stock: {{ $tiket->stok }},
            tipe: {{ Illuminate\Support\Js::from(e($tiket->tipe)) }}
          },
        @endforeach
      };

    const summaryItemsEl = document.getElementById('summaryItems');
    const summaryTotalEl = document.getElementById('summaryTotal');
    const selectedListEl = document.getElementById('selectedList');
    const ticketWarning = document.getElementById('ticketWarning');

    function showTicketWarning() {
      ticketWarning.classList.remove('hidden');
      const selection = document.getElementById('ticketSelection');
      selection.focus({ preventScroll: true });
      selection.scrollIntoView({
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
        block: 'start'
      });
    }

    function updateSummary() {
      let totalQty = 0;
      let totalPrice = 0;
      let selectedHtml = '';

      Object.values(tickets).forEach(t => {
        const qtyInput = document.getElementById('qty-' + t.id);
        if (!qtyInput) return;
        const qty = Number(qtyInput.value || 0);
        if (qty > 0) {
          totalQty += qty;
          totalPrice += qty * t.price;
          selectedHtml += `<div class="flex justify-between"><span>${t.tipe} x ${qty}</span><span>${formatRupiah(qty * t.price)}</span></div>`;
        }
      });

      summaryItemsEl.textContent = totalQty;
      summaryTotalEl.textContent = formatRupiah(totalPrice);
      selectedListEl.innerHTML = selectedHtml || '<p class="text-gray-500">Belum ada tiket dipilih</p>';
      if (totalQty > 0) ticketWarning.classList.add('hidden');
    }

    // Wire up plus/minus buttons and manual input
    document.querySelectorAll('[data-action="inc"]').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const id = e.currentTarget.dataset.id;
        const input = document.getElementById('qty-' + id)
        const info = tickets[id];
        if (!input || !info) return;
        let val = Number(input.value || 0);
        if (val < info.stock) val++;
        input.value = val;
        updateTicketSubtotal(id);
        updateSummary();
      });
    });

    document.querySelectorAll('[data-action="dec"]').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const id = e.currentTarget.dataset.id;
        const input = document.getElementById('qty-' + id);
        if (!input) return;
        let val = Number(input.value || 0);
        if (val > 0) val--;
        input.value = val;
        updateTicketSubtotal(id);
        updateSummary();
      });
    });

    document.querySelectorAll('input[id^="qty-"]').forEach(input => {
      input.addEventListener('change', (e) => {
        const el = e.currentTarget;
        const id = el.dataset.id;
        const info = tickets[id];
        let val = Number(el.value || 0);
        if (val < 0) val = 0;
        if (val > info.stock) val = info.stock;
        el.value = val;
        updateTicketSubtotal(id);
        updateSummary();
      });
    });

    function updateTicketSubtotal(id) {
      const t = tickets[id];
      const qty = Number(document.getElementById('qty-' + id).value || 0);
      const subtotalEl = document.getElementById('subtotal-' + id);
      if (subtotalEl) subtotalEl.textContent = formatRupiah(qty * t.price);
    }

    // Checkout modal
    window.openCheckout = function () {
      const modal = document.getElementById('checkout_modal');
      // populate modal items
      const modalItems = document.getElementById('modalItems');
      const modalTotal = document.getElementById('modalTotal');

      let itemsHtml = '';
      let total = 0;
      Object.values(tickets).forEach(t => {
        const qty = Number(document.getElementById('qty-' + t.id).value || 0);
        if (qty > 0) {
          itemsHtml += `<div class="flex justify-between"><span>${t.tipe} x ${qty}</span><span>${formatRupiah(qty * t.price)}</span></div>`;
          total += qty * t.price;
        }
      });

      if (!itemsHtml) {
        showTicketWarning();
        return;
      }
      modalItems.innerHTML = itemsHtml;
      modalTotal.textContent = formatRupiah(total);

      if (typeof modal.showModal === 'function') {
        modal.showModal();
      } else {
        // fallback for older browsers
        modal.classList.add('modal-open');
      }
    }

    document.getElementById('confirmCheckout').addEventListener('click', async () => {
      const paymentType = document.getElementById('paymentType');
      if (!paymentType.reportValidity()) return;
      const btn = document.getElementById('confirmCheckout');
      btn.setAttribute('disabled', 'disabled');
      btn.textContent = 'Memproses...';

      // gather items
      const items = [];
      Object.values(tickets).forEach(t => {
        const qty = Number(document.getElementById('qty-' + t.id).value || 0);
        if (qty > 0) items.push({ tiket_id: t.id, jumlah: qty });
      });

      if (items.length === 0) {
        const modal = document.getElementById('checkout_modal');
        modal.close?.();
        modal.classList.remove('modal-open');
        showTicketWarning();
        btn.removeAttribute('disabled');
        btn.textContent = 'Konfirmasi';
        return;
      }

      try {
        const res = await fetch("{{ route('orders.store') }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({ event_id: {{ $event->id }}, tipe_pembayaran_id: paymentType.value, items })
        });

        if (!res.ok) {
          const error = await res.json().catch(() => ({}));
          throw new Error(error.errors?.tipe_pembayaran_id?.[0] || 'Gagal membuat pesanan. Periksa ketersediaan tiket dan coba lagi.');
        }

        const data = await res.json();
        // redirect to orders list
        window.location.href = data.redirect || '{{ route('orders.index') }}';
      } catch (err) {
        console.log(err);
        alert('Terjadi kesalahan saat memproses pesanan: ' + err.message);
        btn.removeAttribute('disabled');
        btn.textContent = 'Konfirmasi';
      }
    });
    // init
    updateSummary();
    }) ();
  </script>
</x-layouts.app>
