<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $rekapRaw = Order::whereIn('status_paling_akhir', ['Selesai', 'Batal'])
            ->orderBy('updated_at', 'desc')
            ->get();

        $rekapBulanan = [];
        foreach ($rekapRaw as $order) {
            $key = Carbon::parse($order->updated_at)->format('Y-m');
            if (! isset($rekapBulanan[$key])) {
                $rekapBulanan[$key] = ['pesanan' => []];
            }
            $rekapBulanan[$key]['pesanan'][] = $order;
        }

        return view('rekap', compact('rekapBulanan'));
    }
}
