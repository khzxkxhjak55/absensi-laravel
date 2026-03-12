<x-app-layout>
    <x-slot name="header">
        Tugaskan Guru ke Kelas & Mata Pelajaran
    </x-slot>

    <div class="animate-slide-up max-w-4xl mx-auto pb-12">
        <div class="flex items-center space-x-4 mb-8">
            <a href="{{ route('admin.academic.index') }}" class="p-3 bg-white rounded-2xl shadow-sm text-gray-400 hover:text-brand-purple transition-all border border-gray-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Tugaskan Guru</h2>
                <p class="text-xs text-gray-400 mt-1">Hubungkan Pengajar dengan Mata Pelajaran dan Kelas</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.academic.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-8 rounded-5xl shadow-premium border border-white space-y-6">
                        <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
                            <span class="w-1.5 h-5 bg-brand-purple rounded-full mr-3"></span>
                            Konfigurasi Penugasan
                        </h3>
                        
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Pilih Guru / Pengajar</label>
                            <select name="teacher_id" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 cursor-pointer appearance-none" required>
                                <option value="">Pilih Guru...</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->user->name }} (NIP: {{ $teacher->nip }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Mata Pelajaran</label>
                                <select name="subject_id" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 cursor-pointer appearance-none" required>
                                    <option value="">Pilih Mapel...</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Kelas Tujuan</label>
                                <select name="class_id" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 cursor-pointer appearance-none" required>
                                    <option value="">Pilih Kelas...</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }} (Grade {{ $class->grade }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-5xl shadow-xl text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-brand-purple">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <h4 class="text-xl font-black mb-2">Simpan Tugas</h4>
                            <p class="text-xs text-white/50 mb-8 leading-relaxed italic border-l-2 border-brand-purple pl-4">Pastikan jadwal tidak bentrok dengan penugasan lain.</p>
                            
                            <button type="submit" class="w-full bg-brand-purple hover:bg-brand-purple/90 text-white font-black py-4 px-6 rounded-2xl shadow-lg shadow-brand-purple/30 transition-all transform active:scale-95 flex items-center justify-center space-x-3 group uppercase tracking-widest text-xs">
                                <span>Simpan Penugasan (ENTER)</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </button>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-brand-purple/20 rounded-full blur-3xl"></div>
                    </div>

                    <div class="bg-brand-orange/5 p-6 rounded-4xl border border-brand-orange/10">
                        <p class="text-[10px] text-brand-orange font-bold uppercase tracking-widest mb-2 flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"></path></svg>
                            Penting
                        </p>
                        <p class="text-[10px] text-gray-500 leading-relaxed italic">
                            Setelah guru ditugaskan, mereka dapat mulai melakukan absensi QR untuk kelas dan mata pelajaran yang dipilih.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
