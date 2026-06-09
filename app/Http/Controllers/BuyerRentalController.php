<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class BuyerRentalController extends Controller
{
    public function catalog(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $query = Produk::query();

        if ($search) {
            $query->where('nama_produk', 'like', '%' . $search . '%');
        }

        if ($category) {
            $query->where('kategori', $category);
        }

        $products = $query->latest()->paginate(9)->withQueryString();

        return view('buyer.catalog', compact('products', 'search', 'category'));
    }

    public function rentals()
    {
        $rentals = Peminjaman::where('user_id', auth()->id())
            ->with(['details.produk'])
            ->latest()
            ->get();

        return view('buyer.rentals', compact('rentals'));
    }

    public function download(Peminjaman $peminjaman, Produk $product)
    {
        // Guard 1: Must be owned by current user
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403, 'Akses tidak sah.');
        }

        // Guard 2: Product must exist in the rental details
        $hasProduct = $peminjaman->details()->where('product_id', $product->id)->exists();
        if (!$hasProduct) {
            abort(404, 'Produk tidak ditemukan dalam peminjaman ini.');
        }

        // Guard 3: Status must be approved (Disetujui)
        if ($peminjaman->status !== 'Disetujui') {
            return redirect()->route('buyer.rentals.index')->with('error', 'Akses download ditolak. Peminjaman Anda belum disetujui.');
        }

        // Guard 4: Expiration date check
        if (now()->greaterThan($peminjaman->tanggal_kembali)) {
            return redirect()->route('buyer.rentals.index')->with('error', 'Akses download ditolak. Masa sewa produk ini telah habis.');
        }

        // All guards pass, redirect to actual url
        return redirect()->away($product->link_akses);
    }
}
