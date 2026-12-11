<?php

namespace App\Http\Controllers;

use App\Models\KategoriMakanan;
use App\Models\MenuMakanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $menu = MenuMakanan::with('kategori')->latest()->get();
        $kategori = KategoriMakanan::latest()->get();
        $pesanan = Pesanan::with(['pelanggan', 'kurir', 'detailPesanan.menu', 'pembayaran'])->latest()->get();
        $kurir = User::where('role', 'kurir')->get();

        return view('admin.dashboard', compact('menu', 'kategori', 'pesanan', 'kurir'));
    }

    public function simpanKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_makanan,nama_kategori',
        ]);

        KategoriMakanan::create([
            'nama_kategori' => $request->nama_kategori,
            'slug'          => Str::slug($request->nama_kategori),
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function hapusKategori(KategoriMakanan $kategori)
    {
        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function simpanMenu(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori_makanan,id',
            'nama_menu'   => 'required|string|max:150',
            'deskripsi'   => 'required|string',
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        }

        MenuMakanan::create($data);

        return back()->with('success', 'Menu makanan berhasil ditambahkan.');
    }

    public function updateMenu(Request $request, MenuMakanan $menu)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori_makanan,id',
            'nama_menu'   => 'required|string|max:150',
            'deskripsi'   => 'required|string',
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        }

        $menu->update($data);

        return back()->with('success', 'Menu makanan berhasil diperbarui.');
    }

    public function hapusMenu(MenuMakanan $menu)
    {
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return back()->with('success', 'Menu makanan berhasil dihapus.');
    }

    public function updateStatusPesanan(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status'   => 'required|in:menunggu,diproses,dikirim,selesai,dibatalkan',
            'kurir_id' => 'nullable|exists:users,id',
        ]);

        $pesanan->update([
            'status'   => $request->status,
            'kurir_id' => $request->kurir_id ?? $pesanan->kurir_id,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function updatePembayaran(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status_bayar' => 'required|in:belum_bayar,lunas,gagal',
        ]);

        $pesanan->pembayaran()->update([
            'status_bayar' => $request->status_bayar,
            'dibayar_pada' => $request->status_bayar === 'lunas' ? now() : null,
        ]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}