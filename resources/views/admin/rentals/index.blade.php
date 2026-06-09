@extends('layouts.app', ['title' => 'Persetujuan Sewa - RAWRent'])

@section('content')
<div class="space-y-6 font-sans">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-zinc-900 tracking-tight font-display">Persetujuan Peminjaman</h1>
        <p class="text-sm text-zinc-500">Verifikasi dan otorisasi pengajuan kunci sewa aplikasi game dan Android.</p>
    </div>

    <!-- Status Tabs -->
    <div class="flex flex-wrap gap-2 border-b border-zinc-200 pb-4 text-xs font-bold uppercase tracking-wider font-display">
        <a href="{{ route('admin.rentals.index') }}"
            class="px-4 py-2.5 rounded-xl transition-all {{ !$statusFilter ? 'bg-brand-primary text-white shadow-sm' : 'bg-white text-zinc-500 hover:text-zinc-900 border border-zinc-200 shadow-sm' }}">
            Semua
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'Menunggu']) }}"
            class="px-4 py-2.5 rounded-xl transition-all {{ $statusFilter === 'Menunggu' ? 'bg-amber-500 text-zinc-950 shadow-sm' : 'bg-white text-zinc-500 hover:text-zinc-900 border border-zinc-200 shadow-sm' }}">
            Menunggu
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'Disetujui']) }}"
            class="px-4 py-2.5 rounded-xl transition-all {{ $statusFilter === 'Disetujui' ? 'bg-emerald-500 text-zinc-950 shadow-sm' : 'bg-white text-zinc-500 hover:text-zinc-900 border border-zinc-200 shadow-sm' }}">
            Disetujui
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'Selesai']) }}"
            class="px-4 py-2.5 rounded-xl transition-all {{ $statusFilter === 'Selesai' ? 'bg-blue-500 text-white shadow-sm' : 'bg-white text-zinc-500 hover:text-zinc-900 border border-zinc-200 shadow-sm' }}">
            Selesai
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'Ditolak']) }}"
            class="px-4 py-2.5 rounded-xl transition-all {{ $statusFilter === 'Ditolak' ? 'bg-rose-500 text-white shadow-sm' : 'bg-white text-zinc-500 hover:text-zinc-900 border border-zinc-200 shadow-sm' }}">
            Ditolak
        </a>
    </div>

    <!-- Rental Items List -->
    <div class="space-y-4">
        @forelse($rentals as $rental)
            <div class="flat-card p-6 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 bg-white border border-zinc-200 shadow-md">
                <!-- Left: Rental Info & Products -->
                <div class="space-y-4 w-full lg:max-w-3xl">
                    <!-- Top line: User details & Status Badge -->
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-xs font-bold text-zinc-400">ID Sewa: #{{ $rental->id }}</span>
                        <h3 class="text-base font-extrabold text-zinc-900 font-display">{{ $rental->user->name }}</h3>
                        <span class="text-xs text-zinc-400 font-sans">({{ $rental->user->email }})</span>
                        
                        <!-- Status Badge -->
                        @if($rental->status === 'Menunggu')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-amber-500/10 text-amber-600 border border-amber-500/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 pulse-amber"></span> Menunggu Konfirmasi
                            </span>
                        @elseif($rental->status === 'Disetujui')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-emerald-500/10 text-emerald-600 border border-emerald-500/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 pulse-green"></span> Sewa Aktif
                            </span>
                        @elseif($rental->status === 'Selesai')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-blue-500/10 text-blue-600 border border-blue-500/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span> Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-rose-500/10 text-rose-600 border border-rose-500/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Ditolak
                            </span>
                        @endif
                    </div>

                    <!-- Products Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pl-2.5 border-l-2 border-zinc-200">
                        @foreach($rental->details as $detail)
                            <div class="flex items-center gap-3">
                                <span class="bg-zinc-50 border border-zinc-200 px-2.5 py-0.5 rounded-lg text-xs font-bold text-brand-primary shadow-sm">{{ $detail->qty }}X</span>
                                <div class="truncate">
                                    <p class="text-sm font-bold text-zinc-800 truncate">{{ $detail->produk->nama_produk ?? 'Produk Telah Dihapus' }}</p>
                                    <p class="text-[10px] text-zinc-400 font-sans tracking-wide">
                                        Rp {{ number_format($detail->harga_sewa, 0, ',', '.') }} / Unit
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Rental Dates -->
                    @if($rental->status === 'Disetujui' || $rental->status === 'Selesai')
                        <div class="text-[10px] text-zinc-500 flex flex-wrap gap-x-4 gap-y-1 bg-zinc-50 p-2.5 rounded-xl border border-zinc-200 w-fit font-sans font-medium">
                            <div>
                                <span class="text-zinc-400">Mulai:</span>
                                <span class="font-bold text-zinc-700">{{ $rental->tanggal_pinjam->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="hidden sm:block text-zinc-300">|</div>
                            <div>
                                <span class="text-zinc-400">Hingga:</span>
                                <span class="font-bold text-brand-primary">{{ $rental->tanggal_kembali->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right: Pricing & Actions -->
                <div class="w-full lg:w-auto flex flex-col sm:flex-row lg:flex-col sm:items-center lg:items-end justify-between lg:justify-center gap-4 self-stretch border-t lg:border-t-0 border-zinc-100 pt-4 lg:pt-0">
                    <div class="text-left lg:text-right">
                        <p class="text-[9px] text-zinc-400 font-bold uppercase tracking-widest font-display">Total Tagihan</p>
                        <p class="text-2xl font-extrabold text-zinc-900 mt-1 font-display">
                            Rp {{ number_format($rental->details->sum(fn($d) => $d->harga_sewa * $d->qty), 0, ',', '.') }}
                        </p>
                    </div>

                    @if($rental->status === 'Menunggu')
                        <div class="flex gap-2 w-full sm:w-auto">
                            <!-- Reject Action -->
                            <form action="{{ route('admin.rentals.reject', $rental->id) }}" method="POST" class="w-full sm:w-auto">
                                @csrf
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin MENOLAK pengajuan sewa ini?')"
                                    class="btn-outline w-full px-4 py-2 text-xs font-bold uppercase tracking-wider text-rose-600 border border-rose-500/10 hover:bg-rose-500/5 hover:border-rose-500/20 transition-all text-center shadow-sm">
                                    Tolak
                                </button>
                            </form>

                            <!-- Approve Action -->
                            <form action="{{ route('admin.rentals.approve', $rental->id) }}" method="POST" class="w-full sm:w-auto">
                                @csrf
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI pengajuan sewa ini?')"
                                    class="btn-gradient w-full px-5 py-2.5 text-xs font-bold uppercase tracking-wider flex justify-center items-center shadow-md">
                                    Setujui
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="flat-card p-12 text-center text-zinc-400 border-dashed bg-white border border-zinc-200">
                <i class="fa-solid fa-receipt text-4xl mb-3 block text-zinc-300"></i>
                Tidak ada pengajuan sewa yang tertunda konfirmasi.
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 font-sans font-medium text-xs">
        {{ $rentals->links() }}
    </div>
</div>
@endsection
