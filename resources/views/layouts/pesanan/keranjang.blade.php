<x-app-layout>
    <div class="max-w-5xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Keranjang Belanja</h1>

        @if(session('success'))
            <div class="mb-4 p-4 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        @if(empty($keranjang))
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-600 mb-4">Keranjang Anda masih kosong.</p>
                <a href="{{ route('menu.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm">
                    Jelajahi Menu
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-lg shadow p-4">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b text-sm text-gray-600">
                                <th class="py-2">Menu</th>
                                <th class="py-2">Harga</th>
                                <th class="py-2">Jumlah</th>
                                <th class="py-2">Subtotal</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($keranjang as $item)
                                <tr>
                                    <td class="py-3 font-medium">{{ $item['nama_menu'] }}</td>
                                    <td class="py-3">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                    <td class="py-3">{{ $item['jumlah'] }}</td>
                                    <td class="py-3 font-semibold">
                                        Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 text-right">
                                        <form action="{{ route('pesanan.hapus', $item['menu_id']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="bg-white rounded-lg shadow p-6 h-fit">
                    <h2 class="text-lg font-bold mb-4">Ringkasan & Pemesanan</h2>
                    <div class="flex justify-between font-bold text-lg border-b pb-3 mb-4">
                        <span>Total</span>
                        <span class="text-green-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <form action="{{ route('pesanan.checkout') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengiriman</label>
                            <textarea name="alamat_pengiriman" rows="3" required
                                      class="w-full rounded border-gray-300 text-sm"
                                      placeholder="Masukkan alamat lengkap tujuan...">{{ auth()->user()->pelanggan->alamat ?? auth()->user()->address ?? '' }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="w-full rounded border-gray-300 text-sm">
                                <option value="cod">Bayar di Tempat (COD)</option>
                                <option value="transfer">Transfer Bank</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Bayar (Opsional / Jika Transfer)</label>
                            <input type="file" name="bukti_bayar" accept="image/*" class="w-full text-sm">
                        </div>

                        <button type="submit"
                                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 rounded">
                            Buat Pesanan
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>