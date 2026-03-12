<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Kelas: ') }} {{ $schoolClass->name }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div class="flex items-center space-x-4 mb-4 md:mb-0">
                <a href="{{ route('guru.classes.index') }}" class="w-10 h-10 bg-white rounded-xl shadow-sm border border-gray-100 flex items-center justify-center text-gray-400 hover:text-brand-orange hover:border-brand-orange/30 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div>
                    <div class="flex items-center space-x-3 mb-1">
                        <h2 class="text-3xl font-black text-gray-800 tracking-tight">{{ $schoolClass->name }}</h2>
                        <span class="px-2.5 py-0.5 rounded-md bg-gray-100 text-gray-500 text-[10px] font-black uppercase tracking-widest border border-gray-200">
                            Tingkat {{ $schoolClass->grade }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-400 font-medium">
                        Daftar siswa yang terdaftar di kelas ini.
                    </p>
                </div>
            </div>
            
            <div class="flex items-center space-x-3 bg-white px-4 py-2 rounded-2xl shadow-sm border border-gray-100">
                <div class="w-10 h-10 bg-brand-orange/10 rounded-xl flex items-center justify-center text-brand-orange">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Siswa</p>
                    <p class="text-xl font-black text-gray-800 leading-none">{{ $students->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Student List -->
        <div class="bg-white rounded-[2.5rem] shadow-premium border border-white overflow-hidden">
            <div class="p-6 md:p-8 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
                <h3 class="text-lg font-black text-gray-800 flex items-center">
                    <span class="w-2 h-2 rounded-full bg-brand-orange mr-3"></span>
                    Daftar Siswa Terdaftar
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-4 px-6 text-[10px] font-black text-brand-orange uppercase tracking-widest border-b border-gray-100 bg-gray-50/50 w-16 text-center">No</th>
                            <th class="py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100 bg-gray-50/50">NISN</th>
                            <th class="py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100 bg-gray-50/50">Nama Siswa</th>
                            <th class="py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100 bg-gray-50/50">Email</th>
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
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-orange to-pink-500 text-white flex items-center justify-center text-xs font-bold font-mono shadow-sm">
                                            {{ strtoupper(substr($student->user->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <span class="text-sm font-bold text-gray-800 group-hover:text-brand-orange transition-colors">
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
