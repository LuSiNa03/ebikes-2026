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
                    <a href="/login" class="rounded-md bg-white/10 px-3 py-2">Login</a>
                    <a href="/register" class="rounded-md px-3 py-2 hover:bg-white/10">Register</a>
                    <a href="/" class="hidden rounded-md px-3 py-2 hover:bg-white/10 sm:inline-block">Beranda</a>
                </nav>
            </header>

            <main class="mx-auto grid w-full max-w-6xl flex-1 items-center gap-10 py-10 lg:grid-cols-[1fr_460px]">
                <section class="max-w-xl">
                    <p class="mb-3 text-sm font-bold uppercase tracking-[0.24em] text-cyan-300">Rental Sepeda Listrik</p>
                    <h1 class="text-4xl font-black leading-tight text-white sm:text-5xl">Masuk sesuai peran akun Anda.</h1>
                    <p class="mt-4 text-base leading-7 text-slate-200">Penyewa, pemilik rental, dan super admin menggunakan form yang sama. Pilih role terlebih dahulu agar dashboard tujuan tetap tepat.</p>
                </section>

                <section class="rounded-2xl border border-white/15 bg-slate-950/70 p-6 shadow-2xl shadow-black/50 backdrop-blur-md sm:p-7">
                    <div class="mb-6 text-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Volt Ride Logo" class="mx-auto mb-3 h-14 w-auto object-contain">
                        <h2 class="text-2xl font-black">Login</h2>
                        <p class="mt-1 text-sm text-slate-300">Pilih tipe akun lalu masukkan kredensial.</p>
                    </div>

                    @if (session()->has('error'))
                        <div class="mb-5 rounded-xl border border-rose-400/30 bg-rose-500/15 px-4 py-3 text-sm text-rose-100">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="login" class="space-y-5">
                        <div>
                            <p class="mb-3 text-center text-sm font-bold text-cyan-200">Pilih Role Login</p>
                            <div class="grid grid-cols-3 gap-3">
                                <label class="group relative cursor-pointer">
                                    <input type="radio" wire:model.live="role" value="user" class="peer sr-only">
                                    <span class="flex min-h-28 flex-col items-center justify-center rounded-xl border border-white/15 bg-white/10 p-3 text-center transition peer-checked:border-cyan-300 peer-checked:bg-cyan-400/20">
                                        <span class="h-12 w-12 overflow-hidden rounded-full border border-white/20">
                                            <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=160&h=160&q=80" alt="User" class="h-full w-full object-cover">
                                        </span>
                                        <span class="mt-2 text-xs font-black text-white">User</span>
                                    </span>
                                    <span class="absolute -bottom-2 -right-2 hidden h-8 w-8 place-items-center rounded-full bg-cyan-400 text-sm font-black text-slate-950 shadow-lg peer-checked:grid">✓</span>
                                </label>

                                <label class="group relative cursor-pointer">
                                    <input type="radio" wire:model.live="role" value="pemilik_rental" class="peer sr-only">
                                    <span class="flex min-h-28 flex-col items-center justify-center rounded-xl border border-white/15 bg-white/10 p-3 text-center transition peer-checked:border-emerald-300 peer-checked:bg-emerald-400/20">
                                        <span class="h-12 w-12 overflow-hidden rounded-full border border-white/20">
                                            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=160&h=160&q=80" alt="Owner" class="h-full w-full object-cover">
                                        </span>
                                        <span class="mt-2 text-xs font-black text-white">Owner</span>
                                    </span>
                                    <span class="absolute -bottom-2 -right-2 hidden h-8 w-8 place-items-center rounded-full bg-emerald-400 text-sm font-black text-slate-950 shadow-lg peer-checked:grid">✓</span>
                                </label>

                                <label class="group relative cursor-pointer">
                                    <input type="radio" wire:model.live="role" value="super_admin" class="peer sr-only">
                                    <span class="flex min-h-28 flex-col items-center justify-center rounded-xl border border-white/15 bg-white/10 p-3 text-center transition peer-checked:border-amber-300 peer-checked:bg-amber-400/20">
                                        <span class="h-12 w-12 overflow-hidden rounded-full border border-white/20">
                                            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=160&h=160&q=80" alt="Admin" class="h-full w-full object-cover">
                                        </span>
                                        <span class="mt-2 text-xs font-black text-white">Admin</span>
                                    </span>
                                    <span class="absolute -bottom-2 -right-2 hidden h-8 w-8 place-items-center rounded-full bg-amber-300 text-sm font-black text-slate-950 shadow-lg peer-checked:grid">✓</span>
                                </label>
                            </div>
                            @error('role') <span class="mt-2 block text-xs text-rose-300">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-200">Email</label>
                            <input type="email" wire:model="email"
                                   class="w-full rounded-full border border-white/15 bg-white/15 px-5 py-3 text-sm text-white placeholder:text-slate-300 focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/25"
                                   placeholder="nama@email.com" required>
                            @error('email') <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-200">Password</label>
                            <input type="password" wire:model="password"
                                   class="w-full rounded-full border border-white/15 bg-white/15 px-5 py-3 text-sm text-white placeholder:text-slate-300 focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/25"
                                   placeholder="Minimal 8 karakter" required>
                            @error('password') <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="w-full rounded-full bg-rose-500 px-5 py-3.5 text-sm font-black uppercase tracking-wider text-white shadow-lg shadow-rose-500/25 transition hover:bg-rose-400">
                            Masuk Sekarang
                        </button>
                    </form>

                    <div class="mt-6 text-center text-sm text-slate-300">
                        Belum punya akun?
                        <a href="/register" class="font-bold text-cyan-200 hover:text-cyan-100">Daftar sebagai user</a>
                    </div>
                </section>
            </main>
        </div>
    </div>
</div>
