<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Siswa') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <!-- Welcome Section -->
        <div class="bg-brand-purple rounded-5xl p-8 md:p-12 text-white mb-10 relative overflow-hidden shadow-premium">
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left">
                    <h3 class="text-3xl md:text-4xl font-black mb-3 leading-tight tracking-tight">{{ __('Halo') }}, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-white/80 text-sm md:text-base font-medium">{{ __('Jangan lupa absen hari ini ya. Semangat belajarnya!') }}</p>
                </div>
                <div class="mt-8 md:mt-0">
                    <a href="{{ route('siswa.scan') }}" class="group bg-white text-brand-purple px-8 py-4 rounded-3xl font-black shadow-xl hover:shadow-brand-purple/20 transition-all flex items-center space-x-3 transform active:scale-95">
                        <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        <span>{{ __('Scan QR Sekarang') }}</span>
                    </a>
                </div>
            </div>
             <!-- Decorative Abstract Shapes -->
            <div class="absolute -top-12 -right-12 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-brand-orange/30 rounded-full blur-3xl"></div>
        </div>

        <!-- Quick Stats / Progress -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-4xl shadow-premium border border-white flex items-center">
                <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center mr-5 text-2xl">✅</div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ __('Hadir Bulan Ini') }}</p>
                    <h4 class="text-xl font-black text-gray-800">{{ $stats['hadir'] }} <span class="text-xs text-gray-400 font-normal">{{ __('Hari') }}</span></h4>
                </div>
            </div>
            <div class="bg-white p-6 rounded-4xl shadow-premium border border-white flex items-center">
                <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center mr-5 text-2xl">⏰</div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ __('Terlambat') }}</p>
                    <h4 class="text-xl font-black text-gray-800">{{ $stats['terlambat'] }} <span class="text-xs text-gray-400 font-normal">{{ __('Sesi') }}</span></h4>
                </div>
            </div>
            <div class="bg-white p-6 rounded-4xl shadow-premium border border-white flex items-center">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mr-5 text-2xl">📑</div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ __('Sakit / Izin') }}</p>
                    <h4 class="text-xl font-black text-gray-800">{{ $stats['izin'] }} <span class="text-xs text-gray-400 font-normal">{{ __('Hari') }}</span></h4>
                </div>
            </div>
        </div>

        <!-- Action Cards -->
        <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
            <span class="w-2 h-6 bg-brand-purple rounded-full mr-3"></span>
            {{ __('Layanan Siswa') }}
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Riwayat Card -->
            <a href="{{ route('siswa.history') }}" class="bg-white rounded-4xl p-8 shadow-premium border border-white group hover:border-brand-purple/20 transition-all relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-6 text-2xl group-hover:scale-110 group-hover:bg-brand-purple group-hover:text-white transition-all duration-300">
                        🕒
                    </div>
                    <h4 class="text-xl font-black text-gray-800 mb-2">{{ __('Riwayat Kehadiran') }}</h4>
                    <p class="text-xs text-gray-400 leading-relaxed">{{ __('Pantau kehadiranmu secara real-time setiap harinya.') }}</p>
                </div>
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-brand-purple/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            </a>

            <!-- Scan Card (Alternative) -->
            <a href="{{ route('siswa.scan') }}" class="bg-white rounded-4xl p-8 shadow-premium border border-white group hover:border-brand-orange/20 transition-all relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-6 text-2xl group-hover:scale-110 group-hover:bg-brand-orange group-hover:text-white transition-all duration-300">
                        📷
                    </div>
                    <h4 class="text-xl font-black text-gray-800 mb-2">{{ __('Presensi QR') }}</h4>
                    <p class="text-xs text-gray-400 leading-relaxed">{{ __('Gunakan kamera untuk melakukan scan QR Code di kelas.') }}</p>
                </div>
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-brand-orange/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            </a>

            <!-- Profile Card -->
            <a href="{{ route('profile.edit') }}" class="bg-white rounded-4xl p-8 shadow-premium border border-white group hover:border-brand-blue/20 transition-all relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-6 text-2xl group-hover:scale-110 group-hover:bg-brand-blue group-hover:text-white transition-all duration-300">
                        👤
                    </div>
                    <h4 class="text-xl font-black text-gray-800 mb-2">{{ __('Pengaturan Profil') }}</h4>
                    <p class="text-xs text-gray-400 leading-relaxed">{{ __('Update foto profil, email, dan ganti kata sandi secara berkala.') }}</p>
                </div>
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-brand-blue/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            </a>
        </div>
    </div>
</x-app-layout>
