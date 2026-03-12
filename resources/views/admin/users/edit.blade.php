<x-app-layout>
    <x-slot name="header">
        Edit Pengguna
    </x-slot>

    <div class="animate-slide-up max-w-4xl mx-auto pb-12">
        <div class="flex items-center space-x-4 mb-8">
            <a href="{{ route('admin.users.index') }}" class="p-3 bg-white rounded-2xl shadow-sm text-gray-400 hover:text-brand-purple transition-all border border-gray-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Edit Pengguna</h2>
                <p class="text-xs text-gray-400 mt-1">Sesuaikan informasi akun: {{ $user->name }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left: Basic Info -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-8 rounded-5xl shadow-premium border border-white space-y-6">
                        <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
                            <span class="w-1.5 h-5 bg-brand-purple rounded-full mr-3"></span>
                            Informasi Dasar
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" required>
                                @error('name') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" required>
                                @error('email') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block underline decoration-brand-orange decoration-2">Kata Sandi Baru</label>
                            <input type="password" name="password" placeholder="••••••••" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800">
                            <p class="text-[9px] text-gray-300 mt-2 italic px-1">*Kosongkan jika tidak ingin mengubah kata sandi.</p>
                        </div>
                    </div>

                    <!-- Role Specific Card -->
                    @if($user->role === 'guru')
                        <div class="bg-white p-8 rounded-5xl shadow-premium border border-white space-y-6">
                            <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
                                <span class="w-1.5 h-5 bg-brand-orange rounded-full mr-3"></span>
                                Detail Pengajar
                            </h3>
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Nomor Induk Pegawai (NIP)</label>
                                <input type="text" name="nip" value="{{ old('nip', $user->teacher->nip ?? '') }}" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-orange focus:ring-0 transition-all font-bold text-gray-800" required>
                            </div>
                        </div>
                    @endif

                    @if($user->role === 'siswa')
                        <div class="bg-white p-8 rounded-5xl shadow-premium border border-white space-y-6">
                            <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
                                <span class="w-1.5 h-5 bg-brand-blue rounded-full mr-3"></span>
                                Detail Siswa
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Nomor Induk Siswa (NIS)</label>
                                    <input type="text" name="nis" value="{{ old('nis', $user->student->nis ?? '') }}" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-blue focus:ring-0 transition-all font-bold text-gray-800" required>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between mb-2 px-1">
                                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 block">Kelas</label>
                                        <a href="{{ route('admin.classes.index') }}" class="text-[9px] font-black text-brand-purple hover:underline bg-brand-purple/5 px-2 py-0.5 rounded-lg whitespace-nowrap">Tambah Kelas Baru</a>
                                    </div>
                                    <select name="class_id" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-blue focus:ring-0 transition-all font-bold text-gray-800 cursor-pointer appearance-none" required>
                                        <option value="">Pilih Kelas</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" {{ ($user->student->class_id ?? '') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right: Status & Actions -->
                <div class="space-y-6">
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-5xl shadow-xl text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-brand-purple">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A11.02 11.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <h4 class="text-xl font-black mb-2">Simpan Perubahan</h4>
                            <p class="text-xs text-white/50 mb-8 leading-relaxed italic border-l-2 border-brand-purple pl-4">Pastikan data yang Anda masukkan sudah benar sebelum menekan tombol di bawah ini.</p>
                            
                            <button type="submit" class="w-full bg-brand-purple hover:bg-brand-purple/90 text-white font-black py-4 px-6 rounded-2xl shadow-lg shadow-brand-purple/30 transition-all transform active:scale-95 flex items-center justify-center space-x-3 group uppercase tracking-widest text-xs">
                                <span>Simpan Sekarang (ENTER)</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </button>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-brand-purple/20 rounded-full blur-3xl"></div>
                    </div>

                    <div class="bg-white p-6 rounded-4xl border border-gray-50 text-center">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Dibuat Pada</p>
                        <p class="text-xs font-black text-gray-800">{{ $user->created_at->format('d M, Y • H:i') }}</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
