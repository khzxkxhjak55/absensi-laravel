<x-app-layout>
    <x-slot name="header">
        Buat Kelas Baru
    </x-slot>

    <div class="animate-slide-up max-w-4xl mx-auto pb-12">
        <div class="flex items-center space-x-4 mb-8">
            <a href="{{ route('admin.classes.index') }}" class="p-3 bg-white rounded-2xl shadow-sm text-gray-400 hover:text-brand-purple transition-all border border-gray-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Buat Kelas Baru</h2>
                <p class="text-xs text-gray-400 mt-1">Tambah rombongan belajar baru ke dalam sistem</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-8 rounded-5xl shadow-premium border border-white space-y-6">
                        <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
                            <span class="w-1.5 h-5 bg-brand-purple rounded-full mr-3"></span>
                            Konfigurasi Kelas
                        </h3>
                        
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Nama Kelas</label>
                            <input type="text" name="name" placeholder="Contoh: X IPA 1, XI IPS 2, dll." class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" required>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Tingkat / Grade</label>
                            <select name="grade" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 cursor-pointer appearance-none shadow-inner">
                                <option value="10">Tingkat 10</option>
                                <option value="11">Tingkat 11</option>
                                <option value="12">Tingkat 12</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Wali Kelas (Homeroom Teacher)</label>
                            <select name="wali_kelas_id" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 cursor-pointer appearance-none shadow-inner">
                                <option value="">-- Pilih Wali Kelas (Opsional) --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->user->name }} ({{ $teacher->nip }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-5xl shadow-xl text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-brand-purple">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <h4 class="text-xl font-black mb-2">Simpan Kelas</h4>
                            <p class="text-xs text-white/50 mb-8 leading-relaxed italic border-l-2 border-brand-purple pl-4">Kelas baru akan langsung tersedia untuk pendaftaran siswa.</p>
                            
                            <button type="submit" class="w-full bg-brand-purple hover:bg-brand-purple/90 text-white font-black py-4 px-6 rounded-2xl shadow-lg shadow-brand-purple/30 transition-all transform active:scale-95 flex items-center justify-center space-x-3 group uppercase tracking-widest text-xs">
                                <span>Buat Kelas (ENTER)</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </button>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-brand-purple/20 rounded-full blur-3xl"></div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
