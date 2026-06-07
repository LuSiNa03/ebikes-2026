<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center justify-between mb-5 border-b border-gray-100 dark:border-gray-800 pb-3">
            <h2 class="text-lg font-black text-gray-800 dark:text-white flex items-center gap-2">
                <span>🏪</span> Daftar Alamat & Foto Usaha Pemilik Rental
            </h2>
            <span class="text-xs font-semibold px-2.5 py-1 bg-primary/10 text-primary rounded-full dark:bg-primary/20 dark:text-primary-400">Owner Aktif</span>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($owners as $owner)
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-100 dark:border-gray-800 p-5 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 flex flex-col justify-between">
                    <div>
                        <div class="h-36 w-full overflow-hidden rounded-lg bg-gray-50 dark:bg-gray-800 flex items-center justify-center mb-4 border border-gray-100 dark:border-gray-800 relative group">
                            @if($owner['photo'])
                                <img src="{{ $owner['photo'] }}" alt="{{ $owner['name'] }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="flex flex-col items-center justify-center text-gray-400 dark:text-gray-600 gap-1.5">
                                    <span class="text-3xl">🚲</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider">Foto Belum Diunggah</span>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-gray-900 dark:text-white truncate text-base leading-tight">{{ $owner['name'] }}</p>
                            <p class="text-xs font-black text-primary mt-1">{{ $owner['owner_code'] ?? '-' }}</p>
                            <div class="flex items-center gap-1.5 mt-2 mb-3">
                                <span class="bg-gray-100 dark:bg-gray-850 text-gray-600 dark:text-gray-300 text-xs px-2 py-0.5 rounded-full font-medium border border-gray-200/50 dark:border-gray-700/50">{{ $owner['bikes_count'] }} Unit Sepeda</span>
                            </div>
                        </div>
                        <div class="border-t border-gray-50 dark:border-gray-850 pt-3">
                            <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-1">Alamat Usaha:</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed min-h-12">{{ $owner['address'] ?: 'Alamat usaha belum diisi.' }}</p>
                        </div>
                    </div>
                    
                    @if($owner['phone'])
                        <div class="mt-4 pt-3 border-t border-gray-50 dark:border-gray-850">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $owner['phone']) }}" target="_blank" class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:hover:bg-emerald-900/30 dark:text-emerald-400 text-xs font-bold rounded-lg transition-colors border border-emerald-200/30">
                                <span>💬</span> Hubungi via WhatsApp
                            </a>
                        </div>
                    @else
                        <div class="mt-4 pt-3 border-t border-gray-50 dark:border-gray-850">
                            <span class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 bg-gray-50 dark:bg-gray-800 text-gray-400 dark:text-gray-600 text-xs font-medium rounded-lg border border-gray-100 dark:border-gray-800">
                                No HP Tidak Tersedia
                            </span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full text-center py-10 bg-gray-50 dark:bg-gray-850 rounded-xl border border-dashed border-gray-200 dark:border-gray-800">
                    <p class="text-sm text-gray-500">Belum ada owner terdaftar.</p>
                </div>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
