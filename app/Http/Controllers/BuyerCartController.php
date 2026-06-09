<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Produk;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;

class BuyerCartController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        $items = $cart->items()->with('produk')->get();
        $total = $items->sum(fn($item) => $item->produk->harga_sewa * $item->qty);

        return view('buyer.cart', compact('items', 'total'));
    }

    public function add(Request $request, Produk $product)
    {
        // Check if product has stock
        if ($product->stok < 1) {
            return back()->with('error', 'Produk "' . $product->nama_produk . '" sedang habis stok.');
        }

        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        $currentQty = $cartItem ? $cartItem->qty : 0;
        $newQty = $currentQty + 1;

        if ($newQty > $product->stok) {
            return back()->with('error', 'Gagal menambahkan! Stok produk "' . $product->nama_produk . '" yang tersedia hanya ' . $product->stok . '.');
        }

        if ($cartItem) {
            $cartItem->update(['qty' => $newQty]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'qty' => 1
            ]);
        }

        return back()->with('success', 'Produk "' . $product->nama_produk . '" berhasil ditambahkan ke keranjang belanja.');
    }

    public function update(Request $request, CartItem $item)
    {
        $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $product = $item->produk;

        if ($request->qty > $product->stok) {
            return back()->with('error', 'Gagal mengubah jumlah! Stok produk "' . $product->nama_produk . '" yang tersedia hanya ' . $product->stok . '.');
        }

        $item->update(['qty' => $request->qty]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function delete(CartItem $item)
    {
        $item->delete();
        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    public function checkout()
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if (!$cart || $cart->items()->count() === 0) {
            return redirect()->route('buyer.cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $items = $cart->items()->with('produk')->get();

        // 1. Verify stock for all items
        foreach ($items as $item) {
            if ($item->qty > $item->produk->stok) {
                return redirect()->route('buyer.cart.index')->with('error', 'Stok untuk "' . $item->produk->nama_produk . '" tidak mencukupi (Tersedia: ' . $item->produk->stok . ', Keranjang Anda: ' . $item->qty . '). Silakan sesuaikan jumlah.');
            }
        }

        // 2. Create Peminjaman
        $peminjaman = Peminjaman::create([
            'user_id' => auth()->id(),
            'status' => 'Menunggu',
            'tanggal_pinjam' => null,
            'tanggal_kembali' => null,
        ]);

        // 3. Create Detail Peminjaman
        foreach ($items as $item) {
            DetailPeminjaman::create([
                'peminjaman_id' => $peminjaman->id,
                'product_id' => $item->product_id,
                'harga_sewa' => $item->produk->harga_sewa,
                'qty' => $item->qty,
            ]);
        }

        // 4. Empty Cart
        $cart->items()->delete();

        return redirect()->route('buyer.rentals.index')->with('success', 'Pengajuan peminjaman berhasil diajukan! Menunggu konfirmasi admin.');
    }
}
