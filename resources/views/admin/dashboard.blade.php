<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4 space-y-8">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>

        @if(session('success'))
            <div class="p-4 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow p-5">
                <h2 class="font-bold text-lg mb-3">Kelola Kategori</h2>
                <form action="{{ route('admin.kategori.simpan') }}" method="POST" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="nama_kategori" required placeholder="Nama kategori..."
                           class="flex-1 rounded border-gray-300 text-sm">
                    <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded text-sm">Tambah</button>
                </form>

                <ul class="divide-y text-sm">
                    @foreach($kategori as $cat)
                        <li class="py-2 flex justify-between items-center">
                            <span>{{ $cat->nama_kategori ?? $cat->nama }}</span>
                            <form action="{{ route('admin.kategori.hapus', $cat) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-2 bg-white rounded-lg shadow p-5">
                <h2 class="font-bold text-lg mb-3">Tambah Menu Makanan</h2>
                <form action="{{ route('admin.menu.simpan') }}" method="POST" enctype="multipart/form-data"
                      class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium mb-1">Kategori</label>
                        <select name="kategori_id" required class="w-full rounded border-gray-300 text-sm">
                            @foreach($kategori as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nama_kategori ?? $cat->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium mb-1">Nama Makanan</label>
                        <input type="text" name="nama_menu" required class="w-full rounded border-gray-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" required min="0" class="w-full rounded border-gray-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium mb-1">Gambar</label>
                        <input type="file" name="gambar" accept="image/*" class="w-full text-sm">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium mb-1">Deskripsi</label>
                        <textarea name="deskripsi" rows="2" required class="w-full rounded border-gray-300 text-sm"></textarea>
                    </div>

                    <div class="md:col-span-2 text-right">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm">
                            Simpan Menu
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-5 overflow-x-auto">
            <h2 class="font-bold text-lg mb-3">Daftar Menu Makanan</h2>
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2">Menu</th>
                        <th class="py-2">Kategori</th>
                        <th class="py-2">Harga</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($menu as $item)
                        <tr>
                            <td class="py-2 font-medium">{{ $item->nama_menu ?? $item->nama }}</td>
                            <td class="py-2">{{ $item->kategori->nama_kategori ?? $item->kategori->nama ?? '-' }}</td>
                            <td class="py-2">Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}</td>
                            <td class="py-2 flex gap-2">
                                <form action="{{ route('admin.menu.hapus', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-lg shadow p-5 space-y-4">
            <h2 class="font-bold text-lg">Pesanan Pelanggan & Pembayaran</h2>

            @foreach($pesanan as $order)
                <div class="border rounded p-4 space-y-3">
                    <div class="flex flex-wrap justify-between items-center gap-2">
                        <div>
                            <span class="font-bold">{{ $order->kode_pesanan }}</span>
                            <span class="text-sm text-gray-600 ml-2">Pelanggan: {{ $order->pelanggan->name ?? '-' }}</span>
                        </div>
                        <div class="font-bold text-green-600">
                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                        </div>
                    </div>

                    <p class="text-xs text-gray-600">Alamat kirim: {{ $order->alamat_pengiriman }}</p>

                    <div class="flex flex-wrap gap-4 items-center pt-2 border-t">
                        <form action="{{ route('admin.pesanan.status', $order) }}" method="POST" class="flex flex-wrap gap-2 items-center">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="rounded border-gray-300 text-xs">
                                @foreach(['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $st)
                                    <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>

                            <select name="kurir_id" class="rounded border-gray-300 text-xs">
                                <option value="">-- Pilih Kurir --</option>
                                @foreach($kurir as $k)
                                    <option value="{{ $k->id }}" @selected($order->kurir_id == $k->id)>{{ $k->name }}</option>
                                @endforeach
                            </select>

                            <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs">
                                Update Pesanan
                            </button>
                        </form>

                        <form action="{{ route('admin.pesanan.pembayaran', $order) }}" method="POST" class="flex gap-2 items-center">
                            @csrf
                            @method('PATCH')
                            <span class="text-xs text-gray-600">
                                ({{ strtoupper($order->pembayaran->metode ?? '-') }})
                            </span>
                            <select name="status_bayar" class="rounded border-gray-300 text-xs">
                                @foreach(['belum_bayar', 'lunas', 'gagal'] as $sb)
                                    <option value="{{ $sb }}" @selected(($order->pembayaran->status_bayar ?? '') === $sb)>
                                        {{ str_replace('_', ' ', ucfirst($sb)) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-emerald-600 text-white px-3 py-1 rounded text-xs">
                                Update Bayar
                            </button>
                        </form>

                        @if($order->pembayaran?->bukti_bayar)
                            <a href="{{ asset('storage/' . $order->pembayaran->bukti_bayar) }}" target="_blank"
                               class="text-xs text-blue-600 underline">Lihat Bukti Bayar</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>