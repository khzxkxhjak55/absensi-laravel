<x-app-layout>
    <style>
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up { animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .shadow-premium {
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.05);
        }
        .shadow-premium:hover {
            box-shadow: 0 30px 60px -12px rgba(255, 115, 0, 0.15);
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6">Penilaian Sikap Siswa</h2>

                @php
                    $totalStudents = $students->count();
                    $assessedCount = $students->where('assessments_exists', true)->count();
                    $progressPercentage = $totalStudents > 0 ? round(($assessedCount / $totalStudents) * 100) : 0;
                @endphp

                <!-- Progress Bar Section (FR-IA.02 Requirement) -->
                <div class="mb-8 p-6 bg-gradient-to-r from-orange-50 to-orange-100 rounded-2xl border border-orange-200">
                    <div class="flex justify-between items-end mb-2">
                        <div>
                            <h3 class="font-bold text-orange-800 text-lg">Progres Penilaian Bulan Ini</h3>
                            <p class="text-sm text-orange-600">Anda telah menilai <b>{{ $assessedCount }}</b> dari <b>{{ $totalStudents }}</b> siswa.</p>
                        </div>
                        <span class="text-2xl font-black text-orange-600">{{ $progressPercentage }}%</span>
                    </div>
                    <div class="w-full bg-white rounded-full h-3 mb-1 overflow-hidden border border-orange-200">
                        <div class="bg-orange-500 h-3 rounded-full transition-all duration-1000" style="width: {{ $progressPercentage }}%"></div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Enhanced Search & Filter Section (FR-IA.02 Requirement Polish) -->
                <div class="mb-10 space-y-6">
                    <!-- Class Selection / Search -->
                    @if($classes->isEmpty() && !$searchClass)
                        <div class="bg-gray-50/50 p-8 rounded-[2rem] border border-orange-200 shadow-sm text-center">
                            <div class="w-16 h-16 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <h3 class="text-xl font-black text-gray-800 mb-2">Akses Dibatasi</h3>
                            <p class="text-gray-500 text-sm">Anda belum ditugaskan sebagai Wali Kelas. Pengisian rapor karakter siswa hanya dapat dilakukan oleh Wali Kelas dari masing-masing kelas.</p>
                        </div>
                    @else
                        <div class="bg-gray-50/50 p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                            <form action="{{ route('guru.assessments.index') }}" method="GET" x-data="{ searching: false }">
                                <div class="flex flex-col md:flex-row md:items-end gap-4">
                                    <div class="flex-1 group">
                                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Cari & Pilih Kelas</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-orange-500 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                            </div>
                                            <input type="text" name="search_class" value="{{ $searchClass }}" placeholder="Ketik nama kelas..." 
                                                class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-none bg-white focus:ring-2 focus:ring-orange-500/20 transition-all font-bold text-gray-800 text-sm shadow-sm">
                                        </div>
                                    </div>
                                    
                                    <div class="md:w-64">
                                        <select name="class_id" onchange="this.form.submit()" class="w-full pl-4 pr-10 py-3.5 rounded-2xl border-none bg-white focus:ring-2 focus:ring-orange-500/20 transition-all font-bold text-gray-800 text-sm cursor-pointer shadow-sm appearance-none">
                                            <option value="">-- List Kelas Anda --</option>
                                            @foreach($classes as $class)
                                                <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>
                                                    {{ $class->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <button type="submit" class="bg-orange-500 text-white px-8 py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-orange-600 transition-all shadow-lg shadow-orange-200 active:scale-95 flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                        Cari
                                    </button>

                                    @if($classId || $searchClass || $searchStudent)
                                        <a href="{{ route('guru.assessments.index') }}" class="px-4 py-3.5 text-xs font-black text-gray-400 hover:text-red-500 transition-all uppercase tracking-widest text-center">
                                            Reset
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @endif

                    @if($classId)
                    <!-- Student Search (Only visible if class selected) -->
                    <div class="animate-slide-up stagger-1">
                        <form action="{{ route('guru.assessments.index') }}" method="GET" class="relative group">
                            <input type="hidden" name="class_id" value="{{ $classId }}">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-orange-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input type="text" name="search_student" value="{{ $searchStudent }}" placeholder="Cari nama siswa di kelas ini..." 
                                class="w-full pl-12 pr-4 py-4 rounded-3xl border-none bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-500/10 transition-all font-bold text-gray-800 text-sm shadow-inner placeholder-gray-300"
                                onchange="this.form.submit()">
                        </form>
                    </div>
                    @endif
                </div>

                @if($classId)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-slide-up stagger-2">
                    @forelse($students as $siswa)
                        <div class="border-2 border-transparent bg-white rounded-[2rem] p-6 shadow-premium hover:border-orange-500/50 transition-all duration-300 group relative overflow-hidden">
                            <!-- Status Indicator -->
                            @php
                                $assessment = $siswa->assessments->first();
                                $hasAssessed = (bool)$assessment;
                            @endphp
                            
                            <div class="absolute top-0 right-0 w-24 h-24 -mr-8 -mt-8 opacity-5 transition-transform group-hover:scale-150 duration-700">
                                <svg class="w-full h-full text-orange-500" fill="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>

                            <div class="flex items-center space-x-4 mb-6 relative z-10">
                                <div class="w-14 h-14 rounded-2xl {{ $hasAssessed ? 'bg-green-50 text-green-500' : 'bg-orange-50 text-orange-500' }} flex items-center justify-center transition-colors shadow-sm">
                                    @if($hasAssessed)
                                        <svg class="w-8 h-8 font-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    @else
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-black text-gray-800 text-lg leading-none mb-1">{{ $siswa->name }}</h3>
                                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest">NISN: {{ $siswa->username }}</p>
                                </div>
                            </div>

                            <div class="space-y-3 relative z-10">
                                @if($hasAssessed)
                                    <div class="flex flex-col space-y-2">
                                        <a href="{{ route('guru.assessments.edit', $assessment) }}" class="flex items-center justify-center space-x-2 w-full bg-gray-50 text-gray-600 font-black py-3.5 rounded-2xl hover:bg-gray-100 transition-all text-[11px] uppercase tracking-widest active:scale-95">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            <span>Edit Nilai</span>
                                        </a>
                                        <a href="{{ route('guru.assessments.report', $siswa) }}" class="flex items-center justify-center space-x-2 w-full bg-blue-500 text-white font-black py-3.5 rounded-2xl hover:bg-blue-600 shadow-lg shadow-blue-200 transition-all text-[11px] uppercase tracking-widest active:scale-95">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                            <span>Lihat Rapor</span>
                                        </a>
                                    </div>
                                @else
                                    <a href="{{ route('guru.assessments.create', $siswa) }}" class="flex items-center justify-center space-x-2 w-full bg-orange-500 text-white font-black py-4 rounded-2xl hover:bg-orange-600 shadow-xl shadow-orange-200 transition-all text-xs uppercase tracking-[0.1em] active:scale-95 group-hover:translate-x-1 duration-300">
                                        <span>Beri Penilaian</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-20 text-center">
                            <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <h3 class="text-xl font-black text-gray-800 mb-2">Siswa Tidak Ditemukan</h3>
                            <p class="text-gray-400 text-sm max-w-xs mx-auto">Kami tidak dapat menemukan siswa dengan kriteria pencarian Anda di kelas ini.</p>
                        </div>
                    @endforelse
                </div>
                @else
                <!-- Polished Class Selection Interface -->
                <div class="py-6 animate-slide-up">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                        @foreach($classes as $class)
                            <a href="{{ route('guru.assessments.index', ['class_id' => $class->id]) }}" 
                               class="group relative bg-white border border-gray-100 p-10 rounded-[3rem] shadow-premium hover:shadow-2xl hover:shadow-orange-200/40 transition-all duration-500 overflow-hidden transform hover:-translate-y-2">
                                
                                <!-- Background Decorative Element -->
                                <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-orange-50 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-700 scale-50 group-hover:scale-150"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between mb-8">
                                        <div class="w-16 h-16 bg-orange-50 text-orange-500 rounded-[1.5rem] flex items-center justify-center group-hover:bg-orange-500 group-hover:text-white transition-all duration-500 shadow-sm group-hover:rotate-6">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        </div>
                                        <svg class="w-6 h-6 text-gray-200 group-hover:text-orange-500 transition-colors transform translate-x-2 group-hover:translate-x-0 opacity-0 group-hover:opacity-100 duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                    </div>
                                    
                                    <span class="block text-[10px] font-black text-gray-300 uppercase tracking-[0.2em] mb-2 group-hover:text-orange-400 transition-colors">Kelola Evaluasi</span>
                                    <h3 class="text-2xl font-black text-gray-800 tracking-tight group-hover:text-orange-600 transition-colors">{{ $class->name }}</h3>
                                    
                                    @if($class->waliKelas)
                                        <div class="mt-2 flex items-center space-x-1.5 opacity-60 group-hover:opacity-100 transition-opacity">
                                            <svg class="w-3.5 h-3.5 text-gray-400 group-hover:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            <span class="text-[10px] font-bold text-gray-500 group-hover:text-gray-700">Wali: {{ $class->waliKelas->user->name }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="mt-6 flex items-center text-[10px] font-black text-gray-400 group-hover:text-gray-500 transition-colors">
                                        <span class="bg-gray-50 px-3 py-1 rounded-full group-hover:bg-orange-50 transition-colors">Klik untuk Memulai</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
