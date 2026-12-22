<x-layouts.app>
    <div class="hero bg-blue-900 py-5 sm:py-10">
        <div class="hero-content text-center text-white">
            <div class="max-w-4xl">
                <h1 class="text-2xl sm:text-4xl font-bold">Hi, Amankan Tiketmu yuk.</h1>
                <p class="mt-2 text-blue-100">
                    BengTix: Beli tiket, auto asik.
                </p>
            </div>
        </div>
    </div>

    <section class="max-w-7xl mx-auto py-6 px-4 sm:px-6">
        <div class="flex flex-wrap gap-3 justify-between items-center mb-5">
            <h2 class="text-2xl font-black uppercase italic">Event</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}">
                    <x-user.category-pill :label="'Semua'" :active="!request('kategori')" />
                </a>
                @foreach($categories as $kategori)
                    <a href="{{ route('home', ['kategori' => $kategori->id]) }}">
                        <x-user.category-pill :label="$kategori->nama" :active="request('kategori') == $kategori->id" />
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($events as $event)
                <x-user.event-card :title="$event->judul" :date="$event->tanggal_waktu" :location="$event->lokasi"
                    :price="$event->tikets_min_harga" :image="$event->gambar" :href="route('events.show', $event)" />
            @endforeach
        </div>
    </section>
</x-layouts.app>
