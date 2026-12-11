<?php

namespace App\Http\Controllers;

use App\Models\KategoriMakanan;
use App\Models\MenuMakanan;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $kategori = KategoriMakanan::all();

        $menu = MenuMakanan::with('kategori')
            ->when($request->kategori_id, function ($q) use ($request) {
                $q->where('kategori_id', $request->kategori_id);
            })
            ->when($request->cari, function ($q) use ($request) {
                $q->where('nama_menu', 'like', '%' . $request->cari . '%');
            })
            ->latest()
            ->get();

        return view('menu.index', compact('menu', 'kategori'));
    }

    public function show(MenuMakanan $menu)
    {
        $menu->load('kategori');
        return view('menu.show', compact('menu'));
    }
}