<x-app-layout>
    <div class="space-y-8 animate-fade-in px-2">
        
        <!-- Header Section -->
        <div class="relative bg-gradient-to-br from-brand-purple via-indigo-600 to-brand-blue rounded-[2.5rem] p-6 md:p-10 overflow-hidden shadow-2xl animate-slide-up border border-white/10">
            <!-- Decorative Patterns -->
            <div class="absolute inset-0 bg-dot-pattern opacity-10"></div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-yellow/10 rounded-full blur-[100px]"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-brand-orange/10 rounded-full blur-[100px]"></div>

            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="text-center md:text-left flex-1">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 bg-white/10 backdrop-blur-md rounded-full mb-6 border border-white/10">
                        <span class="flex h-2 w-2 rounded-full bg-brand-yellow"></span>
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-white">
                            {{ __('Informasi Kelas') }}
                        </span>
                    </div>
                    
                    <h3 class="text-3xl md:text-5xl font-black text-white mb-3 leading-none tracking-tighter">
                        {{ __('Jadwal') }} <span class="text-brand-yellow underline decoration-white/20 decoration-4 underline-offset-8">Pelajaran</span>
                    </h3>
                    
                    <p class="text-white/80 text-base md:text-lg font-bold mb-0 max-w-md">
                        Jadwal lengkap Anda dari Senin sampai Jumat.
                    </p>
                </div>
                
                <div class="hidden md:block">
                    <div class="w-32 h-32 bg-white/10 rounded-[2rem] border border-white/20 flex flex-col items-center justify-center p-4 backdrop-blur-sm transform rotate-3">
                        <svg class="w-12 h-12 text-brand-yellow mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-white text-[10px] font-black uppercase tracking-widest text-center">Kelas<br>{{ Auth::user()->student->schoolClass->name ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if($weeklySchedules->isEmpty())
            <div class="text-center py-16 bg-white/50 backdrop-blur-md rounded-[2.5rem] border border-white/50">
                <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h4 class="text-xl font-black text-gray-400">Belum ada jadwal yang diatur</h4>
            </div>
        @else
            <!-- Weekly Layout -->
            <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">
                
                @php
                    $daysMap = [
                        1 => 'Senin',
                        2 => 'Selasa',
                        3 => 'Rabu',
                        4 => 'Kamis',
                        5 => 'Jumat'
                    ];
                @endphp

                @foreach([1, 2, 3, 4, 5] as $dayIndex)
                    @php
                        $daySchedules = $weeklySchedules->get($dayIndex);
                        $isToday = now()->dayOfWeekIso == $dayIndex;
                    @endphp

                    <div class="bg-white/80 backdrop-blur-xl rounded-[2rem] p-6 shadow-premium border {{ $isToday ? 'border-brand-purple border-2 ring-4 ring-brand-purple/10' : 'border-white' }} flex flex-col h-full animate-slide-up" style="animation-delay: {{ $dayIndex * 0.1 }}s">
                        
                        <!-- Day Header -->
                        <div class="text-center pb-4 border-b border-gray-100 mb-4 {{ $isToday ? 'bg-brand-purple/5 -mx-6 -mt-6 rounded-t-[2rem] pt-6' : '' }}">
                            <h4 class="text-2xl font-black {{ $isToday ? 'text-brand-purple' : 'text-gray-800' }} tracking-tight">
                                {{ $daysMap[$dayIndex] }}
                                @if($isToday)
                                    <span class="ml-2 inline-flex relative h-3 w-3 align-top mt-1">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-purple opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-3 w-3 bg-brand-purple"></span>
                                    </span>
                                @endif
                            </h4>
                        </div>

                        <!-- Schedules List -->
                        <div class="flex-1 space-y-3">
                            @if(empty($daySchedules))
                                <div class="text-center py-8">
                                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Kosong</p>
                                </div>
                            @else
                                @foreach($daySchedules as $schedule)
                                    <!-- Add Rest Period Visual Cue if start time is 13:00 and previous was before 12:00 -->
                                    @if($loop->index > 0 && \Carbon\Carbon::parse($schedule->start_time)->format('H:i') == '13:00' && \Carbon\Carbon::parse($daySchedules[$loop->index - 1]->end_time)->format('H:i') == '12:00')
                                        <div class="py-2 flex items-center justify-center opacity-60">
                                            <div class="w-full h-px bg-gradient-to-r from-transparent via-brand-orange to-transparent"></div>
                                            <span class="px-3 text-[9px] font-black uppercase tracking-widest text-brand-orange whitespace-nowrap">Istirahat</span>
                                            <div class="w-full h-px bg-gradient-to-r from-brand-orange via-transparent to-transparent"></div>
                                        </div>
                                    @endif

                                    <div class="group relative bg-gray-50/80 rounded-2xl p-4 border border-gray-100 hover:bg-brand-purple hover:border-brand-purple hover:shadow-xl transition-all duration-300">
                                        <!-- Time Box -->
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="inline-flex items-center px-2 py-1 bg-white rounded-lg border border-gray-100 shadow-sm group-hover:bg-white/20 group-hover:border-transparent group-hover:text-white transition-colors">
                                                <svg class="w-3 h-3 mr-1.5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                <span class="text-[10px] font-black font-mono tracking-wider">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</span>
                                            </div>
                                        </div>

                                        <!-- Subject Info -->
                                        <h5 class="font-black text-gray-800 text-sm leading-tight mb-2 group-hover:text-white transition-colors">{{ $schedule->subject->name }}</h5>
                                        
                                        <!-- Teacher Info -->
                                        <div class="flex items-center text-[10px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-white/80 transition-colors">
                                            <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            <span class="truncate">{{ $schedule->teacher->user->name }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>
