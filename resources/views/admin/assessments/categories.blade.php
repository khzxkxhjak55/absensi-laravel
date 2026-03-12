<x-app-layout>
    <div class="animate-slide-up pb-20">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
            <div>
                <h2 class="text-4xl font-black text-gray-800 tracking-tighter leading-none mb-2">Manajemen Kategori Penilaian</h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em] ml-1">Konfigurasi kriteria evaluasi karakter & kedisiplinan</p>
            </div>
            
            <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="group flex items-center space-x-3 bg-gray-800 text-white px-8 py-5 rounded-[2rem] shadow-2xl hover:bg-black transition-all font-black text-[11px] uppercase tracking-widest active:scale-95">
                <div class="w-6 h-6 bg-white/10 rounded-full flex items-center justify-center group-hover:rotate-90 transition-transform">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                </div>
                <span>Tambah Kategori</span>
            </button>
        </div>

        @if(session('success'))
            <div class="mb-8 animate-bounce-short">
                <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-2xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-sm font-black text-green-800 uppercase tracking-widest">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-green-300 hover:text-green-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-[3rem] shadow-premium border border-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-400 text-[10px] font-black uppercase tracking-[0.2em] border-b border-gray-50">
                            <th class="px-10 py-8">Nama Kategori</th>
                            <th class="px-10 py-8">Bobot Point</th>
                            <th class="px-10 py-8 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($categories as $category)
                            <tr class="group hover:bg-gray-50/50 transition-all duration-300">
                                <td class="px-10 py-8">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-xl font-black text-gray-300 group-hover:bg-brand-purple group-hover:text-white transition-all transform group-hover:rotate-6 shadow-sm">
                                            {{ substr($category->nama_kategori, 0, 1) }}
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-lg font-black text-gray-800 tracking-tight leading-none mb-1">{{ $category->nama_kategori }}</span>
                                            <span class="text-[8px] text-gray-400 font-bold uppercase tracking-widest">Kriteria Aktif</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-10 py-8">
                                    <div class="inline-flex items-center space-x-2 bg-orange-50 text-brand-orange px-4 py-2 rounded-xl text-sm font-black tracking-tighter border border-orange-100/50 group-hover:shadow-md transition-all">
                                        <span>x{{ $category->bobot }}</span>
                                        <div class="w-1 h-1 rounded-full bg-brand-orange/40"></div>
                                        <span class="text-[8px] uppercase tracking-widest opacity-60">Multiplier</span>
                                    </div>
                                </td>
                                <td class="px-10 py-8 text-right">
                                    <div class="flex items-center justify-end space-x-3 opacity-0 group-hover:opacity-100 transition-all transform translate-x-4 group-hover:translate-x-0">
                                        <button onclick="openEditModal({{ $category }})" class="p-3 bg-white border border-gray-100 rounded-xl text-gray-400 hover:text-brand-purple hover:border-brand-purple/20 hover:shadow-lg transition-all active:scale-90">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        
                                        <form action="{{ route('admin.assessments.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Data penilaian terkait mungkin terpengaruh.');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-3 bg-white border border-gray-100 rounded-xl text-gray-400 hover:text-red-500 hover:border-red-100 hover:shadow-lg transition-all active:scale-90">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-10 py-32 text-center">
                                    <div class="flex flex-col items-center justify-center opacity-40">
                                        <div class="w-24 h-24 bg-gray-50 rounded-[2rem] flex items-center justify-center mb-6">
                                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                        </div>
                                        <p class="text-lg font-black text-gray-400 uppercase tracking-widest leading-none">Belum Ada Kategori</p>
                                        <p class="text-xs text-gray-300 font-bold mt-2">Mulai dengan menambahkan kriteria penilaian pertama</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals (Add & Edit) -->
    <div id="addModal" class="fixed inset-0 z-[100] overflow-y-auto hidden">
        <div class="flex items-center justify-center min-h-screen px-4 py-10">
            <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-md transition-opacity" onclick="document.getElementById('addModal').classList.add('hidden')"></div>
            
            <div class="relative bg-white rounded-[3rem] shadow-premium max-w-lg w-full overflow-hidden transform transition-all animate-modal-enter">
                <div class="p-10">
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h3 class="text-2xl font-black text-gray-800 tracking-tight leading-none">Kategori Baru</h3>
                            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-2">Definisikan kriteria penilaian sikap baru</p>
                        </div>
                        <button onclick="document.getElementById('addModal').classList.add('hidden')" class="p-3 hover:bg-gray-50 rounded-2xl text-gray-300 hover:text-gray-500 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form action="{{ route('admin.assessments.categories.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Nama Kategori</label>
                            <input type="text" name="nama_kategori" placeholder="Contoh: Kedisiplinan" required class="w-full px-6 py-4 rounded-2xl border-2 border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple/20 focus:ring-0 transition-all font-bold text-gray-800 placeholder-gray-300">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Bobot Score (1 - 10)</label>
                            <div class="flex items-center space-x-4">
                                <input type="range" name="bobot" min="1" max="10" value="1" step="1" oninput="this.nextElementSibling.innerText = this.value" class="flex-1 accent-brand-purple">
                                <span class="w-12 text-center text-xl font-black text-brand-purple italic tracking-tighter">1</span>
                            </div>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full bg-brand-purple text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-brand-purple/20 hover:bg-opacity-90 hover:-translate-y-1 transition-all active:translate-y-0">
                                Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-[100] overflow-y-auto hidden">
        <div class="flex items-center justify-center min-h-screen px-4 py-10">
            <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-md transition-opacity" onclick="document.getElementById('editModal').classList.add('hidden')"></div>
            
            <div class="relative bg-white rounded-[3rem] shadow-premium max-w-lg w-full overflow-hidden transform transition-all animate-modal-enter">
                <div class="p-10">
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h3 class="text-2xl font-black text-gray-800 tracking-tight leading-none">Edit Kategori</h3>
                            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-2">Perbarui kriteria atau bobot kategori</p>
                        </div>
                        <button onclick="document.getElementById('editModal').classList.add('hidden')" class="p-3 hover:bg-gray-50 rounded-2xl text-gray-300 hover:text-gray-500 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form id="editForm" method="POST" class="space-y-6">
                        @csrf @method('PUT')
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Nama Kategori</label>
                            <input type="text" name="nama_kategori" id="edit_nama" required class="w-full px-6 py-4 rounded-2xl border-2 border-gray-100 bg-gray-50 focus:bg-white focus:border-brand-purple/20 focus:ring-0 transition-all font-bold text-gray-800">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Bobot Score (1 - 10)</label>
                            <div class="flex items-center space-x-4">
                                <input type="range" name="bobot" id="edit_bobot_range" min="1" max="10" step="1" oninput="this.nextElementSibling.innerText = this.value" class="flex-1 accent-brand-purple">
                                <span id="edit_bobot_display" class="w-12 text-center text-xl font-black text-brand-purple italic tracking-tighter">1</span>
                            </div>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full bg-brand-purple text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-brand-purple/20 hover:bg-opacity-90 hover:-translate-y-1 transition-all active:translate-y-0 text-center">
                                Perbarui & Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(category) {
            document.getElementById('editForm').action = `/admin/assessments/categories/${category.id}`;
            document.getElementById('edit_nama').value = category.nama_kategori;
            document.getElementById('edit_bobot_range').value = category.bobot;
            document.getElementById('edit_bobot_display').innerText = category.bobot;
            document.getElementById('editModal').classList.remove('hidden');
        }

        @if($errors->any())
            alert("Terjadi kesalahan validasi. Pastikan semua input sudah benar.");
        @endif
    </script>
</x-app-layout>
