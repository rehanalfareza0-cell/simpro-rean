<?php

namespace App\Http\Controllers;

use App\Models\JobTrack;
use App\Models\Order;
use App\Models\Production;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function edit($order)
    {
        // Admin dan produksi boleh akses
        if (! in_array(auth()->user()->role, ['admin', 'produksi'])) {
            abort(403, 'Tidak memiliki akses.');
        }

        $order = Order::findOrFail($order);

        $production = Production::firstOrCreate(
            ['order_id' => $order->id],
            ['status_produksi' => 'Antrean', 'catatan_produksi' => null]
        );

        return view('production.edit', compact('order', 'production'));
    }

    public function update(Request $request, $order)
    {
        if (! in_array(auth()->user()->role, ['admin', 'produksi'])) {
            abort(403);
        }

        $request->validate([
            'status_produksi' => 'required|in:Antrean,Cetak,Finishing,Selesai,Selesai Dipasang,Diterima,Batal',
            'catatan_produksi' => 'nullable|string|max:500',
        ]);

        $order = Order::findOrFail($order);

        $production = Production::firstOrCreate(
            ['order_id' => $order->id],
            ['status_produksi' => 'Antrean']
        );

        $production->update([
            'status_produksi' => $request->status_produksi,
            'catatan_produksi' => $request->catatan_produksi,
        ]);

        // Sinkronisasi status_paling_akhir di tabel orders
        $statusMap = [
            'Selesai' => 'Siap Kirim',
            'Selesai Dipasang' => 'Selesai',
            'Diterima' => 'Selesai',
            'Batal' => 'Batal',
        ];

        $statusOrder = $statusMap[$request->status_produksi] ?? 'Produksi';
        $order->update(['status_paling_akhir' => $statusOrder]);

        $aktivitas = 'Status workshop: '.$request->status_produksi;
        if ($request->catatan_produksi) {
            $aktivitas .= ' — '.$request->catatan_produksi;
        }

        JobTrack::create([
            'order_id' => $order->id,
            'aktivitas' => $aktivitas,
            'diubah_oleh' => auth()->user()->name,
        ]);

        return redirect()->route('production.edit', $order->id)
            ->with('success', 'Progress produksi berhasil diperbarui!');
    }
}
