<x-app-layout>
    <div class="max-w-5xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Daftar Pengantaran Kurir</h1>

        @if(session('success'))
            <div class="mb-4 p-4 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        <div class="space-y-4">
            @forelse($pengiriman as $order)
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-lg">{{ $order->kode_pesanan }}</span>
                                <span class="px-2.5 py-0.5 text-xs rounded bg-yellow-100 text-yellow-800 uppercase font-semibold">
                                    {{ $order->status }}
                                </span>
                            </div>

                            <p class="text-sm text-gray-800 mt-2">
                                <strong>Pelanggan:</strong> {{ $order->pelanggan->name ?? '-' }}
                                ({{ $order->pelanggan->pelanggan->no_hp ?? '-' }})
                            </p>
                            <p class="text-sm text-gray-700 mt-1">
                                <strong>Alamat Pengiriman:</strong> {{ $order->alamat_pengiriman }}
                            </p>
                            <p class="text-sm text-gray-700 mt-1">
                                <strong>Total:</strong> Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                &bull; <strong>Pembayaran:</strong> {{ strtoupper($order->pembayaran->metode ?? '-') }}
                                ({{ $order->pembayaran->status_bayar ?? '-' }})
                            </p>
                        </div>

                        @if($order->status !== 'selesai')
                            <form action="{{ route('kurir.pesanan.update', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                @if($order->status === 'diproses')
                                    <input type="hidden" name="status" value="dikirim">
                                    <button type="submit"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium">
                                        Mulai Antar
                                    </button>
                                @elseif($order->status === 'dikirim')
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-medium">
                                        Konfirmasi Pesanan Selesai
                                    </button>
                                @endif
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    Belum ada pesanan yang ditugaskan untuk diantar.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>