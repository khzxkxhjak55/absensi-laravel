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

        <div class="bg-white p-6 rounded-3xl shadow-premium border border-white mb-8">
            <form action="{{ route('admin.classes.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kelas..." 
                        class="w-full pl-11 pr-4 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 text-sm">
                </div>
                <div class="md:w-48">
                    <select name="grade" onchange="this.form.submit()" 
                        class="w-full px-4 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none">
                        <option value="">Semua Tingkat</option>
                        <option value="10" {{ request('grade') == '10' ? 'selected' : '' }}>Tingkat 10</option>
                        <option value="11" {{ request('grade') == '11' ? 'selected' : '' }}>Tingkat 11</option>
                        <option value="12" {{ request('grade') == '12' ? 'selected' : '' }}>Tingkat 12</option>
                    </select>
                </div>
                <button type="submit" class="bg-gray-800 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-900 transition-all shadow-lg active:scale-95">
                    Filter
                </button>
                @if(request('search') || request('grade'))
                    <a href="{{ route('admin.classes.index') }}" class="flex items-center justify-center p-3 text-gray-400 hover:text-red-500 transition-all" title="Reset">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </form>
        </div>

        <div class="bg-white rounded-5xl shadow-premium border border-white overflow-hidden pb-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-widest border-b border-gray-50">
                            <th class="px-8 py-6">Informasi Kelas</th>
                            <th class="px-8 py-6">Tingkat / Grade</th>
                            <th class="px-8 py-6">Total Siswa</th>
                            <th class="px-8 py-6 text-right">Aksi</th>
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
                                        <p class="text-sm font-black text-gray-800">{{ $class->name }}</p>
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
                                <span class="text-xs text-gray-500 font-bold tracking-tight">
                                    {{ $class->students_count ?? $class->students()->count() }} Siswa Terdaftar
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end space-x-2">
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
