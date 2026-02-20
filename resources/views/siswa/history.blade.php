<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Kehadiran') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Riwayat Kehadiran</h2>
                <p class="text-xs text-gray-400 mt-1">Laporan lengkap absensi mata pelajaran Anda</p>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white p-6 rounded-4xl shadow-premium border border-white mb-8">
            <form action="{{ route('siswa.history') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative group">
                    <select name="subject_id" onchange="this.form.submit()" 
                        class="w-full px-5 py-3.5 rounded-2xl border-transparent bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-4 focus:ring-brand-purple/5 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none"
                        style="background-image: none;">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400 group-focus-within:text-brand-purple transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <div class="md:w-64 relative group">
                    <select name="status" onchange="this.form.submit()" 
                        class="w-full px-5 py-3.5 rounded-2xl border-transparent bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-4 focus:ring-brand-purple/5 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none"
                        style="background-image: none;">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="alpa" {{ request('status') == 'alpa' ? 'selected' : '' }}>Alpa</option>
                    </select>
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400 group-focus-within:text-brand-purple transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                @if(request('subject_id') || request('status'))
                    <a href="{{ route('siswa.history') }}" class="flex items-center justify-center px-4 py-2 bg-red-50 text-red-500 rounded-2xl hover:bg-red-100 transition-all text-xs font-black uppercase tracking-widest" title="Reset">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="bg-white rounded-5xl shadow-premium border border-white overflow-hidden pb-4">
            <div class="overflow-x-auto px-4">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-widest border-b border-gray-50">
                            <th class="px-8 py-6">Mata Pelajaran</th>
                            <th class="px-8 py-6">Tanggal</th>
                            <th class="px-8 py-6">Status</th>
                             <th class="px-8 py-6 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($history as $detail)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 rounded-full @if($detail->status == 'hadir') bg-green-400 @elseif($detail->status == 'terlambat') bg-orange-400 @else bg-red-400 @endif"></div>
                                    <span class="text-sm font-bold text-gray-800">{{ $detail->attendance->subject->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-sm text-gray-500 font-medium tracking-tight">
                                {{ $detail->attendance->date->format('d M, Y') }}
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-tighter
                                    @if($detail->status == 'hadir') bg-green-50 text-green-500
                                    @elseif($detail->status == 'terlambat') bg-orange-50 text-orange-500
                                    @elseif($detail->status == 'izin') bg-blue-50 text-blue-500
                                    @elseif($detail->status == 'sakit') bg-indigo-50 text-indigo-500
                                    @else bg-red-50 text-red-500 @endif">
                                    {{ $detail->status }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <button class="text-gray-300 hover:text-brand-purple transition-colors">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                        @if($history->isEmpty())
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-3xl mb-4">📭</div>
                                    <p class="text-gray-400 font-bold">Belum ada riwayat kehadiran.</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <div class="px-8 py-6 border-t border-gray-50">
                {{ $history->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
