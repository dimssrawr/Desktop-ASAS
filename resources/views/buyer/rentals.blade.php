@extends('layouts.app', ['title' => 'Sewa Saya - RAWRent'])

@section('content')
<div class="space-y-6 font-sans">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-zinc-900 tracking-tight font-display">Daftar Peminjaman Saya</h1>
        <p class="text-sm text-zinc-500">Daftar transaksi penyewaan game/android Anda beserta tautan download.</p>
    </div>

    <!-- Rental Checklist Grid -->
    <div class="space-y-6">
        @forelse($rentals as $rental)
            <div class="flat-card p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white border border-zinc-200 shadow-md">
                
                <!-- Left: Rental Info & Product Grid -->
                <div class="space-y-4 w-full md:max-w-2xl">
                    <!-- Order metadata -->
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-xs font-bold text-zinc-400">ID Sewa: #{{ $rental->id }}</span>
                        
                        <!-- Status Badge -->
                        @if($rental->status === 'Menunggu')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-amber-500/10 text-amber-600 border border-amber-500/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 pulse-amber"></span> Menunggu Konfirmasi
                            </span>
                        @elseif($rental->status === 'Disetujui')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-emerald-500/10 text-emerald-600 border border-emerald-500/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 pulse-green"></span> Sewa Aktif
                            </span>
                        @elseif($rental->status === 'Selesai')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-blue-500/10 text-blue-600 border border-blue-500/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span> Selesai (Expired)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-rose-500/10 text-rose-600 border border-rose-500/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Ditolak
                            </span>
                        @endif

                        <span class="text-xs text-zinc-400 font-sans font-medium">{{ $rental->created_at->format('d M Y, H:i') }}</span>
                    </div>

                    <!-- Products List with Gated Download Links -->
                    <div class="space-y-3.5 pl-2.5 border-l-2 border-zinc-200">
                        @foreach($rental->details as $detail)
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-zinc-50 p-4 rounded-2xl border border-zinc-200 shadow-sm">
                                <div class="flex items-center gap-3 truncate">
                                    <span class="bg-white border border-zinc-200 px-2.5 py-0.5 rounded-lg text-xs font-bold text-brand-primary shadow-sm">{{ $detail->qty }}X</span>
                                    <div class="truncate">
                                        <p class="text-sm font-bold text-zinc-850 truncate">{{ $detail->produk->nama_produk ?? 'Produk Telah Dihapus' }}</p>
                                        <p class="text-[10px] text-zinc-400 font-sans tracking-wide">
                                            Kategori: <span class="uppercase font-bold text-zinc-500">{{ $detail->produk->kategori ?? '-' }}</span> | Harga: Rp {{ number_format($detail->harga_sewa, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Gated Download Button -->
                                <div class="flex-shrink-0">
                                    @if($rental->status === 'Disetujui' && now()->lessThanOrEqualTo($rental->tanggal_kembali))
                                        <!-- Approved and active -->
                                        @php
                                            $link = $detail->produk->link_akses ?? '';
                                            $btnColor = 'btn-gradient text-white';
                                            $btnIcon = 'fa-solid fa-cloud-arrow-down';
                                            $btnText = 'Unduh';
                                            
                                            if (str_contains($link, 'github.com')) {
                                                $btnColor = 'bg-[#24292e] hover:bg-[#2f363d] text-white border border-[#444d56]';
                                                $btnIcon = 'fa-brands fa-github text-sm';
                                                $btnText = 'GitHub Repo';
                                            } elseif (str_contains($link, 'itch.io')) {
                                                $btnColor = 'bg-[#fa5c5c] hover:bg-[#ff7373] text-white border border-[#fa5c5c]';
                                                $btnIcon = 'fa-brands fa-itch-io text-sm';
                                                $btnText = 'Itch.io Game';
                                            } elseif (str_contains($link, 'steampowered.com') || str_contains($link, 'steamcommunity.com')) {
                                                $btnColor = 'bg-[#1b2838] hover:bg-[#2a475e] text-white border border-[#2a475e]';
                                                $btnIcon = 'fa-brands fa-steam text-sm';
                                                $btnText = 'Steam Game';
                                            }
                                        @endphp
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('buyer.rentals.download', [$rental->id, $detail->product_id]) }}" target="_blank"
                                                class="{{ $btnColor }} inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold uppercase tracking-wider rounded-lg shadow-sm transition-all">
                                                <i class="{{ $btnIcon }}"></i> {{ $btnText }}
                                            </a>
                                            <!-- Copy Button -->
                                            <button onclick="copyToClipboard('{{ route('buyer.rentals.download', [$rental->id, $detail->product_id]) }}', this)" 
                                                class="btn-outline p-2 text-xs rounded-lg transition-all" title="Salin Tautan">
                                                <i class="fa-solid fa-copy"></i>
                                            </button>
                                        </div>
                                    @elseif(($rental->status === 'Disetujui' && now()->greaterThan($rental->tanggal_kembali)) || $rental->status === 'Selesai')
                                        <!-- Expired rental -->
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-rose-500/10 text-rose-600 text-xs font-bold uppercase tracking-wider rounded-lg border border-rose-500/20" title="Kunci sewa kedaluwarsa.">
                                            <i class="fa-solid fa-lock"></i> Masa Sewa Habis
                                        </span>
                                    @elseif($rental->status === 'Menunggu')
                                        <!-- Waiting approval -->
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-zinc-100 text-zinc-400 text-xs font-bold uppercase tracking-wider rounded-lg border border-zinc-200" title="Kunci sewa aktif setelah konfirmasi admin.">
                                            <i class="fa-solid fa-shield-halved"></i> Menunggu Konfirmasi
                                        </span>
                                    @else
                                        <!-- Rejected -->
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-rose-50/50 text-rose-455/50 text-xs font-bold uppercase tracking-wider rounded-lg border border-rose-100 cursor-not-allowed">
                                            <i class="fa-solid fa-ban"></i> Akses Ditolak
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Rental Duration & Progress Bar Information -->
                    @if($rental->status === 'Disetujui')
                        @php
                            $start = $rental->tanggal_pinjam ?? $rental->created_at;
                            $end = $rental->tanggal_kembali;
                            $totalDuration = $start->diffInMinutes($end);
                            $elapsed = $start->diffInMinutes(now());
                            $percentRemaining = $totalDuration > 0 ? max(0, min(100, 100 - (($elapsed / $totalDuration) * 100))) : 0;
                        @endphp
                        <div class="space-y-2 bg-zinc-50 p-3.5 rounded-xl border border-zinc-200 font-sans font-semibold w-full">
                            <div class="flex items-center justify-between text-[10px] text-zinc-500">
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-clock text-brand-secondary"></i>
                                    <span>Tautan aktif sampai: <span class="text-zinc-800 font-display font-bold">{{ $rental->tanggal_kembali->format('d M Y, H:i') }}</span></span>
                                </div>
                                <span class="text-brand-primary">{{ now()->diffForHumans($rental->tanggal_kembali, true) }} tersisa</span>
                            </div>
                            <!-- Progress Bar Container -->
                            <div class="w-full h-1.5 bg-zinc-200 rounded-full overflow-hidden border border-zinc-300">
                                <div class="h-full bg-gradient-to-r from-brand-secondary to-brand-primary rounded-full transition-all duration-500" style="width: {{ $percentRemaining }}%"></div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right: Pricing details -->
                <div class="w-full md:w-auto text-left md:text-right border-t md:border-t-0 border-zinc-100 pt-4 md:pt-0">
                    <p class="text-[9px] text-zinc-400 font-bold uppercase tracking-widest">Total Pembayaran</p>
                    <p class="text-2xl font-extrabold text-zinc-900 mt-1 font-display">
                        Rp {{ number_format($rental->details->sum(fn($d) => $d->harga_sewa * $d->qty), 0, ',', '.') }}
                    </p>
                </div>

            </div>
        @empty
            <div class="flat-card p-16 text-center text-zinc-400 max-w-2xl mx-auto mt-6 bg-white border border-zinc-200">
                <i class="fa-solid fa-receipt text-5xl mb-4 block text-zinc-300"></i>
                <h3 class="text-lg font-bold text-zinc-800 mb-2 font-display">Tidak Ada Transaksi</h3>
                <p class="text-xs text-zinc-500 mb-6 font-sans">Anda belum memiliki catatan atau histori transaksi penyewaan dalam sistem.</p>
                <a href="{{ route('buyer.catalog') }}" class="btn-gradient inline-flex items-center px-6 py-3 text-xs font-bold uppercase tracking-wider shadow-sm">
                    Lihat Katalog Game
                </a>
            </div>
        @endforelse
    </div>
</div>

<script>
function copyToClipboard(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const icon = btn.querySelector('i');
        const oldClass = icon.className;
        icon.className = 'fa-solid fa-check text-emerald-600';
        btn.classList.add('border-emerald-500/35');
        setTimeout(() => {
            icon.className = oldClass;
            btn.classList.remove('border-emerald-500/35');
        }, 2000);
    }).catch(err => {
        console.error('Gagal menyalin: ', err);
    });
}
</script>
@endsection
