<x-app-layout>
    <x-slot name="header">
        Tambah Pengguna Baru
    </x-slot>

    <div class="animate-slide-up max-w-4xl mx-auto pb-12">
        <div class="flex items-center space-x-4 mb-8">
            <a href="{{ route('admin.users.index') }}" class="p-3 bg-white rounded-2xl shadow-sm text-gray-400 hover:text-brand-purple transition-all border border-gray-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Tambah Pengguna</h2>
                <p class="text-xs text-gray-400 mt-1">Buat akun baru untuk Admin, Guru, atau Siswa</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left: Form Fields -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-8 rounded-5xl shadow-premium border border-white space-y-6">
                        <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
                            <span class="w-1.5 h-5 bg-brand-purple rounded-full mr-3"></span>
                            Informasi Akun
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Nama Lengkap</label>
                                <input type="text" name="name" placeholder="Masukkan nama lengkap..." class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" required>
                                @error('name') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Alamat Email</label>
                                <input type="email" name="email" placeholder="email@sekolah.id" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" required>
                                @error('email') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Kata Sandi</label>
                                <input type="password" name="password" placeholder="••••••••" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" required>
                                @error('password') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Pilih Peran (Role)</label>
                            <select name="role" id="role" onchange="toggleFields()" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 cursor-pointer appearance-none">
                                <option value="admin">Administrator</option>
                                <option value="guru">Guru / Pengajar</option>
                                <option value="siswa">Siswa / Murid</option>
                            </select>
                        </div>
                    </div>

                    <!-- Role Specific Cards (Dynamic) -->
                    <div id="guru-fields" class="hidden animate-slide-up bg-white p-8 rounded-5xl shadow-premium border border-white space-y-6 border-l-4 border-l-brand-orange">
                        <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
                            <span class="w-1.5 h-5 bg-brand-orange rounded-full mr-3"></span>
                            Detail Pengajar
                        </h3>
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Nomor Induk Pegawai (NIP)</label>
                            <input type="text" name="nip" placeholder="Masukkan NIP..." class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-orange focus:ring-0 transition-all font-bold text-gray-800">
                        </div>
                    </div>

                    <div id="siswa-fields" class="hidden animate-slide-up bg-white p-8 rounded-5xl shadow-premium border border-white space-y-6 border-l-4 border-l-brand-blue">
                        <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center">
                            <span class="w-1.5 h-5 bg-brand-blue rounded-full mr-3"></span>
                            Detail Siswa
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Nomor Induk Siswa (NIS)</label>
                                <input type="text" name="nis" placeholder="Masukkan NIS..." class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-blue focus:ring-0 transition-all font-bold text-gray-800">
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1 block">Pilih Kelas</label>
                                <select name="class_id" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-blue focus:ring-0 transition-all font-bold text-gray-800 cursor-pointer appearance-none">
                                    <option value="">Pilih Kelas</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Action Sidebar -->
                <div class="space-y-6">
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-5xl shadow-xl text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mb-6 text-brand-purple">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.143-7.857L1 12l7.714-2.143L11 3z"></path></svg>
                            </div>
                            <h4 class="text-xl font-black mb-2">Buat Akun</h4>
                            <p class="text-xs text-white/50 mb-8 leading-relaxed italic border-l-2 border-brand-purple pl-4">Pastikan alamat email unik dan kata sandi cukup kuat.</p>
                            
                            <button type="submit" class="w-full bg-brand-purple hover:bg-brand-purple/90 text-white font-black py-4 px-6 rounded-2xl shadow-lg shadow-brand-purple/30 transition-all transform active:scale-95 flex items-center justify-center space-x-3 group uppercase tracking-widest text-xs">
                                <span>Buat Pengguna (ENTER)</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </button>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-brand-purple/20 rounded-full blur-3xl"></div>
                    </div>

                    <div class="bg-brand-orange/10 p-6 rounded-4xl border border-brand-orange/10">
                        <p class="text-[10px] text-brand-orange font-bold uppercase tracking-widest mb-2 flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"></path></svg>
                            Informasi Peran
                        </p>
                        <p class="text-[10px] text-gray-500 leading-relaxed">
                            <span class="font-bold text-gray-800">Guru</span> memerlukan NIP untuk verifikasi absensi. <span class="font-bold text-gray-800">Siswa</span> memerlukan NIS dan penempatan kelas yang tepat.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function toggleFields() {
            const role = document.getElementById('role').value;
            const guruFields = document.getElementById('guru-fields');
            const siswaFields = document.getElementById('siswa-fields');

            guruFields.classList.add('hidden');
            siswaFields.classList.add('hidden');

            if (role === 'guru') {
                guruFields.classList.remove('hidden');
            } else if (role === 'siswa') {
                siswaFields.classList.remove('hidden');
            }
        }
        
        // Run once on load
        document.addEventListener('DOMContentLoaded', toggleFields);
    </script>
</x-app-layout>
