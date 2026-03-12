<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Kehadiran') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="text-left">
                <div class="inline-flex items-center px-3 py-1 bg-brand-purple/10 rounded-full text-[9px] font-black uppercase tracking-widest text-brand-purple mb-3">
                    Personal Report
                </div>
                <h2 class="text-3xl md:text-4xl font-black text-gray-800 tracking-tighter leading-none">Riwayat Kehadiran</h2>
                <p class="text-[11px] text-gray-400 font-bold mt-2 max-w-xs">Pantau konsistensi kehadiranmu di setiap mata pelajaran favorit.</p>
            </div>
            
            <!-- Filter Glassmorphic Card -->
            <div class="bg-white/80 backdrop-blur-xl p-3 rounded-3xl shadow-premium border border-white flex-1 max-w-2xl">
                <form action="{{ route('siswa.history') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative group text-left">
                        <select name="subject_id" onchange="this.form.submit()" 
                            class="w-full px-5 py-3 rounded-2xl border-transparent bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-4 focus:ring-brand-purple/5 transition-all font-black text-gray-800 text-xs cursor-pointer appearance-none"
                            style="-webkit-appearance: none; -moz-appearance: none; appearance: none;">
                            <option value="">Semua Pelajaran</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-300 group-focus-within:text-brand-purple">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    <div class="sm:w-48 relative group text-left">
                        <select name="status" onchange="this.form.submit()" 
                            class="w-full px-5 py-3 rounded-2xl border-transparent bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-4 focus:ring-brand-purple/5 transition-all font-black text-gray-800 text-xs cursor-pointer appearance-none"
                            style="-webkit-appearance: none; -moz-appearance: none; appearance: none;">
                            <option value="">Filter Status</option>
                            <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                            <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-300 group-focus-within:text-brand-purple">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    @if(request('subject_id') || request('status'))
                        <a href="{{ route('siswa.history') }}" class="flex items-center justify-center px-4 py-3 bg-red-50 text-red-500 rounded-2xl hover:bg-red-100 transition-all text-[10px] font-black uppercase tracking-widest">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
            </div>
        </div>
 
        <!-- Modern Grid/List -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @forelse($history as $detail)
            <div class="group relative bg-white rounded-[2rem] p-6 shadow-premium border border-white transition-all duration-500 hover:shadow-xl hover:-translate-y-1 overflow-hidden">
                <!-- Status Accent -->
                <div class="absolute top-0 right-10 w-12 h-1.5 rounded-b-full 
                    @if($detail->status == 'hadir') bg-green-400 shadow-[0_4px_10px_rgba(74,222,128,0.4)]
                    @elseif($detail->status == 'terlambat') bg-orange-400 shadow-[0_4px_10px_rgba(251,146,60,0.4)]
                    @else bg-blue-400 shadow-[0_4px_10px_rgba(96,165,250,0.4)] @endif">
                </div>

                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-brand-purple/5 group-hover:text-brand-purple transition-all duration-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest leading-none mb-1">Tanggal</p>
                        <p class="text-xs font-black text-gray-800">{{ $detail->attendance->date ? $detail->attendance->date->translatedFormat('d M Y') : 'N/A' }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="text-left">
                        <h4 class="text-lg font-black text-gray-800 tracking-tight group-hover:text-brand-purple transition-colors leading-tight mb-1">{{ $detail->attendance->subject->name ?? 'N/A' }}</h4>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $detail->attendance->schoolClass->name ?? 'N/A' }}</p>
                    </div>

                    <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                        <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-[0.2em]
                            @if($detail->status == 'hadir') bg-green-50 text-green-500
                            @elseif($detail->status == 'terlambat') bg-orange-50 text-orange-500
                            @else bg-blue-50 text-blue-500 @endif">
                            {{ $detail->status }}
                        </span>
                        
                        <div class="flex -space-x-2">
                            <div class="w-6 h-6 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-[8px] font-black text-gray-400" title="GPS Verified">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-20 bg-white/50 rounded-[2.5rem] border-2 border-dashed border-gray-200 flex flex-col items-center justify-center text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-[2rem] flex items-center justify-center text-gray-300 mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <h4 class="text-xl font-black text-gray-400 mb-2">Belum ada data rekaman</h4>
                <p class="text-xs text-gray-300 font-bold max-w-xs px-6">Mulailah melakukan absensi untuk melihat riwayat perjalanan belajarmu di sini.</p>
            </div>
            @endforelse
        </div>

        <!-- Enhanced Pagination -->
        <div class="pt-8">
            {{ $history->links() }}
        </div>
    </div>
</x-app-layout>
