<x-app-layout :hideSidebar="true">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kode QR untuk {{ $schoolClass->name }} - {{ $subject->name }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ showReopenModal: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-premium sm:rounded-3xl border border-white">
                <div class="p-6 md:p-8 text-gray-900 text-center">
                    <div class="flex items-center justify-center space-x-2 mb-4">
                        <h3 class="text-lg font-black text-gray-800 tracking-tight">Scan kode QR Presensi</h3>
                        @php
                            $statusColor = match($attendance->status) {
                                \App\Enums\AttendanceStatus::DRAFT => 'bg-gray-100 text-gray-400',
                                \App\Enums\AttendanceStatus::ACTIVE => 'bg-green-50 text-green-500',
                                \App\Enums\AttendanceStatus::CLOSED => 'bg-yellow-50 text-yellow-600',
                                \App\Enums\AttendanceStatus::LOCKED => 'bg-red-50 text-red-500',
                                default => 'bg-gray-100 text-gray-400',
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-[9px] font-black {{ $statusColor }} uppercase tracking-[0.2em]">
                            {{ $attendance->status->value }}
                        </span>
                    </div>
                    
                    @if($attendance->status->allowsScanning())
                        <div class="bg-gray-50/50 p-6 md:p-8 rounded-3xl border border-gray-50 flex justify-center mb-6">
                             <canvas id="qr-code" class="shadow-xl shadow-brand-purple/5 rounded-xl max-w-full h-auto"></canvas>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center p-10 md:p-14 bg-gray-50/50 rounded-3xl border border-gray-50 mb-6">
                            <div class="text-gray-300 mb-6 font-black">
                                @if($attendance->status === \App\Enums\AttendanceStatus::DRAFT)
                                    <svg class="w-16 h-16 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                @else
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                @endif
                            </div>
                            <h4 class="text-base font-bold text-gray-800 mb-1">
                                {{ $attendance->status === \App\Enums\AttendanceStatus::DRAFT ? 'Sesi Menunggu...' : 'Sesi Terkunci' }}
                            </h4>
                            <p class="text-xs text-gray-400 max-w-xs mx-auto">
                                {{ $attendance->status === \App\Enums\AttendanceStatus::DRAFT 
                                    ? 'Sesi absensi belum dimulai oleh pengajar. QR akan muncul setelah sesi diaktifkan.' 
                                    : 'Masa berlaku QR telah habis atau sesi telah ditutup secara manual oleh pengajar.' }}
                            </p>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-center gap-3">
                        @if($attendance->status === \App\Enums\AttendanceStatus::DRAFT)
                            <form action="{{ route('guru.attendance.start', $attendance) }}" method="POST">
                                @csrf
                                <button type="submit" class="group flex items-center space-x-2 px-6 py-3.5 bg-brand-purple text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:shadow-lg transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>Mulai Sesi Absensi</span>
                                </button>
                            </form>
                        @endif

                        @if($attendance->status === \App\Enums\AttendanceStatus::ACTIVE)
                            <form action="{{ route('guru.attendance.end', $attendance) }}" method="POST" onsubmit="return confirm('Tutup sesi sekarang? Siswa yang belum scan akan otomatis dicatat sebagai ALPHA.')">
                                @csrf
                                <button type="submit" class="group flex items-center space-x-2 px-6 py-3.5 bg-white border border-gray-100 text-red-500 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-red-50 transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"></path></svg>
                                    <span>Tutup Sesi & Lock</span>
                                </button>
                            </form>
                        @endif

                        @if($attendance->status === \App\Enums\AttendanceStatus::CLOSED)
                            <button @click="showReopenModal = true" class="group flex items-center space-x-2 px-6 py-3.5 bg-yellow-400 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:shadow-lg transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>Buka Kembali Sesi</span>
                            </button>
                        @endif
                    </div>

                    <div class="mt-10 pt-8 border-t border-gray-50 flex items-center justify-between">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Waktu Server</p>
                            <p class="text-sm font-black text-gray-800">{{ now()->format('H:i') }} WIB</p>
                        </div>
                        <a href="{{ route('guru.classes.index') }}" class="flex items-center space-x-2 text-brand-purple hover:underline font-bold text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            <span>Daftar Kelas</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reopen Modal -->
        <div x-show="showReopenModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm" x-cloak>
            <div @click.away="showReopenModal = false" class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-6 border border-white">
                <div class="text-center mb-6">
                    <div class="w-14 h-14 bg-yellow-50 text-yellow-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h3 class="text-lg font-black text-gray-800">Buka Kembali Sesi?</h3>
                    <p class="text-[10px] text-gray-400 mt-2 px-4">Tindakan ini memerlukan alasan eksplisit karena akan dicatat dalam database forensik.</p>
                </div>
                
                <form action="{{ route('guru.attendance.reopen', $attendance) }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-2 block">Alasan Pembukaan Kembali</label>
                        <textarea name="reason" rows="3" required class="w-full bg-gray-50 border-none rounded-xl text-xs focus:ring-2 focus:ring-brand-purple/20 transition-all p-3" placeholder="Contoh: Ada siswa terlambat yang belum scan atau gangguan teknis..."></textarea>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="button" @click="showReopenModal = false" class="flex-1 px-4 py-3 bg-gray-100 text-gray-500 rounded-xl font-black text-[10px] uppercase tracking-widest">Batal</button>
                        <button type="submit" class="flex-1 px-4 py-3 bg-brand-purple text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-brand-purple/20">Konfirmasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>

    <!-- Qrious for QR generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <script>
        (function() {
            var qr = new QRious({
                element: document.getElementById('qr-code'),
                value: '{!! $signedUrl !!}',
                size: 300
            });

            // Rotate QR every 60 seconds
            setInterval(function() {
                fetch('{{ route('guru.attendance.qr.rotate', ['attendance' => $attendance->id]) }}', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    qr.value = data.signed_url;
                    console.log('QR Rotated:', new Date().toLocaleTimeString());
                })
                .catch(err => console.error('Error rotating QR:', err));
            }, 60000);
        })();
    </script>
</x-app-layout>
