<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Absensi') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Laporan Kehadiran</h2>
                <p class="text-xs text-gray-400 mt-1">Rekapitulasi seluruh aktivitas absensi siswa</p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center space-x-3">
                <a href="{{ route('admin.report.export', request()->all()) }}" class="flex items-center space-x-2 bg-brand-orange px-6 py-3 rounded-2xl shadow-lg shadow-brand-orange/20 hover:bg-brand-orange/90 transition-all font-black text-xs text-white uppercase tracking-widest">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Export CSV</span>
                </a>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-premium border border-white mb-8 animate-slide-up stagger-1">
            <h3 class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] mb-6 flex items-center">
                <svg class="w-4 h-4 mr-2 text-brand-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4.5h18m-18 5h18m-18 5h18m-18 5h18"></path></svg>
                Filter Laporan
            </h3>
            
            <form action="{{ route('admin.report') }}" method="GET" class="space-y-6">
                <!-- Row 1: Search & Core Filters -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-6">
                    <!-- Search Input -->
                    <div class="lg:col-span-2 group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2 ml-1">Cari Siswa</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-brand-purple transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama di sini..." 
                                class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm placeholder-gray-300 shadow-inner">
                        </div>
                    </div>

                    <!-- Class Select -->
                    <div class="lg:col-span-1 group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2 ml-1">Kelas</label>
                        <div class="relative">
                            <select name="class_id" onchange="this.form.submit()" 
                                class="w-full pl-4 pr-10 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none shadow-inner">
                                <option value="">Semua Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Subject Select -->
                    <div class="lg:col-span-1 group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2 ml-1 text-ellipsis overflow-hidden whitespace-nowrap">Mata Pelajaran</label>
                        <div class="relative">
                            <select name="subject_id" onchange="this.form.submit()" 
                                class="w-full pl-4 pr-10 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none shadow-inner">
                                <option value="">Semua Mapel</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Status Select -->
                    <div class="lg:col-span-1 group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2 ml-1 text-ellipsis overflow-hidden whitespace-nowrap">Status Kehadiran</label>
                        <div class="relative">
                            <select name="status" onchange="this.form.submit()" 
                                class="w-full pl-4 pr-10 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none shadow-inner">
                                <option value="">Semua Status</option>
                                <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="alpha" {{ request('status') == 'alpha' ? 'selected' : '' }}>Alpha</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Semester Select -->
                    <div class="lg:col-span-1 group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2 ml-1">Semester</label>
                        <div class="relative">
                            <select name="semester" onchange="this.form.submit()" 
                                class="w-full pl-4 pr-10 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none shadow-inner">
                                <option value="">Semua Semester</option>
                                <option value="1" {{ request('semester') == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                                <option value="2" {{ request('semester') == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Row -->
                <div class="flex flex-col sm:flex-row items-center justify-between pt-4 border-t border-gray-50">
                    <div class="flex items-center space-x-2 text-gray-400 text-[10px] font-bold uppercase tracking-widest mb-4 sm:mb-0">
                        <svg class="w-4 h-4 text-brand-orange" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span>Data diperbarui secara real-time</span>
                    </div>

                    <div class="flex items-center space-x-4 w-full sm:w-auto">
                        @if(request()->anyFilled(['search', 'class_id', 'subject_id', 'status', 'semester']))
                            <a href="{{ route('admin.report') }}" class="text-xs font-black text-gray-400 hover:text-red-500 transition-all p-2 uppercase tracking-widest">
                                Reset Filter
                            </a>
                        @endif
                        <button type="submit" class="flex-1 sm:flex-none bg-gray-800 text-white px-10 py-3.5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-black transition-all shadow-xl shadow-gray-200 active:scale-95 group">
                            <span class="flex items-center justify-center">
                                Terapkan Filter
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>


        @if($classSummary)
        <div class="mb-8 animate-slide-up">
            <h3 class="text-xl font-black text-gray-800 mb-4 px-2">Rekap Kehadiran Kelas</h3>
            <div class="bg-white rounded-3xl shadow-premium border border-white overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-gray-400 text-[10px] font-bold uppercase tracking-widest">
                            <th class="px-8 py-4">Siswa</th>
                            <th class="px-8 py-4 text-center">Persentase</th>
                            <th class="px-8 py-4 text-center">Klasifikasi</th>
                            <th class="px-8 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($classSummary as $item)
                        <tr class="{{ $item['at_risk'] ? 'bg-red-50/30' : '' }}">
                            <td class="px-8 py-4 font-bold text-gray-700">{{ $item['student'] }}</td>
                            <td class="px-8 py-4 text-center font-black {{ $item['at_risk'] ? 'text-red-500' : 'text-green-500' }}">
                                {{ $item['percentage'] }}%
                            </td>
                            <td class="px-8 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-tighter
                                    @if($item['classification'] == 'Excellent') bg-green-100 text-green-600
                                    @elseif($item['classification'] == 'Good') bg-blue-100 text-blue-600
                                    @elseif($item['classification'] == 'Risk') bg-orange-100 text-orange-600
                                    @else bg-red-100 text-red-600 @endif">
                                    {{ $item['classification'] }}
                                </span>
                            </td>
                            <td class="px-8 py-4 text-center">
                                @if($item['at_risk'])
                                    <span class="inline-flex items-center text-red-500 text-[10px] font-black uppercase">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                        Warning
                                    </span>
                                @else
                                    <span class="text-green-500 text-[10px] font-black uppercase">Normal</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <div class="bg-white rounded-5xl shadow-premium border border-white overflow-hidden pb-4">
            <div class="overflow-x-auto px-4">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-widest border-b border-gray-50">
                            <th class="px-8 py-6">Siswa</th>
                            <th class="px-8 py-6">Kelas</th>
                            <th class="px-8 py-6">Mata Pelajaran</th>
                            <th class="px-8 py-6 text-center">Status</th>
                            <th class="px-8 py-6 text-center">Waktu Input</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($attendanceDetails as $detail)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center text-brand-purple font-black text-xs overflow-hidden border-2 border-white shadow-sm">
                                        @if($detail->student->user->avatar)
                                            <img src="{{ asset('storage/' . $detail->student->user->avatar) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr($detail->student->user->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-gray-800">{{ $detail->student->user->name }}</p>
                                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-tight">NIS: {{ $detail->student->nis }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-xs text-gray-500 font-black uppercase tracking-widest">
                                <span class="px-3 py-1 bg-gray-50 rounded-lg">{{ $detail->attendance->schoolClass->name ?? 'N/A' }}</span>
                            </td>
                            <td class="px-8 py-5 text-sm font-bold text-gray-700">
                                {{ $detail->attendance->subject->name }}
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-tighter
                                    @if($detail->status == 'hadir') bg-green-50 text-green-500
                                    @elseif($detail->status == 'terlambat') bg-orange-50 text-orange-500
                                    @elseif($detail->status == 'izin') bg-blue-50 text-blue-500
                                    @elseif($detail->status == 'sakit') bg-indigo-50 text-indigo-500
                                    @else bg-red-50 text-red-500 @endif">
                                    {{ $detail->status }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center text-xs text-gray-400 font-medium tracking-tight">
                                {{ $detail->attendance->date->format('d M') }} · {{ $detail->created_at->format('H:i') }}
                            </td>
                        </tr>
                        @endforeach

                        @if($attendanceDetails->isEmpty())
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    </div>
                                    <p class="text-gray-400 font-bold">Belum ada data absensi hari ini.</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <div class="px-8 py-6 border-t border-gray-50">
                {{ $attendanceDetails->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
