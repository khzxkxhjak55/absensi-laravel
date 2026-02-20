<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Presensi') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Riwayat Presensi</h2>
                <p class="text-gray-500 mt-1">Daftar sesi absensi yang telah Anda buat.</p>
            </div>
        </div>

        <div class="bg-white rounded-5xl shadow-premium border border-white overflow-hidden pb-4">
            <div class="p-8 flex flex-col sm:flex-row sm:items-center justify-between">
                <div>
                    <h3 class="text-xl font-black text-gray-800">Sesi Terakhir</h3>
                    <p class="text-xs text-gray-400 mt-1">Kelola dan lihat detail kehadiran tiap sesi.</p>
                </div>
            </div>

            <div class="overflow-x-auto px-4">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-widest border-b border-gray-50">
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Kelas</th>
                            <th class="px-6 py-4">Mata Pelajaran</th>
                            <th class="px-6 py-4 text-center">Total Siswa</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($attendances as $attendance)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-gray-800">{{ $attendance->date->format('d M, Y') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-500">
                                    {{ $attendance->schoolClass->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs text-gray-500 font-medium">{{ $attendance->subject->name }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-bold text-gray-700">{{ $attendance->details->count() }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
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
                                    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-2xl mb-4">📭</div>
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
