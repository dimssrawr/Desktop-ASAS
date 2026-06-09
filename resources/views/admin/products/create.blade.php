@extends('layouts.app', ['title' => 'Tambah Produk - RAWRent'])

@section('content')
<div class="max-w-3xl mx-auto font-sans">
    <!-- Header -->
    <div class="mb-6 font-sans">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-brand-primary hover:text-brand-secondary transition-all inline-flex items-center gap-1.5 mb-2 uppercase tracking-wider">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Produk
        </a>
        <h1 class="text-3xl font-extrabold text-zinc-900 tracking-tight font-display">Tambah Produk Baru</h1>
        <p class="text-sm text-zinc-500">Buat data baru untuk dimasukkan ke katalog penyewaan sewa online.</p>
    </div>

    <!-- Form Panel -->
    <div class="premium-card p-6 sm:p-8 shadow-md bg-white border border-zinc-200">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Product Name -->
            <div>
                <label for="nama_produk" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2 font-display">
                    Nama Produk <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk') }}" required
                    class="premium-input block w-full px-3.5 py-2.5 text-sm placeholder-zinc-400 font-sans"
                    placeholder="Contoh: Grand Theft Auto V / Tasker Premium">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category -->
                <div>
                    <label for="kategori" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2 font-display">
                        Kategori Produk <span class="text-rose-500">*</span>
                    </label>
                    <select name="kategori" id="kategori" required
                        class="premium-input block w-full px-3.5 py-2.5 text-sm font-bold uppercase tracking-wider">
                        <option value="game" {{ old('kategori') === 'game' ? 'selected' : '' }}>Game PC</option>
                        <option value="android" {{ old('kategori') === 'android' ? 'selected' : '' }}>Android</option>
                    </select>
                </div>

                <!-- Stock -->
                <div>
                    <label for="stok" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2 font-display">
                        Stok Unit Awal <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', 0) }}" required min="0"
                        class="premium-input block w-full px-3.5 py-2.5 text-sm placeholder-zinc-400 font-sans">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Rental Price -->
                <div>
                    <label for="harga_sewa" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2 font-display">
                        Harga Sewa / Minggu (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="harga_sewa" id="harga_sewa" value="{{ old('harga_sewa') }}" required min="0"
                        class="premium-input block w-full px-3.5 py-2.5 text-sm placeholder-zinc-400 font-sans"
                        placeholder="Contoh: 15000">
                </div>

                <!-- Access/Download Link -->
                <div>
                    <label for="link_akses" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2 font-display">
                        Tautan Download (GitHub / Itch.io / Steam) <span class="text-rose-500">*</span>
                    </label>
                    <input type="url" name="link_akses" id="link_akses" value="{{ old('link_akses') }}" required
                        class="premium-input block w-full px-3.5 py-2.5 text-sm placeholder-zinc-400 font-sans"
                        placeholder="https://github.com/..., https://....itch.io/... atau https://store.steampowered.com/...">
                    <p class="mt-1.5 text-[10px] text-zinc-400 font-sans tracking-wide">// Harus format URL domain resmi github.com, itch.io, atau store.steampowered.com/steamcommunity.com.</p>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="deskripsi" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2 font-display">
                    Deskripsi / Spesifikasi Produk
                </label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                    class="premium-input block w-full px-3.5 py-2.5 text-sm placeholder-zinc-400 font-sans"
                    placeholder="Tuliskan detail spesifikasi produk, fitur penting, dll...">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Upload Cover Image -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2 font-display">
                    Gambar Cover
                </label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-zinc-300 border-dashed rounded-2xl bg-zinc-50/50 hover:bg-zinc-50 transition-colors">
                    <div class="space-y-1 text-center">
                        <i class="fa-solid fa-cloud-arrow-up text-3xl text-zinc-400 mb-2 block"></i>
                        <div class="flex text-xs text-zinc-500 font-semibold">
                            <label for="gambar" class="relative cursor-pointer bg-transparent rounded-md font-bold text-brand-primary hover:text-brand-secondary focus-within:outline-none">
                                <span>[ Pilih File Gambar ]</span>
                                <input id="gambar" name="gambar" type="file" class="sr-only" accept="image/*">
                            </label>
                            <p class="pl-1 text-zinc-400">atau seret ke sini</p>
                        </div>
                        <p class="text-[10px] text-zinc-400 font-sans">PNG, JPG, JPEG, WEBP MAX 2MB</p>
                    </div>
                </div>
                <div id="file-name-preview" class="mt-2 text-xs text-brand-primary font-semibold hidden font-sans"></div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-150">
                <a href="{{ route('admin.products.index') }}" class="btn-outline px-5 py-2.5 text-xs font-bold uppercase tracking-wider shadow-sm">
                    Batal
                </a>
                <button type="submit" class="btn-gradient px-6 py-2.5 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-md">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('gambar').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('file-name-preview');
        if (file) {
            preview.innerHTML = `File terpilih: ${file.name} (${(file.size/1024/1024).toFixed(2)} MB)`;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });
</script>
@endsection
