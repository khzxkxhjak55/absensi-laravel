<x-app-layout>
    <x-slot name="header">
        Ubah Kelas
    </x-slot>

    <div class="animate-slide-up max-w-4xl mx-auto pb-12">
        <div class="flex items-center space-x-4 mb-8">
            <a href="{{ route('admin.classes.index') }}" class="p-3 bg-white rounded-2xl shadow-sm text-gray-400 hover:text-brand-purple transition-all border border-gray-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Edit Kelas</h2>
                <p class="text-xs text-gray-400 mt-1">Sesuaikan konfigurasi kelas: {{ $class->name }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.classes.update', $class->id) }}">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-8 rounded-5xl shadow-premium border border-white space-y-6">
                        <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
                            <span class="w-1.5 h-5 bg-brand-purple rounded-full mr-3"></span>
                            Konfigurasi Kelas
                        </h3>
                        
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Nama Kelas</label>
                            <input type="text" name="name" value="{{ old('name', $class->name) }}" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" required>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Tingkat / Grade</label>
                            <select name="grade" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 cursor-pointer appearance-none">
                                <option value="10" {{ $class->grade == '10' ? 'selected' : '' }}>Tingkat 10</option>
                                <option value="11" {{ $class->grade == '11' ? 'selected' : '' }}>Tingkat 11</option>
                                <option value="12" {{ $class->grade == '12' ? 'selected' : '' }}>Tingkat 12</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-5xl shadow-xl text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mb-6 text-xl">
                                🔒
                            </div>
                            <h4 class="text-xl font-black mb-2">Simpan Perubahan</h4>
                            <p class="text-xs text-white/50 mb-8 leading-relaxed italic border-l-2 border-brand-purple pl-4">Pastikan data sudah benar sebelum memperbarui kelas.</p>
                            
                            <button type="submit" class="w-full bg-brand-purple hover:bg-brand-purple/90 text-white font-black py-4 px-6 rounded-2xl shadow-lg shadow-brand-purple/30 transition-all transform active:scale-95 flex items-center justify-center space-x-3 group uppercase tracking-widest text-xs">
                                <span>Simpan (ENTER)</span>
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
