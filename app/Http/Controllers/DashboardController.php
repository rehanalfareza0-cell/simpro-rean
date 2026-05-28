<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $allOrders = Order::select('status_paling_akhir')->get();

        // Data grafik: 12 bulan terakhir
        $grafikData = [];
        for ($i = 11; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $grafikData[] = [
                'label' => $bulan->isoFormat('MMM YY'),
                'total' => Order::whereYear('created_at', $bulan->year)
                    ->whereMonth('created_at', $bulan->month)
                    ->count(),
                'selesai' => Order::whereYear('created_at', $bulan->year)
                    ->whereMonth('created_at', $bulan->month)
                    ->where('status_paling_akhir', 'Selesai')
                    ->count(),
            ];
        }

        return view('dashboard', compact('allOrders', 'grafikData'));
    }

    public function checkUpdate(): JsonResponse
    {
        $total = Order::count();
        $lastUpdated = Order::latest('updated_at')->value('updated_at');

        return response()->json([
            'total' => $total,
            'last_updated' => $lastUpdated,
        ]);
    }
}
