<div>
    <!-- Navbar (Bisa diekstrak ke layout nanti) -->
    <nav class="bg-primary text-white py-4 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2 hover:opacity-80 transition">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span class="font-medium text-sm">Kembali</span>
            </a>
            <div class="flex items-center gap-2 absolute left-1/2 transform -translate-x-1/2 hidden md:flex">
                <img src="{{ asset('images/logo.png') }}" alt="Volt Ride Logo" class="h-8 w-auto">
                <span class="text-lg font-bold text-white">Volt Ride</span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="/user/dashboard" class="w-9 h-9 rounded-full bg-surface text-primary flex items-center justify-center font-bold shadow-sm hover:scale-105 transition">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </a>
                @else
                    <a href="/login" class="text-sm font-semibold hover:text-surface transition">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="bg-background min-h-screen pb-24 pt-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session()->has('message'))
                <div class="bg-green-50 border-l-4 border-[#1B7A53] text-[#1B7A53] p-4 rounded shadow-sm mb-6 flex items-center gap-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <p class="font-medium">{{ session('message') }}</p>
                </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Kiri: Galeri & Spesifikasi -->
                <div class="w-full lg:w-2/3 space-y-8">
                    
                    <!-- Galeri Gambar -->
                    <div class="bg-surface rounded-2xl p-2 border border-[#c4b3a8] shadow-sm">
                        <div class="relative h-[400px] md:h-[500px] bg-white rounded-xl overflow-hidden flex items-center justify-center">
                            @if($bike->image)
                                <img src="{{ Storage::url($bike->image) }}" alt="{{ $bike->name }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=1000&q=80" alt="Placeholder" class="w-full h-full object-cover">
                            @endif
                            <div class="absolute top-4 right-4 flex gap-2">
                                <button class="w-10 h-10 rounded-full bg-white/80 backdrop-blur-sm text-primary flex items-center justify-center hover:bg-white transition shadow-md">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                </button>
                                <button class="w-10 h-10 rounded-full bg-white/80 backdrop-blur-sm text-primary flex items-center justify-center hover:bg-white transition shadow-md">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Judul & Info Dasar (Mobile View mostly, Desktop sticky right) -->
                    <div class="lg:hidden">
                        <div class="flex items-center gap-2 mb-2 text-sm text-secondary font-medium uppercase tracking-wider">
                            <span>{{ $bike->brand ?? 'E-BIKE' }}</span>
                            <span>•</span>
                            <span class="flex items-center text-yellow-500"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg> 4.8 (124)</span>
                        </div>
                        <p class="text-2xl font-bold text-primary mb-4">Rp{{ number_format($bike->price_per_30_minutes ?? 5000, 0, ',', '.') }}<span class="text-sm text-secondary font-normal">/30 mnt</span></p>
                    </div>

                    <!-- Spesifikasi -->
                    <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                        <h2 class="text-xl font-bold text-primary mb-6">Spesifikasi Sepeda</h2>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="flex flex-col items-center p-4 bg-background rounded-xl">
                                <svg class="w-8 h-8 text-primary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                <span class="text-xs text-secondary mb-1">Baterai</span>
                                <span class="font-bold text-primary">{{ $bike->battery_level ?? 100 }}%</span>
                            </div>
                            <div class="flex flex-col items-center p-4 bg-background rounded-xl">
                                <svg class="w-8 h-8 text-primary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="text-xs text-secondary mb-1">Max Jarak</span>
                                <span class="font-bold text-primary">45 KM</span>
                            </div>
                            <div class="flex flex-col items-center p-4 bg-background rounded-xl">
                                <svg class="w-8 h-8 text-primary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                <span class="text-xs text-secondary mb-1">Kecepatan Max</span>
                                <span class="font-bold text-primary">25 KM/J</span>
                            </div>
                            <div class="flex flex-col items-center p-4 bg-background rounded-xl">
                                <svg class="w-8 h-8 text-primary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span class="text-xs text-secondary mb-1">Kapasitas</span>
                                <span class="font-bold text-primary">1 Orang</span>
                            </div>
                        </div>
                        
                        <div class="mt-8">
                            <h3 class="font-bold text-primary mb-3">Deskripsi</h3>
                            <p class="text-secondary leading-relaxed text-sm">
                                {{ $bike->description ?? 'E-Bike premium dengan desain modern dan ergonomis. Sangat cocok untuk perjalanan dalam kota, bebas polusi dan suara. Dilengkapi dengan keranjang depan dan suspensi empuk untuk kenyamanan maksimal.' }}
                            </p>
                        </div>
                    </div>

                     <!-- Owner Info -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-surface rounded-full flex items-center justify-center text-primary font-bold text-xl uppercase">
                                {{ substr($bike->owner->name ?? 'P', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-xs text-secondary mb-1">Pemilik Sepeda</p>
                                <p class="font-bold text-primary">{{ $bike->owner->name ?? 'Pemilik Rental' }}</p>
                                <p class="text-xs flex items-center text-secondary mt-1">
                                    <svg class="w-3 h-3 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Terverifikasi
                                </p>
                            </div>
                        </div>
                        @if($bike->owner && $bike->owner->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $bike->owner->phone) }}?text=Halo%20{{ urlencode($bike->owner->name) }},%20saya%20tertarik%20dengan%20sepeda%20{{ urlencode($bike->name) }}%20Anda." target="_blank" class="border border-primary text-primary hover:bg-primary hover:text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center justify-center">
                                Kirim Pesan
                            </a>
                        @else
                            <button disabled class="border border-gray-300 text-gray-400 px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed">
                                No HP Tidak Tersedia
                            </button>
                        @endif
                    </div>

                    <!-- Ulasan Penyewa -->
                    <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-bold text-primary flex items-center gap-2">
                                Ulasan Penyewa
                            </h2>
                            <span class="text-secondary text-sm">{{ $reviews->count() }} Ulasan</span>
                        </div>

                        <div class="space-y-6">
                            @forelse($reviews as $review)
                            <div class="border-b border-gray-100 pb-6 last:border-0 last:pb-0">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold">
                                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-primary text-sm">{{ $review->user->name }}</p>
                                            <p class="text-xs text-secondary">{{ $review->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div class="flex text-yellow-400 text-xs">
                                        {{ str_repeat('⭐', $review->rating) }}
                                    </div>
                                </div>
                                <p class="text-secondary text-sm ml-13">{{ $review->comment }}</p>
                            </div>
                            @empty
                            <p class="text-secondary text-sm">Belum ada ulasan untuk sepeda ini.</p>
                            @endforelse
                        </div>

                        @if($pernahMenyewa)
                        <div class="mt-8 border-t border-gray-100 pt-8" x-data="{ tampilkanUlasan: false }">
                            <button @click="tampilkanUlasan = !tampilkanUlasan" class="w-full py-3 border border-primary text-primary font-bold rounded-xl hover:bg-primary hover:text-white transition">
                                Tulis Ulasan Anda
                            </button>
                            
                            <div x-show="tampilkanUlasan" class="mt-4 bg-background p-6 rounded-xl border border-gray-200">
                                <form wire:submit.prevent="kirimUlasan">
                                    <div class="mb-4">
                                        <label class="block text-sm font-bold text-primary mb-2">Rating</label>
                                        <select wire:model="ratingUlasan" class="w-full border-gray-200 rounded-lg text-sm px-4 py-3 focus:ring-primary focus:border-primary">
                                            <option value="5">⭐⭐⭐⭐⭐ Sangat Baik</option>
                                            <option value="4">⭐⭐⭐⭐ Baik</option>
                                            <option value="3">⭐⭐⭐ Cukup</option>
                                            <option value="2">⭐⭐ Buruk</option>
                                            <option value="1">⭐ Sangat Buruk</option>
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-sm font-bold text-primary mb-2">Komentar</label>
                                        <textarea wire:model="komentarUlasan" rows="3" class="w-full border-gray-200 rounded-lg text-sm px-4 py-3 focus:ring-primary focus:border-primary" placeholder="Ceritakan pengalaman Anda..."></textarea>
                                    </div>
                                    <button type="submit" class="bg-primary text-white font-bold py-2 px-6 rounded-lg shadow-sm hover:bg-[#153043] transition">
                                        Kirim Ulasan
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif
                    </div>

                </div>

                <!-- Kanan: Sticky CTA Booking Panel -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 lg:sticky lg:top-8">
                        
                        <div class="hidden lg:block mb-6 border-b border-gray-100 pb-6">
                            <div class="flex items-center gap-2 mb-2 text-sm text-secondary font-medium uppercase tracking-wider">
                                <span>{{ $bike->brand ?? 'E-BIKE' }}</span>
                            </div>
                            <h1 class="text-2xl font-bold text-primary mb-2">{{ $bike->name }}</h1>
                            <p class="text-2xl font-bold text-primary">Rp{{ number_format($bike->price_per_30_minutes ?? 5000, 0, ',', '.') }}<span class="text-sm text-secondary font-normal">/30 mnt</span></p>
                        </div>

                        @if($pendingRental)
                        <form wire:submit.prevent="lanjutkanPembayaran">
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                                <p class="font-bold text-yellow-800 mb-1">Transaksi Menunggu Pembayaran</p>
                                <p class="text-sm text-yellow-700">Rental #{{ $pendingRental->id }} siap dilanjutkan. Setelah bayar, sewa langsung aktif.</p>
                            </div>
                            <div class="mb-6">
                                <h3 class="text-sm font-bold text-primary mb-3">Metode Pembayaran</h3>
                                <div class="grid grid-cols-2 gap-3">
                                     @foreach(['Cash', 'DANA', 'QRIS', 'Transfer Bank'] as $method)
                                     <label class="relative cursor-pointer">
                                         <input type="radio" wire:model.live="metodePembayaran" value="{{ $method }}" class="sr-only">
                                         <div class="p-3 border rounded-xl text-sm font-medium transition text-center flex items-center justify-center gap-2
                                             {{ $metodePembayaran === $method ? 'bg-surface border-primary text-primary' : 'text-secondary hover:border-surface bg-white' }}">
                                             {{ $method }}
                                         </div>
                                     </label>
                                     @endforeach
                                 </div>
                            </div>
                            @if($bike->owner && $bike->owner->phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $bike->owner->phone) }}?text={{ urlencode('Halo '.$bike->owner->name.', saya mau konfirmasi pembayaran rental #'.$pendingRental->id.' untuk '.$bike->name) }}" target="_blank" class="mb-4 block w-full text-center border border-[#1B7A53] text-[#1B7A53] font-bold py-3 rounded-xl hover:bg-[#1B7A53] hover:text-white transition">
                                    Hubungi Owner via WhatsApp
                                </a>
                            @endif
                            <div class="bg-background rounded-xl p-4 mb-6">
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-primary">Total Bayar</span>
                                    <span class="text-xl font-bold text-[#D9534F]">Rp{{ number_format($pendingRental->payment?->amount ?? ($pendingRental->total_price + $pendingRental->platform_fee), 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg hover:bg-[#153043] transition">
                                Konfirmasi Pembayaran
                            </button>
                        </form>
                        @elseif($bike->status === 'available' || !isset($bike->status))
                        <form wire:submit.prevent="prosesSewaSepeda">
                            
                            <!-- Durasi Selection -->
                            <div class="mb-6">
                                <h3 class="text-sm font-bold text-primary mb-3">Pilih Durasi Sewa</h3>
                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <button type="button" wire:click="$set('durasi', 30)" class="py-3 border rounded-xl text-sm font-medium transition text-center {{ $durasi == 30 ? 'bg-surface border-primary text-primary' : 'border-gray-200 text-secondary hover:border-surface' }}">
                                        30 Menit
                                    </button>
                                    <button type="button" wire:click="$set('durasi', 60)" class="py-3 border rounded-xl text-sm font-medium transition text-center {{ $durasi == 60 ? 'bg-surface border-primary text-primary' : 'border-gray-200 text-secondary hover:border-surface' }}">
                                        1 Jam
                                    </button>
                                    <button type="button" wire:click="$set('durasi', 120)" class="py-3 border rounded-xl text-sm font-medium transition text-center {{ $durasi == 120 ? 'bg-surface border-primary text-primary' : 'border-gray-200 text-secondary hover:border-surface' }}">
                                        2 Jam
                                    </button>
                                    <button type="button" wire:click="$set('durasi', 240)" class="py-3 border rounded-xl text-sm font-medium transition text-center {{ $durasi == 240 ? 'bg-surface border-primary text-primary' : 'border-gray-200 text-secondary hover:border-surface' }}">
                                        4 Jam
                                    </button>
                                </div>
                                <div class="relative">
                                    <input type="number" wire:model.live="durasi" min="30" step="30" class="w-full bg-background border-none rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-primary" placeholder="Atau ketik manual (menit)">
                                    <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-secondary text-sm">Menit</span>
                                </div>
                                <p class="text-xs text-secondary mt-1.5 px-1 flex items-center justify-between">
                                    <span>Durasi Sewa:</span>
                                    <span class="font-bold text-primary">{{ $this->formatDurasiBahasa($durasi) }}</span>
                                </p>
                            </div>

                            <!-- Payment Method as Radio Cards -->
                            <div class="mb-6">
                                <h3 class="text-sm font-bold text-primary mb-3">Metode Pembayaran</h3>
                                <div class="grid grid-cols-2 gap-3">
                                     @foreach(['Cash', 'DANA', 'QRIS', 'Transfer Bank'] as $method)
                                     <label class="relative cursor-pointer">
                                         <input type="radio" wire:model.live="metodePembayaran" value="{{ $method }}" class="sr-only">
                                         <div class="p-3 border rounded-xl text-sm font-medium transition text-center flex items-center justify-center gap-2
                                             {{ $metodePembayaran === $method ? 'bg-surface border-primary text-primary' : 'text-secondary hover:border-surface bg-white' }}">
                                             {{ $method }}
                                             @if($metodePembayaran === $method)
                                                 <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                             @endif
                                         </div>
                                     </label>
                                     @endforeach
                                 </div>
                            </div>

                            <!-- Verifikasi Sebelum Sewa -->
                            <div class="mb-6 border-t border-gray-100 pt-6">
                                <h3 class="text-sm font-bold text-primary mb-3">Verifikasi Keamanan</h3>
                                
                                <!-- No HP / WhatsApp -->
                                <div class="mb-4">
                                    <label class="block text-sm font-bold text-primary mb-2">No. HP / WhatsApp Aktif</label>
                                    <input type="text" wire:model="phone" class="w-full bg-background border-none rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-primary" placeholder="0812XXXXXXXX">
                                    @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <!-- Selfie Upload -->
                                <div class="mb-4">
                                    <div class="relative border-2 border-dashed {{ $fotoSelfie ? 'border-green-500 bg-green-50' : 'border-gray-300 bg-white' }} rounded-xl p-4 text-center hover:border-primary transition cursor-pointer">
                                        <input type="file" wire:model="fotoSelfie" accept="image/*" capture="user" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                        <div class="flex flex-col items-center justify-center pointer-events-none">
                                            @if($fotoSelfie)
                                                <svg class="w-8 h-8 text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                <p class="text-sm font-bold text-green-700">Selfie Tersimpan!</p>
                                            @else
                                                <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                <p class="text-sm text-secondary"><span class="text-primary font-medium">Ambil Selfie</span> Wajah Anda</p>
                                            @endif
                                        </div>
                                    </div>
                                    @error('fotoSelfie') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <!-- Lokasi -->
                                <div>
                                    <button type="button" onclick="navigator.geolocation.getCurrentPosition(function(pos) { @this.set('lokasiLatitude', pos.coords.latitude); @this.set('lokasiLongitude', pos.coords.longitude); })" class="w-full flex items-center justify-center gap-2 py-3 px-4 border border-gray-200 rounded-xl bg-white hover:bg-gray-50 transition shadow-sm text-sm font-medium {{ $lokasiLatitude ? 'border-green-500 text-green-700' : 'text-primary' }}">
                                        @if($lokasiLatitude)
                                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                            Lokasi Didapatkan
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            Izinkan Akses Lokasi (GPS)
                                        @endif
                                    </button>
                                    @error('lokasiLatitude') <span class="text-red-500 text-xs mt-1 block">Lokasi diwajibkan untuk keamanan.</span> @enderror
                                </div>
                            </div>

                            <!-- Total Summary -->
                            <div class="bg-background rounded-xl p-4 mb-6">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm text-secondary">Durasi Sewa</span>
                                    <span class="text-sm font-medium text-primary">{{ $durasi }} Menit</span>
                                </div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm text-secondary">Biaya Sewa</span>
                                    <span class="text-sm font-medium text-primary">Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-sm text-secondary">Platform Fee (10%)</span>
                                    <span class="text-sm font-medium text-primary">Rp{{ number_format($biayaAplikasi, 0, ',', '.') }}</span>
                                </div>
                                <div class="border-t border-gray-200 pt-3 flex justify-between items-center">
                                    <span class="font-bold text-primary">Total Bayar</span>
                                    <span class="text-xl font-bold text-[#D9534F]">Rp{{ number_format($totalAkhir, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            @if($bike->owner && $bike->owner->phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $bike->owner->phone) }}?text={{ urlencode('Halo '.$bike->owner->name.', saya mau bertanya sebelum bayar untuk sepeda '.$bike->name) }}" target="_blank" class="mb-4 block w-full text-center border border-[#1B7A53] text-[#1B7A53] font-bold py-3 rounded-xl hover:bg-[#1B7A53] hover:text-white transition">
                                    Tanya Owner via WhatsApp
                                </a>
                            @endif

                            @auth
                                <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg hover:bg-[#153043] hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                                    Checkout Sekarang
                                </button>
                                <p class="text-center text-xs text-secondary mt-4">Dengan menekan tombol, Anda menyetujui <a href="#" class="text-primary underline">Syarat & Ketentuan</a>.</p>
                            @else
                                <a href="/login" class="block w-full text-center bg-primary text-white font-bold py-4 rounded-xl shadow-lg hover:bg-[#153043] hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                                    Masuk untuk Menyewa
                                </a>
                            @endauth
                        </form>
                        @else
                            <div class="bg-red-50 border border-[#D9534F]/30 rounded-xl p-5 text-center mt-6">
                                <div class="w-12 h-12 bg-red-100 text-[#D9534F] rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <p class="text-[#D9534F] font-bold text-lg mb-1">Tidak Tersedia</p>
                                <p class="text-[#D9534F]/80 text-sm">Sepeda ini sedang disewa atau dalam perbaikan.</p>
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
