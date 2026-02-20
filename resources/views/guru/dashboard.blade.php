<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Guru') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <!-- Welcome Section -->
        <div class="bg-brand-orange rounded-5xl p-8 md:p-12 text-white mb-10 relative overflow-hidden shadow-premium">
            <div class="relative z-10">
                <h3 class="text-3xl md:text-4xl font-black mb-3 leading-tight tracking-tight">{{ __('Selamat Datang') }}, {{ Auth::user()->name }}! 👨‍🏫</h3>
                <p class="text-white/80 text-sm md:text-base font-medium">{{ __('Siap mengajar hari ini? Kelola daftar kelas dan absensi siswa dengan mudah.') }}</p>
                
                <!-- Real-time Clock -->
                <div class="mt-8 inline-flex items-center bg-white/10 backdrop-blur-lg border border-white/30 rounded-2xl px-6 py-3 shadow-lg">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-xl">
                            ⏰
                        </div>
                        <div class="flex flex-col">
                            <span id="clock-date" class="text-[10px] uppercase tracking-[0.2em] font-black text-white/60 mb-0.5">
                                {{ now()->translatedFormat('l, d F Y') }}
                            </span>
                            <div id="realtime-clock" class="font-mono text-white font-black text-2xl tracking-tighter flex items-center">
                                {{ now()->translatedFormat('H:i:s') }}
                                <span class="text-[10px] ml-2 font-sans opacity-60 tracking-normal uppercase font-bold">{{ __('WIB') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    <script>
        function updateClock() {
            const now = new Date();
            
            // Format Date: Senin, 18 Februari 2026
            const dateStr = now.toLocaleDateString('{{ str_replace("_", "-", app()->getLocale()) }}', { 
                weekday: 'long', 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            });
            
            // Format Time: 19:06:06
            const timeStr = now.toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: false
            }).replace(/\./g, ':');
            
            const dateElement = document.getElementById('clock-date');
            const timeElement = document.getElementById('realtime-clock');
            
            if (dateElement) dateElement.innerText = dateStr;
            if (timeElement) {
                timeElement.innerHTML = `${timeStr} <span class="text-[10px] ml-2 font-sans opacity-60 tracking-normal uppercase font-bold">{{ __('WIB') }}</span>`;
            }
        }
        
        setInterval(updateClock, 1000);
        // Run once on load to sync with client time immediately if server time was slightly off
        setTimeout(updateClock, 0);
    </script>
             <!-- Decorative Abstract Shapes -->
            <div class="absolute -top-12 -right-12 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-brand-purple/30 rounded-full blur-3xl"></div>
        </div>

        <!-- Action Cards -->
        <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
            <span class="w-2 h-6 bg-brand-orange rounded-full mr-3"></span>
            {{ __('Layanan Pengajar') }}
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Kelas Saya -->
            <a href="{{ route('guru.classes.index') }}" class="bg-white rounded-4xl p-8 shadow-premium border border-white group hover:border-brand-orange/20 transition-all relative overflow-hidden block">
                <div class="relative z-10 flex flex-col h-full">
                    <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-6 text-2xl group-hover:scale-110 group-hover:bg-brand-orange group-hover:text-white transition-all duration-300">
                        📚
                    </div>
                    <h4 class="text-xl font-black text-gray-800 mb-2 group-hover:text-brand-orange transition-colors">{{ __('Kelas Saya') }}</h4>
                    <p class="text-xs text-gray-400 leading-relaxed">{{ __('Kelola daftar kelas yang Anda ampu, lihat daftar siswa, dan rekap kehadiran.') }}</p>
                </div>
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-brand-orange/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            </a>

            <!-- Presensi QR -->
            <a href="{{ route('guru.classes.index') }}" class="bg-white rounded-4xl p-8 shadow-premium border border-white group hover:border-brand-purple/20 transition-all relative overflow-hidden block">
                <div class="relative z-10 flex flex-col h-full">
                    <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-6 text-2xl group-hover:scale-110 group-hover:bg-brand-purple group-hover:text-white transition-all duration-300">
                        🔍
                    </div>
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="text-xl font-black text-gray-800 group-hover:text-brand-purple transition-colors">{{ __('Presensi QR') }}</h4>
                        <span class="text-[10px] font-bold px-2 py-1 bg-brand-purple/10 text-brand-purple rounded-lg uppercase tracking-wider">{{ __('Aktif') }}</span>
                    </div>
                    <p class="text-xs text-gray-400 leading-relaxed">{{ __('Buat QR code sesi absensi untuk discan oleh siswa secara langsung di kelas.') }}</p>
                </div>
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-brand-purple/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            </a>
        </div>
    </div>
</x-app-layout>
