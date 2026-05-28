<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $table = 'productions';

    protected $fillable = [
        'order_id',
        'status_produksi',
        'catatan_produksi'
    ];

    /**
     * Relasi balik ke model Order (Setiap status produksi dimiliki oleh satu Order)
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}