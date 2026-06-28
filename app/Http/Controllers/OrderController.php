<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query();

        if (auth()->user()->role === 'produksi') {
            $query->whereIn('status_paling_akhir', ['Antrean', 'Produksi', 'Siap Kirim']);
        } elseif (auth()->user()->role === 'logistik') {
            $query->whereIn('status_paling_akhir', ['Siap Kirim', 'Pengiriman', 'Pemasangan']);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_invoice', 'like', "%{$search}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('nama_produk', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_paling_akhir', $request->status);
        }

        if ($request->filled('deadline_filter')) {
            $today = Carbon::now()->startOfDay();
            if ($request->deadline_filter === 'kritis') {
                $query->where('deadline', '<=', $today->copy()->addDay())
                    ->whereNotIn('status_paling_akhir', ['Selesai', 'Batal']);
            } elseif ($request->deadline_filter === 'warning') {
                $query->where('deadline', '<=', $today->copy()->addDays(3))
                    ->where('deadline', '>', $today->copy()->addDay())
                    ->whereNotIn('status_paling_akhir', ['Selesai', 'Batal']);
            }
        }

        $orders = $query->orderByRaw("CASE
                WHEN status_paling_akhir NOT IN ('Selesai','Batal') THEN 0
                ELSE 1
            END")
            ->orderBy('deadline', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $this->adminOnly();

        return view('order.create');
    }

    public function store(Request $request)
    {
        $this->adminOnly();

        $validated = $request->validate([
            'no_invoice' => 'required|string|unique:orders,no_invoice|max:50',
            'nama_pelanggan' => 'required|string|max:150',
            'telepon' => 'nullable|string|max:20',
            'nama_produk' => 'required|string|max:150',
            'jenis_bahan' => 'nullable|string|max:100',
            'ukuran' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'finishing' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:1000',
            'harga_satuan' => 'nullable|numeric|min:0',
            'uang_muka' => 'nullable|numeric|min:0',
            'tanggal_masuk' => 'nullable|date',
            'deadline' => 'required|date',
            'status' => 'nullable|string|in:Antrean,Produksi,Siap Kirim,Pengiriman,Pemasangan,Selesai,Pending,Batal',
        ]);

        $validated['status_paling_akhir'] = $validated['status'] ?? 'Antrean';
        unset($validated['status']);

        $order = Order::create($validated);

        $order->statuses()->create([
            'status' => $order->status_paling_akhir,
            'catatan' => 'Pesanan dibuat oleh admin.',
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', "Pesanan {$order->no_invoice} berhasil ditambahkan.");
    }

    public function edit(Order $order)
    {
        $this->adminOnly();

        return view('order.form', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $this->adminOnly();

        $validated = $request->validate([
            'no_invoice' => "required|string|unique:orders,no_invoice,{$order->id}|max:50",
            'nama_pelanggan' => 'required|string|max:150',
            'telepon' => 'nullable|string|max:20',
            'nama_produk' => 'required|string|max:150',
            'jenis_bahan' => 'nullable|string|max:100',
            'ukuran' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'finishing' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:1000',
            'harga_satuan' => 'nullable|numeric|min:0',
            'uang_muka' => 'nullable|numeric|min:0',
            'tanggal_masuk' => 'nullable|date',
            'deadline' => 'required|date',
        ]);

        $order->update($validated);

        return redirect()->route('dashboard')
            ->with('success', "Pesanan {$order->no_invoice} berhasil diperbarui.");
    }

    public function manage(Order $order)
    {
        $this->adminOnly();

        return view('order.manage', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $request->validate([
                'status' => 'required|in:Antrean,Produksi,Siap Kirim,Pengiriman,Pemasangan,Selesai Dipasang,Diterima,Selesai,Pending,Batal',
                'catatan' => 'nullable|string|max:500',
            ]);
        } else {
            $request->validate([
                'status' => 'required|in:Antrean,Produksi,Siap Kirim,Pengiriman,Pemasangan,Selesai Dipasang,Diterima,Selesai,Batal',
                'catatan' => 'nullable|string|max:500',
            ]);
        }

        $order->update(['status_paling_akhir' => $request->status]);

        $order->statuses()->create([
            'status' => $request->status,
            'catatan' => $request->catatan ?? 'Status diperbarui.',
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('order.index')
            ->with('success', "Status pesanan {$order->no_invoice} diubah ke \"{$request->status}\".");
    }

    public function track(Order $order)
    {
        $statuses = $order->statuses()->with('user')->orderBy('created_at', 'asc')->get();

        return view('order.track', compact('order', 'statuses'));
    }

    public function destroy(Order $order)
    {
        $this->adminOnly();
        $invoice = $order->no_invoice;
        $order->delete();

        return redirect()->route('dashboard')
            ->with('success', "Pesanan {$invoice} berhasil dihapus.");
    }

    private function adminOnly()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat melakukan tindakan ini.');
        }
    }
}
