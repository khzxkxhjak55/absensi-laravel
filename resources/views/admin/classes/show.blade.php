<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Kelas: ') }} {{ $schoolClass->name }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <!-- Header Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-1 bg-white p-8 rounded-[2.5rem] shadow-premium border border-white">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.classes.index') }}" class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 hover:text-brand-purple hover:bg-brand-purple/10 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </a>
                    <div>
                        <h2 class="text-3xl font-black text-gray-800 tracking-tight leading-none">{{ $schoolClass->name }}</h2>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-2 px-1">Tingkat {{ $schoolClass->grade }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 bg-white p-8 rounded-[2.5rem] shadow-premium border border-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Wali Kelas</p>
                        @if($schoolClass->waliKelas)
                            <p class="text-sm font-black text-gray-800">{{ $schoolClass->waliKelas->user->name }}</p>
                            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-tight">NIP: {{ $schoolClass->waliKelas->nip }}</p>
                        @else
                            <p class="text-sm font-black text-gray-300 italic tracking-wide">Belum Ditentukan</p>
                        @endif
                    </div>
                    <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 bg-white p-8 rounded-[2.5rem] shadow-premium border border-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Siswa</p>
                        <p class="text-2xl font-black text-gray-800 leading-none tracking-tighter">{{ $students->count() }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student List -->
        <div class="bg-white rounded-[2.5rem] shadow-premium border border-white overflow-hidden">
            <div class="p-6 md:p-8 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
                <h3 class="text-lg font-black text-gray-800 flex items-center">
                    <span class="w-2 h-2 rounded-full bg-brand-purple mr-3"></span>
                    Daftar Siswa Terdaftar
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-4 px-6 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100 bg-gray-50/50 w-16 text-center">No</th>
                            <th class="py-4 px-6 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100 bg-gray-50/50">NISN</th>
                            <th class="py-4 px-6 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100 bg-gray-50/50">Nama Siswa</th>
                            <th class="py-4 px-6 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100 bg-gray-50/50">Email</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        @forelse($students as $index => $student)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="py-4 px-6 border-b border-gray-50 text-center">
                                <span class="text-xs font-black text-gray-300">{{ $index + 1 }}</span>
                            </td>
                            <td class="py-4 px-6 border-b border-gray-50">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-gray-100 text-gray-600 text-xs font-mono font-bold tracking-wider">
                                    {{ $student->nisn ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 border-b border-gray-50">
                                <div class="flex items-center space-x-3">
                                    @if($student->user->avatar)
                                        <img src="{{ Storage::url($student->user->avatar) }}" alt="{{ $student->user->name }}" class="w-8 h-8 rounded-full object-cover border-2 border-white shadow-sm">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-purple to-pink-500 text-white flex items-center justify-center text-xs font-bold font-mono shadow-sm">
                                            {{ strtoupper(substr($student->user->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <span class="text-sm font-bold text-gray-800 group-hover:text-brand-purple transition-colors">
                                        {{ $student->user->name }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-6 border-b border-gray-50">
                                <span class="text-sm text-gray-500 font-medium">
                                    {{ $student->user->email ?? 'Tidak ada email' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    <p class="font-bold text-gray-800 mb-1">Daftar Kosong</p>
                                    <p class="text-xs text-gray-400">Belum ada siswa yang terdaftar di kelas ini.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
