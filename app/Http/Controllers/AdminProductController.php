<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request)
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

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products', 'search', 'category'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'kategori' => ['required', 'in:game,android'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'link_akses' => [
                'required', 
                'url', 
                'regex:/^(https?:\/\/)?([a-z0-9-]+\.)*(github\.com|itch\.io|steampowered\.com|steamcommunity\.com)\/.+$/i'
            ],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'link_akses.regex' => 'Link akses harus berupa URL dari GitHub, Itch.io, atau Steam (contoh: https://github.com/username/repo, https://username.itch.io/game, atau https://store.steampowered.com/app/xxx).',
        ]);

        $data = $request->only(['nama_produk', 'deskripsi', 'kategori', 'harga_sewa', 'stok', 'link_akses']);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('products', 'public');
            $data['gambar'] = $path;
        }

        Produk::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Produk $product)
    {
        $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'kategori' => ['required', 'in:game,android'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'link_akses' => [
                'required', 
                'url', 
                'regex:/^(https?:\/\/)?([a-z0-9-]+\.)*(github\.com|itch\.io|steampowered\.com|steamcommunity\.com)\/.+$/i'
            ],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'link_akses.regex' => 'Link akses harus berupa URL dari GitHub, Itch.io, atau Steam (contoh: https://github.com/username/repo, https://username.itch.io/game, atau https://store.steampowered.com/app/xxx).',
        ]);

        $data = $request->only(['nama_produk', 'deskripsi', 'kategori', 'harga_sewa', 'stok', 'link_akses']);

        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }
            $path = $request->file('gambar')->store('products', 'public');
            $data['gambar'] = $path;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diubah.');
    }

    public function destroy(Produk $product)
    {
        // Protection: check if being rented (status 'Menunggu' or 'Disetujui')
        $isRented = DetailPeminjaman::where('product_id', $product->id)
            ->whereHas('peminjaman', function ($query) {
                $query->whereIn('status', ['Menunggu', 'Disetujui']);
            })->exists();

        if ($isRented) {
            return redirect()->route('admin.products.index')->with('error', 'Gagal menghapus! Produk "' . $product->nama_produk . '" saat ini sedang dalam proses penyewaan aktif.');
        }

        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
