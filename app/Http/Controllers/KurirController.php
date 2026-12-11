<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class KurirController extends Controller
{
    public function index()
    {
        $pengiriman = Pesanan::with(['pelanggan.pelanggan', 'detailPesanan.menu', 'pembayaran'])
            ->where('kurir_id', auth()->id())
            ->whereIn('status', ['diproses', 'dikirim', 'selesai'])
            ->latest()
            ->get();

        return view('kurir.index', compact('pengiriman'));
    }

    public function updatePengiriman(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->kurir_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:dikirim,selesai',
        ]);

        $pesanan->update(['status' => $request->status]);

        if ($request->status === 'selesai' && optional($pesanan->pembayaran)->metode === 'cod') {
            $pesanan->pembayaran->update([
                'status_bayar' => 'lunas',
                'dibayar_pada' => now(),
            ]);
        }

        return back()->with('success', 'Status pengiriman diperbarui.');
    }
}