<?php

namespace Database\Seeders;

use App\Models\KategoriMakanan;
use App\Models\MenuMakanan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@resto.com'],
            [
                'name' => 'Admin Resto',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'kurir@resto.com'],
            [
                'name' => 'Budi Kurir',
                'password' => Hash::make('password'),
                'role' => 'kurir',
            ]
        );

        // Kategori ala referensi
        $bento = KategoriMakanan::firstOrCreate(
            ['slug' => 'irodori-bento'],
            ['nama_kategori' => 'Irodori Bento']
        );

        $riceBowl = KategoriMakanan::firstOrCreate(
            ['slug' => 'rice-bowl-dan-nasi'],
            ['nama_kategori' => 'Rice Bowl & Nasi']
        );

        $ramenKuah = KategoriMakanan::firstOrCreate(
            ['slug' => 'hoka-ramen-dan-kuah'],
            ['nama_kategori' => 'Hoka Ramen & Kuah']
        );

        $sandoSnack = KategoriMakanan::firstOrCreate(
            ['slug' => 'katsu-sando-dan-snack'],
            ['nama_kategori' => 'Katsu Sando & Snack']
        );

        $friedChicken = KategoriMakanan::firstOrCreate(
            ['slug' => 'fried-chicken'],
            ['nama_kategori' => 'Fried Chicken']
        );

        $daftarMenu = [
            [
                'kategori_id' => $bento->id,
                'nama_menu'   => 'Irodori Bento 2',
                'deskripsi'   => 'Paket bento lengkap dengan pilihan lauk gurih, nasi hangat, dan pendamping segar.',
                'harga'       => 60455,
                'gambar'      => null,
            ],
            [
                'kategori_id' => $bento->id,
                'nama_menu'   => 'Irodori Bento 3',
                'deskripsi'   => 'Kombinasi hidangan khas Jepang siap saji dengan porsi pas untuk makan siang maupun malam.',
                'harga'       => 54091,
                'gambar'      => null,
            ],
            [
                'kategori_id' => $riceBowl->id,
                'nama_menu'   => 'Spicy Yakimeshi',
                'deskripsi'   => 'Nasi goreng gurih pedas dengan bumbu khas yang menggugah selera.',
                'harga'       => 10455,
                'gambar'      => null,
            ],
            [
                'kategori_id' => $ramenKuah->id,
                'nama_menu'   => 'Okayu Ni Tamago',
                'deskripsi'   => 'Bubur hangat lembut dengan telur yang menenangkan, cocok dinikmati kapan saja.',
                'harga'       => 10455,
                'gambar'      => null,
            ],
            [
                'kategori_id' => $sandoSnack->id,
                'nama_menu'   => 'Katsu Sando Crispy',
                'deskripsi'   => 'Roti lembut berisi katsu renyah dengan saus gurih yang praktis disantap.',
                'harga'       => 28000,
                'gambar'      => null,
            ],
            [
                'kategori_id' => $sandoSnack->id,
                'nama_menu'   => 'Gyoza Kawa Chips',
                'deskripsi'   => 'Camilan renyah gurih yang pas untuk teman santai atau tambahan menu.',
                'harga'       => 18500,
                'gambar'      => null,
            ],
            [
                'kategori_id' => $friedChicken->id,
                'nama_menu'   => 'Crispy Fried Chicken 1 Pcs',
                'deskripsi'   => 'Ayam goreng renyah di luar dan juicy di dalam dengan bumbu pilihan.',
                'harga'       => 19000,
                'gambar'      => null,
            ],
        ];

        foreach ($daftarMenu as $item) {
            MenuMakanan::firstOrCreate(
                ['nama_menu' => $item['nama_menu']],
                $item
            );
        }
    }
}