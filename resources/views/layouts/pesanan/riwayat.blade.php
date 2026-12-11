<x-app-layout>
    <div class="max-w-5xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Status & Riwayat Pesanan</h1>

        @if(session('success'))
            <div class="mb-4 p-4 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        <div class="space-y-4">
            @forelse($pesanan as $order)
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex flex-wrap justify-between items-center border-b pb-3 mb-3 gap-2">
                        <div>
                            <span class="font-bold text-lg">{{ $order->kode_pesanan }}</span>
                            <span class="text-sm text-gray-500 ml-2">{{ $order->created_at?->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex gap-2">
                            <span class="px-3 py-1 rounded text-xs font-semibold bg-blue-100 text-blue-800 uppercase">
                                {{ $order->status }}
                            </span>
                            <span class="px-3 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-800 uppercase">
                                Bayar: {{ $order->pembayaran->status_bayar ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <p class="text-sm text-gray-700 mb-2"><strong>Alamat:</strong> {{ $order->alamat_pengiriman }}</p>
                    @if($order->kurir)
                        <p class="text-sm text-gray-700 mb-3"><strong>Kurir:</strong> {{ $order->kurir->name }}</p>
                    @endif

                    <ul class="divide-y text-sm mb-3">
                        @foreach($order->detailPesanan as $detail)
                            <li class="py-1.5 flex justify-between">
                                <span>{{ $detail->menu->nama_menu ?? $detail->menu->nama ?? 'Menu' }} x {{ $detail->jumlah }}</span>
                                <span>Rp {{ number_format($detail->harga * $detail->jumlah, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="text-right font-bold text-green-600">
                        Total: Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    Belum ada riwayat pesanan.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>