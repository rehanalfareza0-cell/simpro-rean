<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\JobTrack;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    // Menampilkan halaman utama dashboard dengan semua data pesanan
    public function index()
    {
        // Mengambil semua data order diurutkan berdasarkan deadline terdekat
        $orders = Order::orderBy('deadline', 'asc')->get();
        return view('dashboard', compact('orders'));
    }

    // Menampilkan riwayat proses pengerjaan (Log/Timeline)
    public function trackDetail($id)
    {
        $order = Order::findOrFail($id);
        
        // Mengambil semua log aktivitas untuk pesanan ini dari yang terbaru
        $tracks = JobTrack::where('order_id', $id)->orderBy('created_at', 'desc')->get();

        return view('order.track', compact('order', 'tracks'));
    }
}