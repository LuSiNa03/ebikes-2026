<div class="font-sans">
    <!-- ====== NAVBAR ====== -->
    <nav class="bg-primary text-white sticky top-0 z-50 shadow-lg" x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="#hero" class="flex items-center gap-2.5 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Volt Ride Logo" class="h-10 w-auto">
                    <span class="text-xl font-bold tracking-tight">Volt Ride</span>
                </a>

                <!-- Desktop Nav Links -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-sm font-medium text-white/80 hover:text-white transition">Fitur</a>
                    <a href="#stats" class="text-sm font-medium text-white/80 hover:text-white transition">Kenapa Kami</a>
                    <a href="#testimonials" class="text-sm font-medium text-white/80 hover:text-white transition">Testimoni</a>
                    <a href="#catalog" class="text-sm font-medium text-white/80 hover:text-white transition">Sepeda</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-3">
                    @auth
                        <a href="/user/dashboard" class="hidden md:flex items-center gap-2 text-sm font-medium text-white/80 hover:text-white transition">
                            <div class="w-8 h-8 rounded-full bg-surface text-primary font-bold flex items-center justify-center text-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                        </a>
                    @else
                        <a href="/login" class="hidden md:block text-sm font-medium text-white/80 hover:text-white transition">Masuk</a>
                        <a href="/register" class="bg-surface text-primary text-sm font-bold px-4 py-2 rounded-lg hover:bg-surface/90 transition shadow-sm">Daftar Gratis</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ====== HERO SECTION ====== -->
    <section id="hero" class="relative min-h-screen flex items-center overflow-hidden bg-primary">
        <!-- Background decorative blobs -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-[600px] h-[600px] rounded-full bg-secondary/30 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] rounded-full bg-surface/10 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] rounded-full bg-secondary/10 blur-3xl"></div>
        </div>

        <!-- Grid overlay -->
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.05) 1px, transparent 0); background-size: 40px 40px;"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left: Text Content -->
            <div>
                <div class="inline-flex items-center gap-2 bg-surface/20 text-surface text-xs font-bold px-3 py-1.5 rounded-full mb-6 border border-surface/30">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-surface opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-surface"></span>
                    </span>
                    Platform Sewa E-Bike #1 di Indonesia
                </div>

                <h1 class="text-5xl md:text-6xl font-extrabold text-white leading-tight mb-6">
                    Jelajahi Kota <br>
                    <span class="text-surface">Lebih Bebas</span><br>
                    Tanpa Polusi
                </h1>

                <p class="text-white/70 text-lg leading-relaxed mb-8 max-w-lg">
                    Sewa sepeda listrik premium dalam hitungan menit. Ramah lingkungan, hemat biaya, dan tersedia di ratusan titik di seluruh kota.
                </p>

                <div class="flex flex-wrap gap-4 mb-12">
                    <a href="#catalog" class="inline-flex items-center gap-2 bg-surface text-primary font-bold px-6 py-3.5 rounded-xl shadow-lg hover:bg-surface/90 hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        Mulai Sewa Sekarang
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#features" class="inline-flex items-center gap-2 border border-white/20 text-white/80 hover:text-white hover:border-white/40 font-medium px-6 py-3.5 rounded-xl transition-all duration-200">
                        Pelajari Lebih Lanjut
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                </div>

                <!-- Social Proof -->
                <div class="flex items-center gap-6">
                    <div class="flex -space-x-2">
                        @foreach(['B','A','D','R','S'] as $i => $l)
                        <div class="w-9 h-9 rounded-full border-2 border-primary flex items-center justify-center font-bold text-xs text-white" style="background: {{ ['#456882','#1B7A53','#1B3C53','#456882','#1B7A53'][$i] }}">{{ $l }}</div>
                        @endforeach
                    </div>
                    <div>
                        <div class="flex text-yellow-400 text-sm mb-0.5">⭐⭐⭐⭐⭐</div>
                        <p class="text-white/60 text-xs">Dipercaya <span class="text-white font-bold">10.000+</span> pengguna aktif</p>
                    </div>
                </div>
            </div>

            <!-- Right: Hero Image / Illustration -->
            <div class="hidden lg:block relative">
                <div class="relative w-full aspect-square max-w-lg mx-auto">
                    <!-- Decorative rings -->
                    <div class="absolute inset-0 rounded-full border border-white/10 animate-pulse"></div>
                    <div class="absolute inset-8 rounded-full border border-white/10"></div>
                    <div class="absolute inset-16 rounded-full border border-surface/20"></div>

                    <!-- Main image card -->
                    <div class="absolute inset-12 rounded-3xl overflow-hidden shadow-2xl bg-gradient-to-br from-secondary to-primary border border-white/10">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80" alt="E-Bike" class="w-full h-full object-cover mix-blend-overlay opacity-60">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-32 h-32 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M12 2a10 10 0 100 20 10 10 0 000-20z M12 8v4l3 3"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Floating stat cards -->
                    <div class="absolute top-4 -left-4 bg-white rounded-2xl p-3 shadow-xl">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-[#1B7A53]/10 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-[#1B7A53]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                            </div>
                            <div>
                                <p class="text-primary font-bold text-sm">500+ Sepeda</p>
                                <p class="text-gray-400 text-xs">Siap Disewa</p>
                            </div>
                        </div>
                    </div>

                    <div class="absolute bottom-4 -right-4 bg-white rounded-2xl p-3 shadow-xl">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <p class="text-primary font-bold text-sm">100% Listrik</p>
                                <p class="text-gray-400 text-xs">Zero Emisi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex flex-col items-center gap-1 text-white/40 animate-bounce">
            <p class="text-xs">Gulir ke bawah</p>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
    </section>

    <!-- ====== STATS STRIP ====== -->
    <section id="stats" class="bg-white border-y border-gray-100 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="text-4xl font-extrabold text-primary mb-1">{{ $totalBikes }}<span class="text-secondary">+</span></p>
                    <p class="text-secondary text-sm font-medium">Unit Sepeda Listrik</p>
                </div>
                <div>
                    <p class="text-4xl font-extrabold text-primary mb-1">{{ $totalUsers > 1000 ? number_format($totalUsers/1000,1).'k' : $totalUsers }}<span class="text-secondary">+</span></p>
                    <p class="text-secondary text-sm font-medium">Pengguna Aktif</p>
                </div>
                <div>
                    <p class="text-4xl font-extrabold text-primary mb-1">{{ $totalRentals }}<span class="text-secondary">+</span></p>
                    <p class="text-secondary text-sm font-medium">Transaksi Selesai</p>
                </div>
                <div>
                    <p class="text-4xl font-extrabold text-primary mb-1">{{ $avgRating }}<span class="text-secondary">/5</span></p>
                    <p class="text-secondary text-sm font-medium">Rating Pengguna</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== FEATURES SECTION ====== -->
    <section id="features" class="bg-background py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block bg-primary/10 text-primary text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider mb-4">Keunggulan Kami</span>
                <h2 class="text-4xl font-extrabold text-primary mb-4">Sewa Mudah, Berkendara Nyaman</h2>
                <p class="text-secondary max-w-xl mx-auto text-lg">Kami hadir untuk memudahkan mobilitas Anda sehari-hari dengan solusi ramah lingkungan yang terjangkau.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-primary/5 group-hover:bg-primary group-hover:text-white text-primary rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Booking Instan</h3>
                    <p class="text-secondary leading-relaxed">Pesan sepeda dalam hitungan detik langsung dari browser. Tidak perlu antri, tidak perlu repot.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-primary/5 group-hover:bg-primary group-hover:text-white text-primary rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">100% Listrik</h3>
                    <p class="text-secondary leading-relaxed">Semua armada kami adalah sepeda listrik dengan baterai berkapasitas tinggi. Hemat, senyap, dan bebas emisi.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-primary/5 group-hover:bg-primary group-hover:text-white text-primary rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Pembayaran Aman</h3>
                    <p class="text-secondary leading-relaxed">Mendukung QRIS, e-wallet, dan transfer bank. Semua transaksi terenkripsi dan terjamin keamanannya.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-primary/5 group-hover:bg-primary group-hover:text-white text-primary rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Banyak Titik Sewa</h3>
                    <p class="text-secondary leading-relaxed">Tersedia di 50+ titik strategis di seluruh kota. Mudah dijangkau, mudah dikembalikan.</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-primary/5 group-hover:bg-primary group-hover:text-white text-primary rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Tarif Per Menit</h3>
                    <p class="text-secondary leading-relaxed">Hanya bayar sesuai waktu yang Anda gunakan. Transparan, tidak ada biaya tersembunyi.</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-primary/5 group-hover:bg-primary group-hover:text-white text-primary rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Dukungan 24/7</h3>
                    <p class="text-secondary leading-relaxed">Tim kami siap membantu kapan saja. Ada masalah di tengah perjalanan? Kami ada untuk Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== HOW IT WORKS ====== -->
    <section class="bg-primary py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block bg-surface/20 text-surface text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider mb-4">Cara Kerja</span>
                <h2 class="text-4xl font-extrabold text-white mb-4">Mulai Berkendara dalam 3 Langkah</h2>
                <p class="text-white/60 max-w-xl mx-auto text-lg">Tidak perlu ribet, tidak perlu antri. Semua bisa dilakukan langsung dari sini.</p>
            </div>

            <!-- Steps with proper connectors -->
            <div class="flex flex-col md:flex-row items-start justify-center gap-0">
                @foreach([
                    ['01', 'Pilih Sepeda', 'Temukan sepeda listrik terdekat yang sesuai kebutuhan Anda dari katalog lengkap kami.', 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                    ['02', 'Booking & Bayar', 'Pilih durasi, metode pembayaran, dan selesaikan transaksi dalam hitungan detik.', 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                    ['03', 'Berkendara Bebas', 'Ambil sepeda dan nikmati perjalanan. Kembalikan dengan mudah saat selesai.', 'M13 10V3L4 14h7v7l9-11h-7z']
                ] as $idx => [$step, $title, $desc, $icon])
                
                <!-- Step Item -->
                <div class="flex-1 flex flex-col items-center text-center px-6">
                    <!-- Icon Box -->
                    <div class="relative mb-6">
                        <div class="w-20 h-20 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center shadow-lg">
                            <svg class="w-9 h-9 text-surface" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"></path></svg>
                        </div>
                        <span class="absolute -top-3 -right-3 w-7 h-7 bg-surface text-primary text-xs font-black rounded-full flex items-center justify-center shadow-md">{{ $step }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">{{ $title }}</h3>
                    <p class="text-white/60 leading-relaxed text-sm max-w-xs">{{ $desc }}</p>
                </div>

                <!-- Connector Arrow (between steps, not after last) -->
                @if($idx < 2)
                <div class="hidden md:flex items-center justify-center flex-shrink-0 mt-10">
                    <div class="w-12 h-px bg-surface/40"></div>
                    <svg class="w-4 h-4 text-surface/60 -ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                </div>
                @endif

                @endforeach
            </div>
        </div>
    </section>

    <!-- ====== TESTIMONIALS ====== -->
    <section id="testimonials" class="bg-background py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block bg-primary/10 text-primary text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider mb-4">Testimoni</span>
                <h2 class="text-4xl font-extrabold text-primary mb-4">Yang Mereka Katakan</h2>
                <p class="text-secondary text-lg">Ribuan pengguna puas telah merasakan manfaatnya.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($testimonials as $review)
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex text-yellow-400 text-sm mb-4">
                        @for($i = 0; $i < $review->rating; $i++) ⭐ @endfor
                    </div>
                    <p class="text-secondary leading-relaxed mb-6 italic">"{{ $review->comment ?? 'Pengalaman menyewa sangat menyenangkan!' }}"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary font-bold text-sm flex items-center justify-center">
                            {{ strtoupper(substr($review->user->name ?? 'U', 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-bold text-primary text-sm">{{ $review->user->name ?? 'Pengguna' }}</p>
                            <p class="text-xs text-secondary">{{ $review->reviewable->name ?? 'Pengguna E-RentBike' }}</p>
                        </div>
                    </div>
                </div>
                @empty
                {{-- Fallback statis jika DB belum ada review --}}
                @foreach([
                    ['Andi Saputra', 'Mahasiswa', 'AS', 'Aplikasinya gampang banget! Bisa booking sepeda dalam 30 detik. Cocok buat mobilitas cepat tanpa ribet.', 5],
                    ['Dina Amelia', 'Content Creator', 'DA', 'Suka banget konsepnya yang eco-friendly. Sepedanya terawat dan nyaman. Sudah 3 bulan jadi pelanggan setia!', 5],
                    ['Rudi Hartono', 'Karyawan Swasta', 'RH', 'Harga transparan, tidak ada biaya tersembunyi. Baterai tahan lama, pelayanan sangat responsif.', 4],
                ] as [$name, $role, $initial, $quote, $rating])
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex text-yellow-400 text-sm mb-4">
                        @for($i = 0; $i < $rating; $i++) ⭐ @endfor
                    </div>
                    <p class="text-secondary leading-relaxed mb-6 italic">"{{ $quote }}"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary font-bold text-sm flex items-center justify-center">{{ $initial }}</div>
                        <div>
                            <p class="font-bold text-primary text-sm">{{ $name }}</p>
                            <p class="text-xs text-secondary">{{ $role }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <!-- ====== CTA SECTION ====== -->
    <section class="bg-surface py-20">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-4xl font-extrabold text-primary mb-4">Siap Memulai Perjalanan?</h2>
            <p class="text-primary/70 text-lg mb-8">Daftar sekarang dan dapatkan perjalanan pertama Anda dengan diskon eksklusif.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/register" class="bg-primary text-white font-bold px-8 py-4 rounded-xl shadow-lg hover:bg-[#153043] hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                    Daftar Sekarang — Gratis!
                </a>
                <a href="#catalog" class="bg-white text-primary font-bold px-8 py-4 rounded-xl border border-primary/20 hover:bg-primary/5 transition-all duration-200">
                    Lihat Katalog Sepeda
                </a>
            </div>
        </div>
    </section>

    <!-- ====== BIKE CATALOG ====== -->
    <section id="catalog" class="bg-background pb-24 pt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-primary mb-2">Katalog Sepeda Listrik</h2>
                <p class="text-secondary">{{ count($bikes) }} sepeda tersedia siap untuk Anda sewa hari ini.</p>
            </div>

            <div class="flex flex-col md:flex-row gap-8">
                <!-- Filter Panel -->
                <div class="w-full md:w-60 flex-shrink-0">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-20">
                        <h3 class="font-bold text-primary mb-5 flex items-center justify-between">
                            Filter
                            <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        </h3>
                        <div class="mb-6">
                            <p class="text-xs font-bold text-secondary uppercase tracking-wider mb-3">Status</p>
                            <div class="space-y-2">
                                <label class="flex items-center gap-2 text-sm text-secondary cursor-pointer hover:text-primary transition">
                                    <input type="checkbox" wire:model.live="showAvailable" class="rounded border-gray-300 text-primary focus:ring-primary">
                                    Tersedia
                                </label>
                                <label class="flex items-center gap-2 text-sm text-secondary cursor-pointer hover:text-primary transition">
                                    <input type="checkbox" wire:model.live="showRented" class="rounded border-gray-300 text-primary focus:ring-primary">
                                    Sedang Disewa
                                </label>
                            </div>
                        </div>
                        <div class="pt-5 border-t border-gray-100">
                            <p class="text-xs font-bold text-secondary uppercase tracking-wider mb-3">Merek</p>
                            <div class="space-y-2">
                                @forelse($brands as $brand)
                                <label class="flex items-center gap-2 text-sm text-secondary cursor-pointer hover:text-primary transition">
                                    <input type="checkbox" wire:model.live="selectedBrands" value="{{ $brand }}" class="rounded border-gray-300 text-primary focus:ring-primary">
                                    {{ $brand }}
                                </label>
                                @empty
                                <p class="text-xs text-secondary">Belum ada merek dari owner.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bike Grid -->
                <div class="flex-1">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($bikes as $bike)
                        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                            <div class="relative h-48 overflow-hidden bg-surface">
                                @if($bike->image)
                                    <img src="{{ Storage::url($bike->image) }}" alt="{{ $bike->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <img src="https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=500&q=80" alt="E-Bike" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @endif
                                <div class="absolute top-3 left-3">
                                    <span class="bg-[#1B7A53] text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-sm">Tersedia</span>
                                </div>
                                <div class="absolute top-3 right-3">
                                    <span class="bg-black/50 text-white text-xs font-bold px-2 py-1 rounded-full backdrop-blur-sm flex items-center gap-1">
                                        <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"></path></svg>
                                        {{ $bike->battery_level ?? 100 }}%
                                    </span>
                                </div>
                            </div>
                            <div class="p-5">
                                <p class="text-xs text-secondary uppercase tracking-wider font-medium mb-1">{{ $bike->brand ?? 'E-Bike' }}</p>
                                <h3 class="font-bold text-primary text-lg mb-3 line-clamp-1">{{ $bike->name }}</h3>
                                <div class="flex justify-between items-end mb-4">
                                    <div>
                                        <p class="text-xs text-secondary mb-0.5">Mulai dari</p>
                                        <p class="text-xl font-extrabold text-primary">Rp{{ number_format($bike->price_per_30_minutes ?? 5000, 0, ',', '.') }}<span class="text-xs font-normal text-secondary">/30 mnt</span></p>
                                    </div>
                                    <div class="flex items-center gap-1 text-yellow-400">
                                        ⭐ <span class="text-primary font-bold text-sm">{{ $bike->reviews_avg_rating ? number_format($bike->reviews_avg_rating, 1) : 'Baru' }}</span>
                                    </div>
                                </div>
                                <a href="/bike/{{ $bike->id }}" class="block w-full text-center bg-primary text-white font-bold py-2.5 rounded-xl hover:bg-[#153043] transition-colors shadow-sm">
                                    Sewa Sekarang
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-dashed border-gray-200">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <h3 class="font-bold text-primary mb-1">Belum Ada Sepeda</h3>
                            <p class="text-secondary text-sm">Sepeda akan segera tersedia. Coba lagi nanti.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== FOOTER ====== -->
    <footer class="bg-primary text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <img src="{{ asset('images/logo.png') }}" alt="Volt Ride Logo" class="h-10 w-auto">
                        <span class="text-xl font-bold">Volt Ride</span>
                    </div>
                    <p class="text-white/60 leading-relaxed max-w-sm">Platform sewa sepeda listrik terpercaya. Mobilitas hijau untuk generasi yang lebih baik.</p>
                </div>
                <div>
                    <h4 class="font-bold text-surface mb-4">Tautan</h4>
                    <ul class="space-y-2">
                        <li><a href="#features" class="text-white/60 hover:text-white text-sm transition">Fitur</a></li>
                        <li><a href="#catalog" class="text-white/60 hover:text-white text-sm transition">Katalog Sepeda</a></li>
                        <li><a href="#testimonials" class="text-white/60 hover:text-white text-sm transition">Testimoni</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-surface mb-4">Akun</h4>
                    <ul class="space-y-2">
                        <li><a href="/login" class="text-white/60 hover:text-white text-sm transition">Masuk</a></li>
                        <li><a href="/register" class="text-white/60 hover:text-white text-sm transition">Daftar</a></li>
                        <li><a href="/user/dashboard" class="text-white/60 hover:text-white text-sm transition">Dasbor Saya</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-white/40 text-sm">© {{ date('Y') }} Volt Ride. Seluruh hak dilindungi.</p>
                <p class="text-white/40 text-sm">Dibuat dengan ❤️ untuk lingkungan yang lebih baik.</p>
            </div>
        </div>
    </footer>

</div>
