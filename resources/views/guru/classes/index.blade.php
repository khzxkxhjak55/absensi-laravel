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

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($classes as $class)
                <div class="bg-white rounded-5xl p-8 shadow-premium border border-white group hover:border-brand-orange/20 transition-all relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center mb-6 text-2xl group-hover:scale-110 group-hover:bg-brand-orange group-hover:text-white transition-all duration-300">
                            🏫
                        </div>
                        <h4 class="text-2xl font-black text-gray-800 mb-1">{{ $class->name }}</h4>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-6">Tingkat: {{ $class->grade }}</p>
                        
                        <div class="space-y-6">
                            @foreach(Auth::user()->teacher->subjects as $subject)
                                @if($subject->pivot->class_id == $class->id)
                                    <div class="p-4 bg-gray-50 rounded-3xl border border-gray-100 group/sub hover:bg-white hover:shadow-lg transition-all">
                                        <p class="text-xs font-black text-brand-orange uppercase tracking-tighter mb-3">{{ $subject->name }}</p>
                                        <div class="flex flex-col space-y-2">
                                            <a href="{{ route('guru.attendance.create', ['schoolClass' => $class->id, 'subject' => $subject->id]) }}" class="flex items-center justify-center space-x-2 w-full py-2.5 bg-white rounded-xl text-[10px] font-black uppercase tracking-widest text-gray-600 border border-gray-200 hover:border-brand-orange hover:text-brand-orange transition-all">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                <span>Input Manual</span>
                                            </a>
                                            <a href="{{ route('guru.attendance.qr', ['schoolClass' => $class->id, 'subject' => $subject->id]) }}" class="flex items-center justify-center space-x-2 w-full py-2.5 bg-brand-purple rounded-xl text-[10px] font-black uppercase tracking-widest text-white shadow-lg shadow-brand-purple/20 hover:bg-brand-purple/90 transition-all">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                                <span>Session QR</span>
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
