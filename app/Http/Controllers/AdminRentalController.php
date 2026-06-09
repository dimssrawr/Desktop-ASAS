<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminRentalController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->input('status');

        $query = Peminjaman::with(['user', 'details.produk'])->latest();

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        $rentals = $query->paginate(15)->withQueryString();

        return view('admin.rentals.index', compact('rentals', 'statusFilter'));
    }

    public function approve(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'Menunggu') {
            return redirect()->route('admin.rentals.index')->with('error', 'Status peminjaman ini bukan Menunggu.');
        }

        $details = $peminjaman->details()->with('produk')->get();

        // 1. Verify stock availability for all products in this request
        foreach ($details as $detail) {
            $product = $detail->produk;
            if ($product->stok < $detail->qty) {
                return redirect()->route('admin.rentals.index')->with('error', 'Gagal menyetujui! Stok untuk "' . $product->nama_produk . '" tidak mencukupi (Tersedia: ' . $product->stok . ', Diminta: ' . $detail->qty . ').');
            }
        }

        // 2. Decrement stock
        foreach ($details as $detail) {
            $product = $detail->produk;
            $product->decrement('stok', $detail->qty);
        }

        // 3. Update Peminjaman details
        $peminjaman->update([
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'Disetujui',
        ]);

        return redirect()->route('admin.rentals.index')->with('success', 'Peminjaman berhasil disetujui! Link unduhan untuk user sekarang aktif selama 7 hari.');
    }

    public function reject(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'Menunggu') {
            return redirect()->route('admin.rentals.index')->with('error', 'Status peminjaman ini bukan Menunggu.');
        }

        $peminjaman->update([
            'status' => 'Ditolak',
        ]);

        return redirect()->route('admin.rentals.index')->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function report(Request $request)
    {
        $status = $request->input('status');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Peminjaman::with(['user', 'details.produk'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($startDate) {
            $query->whereDate('tanggal_pinjam', '>=', Carbon::parse($startDate));
        }

        if ($endDate) {
            $query->whereDate('tanggal_pinjam', '<=', Carbon::parse($endDate));
        }

        $rentals = $query->get();

        // Calculate total revenue from Approved or Completed rentals
        $totalRevenue = 0;
        foreach ($rentals as $rental) {
            if (in_array($rental->status, ['Disetujui', 'Selesai'])) {
                foreach ($rental->details as $detail) {
                    $totalRevenue += $detail->harga_sewa * $detail->qty;
                }
            }
        }

        return view('admin.reports.index', compact('rentals', 'status', 'startDate', 'endDate', 'totalRevenue'));
    }
}
