<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">
                <div class="mb-8 flex items-center space-x-4 border-b pb-6">
                    <a href="{{ route('guru.assessments.index', ['class_id' => $siswa->student->class_id]) }}" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </a>
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-800">Edit Penilaian Sikap: {{ $siswa->name }}</h2>
                        <p class="text-sm text-gray-500">Sesuaikan skor pada setiap indikator di bawah ini.</p>
                    </div>
                </div>

                <form action="{{ route('guru.assessments.update', $assessment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        @foreach($categories as $category)
                            @php
                                $currentScore = $details[$category->id] ?? 3;
                            @endphp
                            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm transition-all hover:shadow-md" x-data="{ rating: {{ $currentScore }} }">
                                <div class="flex justify-between items-center mb-6">
                                    <label class="block text-lg font-black text-gray-800 tracking-tight">
                                        {{ $category->nama_kategori }}
                                        <div class="text-[10px] text-gray-400 uppercase tracking-widest font-bold mt-1">Bobot Indikator: {{ $category->bobot }}</div>
                                    </label>
                                    <div class="bg-blue-50 text-blue-600 px-4 py-1 rounded-full text-sm font-black" x-text="rating + ' / 5'"></div>
                                </div>
                                
                                <input type="hidden" name="scores[{{ $category->id }}]" x-model="rating">
                                
                                <div class="flex items-center justify-center space-x-3">
                                    <template x-for="i in 5">
                                        <button type="button" @click="rating = i" 
                                                class="transform transition-all duration-200 hover:scale-125 focus:outline-none">
                                            <svg :class="rating >= i ? 'text-yellow-400' : 'text-gray-200'" 
                                                 class="w-12 h-12 fill-current drop-shadow-sm" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- General Notes / Feedback -->
                    <div class="mt-8 bg-blue-50 p-6 rounded-xl border border-blue-100">
                        <label class="block text-lg font-bold text-gray-800 mb-2">Catatan/Feedback Umum</label>
                        <p class="text-xs text-gray-500 mb-4">Perbarui catatan atau saran pengembangan untuk siswa ini.</p>
                        <textarea name="general_notes" rows="4" placeholder="Tulis catatan di sini..." class="w-full border-gray-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 resize-none">{{ old('general_notes', $assessment->general_notes) }}</textarea>
                    </div>

                    <div class="mt-8">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all duration-200 transform hover:-translate-y-1">
                            Perbarui Penilaian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
