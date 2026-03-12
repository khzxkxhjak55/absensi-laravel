<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Pengguna') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Kelola Pengguna</h2>
                <p class="text-xs text-gray-400 mt-1">Daftar semua akun sistem: Admin, Guru, dan Siswa</p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center space-x-3">
                <a href="{{ route('admin.assessments.recap') }}" class="flex items-center space-x-2 bg-orange-500 text-white px-6 py-3 rounded-2xl shadow-lg shadow-orange-500/20 hover:bg-orange-600 transition-all font-black text-xs uppercase tracking-widest">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span>Rekap Penilaian</span>
                </a>
                <a href="{{ route('admin.users.create') }}" class="flex items-center space-x-2 bg-brand-purple px-6 py-3 rounded-2xl shadow-lg shadow-brand-purple/20 hover:bg-brand-purple/90 transition-all font-black text-xs uppercase tracking-widest text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <span>Tambah Pengguna</span>
                </a>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-premium border border-white mb-8 animate-slide-up stagger-1">
            <h3 class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] mb-6 flex items-center">
                <svg class="w-4 h-4 mr-2 text-brand-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4.5h18m-18 5h18m-18 5h18m-18 5h18"></path></svg>
                Filter Pengguna
            </h3>
            
            <form action="{{ route('admin.users.index') }}" method="GET" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                    <!-- Search Input -->
                    <div class="md:col-span-8 group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2 ml-1">Cari Nama atau Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-brand-purple transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik di sini..." 
                                class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm placeholder-gray-300 shadow-inner">
                        </div>
                    </div>

                    <!-- Role Select -->
                    <div class="md:col-span-4 group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2 ml-1">Role / Hak Akses</label>
                        <div class="relative">
                            <select name="role" onchange="this.form.submit()" 
                                class="w-full pl-4 pr-10 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none shadow-inner">
                                <option value="">Semua Role</option>
                                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                                <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Pengajar</option>
                                <option value="siswa" {{ request('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Row -->
                <div class="flex flex-col sm:flex-row items-center justify-between pt-4 border-t border-gray-50">
                    <div class="flex items-center space-x-2 text-gray-400 text-[10px] font-bold uppercase tracking-widest mb-4 sm:mb-0">
                        <svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span>Total {{ $users->total() }} Pengguna Terdaftar</span>
                    </div>

                    <div class="flex items-center space-x-4 w-full sm:w-auto">
                        @if(request('search') || request('role'))
                            <a href="{{ route('admin.users.index') }}" class="text-xs font-black text-gray-400 hover:text-red-500 transition-all p-2 uppercase tracking-widest">
                                Reset Filter
                            </a>
                        @endif
                        <button type="submit" class="flex-1 sm:flex-none bg-gray-800 text-white px-10 py-3.5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-black transition-all shadow-xl shadow-gray-200 active:scale-95 group">
                            <span class="flex items-center justify-center">
                                Terapkan Filter
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>


        <div class="bg-white rounded-5xl shadow-premium border border-white overflow-hidden pb-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-widest border-b border-gray-50">
                            <th class="px-8 py-6">Nama Pengguna</th>
                            <th class="px-8 py-6">Email Address</th>
                            <th class="px-8 py-6">Role / Hak Akses</th>
                            <th class="px-8 py-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($users as $user)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 rounded-2xl bg-gray-100 flex items-center justify-center text-sm font-black text-brand-purple overflow-hidden">
                                        @if($user->avatar)
                                            <img src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr($user->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-gray-800">{{ $user->name }}</p>
                                        <p class="text-[10px] text-gray-400 font-medium">UID: #{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-xs text-gray-500 font-bold tracking-tight">{{ $user->email }}</span>
                            </td>
                            <td class="px-8 py-5">
                                @php
                                    $roleData = [
                                        'admin' => ['bg' => 'bg-brand-purple/10', 'text' => 'text-brand-purple', 'label' => 'Administrator'],
                                        'guru' => ['bg' => 'bg-brand-orange/10', 'text' => 'text-brand-orange', 'label' => 'Pengajar'],
                                        'siswa' => ['bg' => 'bg-brand-blue/10', 'text' => 'text-brand-blue', 'label' => 'Siswa'],
                                    ][$user->role] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-500', 'label' => $user->role];
                                @endphp
                                <span class="px-4 py-1.5 rounded-xl {{ $roleData['bg'] }} {{ $roleData['text'] }} text-[10px] font-black uppercase tracking-widest whitespace-nowrap">
                                    {{ $roleData['label'] }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    @if($user->role === 'siswa')
                                        <a href="{{ route('admin.assessments.report', $user->id) }}" class="p-2 bg-orange-50 text-orange-400 hover:text-orange-600 hover:bg-orange-100 rounded-xl transition-all" title="Lihat Rapor Sikap">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="p-2 bg-gray-50 text-gray-400 hover:text-brand-purple hover:bg-brand-purple/10 rounded-xl transition-all" title="Edit User">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-gray-50 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all" title="Delete User">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($users->count() === 0)
                <div class="py-20 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <p class="text-gray-400 text-sm font-medium">Tidak ada data pengguna ditemukan.</p>
                </div>
            @endif
            <div class="px-8 py-6 border-t border-gray-50">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
