@extends('layouts.app', ['title' => 'RAWRent - Premium App & Game Rentals'])

@section('content')
<div class="space-y-20 py-8">
    
    <!-- Hero Section -->
    <div class="relative flex flex-col items-center text-center max-w-4xl mx-auto space-y-8 pt-10 pb-6">
        <!-- Badge -->
        <span class="inline-flex px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest uppercase bg-brand-primary/10 text-brand-primary border border-brand-primary/15 animate-pulse">
            <i class="fa-solid fa-fire mr-1.5"></i> Platform Rental Game & Android #1
        </span>
        
        <!-- Main Title -->
        <h1 class="text-4xl sm:text-6xl font-black text-zinc-900 tracking-tight leading-tight font-display">
            Akses Software & Game Premium <br class="hidden sm:inline">
            <span class="bg-gradient-to-r from-brand-secondary via-brand-primary to-indigo-600 bg-clip-text text-transparent">
                Tanpa Harus Membeli Mahal
            </span>
        </h1>
        
        <!-- Description -->
        <p class="text-base sm:text-lg text-zinc-500 max-w-2xl font-medium leading-relaxed font-sans">
            Sewa game PC orisinal dan aplikasi Android favorit Anda secara legal selama 7 hari penuh. Tautan unduhan aman langsung dari GitHub dan Itch.io.
        </p>
        
        <!-- CTA Actions -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center w-full max-w-md pt-4">
            <a href="{{ route('register') }}" class="btn-gradient px-8 py-4 text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg shadow-zinc-900/10">
                <i class="fa-solid fa-user-plus text-xs"></i> Mulai Sekarang - Gratis
            </a>
            <a href="{{ route('login') }}" class="btn-outline px-8 py-4 text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2">
                <i class="fa-solid fa-right-to-bracket text-xs"></i> Masuk ke Akun
            </a>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-5xl mx-auto">
        <div class="premium-card p-6 text-center shadow-lg bg-white">
            <p class="text-3xl sm:text-4xl font-extrabold text-zinc-900 font-display">50+</p>
            <p class="text-[10px] text-zinc-400 font-black uppercase tracking-wider mt-2">Katalog Game PC</p>
        </div>
        <div class="premium-card p-6 text-center shadow-lg bg-white">
            <p class="text-3xl sm:text-4xl font-extrabold text-brand-secondary font-display">30+</p>
            <p class="text-[10px] text-zinc-400 font-black uppercase tracking-wider mt-2">Aplikasi Android</p>
        </div>
        <div class="premium-card p-6 text-center shadow-lg bg-white">
            <p class="text-3xl sm:text-4xl font-extrabold text-brand-primary font-display">1.2k+</p>
            <p class="text-[10px] text-zinc-400 font-black uppercase tracking-wider mt-2">Penyewaan Sukses</p>
        </div>
        <div class="premium-card p-6 text-center shadow-lg bg-white">
            <p class="text-3xl sm:text-4xl font-extrabold text-emerald-500 font-display">24/7</p>
            <p class="text-[10px] text-zinc-400 font-black uppercase tracking-wider mt-2">Sistem Otomatis</p>
        </div>
    </div>

    <!-- Features / Benefits Grid -->
    <div class="space-y-12 max-w-6xl mx-auto">
        <div class="text-center space-y-3">
            <h2 class="text-2xl sm:text-4xl font-extrabold text-zinc-900 tracking-tight font-display">Mengapa Memilih RAWRent?</h2>
            <p class="text-xs sm:text-sm text-zinc-500 max-w-lg mx-auto">Kami menghadirkan pengalaman rental produk digital yang modern, aman, dan instan.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Benefit 1 -->
            <div class="premium-card p-8 flex flex-col space-y-4 hover:border-brand-primary/30 shadow-md bg-white">
                <div class="h-12 w-12 rounded-2xl bg-brand-primary/10 text-brand-primary flex items-center justify-center text-lg shadow-inner">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-lg font-bold text-zinc-900 font-display">Tautan Orisinal & Aman</h3>
                <p class="text-xs text-zinc-500 leading-relaxed font-sans font-medium">
                    Semua tautan unduhan diverifikasi secara ketat dan bersumber langsung dari repositori resmi GitHub atau Itch.io. Bebas dari modifikasi jahat atau malware.
                </p>
            </div>
            
            <!-- Benefit 2 -->
            <div class="premium-card p-8 flex flex-col space-y-4 hover:border-brand-secondary/30 shadow-md bg-white">
                <div class="h-12 w-12 rounded-2xl bg-brand-secondary/10 text-brand-secondary flex items-center justify-center text-lg shadow-inner">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h3 class="text-lg font-bold text-zinc-900 font-display">Aktivasi Instan</h3>
                <p class="text-xs text-zinc-500 leading-relaxed font-sans font-medium">
                    Setelah admin menyetujui invoice peminjaman Anda, akses tombol unduhan langsung aktif seketika di halaman riwayat sewa Anda tanpa delay.
                </p>
            </div>
            
            <!-- Benefit 3 -->
            <div class="premium-card p-8 flex flex-col space-y-4 hover:border-emerald-500/30 shadow-md bg-white">
                <div class="h-12 w-12 rounded-2xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center text-lg shadow-inner">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h3 class="text-lg font-bold text-zinc-900 font-display">Pengembalian Otomatis</h3>
                <p class="text-xs text-zinc-500 leading-relaxed font-sans font-medium">
                    Tidak perlu khawatir denda keterlambatan. Sistem cron-job kami otomatis menyelesaikan masa sewa setelah 7 hari dan mengembalikan slot produk untuk penyewa berikutnya.
                </p>
            </div>
        </div>
    </div>

    <!-- Product Types Showcase -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
        <!-- Game Card -->
        <div class="premium-card p-8 relative overflow-hidden bg-gradient-to-br from-white via-white to-indigo-50/30 shadow-xl group border-l-4 border-l-brand-primary">
            <div class="absolute right-0 bottom-0 text-9xl text-indigo-500/10 translate-x-8 translate-y-8 group-hover:scale-110 transition-transform duration-300 pointer-events-none">
                <i class="fa-solid fa-gamepad"></i>
            </div>
            <div class="space-y-4 relative z-10">
                <span class="inline-flex px-3 py-0.5 rounded-full text-[9px] font-black tracking-widest uppercase bg-brand-primary/10 text-brand-primary border border-brand-primary/20 font-display">
                    PC Games
                </span>
                <h4 class="text-xl font-bold text-zinc-900 font-display">Koleksi Game PC Pilihan</h4>
                <p class="text-xs text-zinc-500 leading-relaxed font-medium">
                    Jelajahi berbagai game PC indie berkualitas tinggi, game open source, dan program simulasi dengan performa optimal.
                </p>
                <div class="pt-2">
                    <a href="{{ route('login') }}" class="text-xs font-bold text-brand-primary hover:text-brand-secondary flex items-center gap-1.5 transition-colors">
                        Lihat Katalog <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Android Card -->
        <div class="premium-card p-8 relative overflow-hidden bg-gradient-to-br from-white via-white to-sky-50/30 shadow-xl group border-l-4 border-l-brand-secondary">
            <div class="absolute right-0 bottom-0 text-9xl text-sky-500/10 translate-x-8 translate-y-8 group-hover:scale-110 transition-transform duration-300 pointer-events-none">
                <i class="fa-solid fa-android"></i>
            </div>
            <div class="space-y-4 relative z-10">
                <span class="inline-flex px-3 py-0.5 rounded-full text-[9px] font-black tracking-widest uppercase bg-brand-secondary/10 text-brand-secondary border border-brand-secondary/20 font-display">
                    Mobile App
                </span>
                <h4 class="text-xl font-bold text-zinc-900 font-display">Aplikasi Android Premium</h4>
                <p class="text-xs text-zinc-500 leading-relaxed font-medium">
                    Sewa utilitas Android premium, perkakas produktivitas, dan game mobile untuk mengoptimalkan ponsel pintar Anda.
                </p>
                <div class="pt-2">
                    <a href="{{ route('login') }}" class="text-xs font-bold text-brand-secondary hover:text-brand-primary flex items-center gap-1.5 transition-colors">
                        Lihat Katalog <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
