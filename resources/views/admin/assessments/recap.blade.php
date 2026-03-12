<x-app-layout>
    <div class="animate-slide-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Rekapitulasi Penilaian Sikap</h2>
                <p class="text-xs text-gray-400 mt-1">Pantau perkembangan karakter semua siswa secara berkala</p>
            </div>
            
            <div class="mt-4 md:mt-0">
                <a href="{{ route('admin.assessments.categories') }}" class="flex items-center space-x-2 bg-gray-800 text-white px-6 py-3 rounded-2xl shadow-lg hover:bg-black transition-all font-black text-[10px] uppercase tracking-widest">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35 a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>Kelola Kategori</span>
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white p-8 rounded-[2rem] shadow-premium border border-white mb-8">
            <form action="{{ route('admin.assessments.recap') }}" method="GET" class="flex flex-col md:flex-row items-end gap-6">
                <div class="flex-1 w-full">
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Filter Berdasarkan Kelas</label>
                    <select name="class_id" onchange="this.form.submit()" class="w-full px-5 py-3.5 rounded-2xl border-none bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-brand-purple/20 transition-all font-bold text-gray-800 text-sm cursor-pointer shadow-inner">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                @if($classId)
                    <a href="{{ route('admin.assessments.recap') }}" class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-red-500 transition-colors">
                        Reset Filter
                    </a>
                @endif
            </form>
        </div>

        <!-- Main Recap Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($students as $student)
                @php
                    $latestAssessment = $student->assessments->first();
                    $avgScore = $latestAssessment ? $latestAssessment->average_score : 0;
                    
                    $colorClass = 'text-gray-300';
                    $bgLight = 'bg-gray-50';
                    if($avgScore >= 4.5) { $colorClass = 'text-green-500'; $bgLight = 'bg-green-50'; }
                    elseif($avgScore >= 3.5) { $colorClass = 'text-brand-purple'; $bgLight = 'bg-brand-purple/5'; }
                    elseif($avgScore >= 2.5) { $colorClass = 'text-brand-orange'; $bgLight = 'bg-brand-orange/5'; }
                    elseif($avgScore > 0) { $colorClass = 'text-red-500'; $bgLight = 'bg-red-50'; }
                @endphp
                
                <div class="bg-white rounded-[2.5rem] shadow-premium border border-white p-8 group hover:-translate-y-2 transition-all duration-500 overflow-hidden relative">
                    <!-- Background Decoration -->
                    <div class="absolute -top-10 -right-10 w-32 h-32 {{ $bgLight }} rounded-full blur-3xl opacity-50 group-hover:opacity-100 transition-opacity"></div>
                    
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="flex justify-between items-start mb-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 rounded-2xl {{ $bgLight }} flex items-center justify-center text-xl font-black {{ $colorClass }}">
                                    @if($student->avatar)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($student->avatar) }}" class="w-full h-full object-cover rounded-2xl">
                                    @else
                                        {{ substr($student->name, 0, 1) }}
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-black text-gray-800 tracking-tight leading-tight group-hover:text-brand-purple transition-colors">{{ $student->name }}</h4>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter mt-1">{{ $student->student->schoolClass->name ?? 'Tanpa Kelas' }}</p>
                                </div>
                            </div>
                            
                            <div class="text-right">
                                <div class="text-2xl font-black {{ $colorClass }} leading-none tracking-tighter">{{ $avgScore > 0 ? $avgScore : '-' }}</div>
                                <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest mt-1">Skor Akhir</p>
                            </div>
                        </div>

                        <div class="mt-auto pt-6 border-t border-gray-50 flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-[8px] font-black text-gray-300 uppercase tracking-widest mb-1">Update Terakhir</span>
                                <span class="text-[10px] font-bold text-gray-500">{{ $latestAssessment ? $latestAssessment->tanggal->format('d M Y') : 'Belum dinilai' }}</span>
                            </div>
                            
                            <a href="{{ route('admin.assessments.report', $student->id) }}" class="flex items-center space-x-2 bg-gray-50 text-gray-400 group-hover:bg-brand-purple group-hover:text-white px-4 py-2 rounded-xl transition-all font-black text-[9px] uppercase tracking-widest">
                                <span>Lihat Rapor</span>
                                <svg class="w-3 h-3 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $students->links() }}
        </div>
    </div>
</x-app-layout>
