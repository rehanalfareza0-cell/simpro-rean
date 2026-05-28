<?php
// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'no_invoice', 'nama_pelanggan', 'telepon',
        'nama_produk', 'jenis_bahan', 'ukuran', 'jumlah', 'finishing', 'keterangan',
        'harga_satuan', 'uang_muka',
        'tanggal_masuk', 'deadline',
        'status_paling_akhir',
    ];

    protected $casts = [
        'deadline'      => 'date',
        'tanggal_masuk' => 'date',
        'harga_satuan'  => 'decimal:2',
        'uang_muka'     => 'decimal:2',
    ];

    public function statuses()
    {
        return $this->hasMany(OrderStatus::class)->orderBy('created_at', 'desc');
    }

    public function getTotalHargaAttribute(): float
    {
        return (float)($this->harga_satuan ?? 0) * $this->jumlah;
    }

    public function getSisaBayarAttribute(): float
    {
        return $this->total_harga - (float)($this->uang_muka ?? 0);
    }
}