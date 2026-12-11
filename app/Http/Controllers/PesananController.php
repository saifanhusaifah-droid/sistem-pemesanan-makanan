<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\MenuMakanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    public function keranjang()
    {
        $keranjang = session()->get('keranjang', []);
        $total = collect($keranjang)->sum(function ($item) {
            return ($item['harga'] ?? 0) * ($item['jumlah'] ?? 1);
        });

        return view('pesanan.keranjang', compact('keranjang', 'total'));
    }

    public function tambahKeranjang(Request $request, MenuMakanan $menu)
    {
        $jumlah = max(1, (int) ($request->jumlah ?? 1));
        $keranjang = session()->get('keranjang', []);

        $namaMenu = $menu->nama_menu ?? $menu->nama ?? $menu->name ?? 'Menu';
        $hargaMenu = $menu->harga ?? $menu->price ?? 0;
        $gambarMenu = $menu->gambar ?? $menu->image ?? null;

        if (isset($keranjang[$menu->id])) {
            $keranjang[$menu->id]['jumlah'] += $jumlah;
        } else {
            $keranjang[$menu->id] = [
                'menu_id'   => $menu->id,
                'nama_menu' => $namaMenu,
                'harga'     => $hargaMenu,
                'gambar'    => $gambarMenu,
                'jumlah'    => $jumlah,
            ];
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('pesanan.keranjang')->with('success', 'Menu ditambahkan ke keranjang.');
    }

    public function hapusKeranjang($menuId)
    {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$menuId]);
        session()->put('keranjang', $keranjang);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => 'required|string',
            'metode_pembayaran' => 'required|in:cod,transfer',
            'bukti_bayar'       => 'nullable|image|max:2048',
        ]);

        $keranjang = session()->get('keranjang', []);
        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        DB::transaction(function () use ($request, $keranjang) {
            $totalHarga = collect($keranjang)->sum(function ($item) {
                return ($item['harga'] ?? 0) * ($item['jumlah'] ?? 1);
            });

            $pesanan = Pesanan::create([
                'kode_pesanan'      => 'PSN-' . strtoupper(Str::random(8)),
                'pelanggan_id'      => auth()->id(),
                'total_harga'       => $totalHarga,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'status'            => 'menunggu',
            ]);

            foreach ($keranjang as $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id'    => $item['menu_id'],
                    'jumlah'     => $item['jumlah'],
                    'harga'      => $item['harga'],
                ]);
            }

            $buktiPath = $request->hasFile('bukti_bayar')
                ? $request->file('bukti_bayar')->store('bukti_bayar', 'public')
                : null;

            Pembayaran::create([
                'pesanan_id'   => $pesanan->id,
                'metode'       => $request->metode_pembayaran,
                'status_bayar' => 'belum_bayar',
                'bukti_bayar'  => $buktiPath,
            ]);

            session()->forget('keranjang');
        });

        return redirect()->route('pesanan.riwayat')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function riwayat()
    {
        $pesanan = Pesanan::with(['detailPesanan.menu', 'pembayaran', 'kurir'])
            ->where('pelanggan_id', auth()->id())
            ->latest()
            ->get();

        return view('pesanan.riwayat', compact('pesanan'));
    }
}