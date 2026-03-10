<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('alamat');
            $table->decimal('ukuran_pakaian', 8, 2);
            $table->unsignedBigInteger('jenis_layanan'); // Kunci asing ke tabel jenis_layanan
            $table->unsignedBigInteger('jenis_pembayaran');
            $table->dateTime('tgl_order');
            $table->dateTime('tgl_selesai')->nullable();
            $table->string('status_pembayaran')->default('Belum Lunas');
            $table->decimal('total_kg_pakaian', 10, 2)->nullable();
            $table->decimal('total_harga', 10, 2)->nullable();
            $table->string('status')->default('baru');
            $table->timestamps();
    
            // Menambahkan constraint foreign key dengan opsi onDelete('cascade')
            $table->foreign('jenis_layanan')
                  ->references('id')->on('service')
                  ->onDelete('cascade');
    
            $table->foreign('jenis_pembayaran')
                  ->references('id')->on('pembayaran')
                  ->onDelete('cascade');
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
