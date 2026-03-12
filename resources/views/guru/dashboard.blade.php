<x-app-layout>
    <div class="space-y-8 animate-fade-in px-2">
        <!-- Welcome Hero Section -->
        <!-- Welcome Hero Section -->
        <div class="relative bg-gradient-to-br from-brand-orange to-pink-500 rounded-3xl p-6 md:p-8 overflow-hidden shadow-premium animate-slide-up">
            <!-- Decorative Pattern Overlay -->
            <div class="absolute inset-0 bg-dot-pattern opacity-30"></div>
            
            <div class="relative z-10 flex flex-col justify-between items-start h-full">
                <div class="text-left max-w-xl">
                    <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] font-black uppercase tracking-[0.2em] text-white mb-4 animate-fade-in stagger-1">
                        {{ __('Portal Pengajar') }}
                    </span>
                    <h3 class="text-2xl md:text-4xl font-black text-white mb-2 leading-none tracking-tighter animate-slide-up stagger-1">
                        {{ __('Selamat Datang') }}, <span class="text-brand-yellow font-black underline decoration-white/20 decoration-4 underline-offset-8">{{ explode(' ', Auth::user()->name)[0] }}</span>!
                    </h3>
                    <p class="text-white/90 text-base md:text-lg font-bold mb-6 animate-slide-up stagger-2 max-w-md">
                        {{ __('Siap mengajar hari ini? Kelola sesi absensi dan pantau kehadiran siswa.') }}
                    </p>
                    
                    <!-- Real-time Clock Widget -->
                    <div class="inline-flex items-center bg-white/95 backdrop-blur-md shadow-2xl rounded-2xl px-6 py-3 animate-slide-up stagger-3 border border-white/50">
                        <div class="flex items-center space-x-4 border-r border-gray-100 pr-4">
                            <div class="w-8 h-8 bg-brand-orange/10 rounded-xl flex items-center justify-center text-brand-orange shadow-inner">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[7px] font-black text-gray-300 uppercase tracking-widest leading-none mb-1">Hari Ini</span>
                                <span id="clock-date" class="text-[10px] font-black text-gray-500 uppercase tracking-tight">
                                    {{ now()->translatedFormat('l, d F Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="pl-4 flex items-center">
                            <div id="realtime-clock" class="font-mono text-brand-orange font-black text-xl tracking-tighter leading-none">
                                {{ now()->translatedFormat('H:i:s') }}
                            </div>
                            <span class="text-[7px] ml-2 font-black text-gray-300 uppercase tracking-widest">{{ __('WIB') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access Services -->
        <h3 class="text-xs font-black text-gray-400 uppercase tracking-[0.3em] mb-6 flex items-center animate-fade-in stagger-3">
            <span class="w-8 h-[2px] bg-brand-orange rounded-full mr-4"></span>
            {{ __('Layanan Pengajar') }}
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Kelas Saya Card -->
            <a href="{{ route('guru.classes.index') }}" class="group bg-white rounded-3xl p-8 shadow-premium border border-white hover:border-brand-orange/20 transition-all relative overflow-hidden flex flex-col justify-between h-[280px] animate-slide-up stagger-4">
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-brand-orange/5 rounded-2xl flex items-center justify-center text-brand-orange group-hover:bg-brand-orange group-hover:text-white transition-all duration-300 shadow-sm border border-brand-orange/10">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div class="mt-6">
                        <h4 class="text-xl font-black text-gray-800 mb-2 group-hover:text-brand-orange transition-colors tracking-tight">{{ __('Kelas Saya') }}</h4>
                        <p class="text-[11px] text-gray-400 font-medium leading-relaxed max-w-sm">{{ __('Kelola daftar kelas yang Anda ampu, lihat daftar siswa, dan rekap kehadiran.') }}</p>
                    </div>
                </div>
                <div class="relative z-10 flex items-center text-brand-orange text-[9px] font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-all">
                    <span>{{ __('Masuk Dashboard Kelas') }}</span>
                    <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5-5 5M6 7l5 5-5 5"></path></svg>
                </div>
                <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-brand-orange/5 rounded-full group-hover:scale-125 transition-transform duration-500"></div>
            </a>

            <!-- Evaluasi Sikap Card (NEW) -->
            <a href="{{ route('guru.assessments.index') }}" class="group bg-white rounded-3xl p-8 shadow-premium border border-white hover:border-orange-500/20 transition-all relative overflow-hidden flex flex-col justify-between h-[280px] animate-slide-up stagger-4">
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-orange-500/5 rounded-2xl flex items-center justify-center text-orange-600 group-hover:bg-orange-500 group-hover:text-white transition-all duration-300 shadow-sm border border-orange-500/10">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    </div>
                    <div class="mt-6">
                        <h4 class="text-xl font-black text-gray-800 mb-2 group-hover:text-orange-500 transition-colors tracking-tight">{{ __('Evaluasi Sikap') }}</h4>
                        <p class="text-[11px] text-gray-400 font-medium leading-relaxed max-w-sm">{{ __('Berikan penilaian karakter dan sikap untuk siswa Anda sesuai standar sertifikasi.') }}</p>
                    </div>
                </div>
                <div class="relative z-10 flex items-center text-orange-600 text-[9px] font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-all">
                    <span>{{ __('Mulai Penilaian Siswa') }}</span>
                    <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5-5 5M6 7l5 5-5 5"></path></svg>
                </div>
                <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-orange-500/5 rounded-full group-hover:scale-125 transition-transform duration-500"></div>
            </a>

            <!-- Riwayat Sesi Card -->
            <a href="{{ route('guru.history') }}" class="group bg-white rounded-3xl p-8 shadow-premium border border-white hover:border-brand-purple/20 transition-all relative overflow-hidden flex flex-col justify-between h-[280px] animate-slide-up stagger-4">
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-brand-purple/5 rounded-2xl flex items-center justify-center text-brand-purple group-hover:bg-brand-purple group-hover:text-white transition-all duration-300 shadow-sm border border-brand-purple/10">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="mt-6">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-xl font-black text-gray-800 group-hover:text-brand-purple transition-colors tracking-tight">{{ __('Riwayat Sesi') }}</h4>
                            <span class="inline-flex items-center px-2 py-0.5 bg-brand-purple/10 text-brand-purple rounded-lg text-[7px] font-black uppercase tracking-widest">{{ __('Live') }}</span>
                        </div>
                        <p class="text-[11px] text-gray-400 font-medium leading-relaxed max-w-sm">{{ __('Lihat detail log absensi harian dan statistik kehadiran murid di setiap mata pelajaran.') }}</p>
                    </div>
                </div>
                <div class="relative z-10 flex items-center text-brand-purple text-[9px] font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-all">
                    <span>{{ __('Buka Laporan Riwayat') }}</span>
                    <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5-5 5M6 7l5 5-5 5"></path></svg>
                </div>
                <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-brand-purple/5 rounded-full group-hover:scale-125 transition-transform duration-500"></div>
            </a>
        </div>

        <!-- Jadwal Hari Ini Section -->
        <h3 class="text-xs font-black text-gray-400 uppercase tracking-[0.3em] mt-10 mb-6 flex items-center animate-fade-in stagger-4">
            <span class="w-8 h-[2px] bg-brand-orange rounded-full mr-4"></span>
            {{ __('Jadwal Mengajar Hari Ini') }}
        </h3>

        <div class="bg-white rounded-3xl p-6 md:p-8 shadow-premium border border-white relative overflow-hidden animate-slide-up stagger-5">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-brand-yellow/10 rounded-full blur-2xl"></div>
            @if($schedules->isEmpty())
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-4 text-gray-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-gray-500 font-bold mb-1">Tidak Ada Jadwal</p>
                    <p class="text-xs text-gray-400">Anda tidak memiliki jadwal mengajar hari ini.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($schedules as $schedule)
                        <div class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:shadow-md transition-all group relative z-10">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-brand-orange/10 rounded-xl flex items-center justify-center text-brand-orange font-bold text-sm ring-4 ring-white group-hover:scale-110 group-hover:bg-brand-orange group-hover:text-white transition-all shadow-sm">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                </div>
                                <div>
                                    <h4 class="font-black text-gray-800 text-lg tracking-tight mb-0.5 group-hover:text-brand-orange transition-colors">{{ $schedule->subject->name }}</h4>
                                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        {{ $schedule->schoolClass->name }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right hidden md:block">
                                <span class="bg-gray-100 text-gray-500 text-[9px] font-black uppercase px-2 py-1 rounded-md tracking-widest border border-gray-200">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const dateStr = now.toLocaleDateString('{{ str_replace("_", "-", app()->getLocale()) }}', { 
                weekday: 'long', 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            });
            const timeStr = now.toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: false
            }).replace(/\./g, ':');
            
            const dateElement = document.getElementById('clock-date');
            const timeElement = document.getElementById('realtime-clock');
            
            if (dateElement) dateElement.innerText = dateStr;
            if (timeElement) timeElement.innerText = timeStr;
        }
        setInterval(updateClock, 1000);
        setTimeout(updateClock, 0);
    </script>
</x-app-layout>
