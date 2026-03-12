<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <a href="{{ route('guru.classes.index') }}" class="text-gray-400 hover:text-brand-orange transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Absensi Manual: {{ $schoolClass->name }}
                </h2>
            </div>
            <div class="px-3 py-1 bg-orange-50 text-brand-orange text-[10px] font-black uppercase tracking-widest rounded-full border border-orange-100">
                {{ $subject->name }}
            </div>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ 
        search: '',
        selectedCount: 0,
        updateCount() {
            this.selectedCount = document.querySelectorAll('input[name=\'students[]\']:checked').length;
        }
    }">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-black text-gray-800 tracking-tight">Pilih Siswa</h3>
                    <p class="text-xs text-gray-400 mt-1">Centang siswa yang ingin Anda beri absen secara manual</p>
                </div>
                <div class="relative">
                    <input type="text" x-model="search" placeholder="Cari nama siswa..." 
                        class="w-full md:w-64 pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-2xl text-sm focus:border-brand-orange focus:ring-brand-orange transition-all">
                    <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <form method="POST" action="{{ route('guru.attendance.store') }}">
                @csrf
                <input type="hidden" name="class_id" value="{{ $schoolClass->id }}">
                <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                <input type="hidden" name="date" value="{{ date('Y-m-d') }}">

                <div class="grid grid-cols-1 gap-3 mb-8">
                    @foreach($students as $student)
                        @php $isPresent = in_array($student->id, $presentStudentIds); @endphp
                        <div x-show="'{{ strtolower($student->user->name) }}'.includes(search.toLowerCase())"
                            class="relative flex items-center p-4 bg-white rounded-3xl border border-gray-100/80 transition-all group {{ $isPresent ? 'opacity-70' : 'hover:border-brand-orange/30 hover:shadow-lg active:scale-[0.98]' }}">
                            
                            <div class="flex items-center flex-grow">
                                <input type="checkbox" name="students[]" value="{{ $student->id }}" 
                                    @change="updateCount()"
                                    {{ $isPresent ? 'disabled' : '' }}
                                    class="w-6 h-6 rounded-lg border-gray-200 text-brand-orange focus:ring-brand-orange mr-4 transition-all">
                                
                                <div class="flex-grow">
                                    <div class="flex items-center">
                                        <p class="text-sm font-black text-gray-800 {{ $isPresent ? 'text-gray-400 line-through' : '' }}">{{ $student->user->name }}</p>
                                        @if($isPresent)
                                            <span class="ml-3 px-2 py-0.5 bg-green-50 text-green-600 text-[8px] font-black uppercase tracking-widest rounded-md border border-green-100 flex items-center">
                                                <svg class="w-2.5 h-2.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                Sudah Absen
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">{{ $student->nis ?: 'Siswa RAbsensi' }}</p>
                                </div>
                            </div>

                            <div class="shrink-0 ml-4 group-hover:block transition-all" x-show="!$el.closest('.relative').querySelector('input[type=checkbox]').disabled">
                                <select name="status[{{ $student->id }}]" 
                                    class="text-[10px] font-black uppercase tracking-widest bg-gray-50 border-none rounded-xl focus:ring-brand-orange py-1.5 pl-3 pr-8 shadow-sm">
                                    <option value="hadir">HADIR</option>
                                    <option value="izin">IZIN</option>
                                    <option value="sakit">SAKIT</option>
                                    <option value="alpa">ALPA</option>
                                </select>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="fixed bottom-8 left-1/2 -translate-x-1/2 w-full max-w-sm px-4 z-40">
                    <button type="submit" 
                        x-show="selectedCount > 0"
                        x-transition:enter="transition ease-out duration-300 transform"
                        x-transition:enter-start="translate-y-full opacity-0"
                        x-transition:enter-end="translate-y-0 opacity-100"
                        class="w-full py-4 bg-brand-orange text-white rounded-[2rem] font-black uppercase tracking-widest shadow-2xl shadow-brand-orange/40 hover:bg-orange-600 active:scale-95 transition-all flex items-center justify-center">
                        <span x-text="'Simpan ' + selectedCount + ' Kehadiran'"></span>
                        <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
