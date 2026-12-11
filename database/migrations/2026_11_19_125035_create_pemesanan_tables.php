
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan');
            $table->foreignId('user_id')->nullable()
                  ->constrained('users')->nullOnDelete();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('nomor_telepon', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('kategori_makanan', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori', 50);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('menu_makanan', function (Blueprint $table) {
            $table->id('id_menu');
            $table->foreignId('id_kategori')
                  ->constrained('kategori_makanan', 'id_kategori')
                  ->cascadeOnDelete();
            $table->string('nama_menu', 100);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->integer('stok')->default(0);
            $table->string('gambar')->nullable();
            $table->enum('status_menu', ['Tersedia', 'Habis'])
                  ->default('Tersedia');
            $table->timestamps();
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_pelanggan')
                  ->constrained('pelanggan', 'id_pelanggan')
                  ->cascadeOnDelete();
            $table->timestamp('tanggal_pesanan')->useCurrent();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->string('metode_pembayaran', 50)->nullable();
            $table->text('alamat_pengiriman');
            $table->enum('status_pesanan', [
                'Menunggu',
                'Diproses',
                'Dikirim',
                'Selesai',
                'Dibatalkan'
            ])->default('Menunggu');
            $table->timestamps();
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_pesanan')
                  ->constrained('pesanan', 'id_pesanan')
                  ->cascadeOnDelete();
            $table->foreignId('id_menu')
                  ->constrained('menu_makanan', 'id_menu');
            $table->integer('jumlah');
            $table->decimal('harga', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_pesanan')
                  ->unique()
                  ->constrained('pesanan', 'id_pesanan')
                  ->cascadeOnDelete();
            $table->timestamp('tanggal_pembayaran')->nullable();
            $table->decimal('jumlah_pembayaran', 12, 2);
            $table->string('metode_pembayaran', 50);
            $table->enum('status_pembayaran', [
                'Belum Dibayar',
                'Menunggu',
                'Lunas',
                'Gagal'
            ])->default('Belum Dibayar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('menu_makanan');
        Schema::dropIfExists('kategori_makanan');
        Schema::dropIfExists('pelanggan');
    }
};
