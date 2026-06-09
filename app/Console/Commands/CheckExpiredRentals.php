<?php

namespace App\Console\Commands;

use App\Models\Peminjaman;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckExpiredRentals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rentals:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengecek semua peminjaman disetujui yang telah melewati batas tanggal kembali, mengubah statusnya menjadi Selesai, dan mengembalikan stok produk.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai pengecekan peminjaman kedaluwarsa...');

        // Find rentals that have passed their tanggal_kembali
        $expiredRentals = Peminjaman::where('status', 'Disetujui')
            ->where('tanggal_kembali', '<', now())
            ->with('details.produk')
            ->get();

        if ($expiredRentals->isEmpty()) {
            $this->info('Tidak ada peminjaman aktif yang kedaluwarsa saat ini.');
            return Command::SUCCESS;
        }

        $count = 0;

        DB::transaction(function () use ($expiredRentals, &$count) {
            foreach ($expiredRentals as $rental) {
                // Revert stock levels
                foreach ($rental->details as $detail) {
                    if ($detail->produk) {
                        $detail->produk->increment('stok', $detail->qty);
                        $this->line("Mengembalikan stok untuk produk: {$detail->produk->nama_produk} (+{$detail->qty})");
                    }
                }

                // Update rental status
                $rental->update([
                    'status' => 'Selesai',
                ]);

                $this->line("Peminjaman ID: {$rental->id} oleh User ID: {$rental->user_id} telah diselesaikan.");
                $count++;
            }
        });

        $this->info("Pengecekan selesai! {$count} peminjaman kedaluwarsa berhasil diperbarui menjadi Selesai.");
        return Command::SUCCESS;
    }
}
