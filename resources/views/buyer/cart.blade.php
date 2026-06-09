@extends('layouts.app', ['title' => 'Keranjang Belanja - RAWRent'])

@section('content')
<div class="space-y-6 font-sans">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-zinc-900 tracking-tight font-display">Keranjang Belanja</h1>
        <p class="text-sm text-zinc-500">Verifikasi daftar sewa game/Android sebelum mengajukan peminjaman ke admin.</p>
    </div>

    @if($items->isEmpty())
        <!-- Empty Cart -->
        <div class="flat-card p-16 text-center text-zinc-400 max-w-2xl mx-auto mt-6 bg-white border border-zinc-200">
            <div class="h-16 w-16 bg-zinc-50 border border-zinc-200 rounded-2xl flex items-center justify-center text-zinc-400 mx-auto mb-6 shadow-inner">
                <i class="fa-solid fa-basket-shopping text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-zinc-800 mb-2 font-display">Keranjang Anda Kosong</h3>
            <p class="text-xs text-zinc-500 mb-6 font-sans">Anda belum menambahkan produk game atau android apa pun ke keranjang belanja.</p>
            <a href="{{ route('buyer.catalog') }}" class="btn-gradient inline-flex items-center px-6 py-3 text-xs font-bold uppercase tracking-wider shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2"></i> Buka Katalog Game
            </a>
        </div>
    @else
        <!-- Cart Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- Left Side: Items List -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($items as $item)
                    <div class="flat-card p-5 flex flex-col sm:flex-row items-center gap-4 bg-white border border-zinc-200 shadow-sm">
                        <!-- Product Cover Image -->
                        <div class="h-16 w-16 rounded-xl overflow-hidden bg-zinc-50 border border-zinc-200 flex-shrink-0 flex items-center justify-center">
                            @if($item->produk->gambar)
                                <img src="{{ asset('storage/' . $item->produk->gambar) }}" class="h-full w-full object-cover" alt="{{ $item->produk->nama_produk }}">
                            @else
                                @if($item->produk->kategori === 'game')
                                    <div class="w-full h-full bg-gradient-to-tr from-indigo-500/5 to-zinc-50 flex items-center justify-center text-indigo-400">
                                        <i class="fa-solid fa-gamepad text-xl"></i>
                                    </div>
                                @else
                                    <div class="w-full h-full bg-gradient-to-tr from-sky-500/5 to-zinc-50 flex items-center justify-center text-sky-400">
                                        <i class="fa-solid fa-android text-xl"></i>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <!-- Product info -->
                        <div class="flex-grow text-center sm:text-left truncate">
                            <h4 class="text-base font-bold text-zinc-900 tracking-tight truncate">{{ $item->produk->nama_produk }}</h4>
                            <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold text-brand-primary bg-brand-primary/10 border border-brand-primary/20 uppercase tracking-widest leading-none">
                                {{ $item->produk->kategori }} sector
                            </span>
                        </div>

                        <!-- Quantity Adjuster Form -->
                        <div class="flex-shrink-0">
                            <form action="{{ route('buyer.cart.update', $item->id) }}" method="POST" class="flex items-center gap-1.5 bg-zinc-50 px-2.5 py-1.5 rounded-xl border border-zinc-200">
                                @csrf
                                <input type="number" name="qty" value="{{ $item->qty }}" min="1" max="{{ $item->produk->stok }}"
                                    class="w-12 bg-transparent border-0 text-center text-xs font-bold text-zinc-900 focus:outline-none focus:ring-0 font-sans">
                                <button type="submit" class="text-[9px] font-extrabold uppercase tracking-widest bg-white text-zinc-700 hover:bg-brand-primary hover:text-white px-2.5 py-1 rounded-lg transition-all border border-zinc-250 shadow-sm cursor-pointer">
                                    Simpan
                                </button>
                            </form>
                            <p class="text-[9px] text-zinc-400 font-sans tracking-wide text-center mt-1.5 font-bold">Stok: {{ $item->produk->stok }} Unit</p>
                        </div>

                        <!-- Price summary & Delete -->
                        <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-4 sm:gap-1.5 w-full sm:w-auto border-t sm:border-t-0 border-zinc-100 pt-3 sm:pt-0">
                            <div class="sm:text-right">
                                <p class="text-[9px] text-zinc-400 font-bold uppercase tracking-widest">Harga Sewa</p>
                                <p class="text-base font-extrabold text-zinc-900 font-display">
                                    Rp {{ number_format($item->produk->harga_sewa * $item->qty, 0, ',', '.') }}
                                </p>
                            </div>
                            
                            <form action="{{ route('buyer.cart.delete', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-rose-500 hover:text-rose-600 hover:bg-rose-500/10 rounded-xl transition-all" title="Hapus dari keranjang" onclick="return confirm('Keluarkan item dari keranjang?')">
                                    <i class="fa-solid fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Right Side: Order Summary Card -->
            <div class="flat-card p-6 space-y-6 bg-white border border-zinc-200 shadow-md">
                <h3 class="text-base font-bold text-zinc-900 uppercase tracking-wider pb-3 border-b border-zinc-100 font-display">Ringkasan Peminjaman</h3>
                
                <div class="space-y-3 font-sans text-xs tracking-wide font-medium text-zinc-500">
                    <div class="flex items-center justify-between">
                        <span>Total Items</span>
                        <span class="font-bold text-zinc-800 font-display">{{ $items->sum('qty') }} Unit</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Masa Kontrak Sewa</span>
                        <span class="font-bold text-zinc-800 font-display">1 Minggu (7 Hari)</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Tipe Pengiriman</span>
                        <span class="font-bold text-brand-secondary uppercase tracking-widest text-[9px]">Tautan Unduhan Aman</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-zinc-100 flex items-end justify-between">
                    <div>
                        <p class="text-[9px] text-zinc-400 font-bold uppercase tracking-widest">Total Tagihan</p>
                        <p class="text-2xl font-black text-zinc-900 mt-1.5 font-display">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <!-- Checkout Form -->
                <form action="{{ route('buyer.cart.checkout') }}" method="POST" class="pt-2">
                    @csrf
                    <button type="submit"
                        class="btn-gradient w-full flex justify-center items-center py-3.5 px-4 text-xs font-bold uppercase tracking-wider gap-2 shadow-md">
                        <i class="fa-solid fa-circle-check text-sm"></i> Ajukan Peminjaman
                    </button>
                </form>

                <p class="text-[9px] text-zinc-450 leading-relaxed text-center font-sans">
                    * Berkas sewa dapat diunduh langsung di tab "Sewa Saya" setelah permohonan disetujui administrator.
                </p>
            </div>

        </div>
    @endif
</div>
@endsection
