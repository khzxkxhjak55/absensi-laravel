<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Presensi') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800 tracking-tight">Riwayat Presensi</h2>
                <p class="text-[10px] text-gray-400 mt-0.5">Daftar sesi absensi yang telah Anda buat.</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('guru.history.export_all') }}" class="inline-flex items-center px-4 py-2 bg-brand-purple text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-[#5a4cb5] transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export Semua (.CSV)
                </a>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-premium border border-white overflow-hidden pb-4">
            <div class="p-6 md:p-8 flex flex-col sm:flex-row sm:items-center justify-between">
                <div>
                    <h3 class="text-lg font-black text-gray-800 leading-none">Sesi Terakhir</h3>
                    <p class="text-[10px] text-gray-400 mt-1.5">Kelola dan lihat detail kehadiran tiap sesi.</p>
                </div>
            </div>

            <div class="overflow-x-auto px-4">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-widest border-b border-gray-50">
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Kelas</th>
                            <th class="px-6 py-4">Mata Pelajaran</th>
                            <th class="px-6 py-4 text-center">Peserta</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($attendances as $attendance)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="px-6 py-3.5">
                                <span class="text-sm font-bold text-gray-800">{{ $attendance->date->format('d M, Y') }}</span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-lg text-[9px] font-black bg-indigo-50 text-indigo-500 uppercase tracking-widest">
                                    {{ $attendance->schoolClass->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs text-gray-500 font-medium">{{ $attendance->subject->name }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-center">
                                <span class="text-sm font-bold text-gray-700">{{ $attendance->details->count() }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('guru.history.export', $attendance) }}" class="p-2 bg-green-50 rounded-xl text-green-600 hover:bg-green-600 hover:text-white transition-all shadow-sm" title="Export CSV">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    </a>
                                    <a href="{{ route('guru.history.show', $attendance) }}" class="p-2 bg-indigo-50 rounded-xl text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm" title="Lihat Detail Peserta">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <a href="{{ route('guru.attendance.qr', [$attendance->schoolClass, $attendance->subject]) }}" class="p-2 bg-gray-50 rounded-xl text-brand-purple hover:bg-brand-purple hover:text-white transition-all shadow-sm" title="Lihat/Update QR">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300 mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    </div>
                                    <p class="text-gray-400 font-medium">Belum ada riwayat presensi.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-8 mt-6">
                {{ $attendances->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
