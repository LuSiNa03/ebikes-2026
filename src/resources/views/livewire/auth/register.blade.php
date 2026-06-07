<div class="min-h-screen bg-slate-950 text-white">
    <div class="relative min-h-screen overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1800&q=80')] bg-cover bg-center"></div>
        <div class="absolute inset-0 bg-slate-950/80"></div>

        <div class="relative z-10 flex min-h-screen flex-col px-5 py-8">
            <header class="mx-auto flex w-full max-w-6xl items-center justify-between">
                <a href="/" class="flex items-center gap-3 font-black tracking-tight">
                    <img src="{{ asset('images/logo.png') }}" alt="Volt Ride Logo" class="h-10 w-auto">
                    <span class="text-xl">Volt Ride</span>
                </a>

                <nav class="flex items-center gap-2 text-sm font-semibold text-slate-200">
                    <a href="/login" class="rounded-md px-3 py-2 hover:bg-white/10">Login</a>
                    <a href="/register" class="rounded-md bg-white/10 px-3 py-2">Register</a>
                    <a href="/" class="hidden rounded-md px-3 py-2 hover:bg-white/10 sm:inline-block">Beranda</a>
                </nav>
            </header>

            <main class="mx-auto grid w-full max-w-6xl flex-1 items-center gap-10 py-10 lg:grid-cols-[1fr_520px]">
                <section class="max-w-xl">
                    <p class="mb-3 text-sm font-bold uppercase tracking-[0.24em] text-cyan-300">Akun Penyewa</p>
                    <h1 class="text-4xl font-black leading-tight text-white sm:text-5xl">Daftar untuk mulai menyewa sepeda listrik.</h1>
                    <p class="mt-4 text-base leading-7 text-slate-200">Pendaftaran publik hanya membuat akun user. Role owner dan super admin tidak tersedia lewat halaman daftar.</p>
                </section>

                <section class="rounded-2xl border border-white/15 bg-slate-950/70 p-6 shadow-2xl shadow-black/50 backdrop-blur-md sm:p-7">
                    <div class="mb-6 text-center">
                        <div class="mx-auto mb-3 grid h-14 w-14 place-items-center rounded-xl bg-white/10 text-3xl">🚲</div>
                        <h2 class="text-2xl font-black">Buat Akun Baru</h2>
                        <p class="mt-1 text-sm text-slate-300">Akun akan otomatis terdaftar sebagai user.</p>
                    </div>

                    <div class="mb-6">
                        <p class="mb-3 text-center text-sm font-bold text-cyan-200">Role Pendaftaran</p>
                        <div class="grid grid-cols-3 gap-3">
                            <div class="relative">
                                <div class="flex min-h-28 flex-col items-center justify-center rounded-xl border border-cyan-300 bg-cyan-400/20 p-3 text-center">
                                    <span class="text-3xl">🚲</span>
                                    <span class="mt-2 text-xs font-black text-white">User</span>
                                </div>
                                <span class="absolute -bottom-2 -right-2 grid h-8 w-8 place-items-center rounded-full bg-cyan-400 text-sm font-black text-slate-950 shadow-lg">✓</span>
                            </div>

                            <div class="flex min-h-28 flex-col items-center justify-center rounded-xl border border-white/10 bg-white/5 p-3 text-center opacity-50">
                                <span class="text-3xl">🏪</span>
                                <span class="mt-2 text-xs font-black text-white">Owner</span>
                            </div>

                            <div class="flex min-h-28 flex-col items-center justify-center rounded-xl border border-white/10 bg-white/5 p-3 text-center opacity-50">
                                <span class="text-3xl">🛡️</span>
                                <span class="mt-2 text-xs font-black text-white">Admin</span>
                            </div>
                        </div>
                    </div>

                    <form wire:submit.prevent="register" class="space-y-4">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-200">Nama Lengkap</label>
                            <input type="text" wire:model="name"
                                   class="w-full rounded-full border border-white/15 bg-white/15 px-5 py-3 text-sm text-white placeholder:text-slate-300 focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/25"
                                   placeholder="John Doe" required>
                            @error('name') <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-200">Email</label>
                            <input type="email" wire:model="email"
                                   class="w-full rounded-full border border-white/15 bg-white/15 px-5 py-3 text-sm text-white placeholder:text-slate-300 focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/25"
                                   placeholder="nama@email.com" required>
                            @error('email') <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-200">No. HP / WhatsApp</label>
                            <input type="text" wire:model="phone"
                                   class="w-full rounded-full border border-white/15 bg-white/15 px-5 py-3 text-sm text-white placeholder:text-slate-300 focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/25"
                                   placeholder="0812XXXXXXXX" required>
                            @error('phone') <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-200">Password</label>
                                <input type="password" wire:model="password"
                                       class="w-full rounded-full border border-white/15 bg-white/15 px-5 py-3 text-sm text-white placeholder:text-slate-300 focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/25"
                                       placeholder="Minimal 8 karakter" required>
                                @error('password') <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-200">Konfirmasi</label>
                                <input type="password" wire:model="password_confirmation"
                                       class="w-full rounded-full border border-white/15 bg-white/15 px-5 py-3 text-sm text-white placeholder:text-slate-300 focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/25"
                                       placeholder="Ulangi password" required>
                            </div>
                        </div>

                        <div class="rounded-xl border border-white/15 bg-white/10 p-4">
                            <label class="mb-2 block text-sm font-bold text-white">Verifikasi Identitas (KTP)</label>
                            <p class="mb-3 text-xs leading-5 text-slate-300">Wajib mengunggah foto KTP asli untuk keamanan penyewaan sepeda.</p>
                            <input type="file" wire:model="ktp_image" accept="image/*"
                                   class="w-full text-sm text-slate-300 file:mr-4 file:rounded-full file:border-0 file:bg-cyan-500 file:px-4 file:py-2 file:text-sm file:font-bold file:text-slate-950 hover:file:bg-cyan-400" required>
                            @error('ktp_image') <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span> @enderror

                            @if ($ktp_image)
                                <div class="mt-4">
                                    <p class="mb-1 text-xs text-slate-300">Preview:</p>
                                    <img src="{{ $ktp_image->temporaryUrl() }}" class="h-32 rounded-lg border border-cyan-300 object-cover" alt="Preview KTP">
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="w-full rounded-full bg-rose-500 px-5 py-3.5 text-sm font-black uppercase tracking-wider text-white shadow-lg shadow-rose-500/25 transition hover:bg-rose-400">
                            Daftar Sebagai User
                        </button>
                    </form>

                    <div class="mt-6 text-center text-sm text-slate-300">
                        Sudah punya akun?
                        <a href="/login" class="font-bold text-cyan-200 hover:text-cyan-100">Login disini</a>
                    </div>
                </section>
            </main>
        </div>
    </div>
</div>
