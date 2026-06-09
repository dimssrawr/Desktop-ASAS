@extends('layouts.app', ['title' => 'Katalog Penyewaan - RAWRent'])

@section('content')
<div class="space-y-8 font-sans">
    <!-- Hero Header Banner (Clean Premium Start-up style) -->
    <div class="flat-card p-8 sm:p-12 relative overflow-hidden bg-gradient-to-br from-white via-white to-indigo-50/20 border border-zinc-200">
        <div class="absolute right-0 top-0 h-64 w-64 bg-indigo-500/5 rounded-full blur-[120px] -mr-16 -mt-16"></div>
        <div class="absolute left-1/3 bottom-0 h-48 w-48 bg-sky-500/5 rounded-full blur-[120px] -ml-16 -mb-16"></div>
        
        <div class="relative z-10 max-w-3xl">
            <span class="inline-flex px-3.5 py-1 rounded-full text-[10px] font-extrabold bg-brand-primary/10 text-brand-primary border border-brand-primary/20 mb-4 uppercase tracking-widest">
                Premium Store
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-zinc-900 tracking-tight leading-none mb-4 font-display">
                Sewa Aplikasi Game & <span class="bg-gradient-to-r from-brand-secondary to-brand-primary bg-clip-text text-transparent">Android Online</span>
            </h1>
            <p class="text-sm sm:text-base text-zinc-500 font-medium leading-relaxed font-sans">
                Dapatkan akses tautan unduhan program orisinal premium selama 7 hari penuh setelah pengajuan Anda disetujui oleh admin. Cepat, murah, dan aman.
            </p>
        </div>
    </div>

    <!-- Search and Filters Section -->
    <div class="flat-card p-4 flex flex-col md:flex-row gap-4 items-center justify-between border border-zinc-200">
        <form action="{{ route('buyer.catalog') }}" method="GET" class="w-full flex flex-col md:flex-row gap-3">
            <!-- Search Text -->
            <div class="flex-grow relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}"
                    class="premium-input block w-full pl-11 pr-4 py-3 text-sm placeholder-zinc-400"
                    placeholder="Cari game PC atau aplikasi android...">
            </div>

            <!-- Category Filter Select -->
            <div class="w-full md:w-56">
                <select name="category" onchange="this.form.submit()"
                    class="premium-input block w-full px-3.5 py-3 text-sm uppercase font-bold tracking-wider">
                    <option value="">Semua Kategori</option>
                    <option value="game" {{ $category === 'game' ? 'selected' : '' }}>Game PC</option>
                    <option value="android" {{ $category === 'android' ? 'selected' : '' }}>Android</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit" class="btn-outline px-6 py-3 text-xs font-bold uppercase tracking-wider">
                    Cari
                </button>
                @if($search || $category)
                    <a href="{{ route('buyer.catalog') }}" class="btn-outline px-4 py-3 text-xs font-bold uppercase tracking-wider text-rose-600 hover:text-rose-500 hover:bg-rose-500/5 hover:border-rose-500/20 text-center transition-all">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($products as $product)
            <div class="premium-card overflow-hidden flex flex-col group shadow-md rounded-[20px] bg-white border border-zinc-200">
                <!-- Cover Image Area -->
                <div class="h-52 w-full bg-zinc-50 relative border-b border-zinc-100 flex items-center justify-center overflow-hidden">
                    @if($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $product->nama_produk }}">
                    @else
                        @if($product->kategori === 'game')
                            <div class="w-full h-full bg-gradient-to-br from-indigo-500/5 to-zinc-50 flex items-center justify-center text-indigo-400">
                                <i class="fa-solid fa-gamepad text-5xl"></i>
                            </div>
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-sky-500/5 to-zinc-50 flex items-center justify-center text-sky-400">
                                <i class="fa-solid fa-android text-5xl"></i>
                            </div>
                        @endif
                    @endif

                    <!-- Category Badge -->
                    <div class="absolute top-4 left-4">
                        @if($product->kategori === 'game')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-indigo-600 text-white shadow-sm">
                                <i class="fa-solid fa-gamepad"></i> Game PC
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-sky-500 text-zinc-950 shadow-sm">
                                <i class="fa-solid fa-android"></i> Android
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Product Body Details -->
                <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <h3 class="text-lg font-bold text-zinc-900 leading-tight truncate group-hover:text-brand-primary transition-colors" title="{{ $product->nama_produk }}">
                            {{ $product->nama_produk }}
                        </h3>
                        <p class="text-xs text-zinc-500 leading-relaxed line-clamp-3 font-medium font-sans">
                            {{ $product->deskripsi ?? 'Tidak ada catatan deskripsi untuk produk ini.' }}
                        </p>
                    </div>

                    <!-- Pricing, Stock and Cart Button -->
                    <div class="space-y-4 pt-3.5 border-t border-zinc-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[9px] text-zinc-400 font-bold uppercase tracking-widest leading-none">Harga Sewa / Minggu</p>
                                <p class="text-lg font-extrabold text-zinc-900 mt-1.5 font-display">
                                    Rp {{ number_format($product->harga_sewa, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9px] text-zinc-400 font-bold uppercase tracking-widest leading-none">Stok Tersedia</p>
                                @if($product->stok > 0)
                                    <p class="text-xs font-bold text-emerald-600 mt-1.5 bg-emerald-500/10 px-2.5 py-0.5 rounded-full border border-emerald-500/20 inline-block">
                                        {{ $product->stok }} Unit
                                    </p>
                                @else
                                    <p class="text-xs font-bold text-rose-600 mt-1.5 bg-rose-500/10 px-2.5 py-0.5 rounded-full border border-rose-500/20 inline-block">
                                        Habis
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Add to Cart Action -->
                        @if($product->stok > 0)
                            <form action="{{ route('buyer.cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="btn-gradient w-full py-3 px-4 text-xs font-bold uppercase tracking-wider flex justify-center items-center gap-2 shadow-sm">
                                    <i class="fa-solid fa-cart-plus text-xs"></i> Sewa Sekarang
                                </button>
                            </form>
                        @else
                            <button disabled
                                class="w-full py-3 px-4 text-xs font-bold uppercase tracking-wider bg-zinc-100 text-zinc-400 border border-zinc-200 cursor-not-allowed text-center">
                                <i class="fa-solid fa-ban mr-1.5"></i> Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full premium-card p-16 text-center text-zinc-400 border-dashed bg-white border border-zinc-200">
                <i class="fa-solid fa-box-open text-5xl mb-4 block text-zinc-300"></i>
                <p class="text-sm font-semibold uppercase tracking-wider font-display text-zinc-700">Tidak ada produk sewa ditemukan.</p>
                <a href="{{ route('buyer.catalog') }}" class="mt-3 inline-block text-xs font-bold text-brand-primary hover:underline">Reset pencarian katalog</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection
