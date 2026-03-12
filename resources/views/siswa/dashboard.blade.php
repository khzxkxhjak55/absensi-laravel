<x-app-layout>
    <div class="space-y-8 animate-fade-in px-2">
        <!-- Enhanced Welcome Hero Section -->
        <div class="relative bg-gradient-to-br from-brand-purple via-indigo-600 to-brand-blue rounded-[2.5rem] p-6 md:p-10 overflow-hidden shadow-2xl animate-slide-up border border-white/10">
            <!-- Decorative Patterns & Clouds -->
            <div class="absolute inset-0 bg-dot-pattern opacity-10"></div>
            
            <!-- Floating Clouds Layer -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <!-- SVG Gradients -->
                <svg width="0" height="0" class="absolute">
                    <defs>
                        <linearGradient id="cloudGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="white" stop-opacity="0.8" />
                            <stop offset="100%" stop-color="white" stop-opacity="0.2" />
                        </linearGradient>
                    </defs>
                </svg>

                <!-- Cloud 1: Big & Fluffy (Top Left - High) -->
                <div class="absolute top-[2%] left-[1%] opacity-25 animate-float-slow">
                    <svg class="w-64 h-auto" viewBox="0 0 100 100" fill="url(#cloudGradient)">
                        <path d="M25,60 C25,40 45,40 50,50 C55,30 85,30 85,60 C95,60 95,80 85,80 L25,80 C15,80 15,60 25,60 Z" />
                    </svg>
                </div>

                <!-- Cloud 2: Small & Round (Top Right) -->
                <div class="absolute top-[12%] right-[8%] opacity-20 animate-float" style="animation-delay: 1.5s">
                    <svg class="w-48 h-auto" viewBox="0 0 100 100" fill="url(#cloudGradient)">
                        <path d="M30,65 C30,50 45,50 50,55 C55,45 75,45 75,65 C85,65 85,75 75,75 L30,75 C20,75 20,65 30,65 Z" />
                    </svg>
                </div>

                <!-- Cloud 3: Wide & Soft (Bottom Left - Deep) -->
                <div class="absolute bottom-[2%] left-[10%] opacity-15 animate-float-slow" style="animation-delay: 4s">
                    <svg class="w-80 h-auto" viewBox="0 0 120 100" fill="url(#cloudGradient)">
                        <path d="M20,70 C20,55 40,55 45,65 C55,45 85,45 95,65 C110,65 110,80 95,80 L20,80 C5,80 5,70 20,70 Z" />
                    </svg>
                </div>

                <!-- Cloud 4: Medium Puffy (Bottom Right) -->
                <div class="absolute bottom-[10%] right-[3%] opacity-20 animate-float" style="animation-delay: 0.5s">
                    <svg class="w-64 h-auto" viewBox="0 0 100 100" fill="url(#cloudGradient)">
                        <path d="M25,65 C25,50 40,50 45,55 C50,40 80,40 85,55 C95,55 95,75 85,75 L25,75 C15,75 15,65 25,65 Z" />
                    </svg>
                </div>

                <!-- Cloud 5: Cute Puffy (Mid-Left) -->
                <div class="absolute top-[20%] left-[30%] opacity-20 animate-float-slow" style="animation-delay: 2s">
                    <svg class="w-40 h-auto" viewBox="0 0 100 100" fill="url(#cloudGradient)">
                        <path d="M35,70 C35,60 45,60 50,65 C55,55 70,55 70,70 C80,70 80,80 70,80 L35,80 C25,80 25,70 35,70 Z" />
                    </svg>
                </div>

                <!-- Cloud 6: Long & Wispy (Middle Right) -->
                <div class="absolute top-[45%] -right-[10%] opacity-15 animate-float-slow" style="animation-delay: 5s">
                    <svg class="w-96 h-auto" viewBox="0 0 150 100" fill="url(#cloudGradient)">
                        <path d="M30,75 C30,65 50,65 55,70 C65,55 110,55 120,70 C135,70 135,80 120,80 L30,80 C15,80 15,75 30,75 Z" />
                    </svg>
                </div>

                <!-- Cloud 7: Small Puffy (Bottom Center) -->
                <div class="absolute bottom-[5%] left-[45%] opacity-20 animate-float" style="animation-delay: 1.2s">
                    <svg class="w-56 h-auto" viewBox="0 0 100 100" fill="url(#cloudGradient)">
                        <path d="M30,65 C30,55 40,55 45,60 C50,50 70,50 75,60 C85,60 85,75 75,75 L30,75 C20,75 20,65 30,65 Z" />
                    </svg>
                </div>

                <!-- Cloud 8: Medium Fluffy (Middle-Left Low) -->
                <div class="absolute top-[55%] -left-[5%] opacity-10 animate-float" style="animation-delay: 3.5s">
                    <svg class="w-72 h-auto" viewBox="0 0 100 100" fill="url(#cloudGradient)">
                        <path d="M25,60 C25,45 45,45 50,55 C55,35 85,35 85,55 C95,55 95,75 85,75 L25,75 C15,75 15,60 25,60 Z" />
                    </svg>
                </div>
            </div>

            <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-yellow/10 rounded-full blur-[100px]"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-brand-orange/10 rounded-full blur-[100px]"></div>

            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="text-center md:text-left flex-1">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 bg-white/10 backdrop-blur-md rounded-full mb-6 border border-white/10">
                        <span class="flex h-2 w-2 rounded-full bg-brand-yellow"></span>
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-white">
                            {{ now()->translatedFormat('l, d F Y') }}
                        </span>
                    </div>
                    
                    <h3 class="text-3xl md:text-5xl font-black text-white mb-3 leading-none tracking-tighter">
                        {{ __('Halo') }}, <span class="text-brand-yellow underline decoration-white/20 decoration-4 underline-offset-8">{{ explode(' ', Auth::user()->name)[0] }}</span>!
                    </h3>
                    
                    <p class="text-white/80 text-base md:text-lg font-bold mb-8 max-w-md">
                        {{ __('Siap menaklukkan hari ini? Jangan lupa absen tepat waktu ya!') }}
                    </p>
                </div>

                <div class="relative group cursor-pointer">
                    <a href="{{ route('siswa.scan') }}" class="relative block">
                        <!-- Slower, Subtle Rings -->
                        <div class="absolute inset-0 border-2 border-white/10 rounded-full"></div>
                        <div class="absolute inset-4 border border-white/5 rounded-full"></div>
                        
                        <!-- Main Button -->
                        <div class="relative w-48 h-48 bg-white text-brand-purple rounded-full flex flex-col items-center justify-center shadow-2xl transition-all duration-500 group-hover:scale-105 border-8 border-brand-purple/5">
                            <svg class="w-14 h-14 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                            </svg>
                            <span class="text-xs font-black uppercase tracking-widest">Scan Me!</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <!-- Glassmorphic Attendance Card -->
            <div class="lg:col-span-4 bg-white/80 backdrop-blur-xl rounded-[2.5rem] p-6 shadow-premium border border-white flex flex-col items-center animate-slide-up stagger-2 relative overflow-hidden h-[280px]">
                <!-- Background Decorative Blob -->
                <div class="absolute -top-10 -left-10 w-24 h-24 bg-brand-purple/5 rounded-full blur-3xl"></div>
                
                <h4 class="text-[8px] font-black text-gray-400 uppercase tracking-[0.3em] mb-4 flex items-center">
                    <span class="w-4 h-[2px] bg-brand-purple rounded-full mr-2"></span>
                    {{ __('Kehadiran') }}
                    <span class="w-4 h-[2px] bg-brand-purple rounded-full ml-2"></span>
                </h4>

                <div class="relative w-32 h-32 flex items-center justify-center mb-6">
                    <div id="attendanceDonut" class="w-full h-full"></div>
                    <div class="absolute flex flex-col items-center">
                        <span class="text-2xl font-black text-gray-800 tracking-tighter">{{ $stats['hadir'] + $stats['terlambat'] + $stats['izin'] }}</span>
                        <span class="text-[7px] font-black text-gray-400 uppercase tracking-widest">Sesi</span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 w-full mt-auto">
                    <div class="bg-brand-purple/5 rounded-2xl p-2.5 text-center border border-white transition-all hover:bg-brand-purple hover:text-white group">
                        <span class="text-[7px] font-black uppercase tracking-widest mb-1 block opacity-60">Hadir</span>
                        <p class="text-sm font-black leading-none">{{ $stats['hadir'] }}</p>
                    </div>
                    <div class="bg-brand-orange/5 rounded-2xl p-2.5 text-center border border-white transition-all hover:bg-brand-orange hover:text-white group">
                        <span class="text-[7px] font-black uppercase tracking-widest mb-1 block opacity-60">Telat</span>
                        <p class="text-sm font-black leading-none">{{ $stats['terlambat'] }}</p>
                    </div>
                    <div class="bg-brand-blue/5 rounded-2xl p-2.5 text-center border border-white transition-all hover:bg-brand-blue hover:text-white group">
                        <span class="text-[7px] font-black uppercase tracking-widest mb-1 block opacity-60">Izin</span>
                        <p class="text-sm font-black leading-none">{{ $stats['izin'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Fun Navigation Cards -->
            <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- History Card -->
                <a href="{{ route('siswa.history') }}" class="group relative bg-white rounded-[2.5rem] p-8 shadow-premium border border-white transition-all duration-500 hover:-translate-y-2 overflow-hidden h-[280px] animate-slide-up stagger-3">
                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div class="w-16 h-16 bg-brand-purple rounded-2xl flex items-center justify-center text-white shadow-xl shadow-brand-purple/20 transition-transform group-hover:scale-110 group-hover:rotate-3 duration-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="text-left">
                            <h4 class="text-2xl font-black text-gray-800 mb-2 tracking-tight group-hover:text-brand-purple transition-colors">{{ __('Riwayat') }}</h4>
                            <p class="text-[11px] text-gray-400 font-bold leading-relaxed tracking-tight">{{ __('Cek rekam jejak prestasimu di setiap mata pelajaran.') }}</p>
                        </div>
                        <div class="flex items-center text-[9px] font-black uppercase tracking-widest text-brand-purple opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-y-2 group-hover:translate-y-0 text-left">
                            <span>Buka Laporan</span>
                            <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                    
                    <!-- Decorative Background Icon -->
                    <div class="absolute -right-8 -bottom-8 opacity-[0.03] group-hover:opacity-[0.08] transition-all duration-700">
                        <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </a>

                <!-- Profile Management Card -->
                <a href="{{ route('profile.edit') }}" class="group relative bg-white rounded-[2.5rem] p-6 shadow-premium border border-white transition-all duration-500 hover:-translate-y-2 overflow-hidden h-[240px] animate-slide-up stagger-4">
                    <div class="relative z-10 flex flex-col justify-between h-full text-left">
                        <div class="w-12 h-12 bg-brand-blue rounded-2xl flex items-center justify-center text-white shadow-xl shadow-brand-blue/20 transition-transform group-hover:scale-110 group-hover:-rotate-3 duration-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-black text-gray-800 mb-1 tracking-tight group-hover:text-brand-blue transition-colors">{{ __('Profil') }}</h4>
                            <p class="text-[9px] text-gray-400 font-bold leading-relaxed tracking-tight">{{ __('Update informasimu agar tetep up-to-date.') }}</p>
                        </div>
                        <div class="flex items-center text-[8px] font-black uppercase tracking-widest text-brand-blue opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-y-2 group-hover:translate-y-0 text-left">
                            <span>Pengaturan</span>
                            <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- Assessment Report Card -->
                <a href="{{ route('siswa.assessments.report') }}" class="group relative bg-white rounded-[2.5rem] p-6 shadow-premium border border-white transition-all duration-500 hover:-translate-y-2 overflow-hidden h-[240px] animate-slide-up stagger-5">
                    <div class="relative z-10 flex flex-col justify-between h-full text-left">
                        <div class="w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-orange-500/20 transition-transform group-hover:scale-110 group-hover:rotate-6 duration-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-black text-gray-800 mb-1 tracking-tight group-hover:text-orange-500 transition-colors">{{ __('Rapor Sikap') }}</h4>
                            <p class="text-[9px] text-gray-400 font-bold leading-relaxed tracking-tight">{{ __('Lihat grafik perkembangan karakter dan feedback guru.') }}</p>
                        </div>
                        <div class="flex items-center text-[8px] font-black uppercase tracking-widest text-orange-500 opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-y-2 group-hover:translate-y-0 text-left">
                            <span>Lihat Rapor</span>
                            <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>

                    <!-- Decorative Background Icon -->
                    <div class="absolute -right-6 -bottom-6 opacity-[0.03] group-hover:opacity-[0.08] transition-all duration-700">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                </a>
            </div>
        </div>

        <!-- Interactive Attendance Calendar -->
        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] p-8 shadow-premium border border-white animate-slide-up stagger-5 relative overflow-hidden">
            <!-- Decorative Background -->
            <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-brand-yellow/5 rounded-full blur-3xl"></div>
            
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div>
                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] mb-2 flex items-center">
                        <span class="w-6 h-[2px] bg-brand-yellow rounded-full mr-3"></span>
                        {{ __('Kalender Kehadiran') }}
                    </h4>
                    <h2 class="text-2xl font-black text-gray-800 tracking-tight">{{ now()->translatedFormat('F Y') }}</h2>
                </div>
                
                <!-- Legend -->
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-brand-purple"></span>
                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Hadir</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-brand-orange"></span>
                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Telat</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-brand-blue"></span>
                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Izin</span>
                    </div>
                </div>
            </div>

            <!-- Calendar Grid -->
            <div class="grid grid-cols-7 gap-2 md:gap-4">
                <!-- Day Labels -->
                @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)
                    <div class="text-center py-2 text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $day }}</div>
                @endforeach

                <!-- Calendar Days -->
                @php
                    $startOfMonth = now()->startOfMonth();
                    $daysInMonth = $startOfMonth->daysInMonth;
                    $firstDayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sun) to 6 (Sat)
                    $today = now()->day;
                @endphp

                <!-- Empty slots before the first day -->
                @for($i = 0; $i < $firstDayOfWeek; $i++)
                    <div class="aspect-square rounded-2xl md:rounded-3xl border border-transparent"></div>
                @endfor

                <!-- Real Days -->
                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $dayData = $calendarData->get($day);
                        $isToday = $day == $today;
                        
                        // Determine background class based on status
                        $bgClass = 'bg-gray-50/50 text-gray-400'; // Default: No data
                        $borderClass = 'border-gray-100';

                        if ($dayData) {
                            $statuses = $dayData->pluck('status')->toArray();
                            if (in_array('terlambat', $statuses)) {
                                $bgClass = 'bg-brand-orange text-white shadow-lg shadow-brand-orange/20';
                                $borderClass = 'border-brand-orange';
                            } elseif (in_array('izin', $statuses) || in_array('sakit', $statuses)) {
                                $bgClass = 'bg-brand-blue text-white shadow-lg shadow-brand-blue/20';
                                $borderClass = 'border-brand-blue';
                            } else {
                                $bgClass = 'bg-brand-purple text-white shadow-lg shadow-brand-purple/20';
                                $borderClass = 'border-brand-purple';
                            }
                        }

                        if ($isToday && !$dayData) {
                            $borderClass = 'border-brand-yellow border-2';
                        }
                    @endphp

                    <div class="group relative aspect-square rounded-2xl md:rounded-3xl border {{ $borderClass }} {{ $bgClass }} flex flex-col items-center justify-center transition-all duration-300 hover:scale-110 hover:z-20 cursor-default">
                        <span class="text-base md:text-xl font-black tracking-tighter">{{ $day }}</span>
                        
                        @if($isToday)
                            <span class="absolute top-2 right-2 flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                            </span>
                        @endif

                        <!-- Tooltip on Hover -->
                        @if($dayData)
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3 w-48 bg-gray-900/95 backdrop-blur-md text-white p-3 rounded-2xl text-[10px] opacity-0 group-hover:opacity-100 transition-all duration-300 pointer-events-none shadow-2xl z-50">
                                <div class="space-y-2">
                                    @foreach($dayData as $detail)
                                        <div class="flex justify-between items-center border-b border-white/10 pb-1 last:border-0 last:pb-0">
                                            <span class="font-black truncate mr-2">{{ $detail->attendance->subject->name }}</span>
                                            <span class="px-1.5 py-0.5 rounded-md bg-white/10 uppercase text-[8px]">{{ $detail->status }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <!-- Arrow -->
                                <div class="absolute top-full left-1/2 -translate-x-1/2 border-8 border-transparent border-t-gray-900/95"></div>
                            </div>
                        @endif
                    </div>
                @endfor
            </div>
        </div>

        <!-- Jadwal Pelajaran -->
        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] p-8 shadow-premium border border-white animate-slide-up stagger-6 mt-8 relative overflow-hidden">
            <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] mb-6 flex items-center">
                <span class="w-6 h-[2px] bg-brand-purple rounded-full mr-3"></span>
                {{ __('Jadwal Hari Ini') }}
            </h4>
            
            @if($schedules->isEmpty())
                <div class="text-center py-6">
                    <p class="text-gray-500 font-bold">Tidak ada jadwal pelajaran hari ini. Selamat beristirahat!</p>
                </div>
            @else
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                    @foreach($schedules as $schedule)
                        <div class="flex flex-col sm:flex-row sm:items-center p-5 rounded-2xl bg-gray-50/50 border border-gray-100 hover:bg-white hover:shadow-lg hover:border-brand-purple/20 transition-all group">
                            <div class="w-16 h-16 rounded-2xl bg-brand-purple/10 flex flex-col items-center justify-center text-brand-purple group-hover:bg-brand-purple group-hover:text-white transition-colors flex-shrink-0 mb-4 sm:mb-0 sm:mr-5">
                                <span class="text-lg font-black leading-none">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</span>
                                <span class="text-[9px] font-black uppercase tracking-widest opacity-70 mt-1">Mulai</span>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-black text-gray-800 text-lg tracking-tight mb-1 group-hover:text-brand-purple transition-colors">{{ $schedule->subject->name }}</h5>
                                <div class="flex items-center text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    {{ $schedule->teacher->user->name }}
                                </div>
                            </div>
                            <div class="mt-4 sm:mt-0 text-left sm:text-right">
                                <span class="text-[10px] font-black bg-gray-200/80 text-gray-600 px-3 py-1.5 rounded-lg tracking-wider block sm:inline-block">
                                    Selesai {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- ApexCharts for Student Stats -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        var optionsDonut = {
            series: [{{ $stats['hadir'] }}, {{ $stats['terlambat'] }}, {{ $stats['izin'] }}],
            chart: {
                height: 180,
                type: 'donut',
                fontFamily: 'Poppins, sans-serif'
            },
            colors: ['#6C5DD3', '#FF754C', '#3F8CFF'],
            labels: ['Hadir', 'Terlambat', 'Izin'],
            dataLabels: { enabled: false },
            legend: { show: false },
            stroke: { width: 0 },
            plotOptions: {
                pie: {
                    donut: {
                        size: '85%',
                        labels: { show: false }
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(val) { return val + " Hari" }
                }
            }
        };

        var chartDonut = new ApexCharts(document.querySelector("#attendanceDonut"), optionsDonut);
        chartDonut.render();
    </script>
</x-app-layout>
