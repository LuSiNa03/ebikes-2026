<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Bike;
use App\Models\Rental;
use App\Models\Payment;
use App\Models\Review;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class BikeDetail extends Component
{
    use WithFileUploads;

    public Bike $bike;
    public int $durasi = 30; // default 30 menit
    public string $metodePembayaran = 'QRIS';

    public $fotoSelfie;
    public ?string $lokasiLatitude = null;
    public ?string $lokasiLongitude = null;

    public int $ratingUlasan = 5;
    public string $komentarUlasan = '';
    public bool $tampilkanFormUlasan = false;
    public ?Rental $pendingRental = null;
    public ?string $phone = null;

    public function mount(Bike $bike)
    {
        $this->bike = $bike;
        $pendingId = request()->query('rental');

        if (auth()->check()) {
            $this->phone = auth()->user()->phone ?? '';
            
            if ($pendingId) {
                $this->pendingRental = Rental::with('payment')
                    ->where('id', $pendingId)
                    ->where('user_id', auth()->id())
                    ->where('bike_id', $bike->id)
                    ->where('status', 'pending')
                    ->first();

                if ($this->pendingRental) {
                    $this->durasi = $this->pendingRental->duration;
                    $this->metodePembayaran = $this->pendingRental->payment?->payment_method ?? $this->metodePembayaran;
                }
            }
        }
    }

    public function dapatkanTotalHarga(): float
    {
        // Harga per 30 menit
        $satuanWaktu = max(1, ceil($this->durasi / 30));
        return $this->bike->price_per_30_minutes * $satuanWaktu;
    }

    public function dapatkanBiayaAplikasi(): float
    {
        // Baca markup_fee dari tabel settings (sekarang dalam persentase, misal 10 untuk 10%)
        // Fallback: 10% dari total harga jika belum dikonfigurasi
        $markupFeePercent = Setting::get('markup_fee');
        if ($markupFeePercent !== null) {
            return $this->dapatkanTotalHarga() * ((float) $markupFeePercent / 100);
        }
        return $this->dapatkanTotalHarga() * 0.10;
    }

    public function dapatkanTotalAkhir(): float
    {
        return $this->dapatkanTotalHarga() + $this->dapatkanBiayaAplikasi();
    }

    public function prosesSewaSepeda()
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $this->validate([
            'fotoSelfie' => 'required|image|max:2048',
            'lokasiLatitude' => 'required',
            'lokasiLongitude' => 'required',
            'phone' => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
        ]);

        auth()->user()->update(['phone' => $this->phone]);

        $pathSelfie = $this->fotoSelfie->store('selfies', 'public');

        $totalHarga = $this->dapatkanTotalHarga();
        $biayaAplikasi = $this->dapatkanBiayaAplikasi();
        $totalAkhir = $this->dapatkanTotalAkhir();

        $ownerComm = (float) Setting::get('owner_commission_rate', 80);
        $ownerShare = $totalHarga * ($ownerComm / 100);
        $platformShare = $totalAkhir - $ownerShare;

        DB::transaction(function () use ($totalHarga, $biayaAplikasi, $totalAkhir, $pathSelfie, $ownerShare, $platformShare) {
            $rentalData = [
                'user_id'       => auth()->id(),
                'bike_id'       => $this->bike->id,
                'start_time'    => now(),
                'end_time'      => now()->addMinutes($this->durasi),
                'duration'      => $this->durasi,
                'total_price'   => $totalHarga,
                'status'        => 'pending',
                'selfie_photo'  => $pathSelfie,
                'loc_latitude'  => $this->lokasiLatitude,
                'loc_longitude' => $this->lokasiLongitude,
                'platform_fee'  => $biayaAplikasi,
                'owner_share'   => $ownerShare,
                'platform_share'=> $platformShare,
            ];

            $rental = Rental::create($rentalData);

            Payment::create([
                'rental_id'      => $rental->id,
                'payment_method' => $this->metodePembayaran,
                'amount'         => $totalAkhir,
                'status'         => 'pending',
            ]);
        });

        session()->flash('message', 'Transaksi dibuat. Silakan lanjutkan pembayaran dari riwayat transaksi.');
        return redirect()->to('/user/dashboard');
    }

    public function lanjutkanPembayaran()
    {
        if (!$this->pendingRental || $this->pendingRental->user_id !== auth()->id()) {
            return;
        }

        DB::transaction(function () {
            $this->pendingRental->update([
                'status' => 'active',
                'start_time' => now(),
                'end_time' => now()->addMinutes($this->pendingRental->duration),
            ]);
            $this->pendingRental->payment?->update([
                'payment_method' => $this->metodePembayaran,
                'status' => 'success',
            ]);
            $this->bike->update(['status' => 'rented']);
        });

        session()->flash('message', 'Pembayaran berhasil. Penyewaan sudah aktif.');
        return redirect()->to('/user/dashboard');
    }

    public function formatDurasiBahasa($menit): string
    {
        $jam = floor($menit / 60);
        $sisaMenit = $menit % 60;
        
        $hasil = [];
        if ($jam > 0) {
            $hasil[] = "$jam Jam";
        }
        if ($sisaMenit > 0 || empty($hasil)) {
            $hasil[] = "$sisaMenit Menit";
        }
        
        return implode(' ', $hasil);
    }

    public function kirimUlasan()
    {
        if (!auth()->check()) return;

        $this->validate([
            'ratingUlasan'  => 'required|integer|min:1|max:5',
            'komentarUlasan' => 'nullable|string|max:500',
        ]);

        $sewaTerakhir = Rental::where('user_id', auth()->id())
            ->where('bike_id', $this->bike->id)
            ->where('status', 'completed')
            ->latest()
            ->first();

        if ($sewaTerakhir) {
            Review::updateOrCreate(
                ['user_id' => auth()->id(), 'rental_id' => $sewaTerakhir->id, 'reviewable_type' => 'bike', 'reviewable_id' => $this->bike->id],
                ['rating' => $this->ratingUlasan, 'comment' => $this->komentarUlasan]
            );
        }

        $this->tampilkanFormUlasan = false;
        $this->komentarUlasan  = '';
        session()->flash('review_success', 'Ulasan berhasil dikirim!');
    }

    public function render()
    {
        $dataUlasan = Review::with('user')
            ->where('reviewable_type', 'bike')
            ->where('reviewable_id', $this->bike->id)
            ->latest()
            ->get();

        $pernahMenyewa = auth()->check()
            ? Rental::where('user_id', auth()->id())
                ->where('bike_id', $this->bike->id)
                ->where('status', 'completed')
                ->whereNotNull('return_proof_image')
                ->whereDoesntHave('reviews', fn ($query) => $query
                    ->where('user_id', auth()->id())
                    ->where('reviewable_type', 'bike')
                    ->where('reviewable_id', $this->bike->id))
                ->exists()
            : false;

        return view('livewire.bike-detail', [
            'reviews'      => $dataUlasan,
            'pernahMenyewa'=> $pernahMenyewa,
            'totalHarga'   => $this->dapatkanTotalHarga(),
            'biayaAplikasi'=> $this->dapatkanBiayaAplikasi(),
            'totalAkhir'   => $this->dapatkanTotalAkhir(),
        ])->layout('components.layouts.app');
    }
}
