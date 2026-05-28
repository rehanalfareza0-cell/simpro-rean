<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobTrack extends Model
{
    use HasFactory;

    protected $table = 'job_tracks';

    protected $fillable = [
        'order_id',
        'aktivitas',
        'diubah_oleh'
    ];

    /**
     * Relasi balik ke model Order (Setiap log riwayat dimiliki oleh satu Order)
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}