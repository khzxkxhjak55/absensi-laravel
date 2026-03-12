<x-app-layout>
    <x-slot name="header">
        Kelola Kelas
    </x-slot>

    <div class="animate-slide-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Kelola Kelas</h2>
                <p class="text-xs text-gray-400 mt-1">Daftar semua kelas dan rombongan belajar</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('admin.classes.create') }}" class="flex items-center space-x-2 bg-brand-purple px-6 py-3 rounded-2xl shadow-lg shadow-brand-purple/20 hover:bg-brand-purple/90 transition-all font-black text-xs uppercase tracking-widest text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <span>Tambah Kelas Baru</span>
                </a>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-premium border border-white mb-8 animate-slide-up stagger-1">
            <h3 class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] mb-6 flex items-center">
                <svg class="w-4 h-4 mr-2 text-brand-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4.5h18m-18 5h18m-18 5h18m-18 5h18"></path></svg>
                Filter Kelas
            </h3>
            
            <form action="{{ route('admin.classes.index') }}" method="GET" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                    <!-- Search Input -->
                    <div class="md:col-span-8 group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2 ml-1">Cari Nama Kelas</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-brand-purple transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama kelas..." 
                                class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm placeholder-gray-300 shadow-inner">
                        </div>
                    </div>

                    <!-- Grade Select -->
                    <div class="md:col-span-4 group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2 ml-1">Tingkat / Grade</label>
                        <div class="relative">
                            <select name="grade" onchange="this.form.submit()" 
                                class="w-full pl-4 pr-10 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none shadow-inner">
                                <option value="">Semua Tingkat</option>
                                <option value="10" {{ request('grade') == '10' ? 'selected' : '' }}>Tingkat 10</option>
                                <option value="11" {{ request('grade') == '11' ? 'selected' : '' }}>Tingkat 11</option>
                                <option value="12" {{ request('grade') == '12' ? 'selected' : '' }}>Tingkat 12</option>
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
                        <svg class="w-4 h-4 text-brand-orange" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"></path></svg>
                        <span>Total {{ $classes->total() }} Kelas Terdaftar</span>
                    </div>

                    <div class="flex items-center space-x-4 w-full sm:w-auto">
                        @if(request('search') || request('grade'))
                            <a href="{{ route('admin.classes.index') }}" class="text-xs font-black text-gray-400 hover:text-red-500 transition-all p-2 uppercase tracking-widest">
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
                            <th class="px-8 py-6">Informasi Kelas</th>
                            <th class="px-8 py-6 uppercase tracking-widest">Tingkat / Grade</th>
                            <th class="px-8 py-6 uppercase tracking-widest">Wali Kelas</th>
                            <th class="px-8 py-6 uppercase tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($classes as $class)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 rounded-2xl bg-brand-purple/10 flex items-center justify-center text-sm font-black text-brand-purple">
                                        {{ substr($class->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.classes.show', $class->id) }}" class="text-sm font-black text-gray-800 hover:text-brand-purple transition-colors">{{ $class->name }}</a>
                                        <p class="text-[10px] text-gray-400 font-medium">Class ID: #{{ $class->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-4 py-1.5 rounded-xl bg-brand-orange/10 text-brand-orange text-[10px] font-black uppercase tracking-widest">
                                    Tingkat {{ $class->grade }}
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                @if($class->waliKelas)
                                    <div class="flex items-center space-x-2">
                                        <div class="w-7 h-7 rounded-lg bg-gray-100 flex items-center justify-center text-[10px] font-black text-gray-400 uppercase">
                                            {{ substr($class->waliKelas->user->name, 0, 1) }}
                                        </div>
                                        <span class="text-xs text-gray-600 font-bold">{{ $class->waliKelas->user->name }}</span>
                                    </div>
                                @else
                                    <span class="text-[10px] font-black text-gray-300 uppercase italic tracking-wider">Belum Ditentukan</span>
                                @endif
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.classes.show', $class->id) }}" class="p-2 bg-gray-50 text-gray-400 hover:text-blue-500 hover:bg-blue-50 rounded-xl transition-all" title="View Students">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <a href="{{ route('admin.classes.edit', $class->id) }}" class="p-2 bg-gray-50 text-gray-400 hover:text-brand-purple hover:bg-brand-purple/10 rounded-xl transition-all" title="Edit Class">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('admin.classes.destroy', $class->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-gray-50 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all" title="Delete Class">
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
            @if($classes->count() === 0)
                <div class="py-20 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <p class="text-gray-400 text-sm font-medium">Tidak ada data kelas ditemukan.</p>
                </div>
            @endif
            <div class="px-8 py-6 border-t border-gray-50">
                {{ $classes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
