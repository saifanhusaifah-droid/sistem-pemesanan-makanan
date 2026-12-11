<x-app-layout>
    @php
        $keranjangSession = session('keranjang', []);
        $jumlahItem = collect($keranjangSession)->sum('jumlah');
        $subtotalKeranjang = collect($keranjangSession)->sum(fn($i) => ($i['harga'] ?? 0) * ($i['jumlah'] ?? 1));
    @endphp

    {{-- Top Highlight Strip ala Referensi --}}
    <div class="bg-amber-400 text-red-950 border-b border-amber-500/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm font-semibold">
            <div class="flex items-center gap-2 overflow-x-auto">
                <span class="bg-red-700 text-white px-2.5 py-0.5 rounded uppercase tracking-wider text-[11px] font-bold shrink-0">
                    Order Now
                </span>
                <span class="truncate">Restoran Siap Saji Halal &amp; Praktis — Siap Antar ke Lokasi Anda</span>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                <span class="font-bold">
                    Cart ({{ $jumlahItem }}) &bull; Subtotal: Rp {{ number_format($subtotalKeranjang, 0, ',', '.') }}
                </span>
                <a href="{{ route('pesanan.keranjang') }}"
                   class="bg-red-700 hover:bg-red-800 text-white px-3 py-1 rounded text-xs font-bold transition">
                    Checkout
                </a>
            </div>
        </div>
    </div>

    {{-- Hero Banner Utama --}}
    <div class="bg-gradient-to-br from-red-700 via-red-600 to-amber-500 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-12 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-8 space-y-3">
                <span class="inline-block bg-amber-300 text-red-950 text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full">
                    Recommendation &amp; Best Seller
                </span>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight leading-tight">
                    Sajian Hangat &amp; Praktis Untuk Setiap Momen
                </h1>
                <p class="text-red-50 text-sm sm:text-base max-w-2xl">
                    Pilih menu favoritmu mulai dari bento, nasi &amp; rice bowl, hingga hidangan hangat dan camilan. Pesan sekarang dengan proses cepat.
                </p>
            </div>

            <div class="lg:col-span-4 bg-white/15 backdrop-blur-sm border border-white/25 rounded-2xl p-5 space-y-3">
                <div class="text-xs uppercase tracking-wider text-amber-200 font-bold">Ringkasan Keranjang</div>
                <div class="flex items-baseline justify-between">
                    <span class="text-sm text-red-100">{{ $jumlahItem }} item dipilih</span>
                    <span class="text-xl font-black text-amber-300">
                        Rp {{ number_format($subtotalKeranjang, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex gap-2 pt-1">
                    <a href="{{ route('pesanan.keranjang') }}"
                       class="flex-1 text-center bg-amber-400 hover:bg-amber-300 text-red-950 font-extrabold py-2 px-3 rounded-lg text-sm transition">
                        Lihat Keranjang
                    </a>
                    <a href="{{ route('pesanan.riwayat') }}"
                       class="bg-red-900/60 hover:bg-red-900 text-white font-semibold py-2 px-3 rounded-lg text-sm transition">
                        Riwayat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        {{-- Bar Kategori & Pencarian --}}
        <div class="bg-white rounded-2xl shadow-sm border border-amber-200/70 p-4 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('menu.index', ['cari' => request('cari')]) }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wide transition {{ !request('kategori_id') ? 'bg-red-700 text-amber-300 shadow-sm' : 'bg-amber-50 text-red-950 hover:bg-amber-100 border border-amber-200/60' }}">
                        All Menu
                    </a>

                    @foreach($kategori as $cat)
                        @php $namaKat = $cat->nama_kategori ?? $cat->nama ?? $cat->name ?? 'Kategori'; @endphp
                        <a href="{{ route('menu.index', ['kategori_id' => $cat->id, 'cari' => request('cari')]) }}"
                           class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wide transition {{ (string) request('kategori_id') === (string) $cat->id ? 'bg-red-700 text-amber-300 shadow-sm' : 'bg-amber-50 text-red-950 hover:bg-amber-100 border border-amber-200/60' }}">
                            {{ $namaKat }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('menu.index') }}" class="flex items-center gap-2 w-full lg:w-auto">
                    @if(request('kategori_id'))
                        <input type="hidden" name="kategori_id" value="{{ request('kategori_id') }}">
                    @endif

                    <input type="text"
                           name="cari"
                           value="{{ request('cari') }}"
                           placeholder="Cari menu..."
                           class="w-full lg:w-60 rounded-lg border-gray-300 focus:border-red-600 focus:ring-red-600 text-sm">

                    <button type="submit"
                            class="bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded-lg text-sm font-bold transition shrink-0">
                        Cari
                    </button>

                    @if(request('kategori_id') || request('cari'))
                        <a href="{{ route('menu.index') }}"
                           class="text-xs font-semibold text-gray-500 hover:text-gray-800 px-2 py-2 shrink-0">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        {{-- Section Recommendation / Daftar Menu --}}
        <div class="space-y-4">
            <div class="flex items-center justify-between border-b-2 border-amber-400 pb-2">
                <div class="flex items-center gap-3">
                    <h2 class="text-xl sm:text-2xl font-black uppercase tracking-wide text-red-800">
                        Recommendation
                    </h2>
                    <span class="hidden sm:inline-block text-xs font-bold bg-amber-100 text-red-800 px-2.5 py-0.5 rounded-full">
                        {{ $menu->count() }} Item
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @forelse($menu as $item)
                    @php
                        $namaMenu = $item->nama_menu ?? $item->nama ?? $item->name ?? 'Menu';
                        $hargaMenu = $item->harga ?? $item->price ?? 0;
                        $deskripsiMenu = $item->deskripsi ?? $item->description ?? 'Hidangan lezat pilihan siap saji.';
                        $gambarMenu = $item->gambar ?? $item->image ?? null;
                        $namaKategori = $item->kategori->nama_kategori ?? $item->kategori->nama ?? $item->kategori->name ?? 'Menu';
                    @endphp

                    <div class="group bg-white rounded-2xl border border-gray-200 hover:border-amber-400 shadow-sm hover:shadow-md overflow-hidden flex flex-col justify-between transition">
                        <div>
                            <div class="relative bg-amber-50 h-44 overflow-hidden">
                                <img src="{{ $gambarMenu ? asset('storage/' . $gambarMenu) : 'https://placehold.co/600x400/fef3c7/991b1b?text=' . urlencode($namaMenu) }}"
                                     alt="{{ $namaMenu }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                                <span class="absolute top-2.5 left-2.5 bg-red-700 text-amber-300 text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded">
                                    {{ $namaKategori }}
                                </span>
                            </div>

                            <div class="p-4">
                                <h3 class="font-extrabold text-gray-900 text-base uppercase tracking-tight line-clamp-1">
                                    <a href="{{ route('menu.show', $item) }}" class="hover:text-red-700 transition">
                                        {{ $namaMenu }}
                                    </a>
                                </h3>

                                <p class="mt-1 text-xs text-gray-500 line-clamp-2 min-h-[2rem]">
                                    {{ \Illuminate\Support\Str::limit($deskripsiMenu, 75) }}
                                </p>

                                <div class="mt-3 text-base font-black text-red-700">
                                    Rp. {{ number_format($hargaMenu, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <div class="px-4 pb-4 pt-2 flex items-center gap-2 border-t border-gray-100">
                            <a href="{{ route('menu.show', $item) }}"
                               class="flex-1 text-center py-2 px-2.5 rounded-lg border border-gray-300 hover:bg-gray-50 text-gray-800 text-xs font-bold transition">
                                Details
                            </a>

                            <form action="{{ route('pesanan.tambah', $item) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit"
                                        class="w-full py-2 px-2.5 rounded-lg bg-amber-400 hover:bg-amber-500 text-red-950 text-xs font-extrabold transition cursor-pointer">
                                    + Order
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-dashed border-gray-300 p-10 text-center">
                        <p class="font-bold text-gray-700">Menu makanan belum tersedia.</p>
                        <p class="text-xs text-gray-500 mt-1">
                            Jalankan <code class="bg-gray-100 px-1.5 py-0.5 rounded">php artisan db:seed</code> atau tambahkan menu di halaman admin.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Banner Jaminan Pengiriman ala Referensi --}}
        <div class="bg-red-800 text-white rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-sm">
            <div class="space-y-1.5 max-w-2xl">
                <span class="text-xs font-extrabold uppercase tracking-widest text-amber-300">
                    We Make Sure
                </span>
                <h3 class="text-xl sm:text-2xl font-black">
                    Products will be delivered on time
                </h3>
                <p class="text-sm text-red-100">
                    Untuk acara kumpul, rapat, atau lembur malam—pesan menu favorit Anda dan pantau status pengantarannya langsung di riwayat pesanan.
                </p>
            </div>

            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('pesanan.keranjang') }}"
                   class="bg-amber-400 hover:bg-amber-300 text-red-950 font-extrabold px-5 py-2.5 rounded-xl text-sm transition">
                    Order Now
                </a>
                <a href="{{ route('pesanan.riwayat') }}"
                   class="bg-white/10 hover:bg-white/20 border border-white/30 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition">
                    Order Tracking
                </a>
            </div>
        </div>
    </div>
</x-app-layout>