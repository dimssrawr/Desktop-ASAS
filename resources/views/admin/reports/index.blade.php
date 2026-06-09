@extends('layouts.app', ['title' => 'Laporan Peminjaman - RAWRent'])

@section('content')
<div class="space-y-6 font-sans">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-zinc-900 tracking-tight font-display">Laporan Transaksi</h1>
        <p class="text-sm text-zinc-500">Analisis statistik keuangan dan histori penyewaan aplikasi.</p>
    </div>

    <!-- Filter Form Panel -->
    <div class="flat-card p-5 bg-white border border-zinc-200 shadow-sm">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 items-end font-sans">
            <!-- Status Filter -->
            <div>
                <label for="status" class="block text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2 font-display">Status</label>
                <select name="status" id="status"
                    class="premium-input block w-full px-3 py-2.5 text-sm font-bold uppercase tracking-wider">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ $status === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Disetujui" {{ $status === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Selesai" {{ $status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Ditolak" {{ $status === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- Start Date -->
            <div>
                <label for="start_date" class="block text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2 font-display">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                    class="premium-input block w-full px-3.5 py-2.5 text-sm">
            </div>

            <!-- End Date -->
            <div>
                <label for="end_date" class="block text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2 font-display">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                    class="premium-input block w-full px-3.5 py-2.5 text-sm">
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="btn-gradient flex-grow py-3 text-xs font-bold uppercase tracking-wider shadow-sm">
                    Filter
                </button>
                @if($status || $startDate || $endDate)
                    <a href="{{ route('admin.reports.index') }}" class="btn-outline px-4 py-3 text-xs font-bold uppercase tracking-wider text-center shadow-sm">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Stats summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1: Total Transactions -->
        <div class="flat-card p-6 flex items-center justify-between border-b-2 border-b-indigo-500 bg-white border border-zinc-200 shadow-sm">
            <div>
                <p class="text-[9px] font-bold text-zinc-400 uppercase tracking-widest mb-1 font-display">Total Transaksi</p>
                <p class="text-3xl font-extrabold text-zinc-900 font-display">{{ $rentals->count() }}</p>
            </div>
            <div class="p-3.5 rounded-2xl bg-indigo-500/10 text-indigo-600 border border-indigo-500/15 shadow-inner">
                <i class="fa-solid fa-file-invoice text-xl"></i>
            </div>
        </div>

        <!-- Card 2: Total Revenue -->
        <div class="flat-card p-6 flex items-center justify-between md:col-span-2 border-b-2 border-b-emerald-500 bg-white border border-zinc-200 shadow-sm">
            <div>
                <p class="text-[9px] font-bold text-zinc-400 uppercase tracking-widest mb-1 font-display">Pendapatan Diterima (Disetujui & Selesai)</p>
                <p class="text-3xl font-black bg-gradient-to-r from-emerald-500 via-emerald-600 to-brand-primary bg-clip-text text-transparent font-display">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
            </div>
            <div class="p-3.5 rounded-2xl bg-emerald-500/10 text-emerald-600 border border-emerald-500/15 shadow-inner">
                <i class="fa-solid fa-wallet text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="flat-card overflow-hidden bg-white border border-zinc-200 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-left font-sans font-medium text-zinc-600">
                <thead class="bg-zinc-50 text-[10px] font-extrabold uppercase tracking-wider text-zinc-500 border-b border-zinc-200 font-display">
                    <tr>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Item Peminjaman</th>
                        <th class="px-6 py-4">Tanggal Pinjam</th>
                        <th class="px-6 py-4">Tanggal Kembali</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Total Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-150 text-xs tracking-wide">
                    @forelse($rentals as $rental)
                        <tr class="hover:bg-zinc-50/50 transition-colors">
                            <!-- ID & Client Info -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-[10px] font-bold text-zinc-400 font-display">#{{ $rental->id }}</span>
                                <div class="font-bold text-zinc-800 mt-0.5">{{ $rental->user->name }}</div>
                                <div class="text-[10px] text-zinc-400 font-normal font-sans">{{ $rental->user->email }}</div>
                            </td>
                            <!-- Rental Items -->
                            <td class="px-6 py-4">
                                <div class="space-y-1 max-w-xs font-sans font-medium">
                                    @foreach($rental->details as $detail)
                                        <div class="flex items-center justify-between text-[11px] gap-3">
                                            <span class="text-zinc-700 truncate font-semibold">{{ $detail->produk->nama_produk ?? 'Produk Telah Dihapus' }}</span>
                                            <span class="text-brand-primary whitespace-nowrap font-bold">({{ $detail->qty }}x)</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <!-- Start Date -->
                            <td class="px-6 py-4 whitespace-nowrap text-[11px] text-zinc-600">
                                {{ $rental->tanggal_pinjam ? $rental->tanggal_pinjam->format('d M Y, H:i') : '-' }}
                            </td>
                            <!-- End Date -->
                            <td class="px-6 py-4 whitespace-nowrap text-[11px] text-zinc-600">
                                {{ $rental->tanggal_kembali ? $rental->tanggal_kembali->format('d M Y, H:i') : '-' }}
                            </td>
                            <!-- Status badge -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($rental->status === 'Menunggu')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-amber-500/10 text-amber-600 border border-amber-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500 pulse-amber"></span> Menunggu
                                    </span>
                                @elseif($rental->status === 'Disetujui')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-emerald-500/10 text-emerald-600 border border-emerald-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 pulse-green"></span> Disetujui
                                    </span>
                                @elseif($rental->status === 'Selesai')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-blue-500/10 text-blue-600 border border-blue-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span> Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-rose-500/10 text-rose-600 border border-rose-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Ditolak
                                    </span>
                                @endif
                            </td>
                            <!-- Total Price -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-zinc-900 font-bold font-display">
                                Rp {{ number_format($rental->details->sum(fn($d) => $d->harga_sewa * $d->qty), 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-zinc-400 font-medium border-dashed">
                                <i class="fa-solid fa-receipt text-4xl mb-3 block text-zinc-300"></i>
                                Tidak ada data histori transaksi untuk filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
