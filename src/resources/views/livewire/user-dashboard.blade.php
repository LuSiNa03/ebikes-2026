<div class="min-h-screen bg-background pb-24">

    <!-- Navbar -->
    <nav class="bg-primary text-white py-4 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2 hover:opacity-80 transition">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span class="font-medium text-sm">Kembali ke Beranda</span>
            </a>
            <h1 class="text-xl font-bold tracking-wide absolute left-1/2 transform -translate-x-1/2 hidden md:block">Dasbor Pengguna</h1>
            <div class="flex items-center gap-4">
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="text-sm font-semibold hover:text-surface transition text-[#D9534F]">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    @if(session()->has('returned'))
    <div class="max-w-7xl mx-auto px-4 mt-6">
        <div class="bg-[#1B7A53]/10 border-l-4 border-[#1B7A53] text-[#1B7A53] p-4 rounded shadow-sm flex items-center gap-3" x-data x-init="setTimeout(() => $el.remove(), 4000)">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <p class="font-medium">{{ session('returned') }}</p>
        </div>
    </div>
    @endif
    @if(session()->has('profile_saved'))
    <div class="max-w-7xl mx-auto px-4 mt-6">
        <div class="bg-primary/10 border-l-4 border-primary text-primary p-4 rounded shadow-sm flex items-center gap-3" x-data x-init="setTimeout(() => $el.remove(), 4000)">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <p class="font-medium">{{ session('profile_saved') }}</p>
        </div>
    </div>
    @endif
    @if(session()->has('review_saved'))
    <div class="max-w-7xl mx-auto px-4 mt-6">
        <div class="bg-[#1B7A53]/10 border-l-4 border-[#1B7A53] text-[#1B7A53] p-4 rounded shadow-sm" x-data x-init="setTimeout(() => $el.remove(), 4000)">
            {{ session('review_saved') }}
        </div>
    </div>
    @endif

    <!-- Header Section -->
    <div class="bg-primary pt-10 pb-16 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="w-24 h-24 rounded-full bg-surface/20 border-4 border-surface/40 flex items-center justify-center overflow-hidden flex-shrink-0 shadow-inner">
                    @if(auth()->user()->profile_photo)
                        <img src="{{ Storage::url(auth()->user()->profile_photo) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-4xl font-black text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="text-center md:text-left">
                    <p class="text-surface/80 text-sm font-semibold uppercase tracking-wider mb-1">Selamat Datang Kembali 👋</p>
                    <h1 class="text-3xl font-bold text-white mb-1">{{ auth()->user()->name }}</h1>
                    <p class="text-surface text-sm">{{ auth()->user()->email }}</p>
                </div>
                <div class="md:ml-auto grid grid-cols-3 gap-4 w-full md:w-auto text-center mt-6 md:mt-0">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl py-3 px-5 shadow-sm">
                        <p class="text-2xl font-bold text-white">{{ $rentals->count() }}</p>
                        <p class="text-xs text-surface/80 uppercase tracking-wide mt-1">Sewa</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl py-3 px-5 shadow-sm">
                        <p class="text-2xl font-bold text-white">{{ $activeRentals->count() }}</p>
                        <p class="text-xs text-surface/80 uppercase tracking-wide mt-1">Aktif</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl py-3 px-5 shadow-sm">
                        <p class="text-lg font-bold text-white mt-1">Rp{{ number_format($totalSpent/1000, 0, ',', '.') }}k</p>
                        <p class="text-xs text-surface/80 uppercase tracking-wide mt-1">Keluar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8" x-data="{ tab: 'dashboard' }">
        
        <!-- Tabs -->
        <div class="bg-white rounded-t-2xl shadow-sm border-b border-gray-100 flex overflow-x-auto">
            <button @click="tab = 'dashboard'"
                :class="tab === 'dashboard' ? 'border-b-2 border-primary text-primary font-bold bg-primary/5' : 'text-secondary hover:text-primary hover:bg-gray-50'"
                class="flex-1 py-4 px-6 text-sm font-medium whitespace-nowrap transition text-center">
                <span class="mr-2">🚀</span> Dasbor Utama
            </button>
            <button @click="tab = 'history'"
                :class="tab === 'history' ? 'border-b-2 border-primary text-primary font-bold bg-primary/5' : 'text-secondary hover:text-primary hover:bg-gray-50'"
                class="flex-1 py-4 px-6 text-sm font-medium whitespace-nowrap transition text-center">
                <span class="mr-2">📋</span> Riwayat Transaksi
            </button>
            <button @click="tab = 'profile'"
                :class="tab === 'profile' ? 'border-b-2 border-primary text-primary font-bold bg-primary/5' : 'text-secondary hover:text-primary hover:bg-gray-50'"
                class="flex-1 py-4 px-6 text-sm font-medium whitespace-nowrap transition text-center">
                <span class="mr-2">👤</span> Profil Saya
            </button>
            <button @click="tab = 'disputes'"
                :class="tab === 'disputes' ? 'border-b-2 border-primary text-primary font-bold bg-primary/5' : 'text-secondary hover:text-primary hover:bg-gray-50'"
                class="flex-1 py-4 px-6 text-sm font-medium whitespace-nowrap transition text-center">
                <span class="mr-2">⚠️</span> Pengaduan & Dispute
            </button>
        </div>

        <div class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-gray-100 p-6 md:p-8 min-h-[500px]">
            
            <!-- Dasbor Tab -->
            <div x-show="tab === 'dashboard'">
                
                @if($activeRentals->count() > 0)
                <div class="mb-10">
                    <h2 class="text-xl font-bold text-primary mb-6 flex items-center gap-2">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#1B7A53] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-[#1B7A53]"></span>
                        </span>
                        Penyewaan Sedang Aktif
                    </h2>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach($activeRentals as $rental)
                        <div class="bg-surface rounded-2xl border border-[#c4b3a8] overflow-hidden shadow-sm" x-data="countdown('{{ $rental->end_time->toISOString() }}')">
                            
                            <!-- Header Card -->
                            <div class="bg-primary text-white p-5 flex justify-between items-center">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-white/20 rounded-xl overflow-hidden flex-shrink-0">
                                        @if($rental->bike->image)
                                            <img src="{{ Storage::url($rental->bike->image) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-xl">🚲</div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg leading-tight">{{ $rental->bike->name }}</p>
                                        <p class="text-surface/80 text-xs uppercase tracking-wider">{{ $rental->bike->brand }}</p>
                                    </div>
                                </div>
                                <span class="bg-[#1B7A53] text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">Aktif Berjalan</span>
                            </div>

                            <div class="p-6 bg-white">
                                <!-- Grid Info Waktu -->
                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div class="bg-background rounded-xl p-4 border border-gray-100">
                                        <p class="text-xs text-secondary mb-1 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Waktu Mulai
                                        </p>
                                        <p class="font-bold text-primary text-lg">{{ $rental->start_time->format('H:i') }} <span class="text-sm font-normal text-secondary">WIB</span></p>
                                    </div>
                                    <div class="bg-background rounded-xl p-4 border border-gray-100">
                                        <p class="text-xs text-secondary mb-1 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Batas Kembali
                                        </p>
                                        <p class="font-bold text-lg" :class="urgent ? 'text-[#D9534F]' : 'text-primary'">
                                            {{ $rental->end_time->format('H:i') }} <span class="text-sm font-normal" :class="urgent ? 'text-[#D9534F]/80' : 'text-secondary'">WIB</span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Timer Besar -->
                                <div class="rounded-xl p-6 text-center border-2 transition-colors duration-300" 
                                     :class="urgent ? 'bg-[#D9534F]/5 border-[#D9534F]/20' : 'bg-background border-primary/10'">
                                    <p class="text-sm font-medium mb-2" :class="urgent ? 'text-[#D9534F]' : 'text-secondary'">Sisa Waktu Pemakaian</p>
                                    <p class="text-4xl md:text-5xl font-black tracking-wider" 
                                       style="font-variant-numeric: tabular-nums;"
                                       :class="urgent ? 'text-[#D9534F] animate-pulse' : 'text-primary'" x-text="display"></p>
                                </div>

                                <!-- Upload Bukti Pengembalian -->
                                <div class="mt-6 border-t border-gray-100 pt-6" x-data="{ showReturn: false }">
                                    <button @click="showReturn = !showReturn" wire:click="startReturn({{ $rental->id }})"
                                            class="w-full bg-primary/5 text-primary border border-primary/20 font-bold py-3 rounded-xl hover:bg-primary hover:text-white transition-all shadow-sm">
                                        Selesaikan & Kembalikan Sepeda
                                    </button>
                                    
                                    <div x-show="showReturn" x-collapse class="mt-4 bg-background border border-gray-200 rounded-xl p-5">
                                        <div class="flex items-start gap-3 mb-4">
                                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary flex-shrink-0 mt-0.5">📸</div>
                                            <div>
                                                <p class="text-sm font-bold text-primary mb-1">Upload Bukti Pengembalian</p>
                                                <p class="text-xs text-secondary leading-relaxed">Fotokan sepeda dengan jelas di lokasi pengembalian untuk verifikasi oleh pemilik.</p>
                                            </div>
                                        </div>
                                        
                                        <form wire:submit.prevent="submitReturn">
                                            
                                            <div class="relative border-2 border-dashed {{ $fotoBuktiKembali ? 'border-green-500 bg-green-50' : 'border-gray-300 bg-white' }} rounded-xl p-6 text-center hover:border-primary transition cursor-pointer mb-4">
                                                <input type="file" wire:model="fotoBuktiKembali" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                                @if($fotoBuktiKembali)
                                                    <svg class="mx-auto h-8 w-8 text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    <p class="text-sm font-bold text-green-700">Foto Bukti Berhasil Dimasukkan!</p>
                                                    <p class="text-xs text-green-600 mt-1">Siap untuk dikirimkan</p>
                                                @else
                                                    <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                                    <p class="text-sm text-secondary"><span class="text-primary font-medium">Klik untuk upload</span> bukti kembali</p>
                                                    <p class="text-xs text-gray-400 mt-1">PNG, JPG, max 4MB</p>
                                                @endif
                                            </div>
                                            @error('fotoBuktiKembali') <p class="text-[#D9534F] text-xs font-medium mb-3">{{ $message }}</p> @enderror
                                            
                                            <button type="submit"
                                                    class="w-full bg-[#1B7A53] text-white font-bold py-3 rounded-xl shadow-md hover:bg-[#156041] transition-all transform hover:-translate-y-0.5"
                                                    wire:loading.attr="disabled"
                                                    wire:loading.class="opacity-50 cursor-not-allowed">
                                                <span wire:loading.remove wire:target="submitReturn">Konfirmasi Pengembalian</span>
                                                <span wire:loading wire:target="submitReturn">Memproses...</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Jika tidak ada rental aktif, tampilkan rekomendasi besar -->
                @if($activeRentals->count() === 0)
                <div class="bg-background rounded-2xl border border-dashed border-gray-300 p-12 text-center mb-10">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-sm mx-auto mb-4">
                        <svg class="w-10 h-10 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2">Belum Ada Sewa Aktif</h3>
                    <p class="text-secondary mb-6 max-w-md mx-auto">Anda tidak sedang menyewa sepeda apapun. Mulai perjalanan Anda sekarang dengan menyewa e-bike terbaik di sekitar Anda.</p>
                    <a href="/" class="inline-flex items-center gap-2 bg-primary text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:bg-[#153043] transition">
                        Cari Sepeda
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
                @endif
                
                <!-- Rekomendasi (Tetap Tampil Bawah) -->
                <div class="border-t border-gray-100 pt-8 mt-8">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-primary">Rekomendasi Sepeda Tersedia</h2>
                        <a href="/#bikes" class="text-primary text-sm font-semibold hover:underline">Lihat Semua →</a>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach($recommendedBikes as $bike)
                        <div class="bg-surface rounded-xl overflow-hidden shadow-sm hover:shadow-md transition border border-[#c4b3a8] group">
                            <div class="h-40 bg-white overflow-hidden relative">
                                @if($bike->image)
                                    <img src="{{ Storage::url($bike->image) }}" alt="{{ $bike->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-4xl">🚲</div>
                                @endif
                                <div class="absolute top-2 right-2">
                                    <span class="bg-black/60 text-white text-xs font-bold px-2 py-1 rounded backdrop-blur-sm">{{ $bike->battery_level }}% 🔋</span>
                                </div>
                            </div>
                            <div class="p-4 bg-white">
                                <h3 class="font-bold text-primary text-base line-clamp-1 mb-2">{{ $bike->name }}</h3>
                                <div class="flex justify-between items-center">
                                    <span class="text-primary font-bold text-base">Rp{{ number_format($bike->price_per_30_minutes ?? 5000, 0, ',', '.') }}<span class="text-xs text-secondary font-normal">/30 mnt</span></span>
                                    <a href="/bike/{{ $bike->id }}" class="text-sm bg-primary/10 text-primary font-bold px-3 py-1.5 rounded-lg hover:bg-primary hover:text-white transition">Sewa</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- Riwayat Tab (Minimalist) -->
            <div x-show="tab === 'history'" style="display:none">
                <h2 class="text-xl font-bold text-primary mb-6">Riwayat Transaksi</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-background border-b border-gray-200">
                                <th class="p-4 text-xs font-bold text-secondary uppercase tracking-wider rounded-tl-xl">Detail Sepeda</th>
                                <th class="p-4 text-xs font-bold text-secondary uppercase tracking-wider">Tanggal & Waktu</th>
                                <th class="p-4 text-xs font-bold text-secondary uppercase tracking-wider">Total Biaya</th>
                                <th class="p-4 text-xs font-bold text-secondary uppercase tracking-wider">Status</th>
                                <th class="p-4 text-xs font-bold text-secondary uppercase tracking-wider rounded-tr-xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($rentals as $rental)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-surface flex-shrink-0 overflow-hidden border border-gray-200">
                                            @if($rental->bike->image)
                                                <img src="{{ Storage::url($rental->bike->image) }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-bold text-primary text-sm">{{ $rental->bike->name }}</p>
                                            <p class="text-xs text-secondary">{{ $this->formatDurasiBahasa($rental->duration) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-sm text-primary">{{ $rental->start_time->format('d M Y, H:i') }}</td>
                                <td class="p-4 text-sm font-bold text-primary">Rp{{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                <td class="p-4">
                                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2">
                                        @if($rental->status === 'pending')
                                            <a href="/bike/{{ $rental->bike_id }}?rental={{ $rental->id }}" title="Klik untuk Melanjutkan Pembayaran">
                                                <span class="px-3 py-1 text-xs font-bold rounded-full cursor-pointer hover:bg-yellow-200 transition bg-yellow-100 text-yellow-700">
                                                    Menunggu Konfirmasi (Bayar)
                                                </span>
                                            </a>
                                        @else
                                            <span class="px-3 py-1 text-xs font-bold rounded-full 
                                                {{ $rental->status === 'active' ? 'bg-blue-100 text-blue-700' : '' }}
                                                {{ $rental->status === 'completed' ? 'bg-[#1B7A53]/20 text-[#1B7A53]' : '' }}
                                                {{ $rental->status === 'cancelled' ? 'bg-[#D9534F]/20 text-[#D9534F]' : '' }}">
                                                {{ match($rental->status) { 'active' => 'Aktif', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', default => $rental->status } }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-wrap gap-2">
                                        @if($rental->status === 'pending')
                                            <a href="/bike/{{ $rental->bike_id }}?rental={{ $rental->id }}" class="inline-flex items-center px-3 py-2 rounded-lg bg-primary text-white text-xs font-bold hover:bg-[#153043] transition">
                                                Lanjut Bayar
                                            </a>
                                        @endif
                                        @if(in_array($rental->status, ['active', 'completed']))
                                            <a href="/receipt/rental/{{ $rental->id }}" target="_blank" class="inline-flex items-center px-3 py-2 rounded-lg border border-primary text-primary text-xs font-bold hover:bg-primary hover:text-white transition">
                                                Cetak Struk
                                            </a>
                                        @endif
                                        @if($rental->status === 'completed' && $rental->return_proof_image && !$rental->reviews->where('user_id', auth()->id())->where('reviewable_type', 'bike')->count())
                                            <button type="button" wire:click="$set('reviewRentalId', {{ $rental->id }})" class="inline-flex items-center px-3 py-2 rounded-lg bg-yellow-100 text-yellow-800 text-xs font-bold hover:bg-yellow-200 transition">
                                                Beri Ulasan
                                            </button>
                                        @endif
                                    </div>
                                    @if($reviewRentalId === $rental->id)
                                        <form wire:submit.prevent="submitReview({{ $rental->id }})" class="mt-3 rounded-xl border border-gray-200 bg-background p-4 space-y-3 min-w-72">
                                            <select wire:model="reviewRating" class="w-full border-gray-200 rounded-lg text-sm">
                                                <option value="5">5 - Sangat Baik</option>
                                                <option value="4">4 - Baik</option>
                                                <option value="3">3 - Cukup</option>
                                                <option value="2">2 - Buruk</option>
                                                <option value="1">1 - Sangat Buruk</option>
                                            </select>
                                            <textarea wire:model="reviewComment" rows="2" class="w-full border-gray-200 rounded-lg text-sm" placeholder="Ceritakan pengalaman sewa..."></textarea>
                                            <button type="submit" class="w-full bg-primary text-white font-bold py-2 rounded-lg text-xs">Kirim Ulasan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-12 text-center text-secondary">Belum ada riwayat transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Profil Tab (Minimalist) -->
            <div x-show="tab === 'profile'" style="display:none">
                <div class="max-w-2xl mx-auto">
                    <h2 class="text-xl font-bold text-primary mb-6">Profil Saya</h2>
                    <form wire:submit.prevent="saveProfile" class="space-y-6">
                        <!-- Photo Upload Area -->
                        <div class="bg-background rounded-xl p-6 border border-gray-100 flex items-center gap-6">
                            <div class="w-20 h-20 rounded-full bg-surface overflow-hidden flex-shrink-0 border-2 border-white shadow-sm">
                                @if(auth()->user()->profile_photo)
                                    <img src="{{ Storage::url(auth()->user()->profile_photo) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-primary font-bold text-2xl">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <label class="block text-sm font-bold text-primary mb-2">Ubah Foto Profil</label>
                                <input type="file" wire:model="profile_photo" accept="image/*" class="w-full text-sm text-secondary file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-secondary uppercase mb-2">Nama Lengkap</label>
                                <input type="text" value="{{ auth()->user()->name }}" disabled class="w-full bg-gray-50 border-gray-200 text-gray-500 rounded-lg text-sm px-4 py-3 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-secondary uppercase mb-2">Email</label>
                                <input type="email" value="{{ auth()->user()->email }}" disabled class="w-full bg-gray-50 border-gray-200 text-gray-500 rounded-lg text-sm px-4 py-3 cursor-not-allowed">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-secondary uppercase mb-2">Biografi / Catatan</label>
                            <textarea wire:model="bio" rows="4" class="w-full bg-white border-gray-200 focus:border-primary focus:ring-primary rounded-lg text-sm px-4 py-3 resize-none" placeholder="Tulis sedikit tentang Anda..."></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-secondary uppercase mb-2">Link Sosial Media</label>
                            <input type="url" wire:model="social_link" class="w-full bg-white border-gray-200 focus:border-primary focus:ring-primary rounded-lg text-sm px-4 py-3" placeholder="https://instagram.com/...">
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="bg-primary text-white font-bold py-3 px-8 rounded-xl shadow hover:bg-[#153043] transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Pengaduan Tab -->
            <div x-show="tab === 'disputes'" style="display:none">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Form Pengaduan -->
                    <div class="lg:col-span-1 bg-background rounded-xl p-6 border border-gray-100 h-fit">
                        <h3 class="text-lg font-bold text-primary mb-4">Buat Pengaduan Baru</h3>
                        
                        @if(session()->has('dispute_submitted'))
                            <div class="bg-[#1B7A53]/10 border-l-4 border-[#1B7A53] text-[#1B7A53] p-4 rounded mb-4 text-xs font-semibold">
                                {{ session('dispute_submitted') }}
                            </div>
                        @endif

                        <form wire:submit.prevent="submitDispute" class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-secondary uppercase mb-2">Jenis Pengaduan</label>
                                <select wire:model="disputeType" class="w-full bg-white border border-gray-200 rounded-lg text-sm px-4 py-2.5 focus:border-primary focus:ring-primary">
                                    <option value="other">Lainnya (Other)</option>
                                    <option value="billing">Masalah Pembayaran (Billing)</option>
                                    <option value="bike_condition">Kondisi Sepeda (Bike Condition)</option>
                                </select>
                                @error('disputeType') <p class="text-[#D9534F] text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-secondary uppercase mb-2">Terkait Penyewaan (Opsional)</label>
                                <select wire:model="disputeRentalId" class="w-full bg-white border border-gray-200 rounded-lg text-sm px-4 py-2.5 focus:border-primary focus:ring-primary">
                                    <option value="">-- Tidak Ada / Umum --</option>
                                    @foreach($rentals as $rental)
                                        <option value="{{ $rental->id }}">ID: {{ $rental->id }} - {{ $rental->bike->name }} ({{ $rental->start_time->format('d M Y') }})</option>
                                    @endforeach
                                </select>
                                @error('disputeRentalId') <p class="text-[#D9534F] text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-secondary uppercase mb-2">Judul</label>
                                <input type="text" wire:model="disputeTitle" class="w-full bg-white border border-gray-200 rounded-lg text-sm px-4 py-2.5 focus:border-primary focus:ring-primary" placeholder="Masukkan judul singkat...">
                                @error('disputeTitle') <p class="text-[#D9534F] text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-secondary uppercase mb-2">Deskripsi Detail</label>
                                <textarea wire:model="disputeDescription" rows="4" class="w-full bg-white border border-gray-200 rounded-lg text-sm px-4 py-2.5 focus:border-primary focus:ring-primary resize-none" placeholder="Jelaskan masalah secara detail..."></textarea>
                                @error('disputeDescription') <p class="text-[#D9534F] text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="w-full bg-primary text-white font-bold py-3 rounded-xl shadow hover:bg-[#153043] transition">
                                Kirim Pengaduan
                            </button>
                        </form>
                    </div>

                    <!-- Daftar Pengaduan -->
                    <div class="lg:col-span-2 space-y-4">
                        <h3 class="text-lg font-bold text-primary mb-4">Riwayat Pengaduan Anda</h3>
                        
                        @forelse($disputes as $displayDispute)
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold text-primary">#{{ $displayDispute->id }}</span>
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full
                                            {{ $displayDispute->type === 'billing' ? 'bg-blue-100 text-blue-700' : '' }}
                                            {{ $displayDispute->type === 'bike_condition' ? 'bg-orange-100 text-orange-700' : '' }}
                                            {{ $displayDispute->type === 'other' ? 'bg-gray-100 text-gray-700' : '' }}">
                                            {{ match($displayDispute->type) { 'billing' => 'Pembayaran', 'bike_condition' => 'Kondisi Sepeda', default => 'Lainnya' } }}
                                        </span>
                                    </div>
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full
                                        {{ $displayDispute->status === 'open' ? 'bg-red-100 text-red-700' : '' }}
                                        {{ $displayDispute->status === 'in_progress' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $displayDispute->status === 'resolved' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $displayDispute->status === 'closed' ? 'bg-gray-100 text-gray-700' : '' }}">
                                        {{ strtoupper($displayDispute->status) }}
                                    </span>
                                </div>
                                <h4 class="font-bold text-primary text-base mb-1">{{ $displayDispute->title }}</h4>
                                <p class="text-secondary text-sm leading-relaxed mb-3">{{ $displayDispute->description }}</p>
                                <div class="flex justify-between items-center text-xs text-secondary border-t border-gray-50 pt-2">
                                    <span>Dilaporkan: {{ $displayDispute->created_at->format('d M Y H:i') }}</span>
                                    @if($displayDispute->rental_id)
                                        <span>ID Rental: #{{ $displayDispute->rental_id }}</span>
                                    @endif
                                </div>
                                
                                @if($displayDispute->admin_notes)
                                    <div class="mt-3 bg-gray-50 rounded-lg p-3 border border-gray-100">
                                        <p class="text-xs font-bold text-primary mb-1">Catatan Admin:</p>
                                        <p class="text-xs text-secondary italic">{{ $displayDispute->admin_notes }}</p>
                                        @if($displayDispute->resolved_at)
                                            <p class="text-[10px] text-gray-400 mt-1">Diselesaikan: {{ $displayDispute->resolved_at->format('d M Y H:i') }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-12 text-secondary bg-gray-50 rounded-xl border border-gray-100">
                                Belum ada riwayat pengaduan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<script>
function countdown(endTimeStr) {
    return {
        display: '--:--:--',
        urgent: false,
        init() {
            this.update();
            setInterval(() => this.update(), 1000);
        },
        update() {
            const end = new Date(endTimeStr).getTime();
            const now = Date.now();
            const diff = end - now;
            if (diff <= 0) { this.display = 'HABIS!'; this.urgent = true; return; }
            const h = Math.floor(diff / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);
            this.urgent = diff < 600000; // < 10 mins urgent
            this.display = (h > 0 ? String(h).padStart(2,'0') + ':' : '') + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
        }
    }
}
</script>
