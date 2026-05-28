<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice', 50)->unique();
            $table->string('nama_pelanggan', 150);
            $table->string('telepon', 20)->nullable();
            $table->string('nama_produk', 150);
            $table->string('jenis_bahan', 100)->nullable();
            $table->string('ukuran', 100)->nullable();
            $table->integer('jumlah')->default(1);
            $table->string('finishing', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->decimal('harga_satuan', 15, 2)->nullable();
            $table->decimal('uang_muka', 15, 2)->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->date('deadline');
            $table->string('status_paling_akhir', 50)->default('Antrean');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('order_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('status', 50);
            $table->text('catatan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_statuses');
        Schema::dropIfExists('orders');
    }
};