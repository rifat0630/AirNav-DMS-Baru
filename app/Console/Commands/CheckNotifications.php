<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Document;
use App\Models\Category;
use Carbon\Carbon;

class CheckNotifications extends Command
{
    protected $signature = 'system:check-notifications';
    protected $description = 'Cek reminder masa berlaku dokumen (ISR/Kalibrasi H-30, Lisensi H-60, Uji Riksa H-90)';

    public function handle()
    {
        $today = Carbon::today();
        $documents = Document::with('category')->get();
        $peringatan = 0;

        foreach ($documents as $doc) {
            if (!$doc->tanggal_berlaku) {
                continue;
            }

            try {
                $expDate = Carbon::parse($doc->tanggal_berlaku)->startOfDay();
            } catch (\Exception $e) {
                continue;
            }

            $catName = strtolower($doc->category->name ?? '');
            $sisaHari = $today->diffInDays($expDate, false);

            // Aturan reminder revisi poin 7
            $batasHari = 30; // Default
            if (str_contains($catName, 'uji riksa')) {
                $batasHari = 90; // 3 bulan
            } elseif (str_contains($catName, 'lisensi')) {
                $batasHari = 60; // 2 bulan
            } elseif (str_contains($catName, 'isr') || str_contains($catName, 'kalibrasi')) {
                $batasHari = 30; // 1 bulan
            }

            if ($sisaHari <= $batasHari) {
                $peringatan++;
            }
        }

        $this->info("Pengecekan selesai. Ditemukan {$peringatan} dokumen perlu perhatian/kedaluwarsa.");
        return Command::SUCCESS;
    }
}
