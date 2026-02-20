<x-app-layout>
    <x-slot name="header">
        Penugasan Guru
    </x-slot>

    <div class="animate-slide-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Penugasan Guru</h2>
                <p class="text-xs text-gray-400 mt-1">Kelola jadwal dan penugasan guru ke kelas & mata pelajaran</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('admin.academic.create') }}" class="flex items-center space-x-2 bg-brand-purple px-6 py-3 rounded-2xl shadow-lg shadow-brand-purple/20 hover:bg-brand-purple/90 transition-all font-black text-xs uppercase tracking-widest text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <span>Tugaskan Guru</span>
                </a>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-premium border border-white mb-8">
            <form action="{{ route('admin.academic.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="col-span-1">
                    <select name="teacher_id" onchange="this.form.submit()" 
                        class="w-full px-4 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none">
                        <option value="">Semua Guru</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-1">
                    <select name="subject_id" onchange="this.form.submit()" 
                        class="w-full px-4 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none">
                        <option value="">Semua Mapel</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-1">
                    <select name="class_id" onchange="this.form.submit()" 
                        class="w-full px-4 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800 text-sm cursor-pointer appearance-none">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="submit" class="flex-1 bg-gray-800 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-900 transition-all shadow-lg active:scale-95">
                        Filter
                    </button>
                    @if(request('teacher_id') || request('subject_id') || request('class_id'))
                        <a href="{{ route('admin.academic.index') }}" class="p-3 text-gray-400 hover:text-red-500 transition-all" title="Reset">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white rounded-5xl shadow-premium border border-white overflow-hidden pb-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-widest border-b border-gray-50">
                            <th class="px-8 py-6">Nama Pengajar</th>
                            <th class="px-8 py-6">Mata Pelajaran</th>
                            <th class="px-8 py-6">Kelas</th>
                            <th class="px-8 py-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($assignments as $assignment)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 rounded-2xl bg-gray-100 flex items-center justify-center text-sm font-black text-brand-orange overflow-hidden">
                                        {{ substr($assignment->teacher_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-gray-800">{{ $assignment->teacher_name }}</p>
                                        <p class="text-[10px] text-gray-400 font-medium">Assignment ID: #{{ $assignment->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-4 py-1.5 rounded-xl bg-brand-purple/10 text-brand-purple text-[10px] font-black uppercase tracking-widest">
                                    {{ $assignment->subject_name }}
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-4 py-1.5 rounded-xl bg-brand-blue/10 text-brand-blue text-[10px] font-black uppercase tracking-widest">
                                    {{ $assignment->class_name }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <form action="{{ route('admin.academic.destroy', $assignment->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan penugasan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-gray-50 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all" title="Batal Penugasan">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($assignments->count() === 0)
                <div class="py-20 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <p class="text-gray-400 text-sm font-medium">Tidak ada data penugasan ditemukan.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
