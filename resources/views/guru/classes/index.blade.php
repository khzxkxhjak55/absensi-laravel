<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelas Saya') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Kelas Saya</h2>
                <p class="text-xs text-gray-400 mt-1">Daftar kelas dan mata pelajaran yang Anda ampu</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @foreach($classes as $class)
                <div class="bg-white rounded-[2.5rem] p-8 shadow-premium border border-white group hover:border-brand-orange/20 transition-all relative overflow-hidden flex flex-col h-full">
                    <div class="absolute top-0 right-0 -mt-2 -mr-2 w-32 h-32 bg-orange-50/30 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="flex items-start justify-between mb-6">
                            <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-brand-orange group-hover:scale-110 group-hover:bg-brand-orange group-hover:text-white transition-all duration-300 shadow-sm">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <span class="px-3 py-1 bg-gray-50 text-gray-400 text-[9px] font-black uppercase tracking-widest rounded-full border border-gray-100">
                                Tingkat: {{ $class->grade }}
                            </span>
                        </div>

                        <a href="{{ route('guru.classes.show', $class->id) }}" class="block mb-6">
                            <h4 class="text-2xl font-black text-gray-800 group-hover:text-brand-orange transition-colors tracking-tight">{{ $class->name }}</h4>
                        </a>
                        
                        <div class="space-y-4 flex-grow">
                            @foreach(Auth::user()->teacher->subjects->where('pivot.class_id', $class->id) as $subject)
                                <div class="p-6 bg-gray-50/50 rounded-3xl border border-gray-100/50 group/sub hover:bg-white hover:shadow-xl hover:border-orange-100 transition-all duration-300">
                                    <div class="flex items-center mb-4">
                                        <div class="w-1.5 h-6 bg-brand-orange rounded-full mr-3 shadow-lg shadow-orange-100"></div>
                                        <h5 class="text-sm font-black text-gray-800 uppercase tracking-tight">{{ $subject->name }}</h5>
                                    </div>
                                    
                                    @php
                                        $classSubjectKey = $class->id . '-' . $subject->id;
                                        $subjectSchedules = $schedules->get($classSubjectKey);
                                    @endphp
                                    
                                    <div class="mb-6">
                                        @if($subjectSchedules && $subjectSchedules->count() > 0)
                                            <div class="space-y-2.5">
                                                @foreach($subjectSchedules->groupBy('day_of_week')->sortKeys() as $dayOfWeek => $daySchedules)
                                                    @php
                                                        $dayNames = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                                                        $dayName = $dayNames[$dayOfWeek - 1] ?? 'Hari ' . $dayOfWeek;
                                                    @endphp
                                                    <div class="flex items-start text-[11px]">
                                                        <span class="font-black text-gray-400 w-14 shrink-0 mt-0.5 uppercase tracking-tighter">{{ $dayName }}:</span>
                                                        <div class="flex flex-wrap gap-1.5">
                                                            @foreach($daySchedules as $sched)
                                                                <span class="text-brand-orange font-bold bg-white px-2 py-0.5 rounded-lg border border-orange-50 shadow-sm">
                                                                    {{ \Carbon\Carbon::parse($sched->start_time)->format('H:i') }}-{{ \Carbon\Carbon::parse($sched->end_time)->format('H:i') }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="inline-flex items-center text-[10px] text-gray-400 font-medium italic">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Jadwal belum diatur
                                            </div>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-2 gap-3">
                                        <a href="{{ route('guru.attendance.create', ['schoolClass' => $class->id, 'subject' => $subject->id]) }}" class="flex items-center justify-center space-x-2 w-full py-3 bg-white rounded-2xl text-[10px] font-black uppercase tracking-widest text-gray-600 border border-gray-100 hover:border-brand-orange hover:text-brand-orange transition-all shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            <span>Manual</span>
                                        </a>
                                        <a href="{{ route('guru.attendance.qr', ['schoolClass' => $class->id, 'subject' => $subject->id]) }}" class="flex items-center justify-center space-x-2 w-full py-3 bg-brand-orange rounded-2xl text-[10px] font-black uppercase tracking-widest text-white shadow-lg shadow-orange-100 hover:bg-orange-600 transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                            <span>Session QR</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
