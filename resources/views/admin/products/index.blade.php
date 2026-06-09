@extends('layouts.app', ['title' => 'Kelola Produk - RAWRent'])

@section('content')
<div class="space-y-6 font-sans">
    <!-- Header Area -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-zinc-900 tracking-tight font-display">Daftar Produk</h1>
            <p class="text-sm text-zinc-500">Kelola dan update katalog aplikasi game dan Android yang disewakan.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.create') }}" class="btn-gradient inline-flex items-center px-5 py-3 text-xs font-bold uppercase tracking-wider gap-2 shadow-sm">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Produk Baru
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Stat 1 -->
        <div class="flat-card p-5 flex items-center justify-between bg-white border border-zinc-200 shadow-sm">
            <div>
                <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Produk</p>
                <p class="text-2xl font-black text-zinc-900 mt-1 font-display">{{ \App\Models\Produk::count() }}</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-brand-primary/10 text-brand-primary flex items-center justify-center text-sm border border-brand-primary/15 shadow-inner">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>
        <!-- Stat 2 -->
        <div class="flat-card p-5 flex items-center justify-between bg-white border border-zinc-200 shadow-sm">
            <div>
                <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Game PC</p>
                <p class="text-2xl font-black text-zinc-900 mt-1 font-display">{{ \App\Models\Produk::where('kategori', 'game')->count() }}</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-brand-secondary/10 text-brand-secondary flex items-center justify-center text-sm border border-brand-secondary/15 shadow-inner">
                <i class="fa-solid fa-gamepad"></i>
            </div>
        </div>
        <!-- Stat 3 -->
        <div class="flat-card p-5 flex items-center justify-between bg-white border border-zinc-200 shadow-sm">
            <div>
                <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Aplikasi Android</p>
                <p class="text-2xl font-black text-zinc-900 mt-1 font-display">{{ \App\Models\Produk::where('kategori', 'android')->count() }}</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center text-sm border border-emerald-500/15 shadow-inner">
                <i class="fa-solid fa-android"></i>
            </div>
        </div>
        <!-- Stat 4 -->
        <div class="flat-card p-5 flex items-center justify-between bg-white border border-zinc-200 shadow-sm">
            <div>
                <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Habis Stok</p>
                <p class="text-2xl font-black text-zinc-900 mt-1 font-display">{{ \App\Models\Produk::where('stok', 0)->count() }}</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-rose-500/10 text-rose-600 flex items-center justify-center text-sm border border-rose-500/15 shadow-inner">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="flat-card p-4 flex flex-col md:flex-row gap-4 items-center justify-between bg-white border border-zinc-200 shadow-sm">
        <form action="{{ route('admin.products.index') }}" method="GET" class="w-full flex flex-col md:flex-row gap-3 font-sans">
            <!-- Search Text -->
            <div class="flex-grow relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}"
                    class="premium-input block w-full pl-10 pr-3.5 py-2.5 text-sm placeholder-zinc-400"
                    placeholder="Cari produk berdasarkan nama...">
            </div>

            <!-- Category Filter -->
            <div class="w-full md:w-56">
                <select name="category" onchange="this.form.submit()"
                    class="premium-input block w-full px-3.5 py-2.5 text-sm uppercase font-bold tracking-wider">
                    <option value="">Semua Kategori</option>
                    <option value="game" {{ $category === 'game' ? 'selected' : '' }}>Game PC</option>
                    <option value="android" {{ $category === 'android' ? 'selected' : '' }}>Android</option>
                </select>
            </div>

            <!-- Action buttons -->
            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit" class="btn-outline px-5 py-2.5 text-xs font-bold uppercase tracking-wider">
                    Filter
                </button>
                @if($search || $category)
                    <a href="{{ route('admin.products.index') }}" class="btn-outline px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-rose-600 hover:text-rose-500 hover:bg-rose-500/5 hover:border-rose-500/20 text-center transition-all">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Card Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 font-sans">
        @forelse ($products as $product)
            <div class="flat-card overflow-hidden flex flex-col justify-between p-6 space-y-4 hover:border-zinc-400 transition-all duration-300 bg-white border border-zinc-200 shadow-sm">
                <!-- Card Header: Image & Title -->
                <div class="flex items-start gap-4">
                    <!-- Image -->
                    <div class="h-16 w-16 rounded-xl overflow-hidden bg-zinc-50 border border-zinc-200 flex-shrink-0 flex items-center justify-center shadow-inner">
                        @if($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}" class="h-full w-full object-cover" alt="{{ $product->nama_produk }}">
                        @else
                            @if($product->kategori === 'game')
                                <div class="w-full h-full bg-gradient-to-tr from-indigo-500/5 to-zinc-50 flex items-center justify-center text-indigo-400">
                                    <i class="fa-solid fa-gamepad text-2xl"></i>
                                </div>
                            @else
                                <div class="w-full h-full bg-gradient-to-tr from-sky-500/5 to-zinc-50 flex items-center justify-center text-sky-400">
                                    <i class="fa-solid fa-android text-2xl"></i>
                                </div>
                            @endif
                        @endif
                    </div>
                    
                    <!-- Title and Category -->
                    <div class="space-y-1.5 truncate flex-grow">
                        <h4 class="text-zinc-900 font-bold text-base truncate font-display tracking-wide" title="{{ $product->nama_produk }}">
                            {{ $product->nama_produk }}
                        </h4>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <!-- Category Badge -->
                            @if($product->kategori === 'game')
                                <span class="px-2 py-0.5 rounded-md text-[8px] font-extrabold uppercase tracking-widest bg-indigo-500/10 text-indigo-600 border border-indigo-500/20">
                                    Game PC
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[8px] font-extrabold uppercase tracking-widest bg-sky-500/10 text-sky-600 border border-sky-500/20">
                                    Android
                                </span>
                            @endif
                            
                            <!-- Platform Link Badge -->
                            <a href="{{ $product->link_akses }}" target="_blank" class="px-2 py-0.5 rounded-md text-[8px] font-extrabold uppercase tracking-widest bg-zinc-100 text-zinc-500 hover:text-zinc-900 border border-zinc-200 inline-flex items-center gap-1 font-display transition-colors">
                                @if(str_contains($product->link_akses, 'github.com'))
                                    <i class="fa-brands fa-github text-sm"></i> GitHub
                                @elseif(str_contains($product->link_akses, 'itch.io'))
                                    <i class="fa-brands fa-itch-io text-sm"></i> Itch.io
                                @elseif(str_contains($product->link_akses, 'steampowered.com') || str_contains($product->link_akses, 'steamcommunity.com'))
                                    <i class="fa-brands fa-steam text-sm"></i> Steam
                                @else
                                    <i class="fa-solid fa-link text-xs"></i> Tautan
                                @endif
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Description Preview -->
                <p class="text-xs text-zinc-500 line-clamp-2 leading-relaxed h-8">
                    {{ $product->deskripsi ?? 'Tidak ada catatan deskripsi untuk produk ini.' }}
                </p>

                <!-- Stock and Price Section -->
                <div class="grid grid-cols-2 gap-4 py-3 border-y border-zinc-100">
                    <div>
                        <p class="text-[9px] text-zinc-400 font-bold uppercase tracking-wider">Harga Sewa / Minggu</p>
                        <p class="text-base font-extrabold text-zinc-900 mt-1 font-display">
                            Rp {{ number_format($product->harga_sewa, 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[9px] text-zinc-400 font-bold uppercase tracking-wider">Stok Unit</p>
                        <p class="text-xs font-bold mt-1">
                            @if($product->stok > 0)
                                <span class="text-emerald-600 bg-emerald-500/10 px-2.5 py-0.5 rounded-md border border-emerald-500/15 inline-block text-[9px] uppercase tracking-wider font-extrabold">
                                    {{ $product->stok }} Unit
                                </span>
                            @else
                                <span class="text-rose-600 bg-rose-500/10 px-2.5 py-0.5 rounded-md border border-rose-500/15 inline-block text-[9px] uppercase tracking-wider font-extrabold">
                                    Habis
                                </span>
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-2 pt-1">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-outline px-4 py-2 text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-sm">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-outline px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-rose-600 border border-rose-500/10 hover:bg-rose-500/5 hover:border-rose-500/20 flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full flat-card p-16 text-center text-zinc-400 border-dashed bg-white border border-zinc-200">
                <i class="fa-solid fa-boxes-stacked text-5xl mb-4 block text-zinc-300"></i>
                <p class="text-sm font-semibold uppercase tracking-wider font-display text-zinc-700">Belum ada data produk di database.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 font-sans font-medium text-xs">
        {{ $products->links() }}
    </div>
</div>
@endsection
