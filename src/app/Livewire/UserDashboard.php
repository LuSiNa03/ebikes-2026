<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Rental;
use App\Models\Bike;

class UserDashboard extends Component
{
    use WithFileUploads;

    // Edit profil
    public bool $sedangEditProfil = false;
    public string $bio = '';
    public string $social_link = '';
    public $foto_profil;

    // Bukti Pengembalian
    public ?int $idSewaDikembalikan = null;
    public $fotoBuktiKembali;

    // Dispute / Pengaduan
    public string $disputeType = 'other';
    public string $disputeTitle = '';
    public string $disputeDescription = '';
    public ?int $disputeRentalId = null;
    public ?int $reviewRentalId = null;
    public int $reviewRating = 5;
    public string $reviewComment = '';

    public function mount()
    {
        if (auth()->user()->hasRole('pemilik_rental')) {
            redirect('/owner');
        }
        
        if (auth()->user()->hasRole('user') && !auth()->user()->user_code) {
            auth()->user()->generateRoleCode();
        }
        
        $this->bio         = auth()->user()->bio ?? '';
        $this->social_link = auth()->user()->social_link ?? '';
    }

    public function simpanProfil()
    {
        $data = [
            'bio'         => $this->bio,
            'social_link' => $this->social_link,
        ];

        if ($this->foto_profil) {
            $this->validate(['foto_profil' => 'image|max:2048']);
            $data['profile_photo'] = $this->foto_profil->store('profile_photos', 'public');
        }

        auth()->user()->update($data);
        $this->sedangEditProfil = false;
        session()->flash('profile_saved', 'Profil berhasil disimpan!');
    }

    public function saveProfile()
    {
        $this->simpanProfil();
    }

    public function mulaiProsesKembali($rentalId)
    {
        $this->idSewaDikembalikan = $rentalId;
    }

    public function startReturn($rentalId)
    {
        $this->mulaiProsesKembali($rentalId);
    }

    public function konfirmasiKembali()
    {
        $this->validate(['fotoBuktiKembali' => 'required|image|max:4096']);
        $sewa = Rental::findOrFail($this->idSewaDikembalikan);

        if ($sewa->user_id !== auth()->id()) return;

        $pathLokasi = $this->fotoBuktiKembali->store('return_proofs', 'public');
        $sewa->update([
            'status'             => 'completed',
            'return_proof_image' => $pathLokasi,
        ]);
        $sewa->bike->update(['status' => 'available']);

        $this->idSewaDikembalikan = null;
        $this->fotoBuktiKembali   = null;
        session()->flash('returned', 'Sepeda berhasil dikembalikan!');
    }

    public function submitReturn()
    {
        $this->konfirmasiKembali();
    }

    public function submitDispute()
    {
        $this->validate([
            'disputeType' => 'required|in:billing,bike_condition,other',
            'disputeTitle' => 'required|string|max:255',
            'disputeDescription' => 'required|string|min:10',
            'disputeRentalId' => 'nullable|exists:rentals,id',
        ]);

        \App\Models\Dispute::create([
            'reporter_id' => auth()->id(),
            'rental_id' => $this->disputeRentalId,
            'type' => $this->disputeType,
            'title' => $this->disputeTitle,
            'description' => $this->disputeDescription,
            'status' => 'open',
        ]);

        $this->disputeTitle = '';
        $this->disputeDescription = '';
        $this->disputeRentalId = null;
        $this->disputeType = 'other';

        session()->flash('dispute_submitted', 'Aduan Anda berhasil dikirim ke Admin dan akan segera diproses!');
    }

    public function submitReview(int $rentalId)
    {
        $this->validate([
            'reviewRating' => 'required|integer|min:1|max:5',
            'reviewComment' => 'nullable|string|max:500',
        ]);

        $rental = Rental::with('bike')
            ->where('id', $rentalId)
            ->where('user_id', auth()->id())
            ->where('status', 'completed')
            ->whereNotNull('return_proof_image')
            ->firstOrFail();

        \App\Models\Review::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'rental_id' => $rental->id,
                'reviewable_type' => 'bike',
                'reviewable_id' => $rental->bike_id,
            ],
            [
                'rating' => $this->reviewRating,
                'comment' => $this->reviewComment,
            ]
        );

        $this->reviewRentalId = null;
        $this->reviewRating = 5;
        $this->reviewComment = '';
        session()->flash('review_saved', 'Ulasan berhasil dikirim. Terima kasih!');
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

    public function render()
    {
        $dataSewa = Rental::where('user_id', auth()->id())
            ->with(['bike', 'payment', 'reviews'])
            ->orderBy('created_at', 'desc')
            ->get();

        $sewaAktif        = $dataSewa->where('status', 'active');
        $totalDihabiskan  = $dataSewa->sum('total_price');
        $totalDurasi      = $dataSewa->sum('duration');

        $rekomendasiSepeda = Bike::where('status', 'available')
            ->inRandomOrder()->limit(3)->get();

        $disputes = \App\Models\Dispute::where('reporter_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.user-dashboard', [
            'rentals'          => $dataSewa,
            'activeRentals'    => $sewaAktif,
            'totalSpent'       => $totalDihabiskan,
            'totalDuration'    => $totalDurasi,
            'recommendedBikes' => $rekomendasiSepeda,
            'disputes'         => $disputes,
        ])->layout('components.layouts.app');
    }
}
