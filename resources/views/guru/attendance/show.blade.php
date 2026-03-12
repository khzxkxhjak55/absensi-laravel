<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <a href="{{ route('guru.history') }}" class="text-gray-400 hover:text-indigo-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Detail Presensi: {{ $attendance->subject->name }}
                </h2>
            </div>
            <a href="{{ route('guru.history.export', $attendance) }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-xs font-bold rounded-xl shadow-lg shadow-green-100 hover:bg-green-700 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Export CSV
            </a>
        </div>
    </x-slot>

    <div class="animate-slide-up">
        <!-- Info Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-[2rem] shadow-premium border border-white">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Kelas</p>
                <h4 class="text-xl font-black text-gray-800">{{ $attendance->schoolClass->name }}</h4>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-premium border border-white">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Tanggal</p>
                <h4 class="text-xl font-black text-gray-800">{{ $attendance->date->format('d F Y') }}</h4>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-premium border border-white">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Hadir</p>
                <h4 class="text-xl font-black text-indigo-600">{{ $attendance->details->count() }} Siswa</h4>
            </div>
        </div>

        <!-- Student List -->
        <div class="bg-white rounded-[2.5rem] shadow-premium border border-white overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex justify-between items-center">
                <h3 class="text-lg font-black text-gray-800">Daftar Kehadiran Siswa</h3>
                <div class="px-4 py-1.5 bg-green-50 text-green-600 rounded-xl text-[10px] font-bold uppercase tracking-wider">
                    Sesi Selesai
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-widest border-b border-gray-50">
                            <th class="px-8 py-5">Nama Siswa</th>
                            <th class="px-8 py-5">NIS</th>
                            <th class="px-8 py-5">Status</th>
                            <th class="px-8 py-5">Waktu Scan</th>
                            <th class="px-8 py-5">Perangkat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($attendance->details as $detail)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="px-8 py-5">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs mr-3">
                                        {{ substr($detail->student->user->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-bold text-gray-800">{{ $detail->student->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-xs font-medium text-gray-500">{{ $detail->student->nis }}</span>
                            </td>
                            <td class="px-8 py-5">
                                @php
                                    $statusClasses = [
                                        'HADIR' => 'bg-green-100 text-green-600',
                                        'TERLAMBAT' => 'bg-amber-100 text-amber-600',
                                        'IZIN' => 'bg-blue-100 text-blue-600',
                                        'ALPA' => 'bg-red-100 text-red-600',
                                    ];
                                    $status = strtoupper($detail->status);
                                @endphp
                                <span class="px-3 py-1 rounded-full text-[10px] font-black {{ $statusClasses[$status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-xs text-gray-600 font-medium">{{ $detail->created_at->format('H:i:s') }}</span>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-[10px] text-gray-400 font-medium truncate max-w-[150px] block" title="{{ $detail->user_agent }}">
                                    {{ Str::limit($detail->user_agent, 30) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 rounded-3xl flex items-center justify-center mb-4 text-gray-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <p class="text-gray-400 font-bold">Belum ada siswa yang melakukan scan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
