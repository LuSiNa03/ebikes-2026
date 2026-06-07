<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FontteWhatsApp
{
    protected string $apiUrl = 'https://api.fonnte.com/send';
    protected string $token;

    public function __construct()
    {
        $this->token = config('services.fonnte.token', '');
    }

    /**
     * Kirim pesan WhatsApp via Fonnte API.
     *
     * @param string $nomorTujuan  Nomor WhatsApp tujuan (format: 628xxxx)
     * @param string $isiPesan     Isi pesan yang akan dikirim
     * @return bool Berhasil atau tidak
     */
    public function kirimPesan(string $nomorTujuan, string $isiPesan): bool
    {
        if (empty($this->token)) {
            Log::warning('FontteWhatsApp: Token belum diatur. Set FONNTE_TOKEN di .env');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post($this->apiUrl, [
                'target' => $nomorTujuan,
                'message' => $isiPesan,
            ]);

            if ($response->successful()) {
                Log::info("FontteWhatsApp: Pesan berhasil dikirim ke {$nomorTujuan}");
                return true;
            }

            Log::error("FontteWhatsApp: Gagal kirim ke {$nomorTujuan}", [
                'response' => $response->body()
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error("FontteWhatsApp: Exception - {$e->getMessage()}");
            return false;
        }
    }
}
