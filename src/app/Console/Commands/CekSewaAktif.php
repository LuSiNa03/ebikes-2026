<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Rental;
use App\Services\FontteWhatsApp;
use Carbon\Carbon;

class CekSewaAktif extends Command
{
    protected $signature = 'sewa:cek-aktif';
    protected $description = 'Memeriksa sewa aktif dan mengirim notifikasi WhatsApp saat mendekati waktu habis';

    public function handle()
    {
        $fontte = new FontteWhatsApp();
        $sekarang = Carbon::now();

        // Ambil semua rental yang masih aktif
        $sewaAktif = Rental::where('status', 'active')
            ->with('user', 'bike')
            ->get();

        $jumlahNotif = 0;

        foreach ($sewaAktif as $sewa) {
            $waktuBerakhir = Carbon::parse($sewa->end_time);
            $sisaMenit = $sekarang->diffInMinutes($waktuBerakhir, false);

            // Jika sudah lewat waktu (terlambat)
            if ($sisaMenit < 0) {
                $menitTerlambat = abs($sisaMenit);
                $pesan = $this->pesanTerlambat($sewa, $menitTerlambat);

                // Kirim notif setiap 1 menit, maks 10 kali
                if (!$sewa->notification_sent || $menitTerlambat <= 10) {
                    $this->kirimNotif($fontte, $sewa, $pesan);
                    $jumlahNotif++;
                }
            }
            // Jika sisa 5 menit lagi
            elseif ($sisaMenit <= 5 && $sisaMenit > 0 && !$sewa->notification_sent) {
                $pesan = $this->pesanPeringatan($sewa, $sisaMenit);
                $this->kirimNotif($fontte, $sewa, $pesan);
                $sewa->update(['notification_sent' => true]);
                $jumlahNotif++;
            }
        }

        $this->info("Selesai. {$jumlahNotif} notifikasi terkirim.");
        return Command::SUCCESS;
    }

    private function kirimNotif(FontteWhatsApp $fontte, Rental $sewa, string $pesan): void
    {
        $nomorHP = $sewa->user->phone ?? null;

        if ($nomorHP) {
            $fontte->kirimPesan($nomorHP, $pesan);
        }

        // Juga log ke info agar bisa dimonitor
        $this->line("→ Notif ke {$sewa->user->name}: {$pesan}");
    }

    private function pesanPeringatan(Rental $sewa, int $sisaMenit): string
    {
        return "⏰ Halo {$sewa->user->name}!\n\n"
            . "Waktu sewa sepeda *{$sewa->bike->name}* Anda tinggal *{$sisaMenit} menit* lagi.\n\n"
            . "Silakan segera kembalikan sepeda untuk menghindari denda keterlambatan.\n\n"
            . "Terima kasih! 🚲\n"
            . "- E-RentBike";
    }

    private function pesanTerlambat(Rental $sewa, int $menitTerlambat): string
    {
        $dendaPerMenit = $sewa->bike->penalty_per_minute ?? 500;
        $totalDenda = $menitTerlambat * $dendaPerMenit;

        return "🚨 Perhatian {$sewa->user->name}!\n\n"
            . "Waktu sewa sepeda *{$sewa->bike->name}* sudah *HABIS* sejak {$menitTerlambat} menit lalu.\n\n"
            . "Denda berjalan: Rp" . number_format($totalDenda, 0, ',', '.') . "\n"
            . "(Rp" . number_format($dendaPerMenit, 0, ',', '.') . "/menit)\n\n"
            . "Segera kembalikan sepeda untuk menghentikan denda!\n\n"
            . "- E-RentBike";
    }
}
