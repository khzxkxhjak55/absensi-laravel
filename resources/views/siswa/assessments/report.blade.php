<x-app-layout>
    <div class="animate-slide-up pb-20 px-4 md:px-0">
        <!-- Dashboard Style Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
            <div class="flex items-center space-x-6">
                <div class="w-16 h-16 bg-gradient-to-br from-brand-purple to-pink-500 rounded-2xl p-1 shadow-2xl shadow-brand-purple/20 rotate-3 flex-shrink-0">
                    <div class="w-full h-full bg-white rounded-xl flex items-center justify-center text-2xl font-black text-brand-purple overflow-hidden">
                        @if($siswa->avatar)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($siswa->avatar) }}" class="w-full h-full object-cover">
                        @else
                            {{ substr($siswa->name, 0, 1) }}
                        @endif
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-black text-gray-800 tracking-tighter leading-none mb-2">Rapor Karakter</h2>
                    <div class="flex items-center space-x-3">
                        <span class="px-2 py-0.5 bg-brand-orange/10 text-brand-orange text-[9px] font-black uppercase tracking-wider rounded-md">Siswa: {{ $siswa->name }}</span>
                        <span class="text-gray-300">/</span>
                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">{{ $siswa->student->schoolClass->name ?? 'Umum' }}</span>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center space-x-4 no-print">
                <button onclick="window.print()" class="bg-white border border-gray-100 text-gray-400 hover:text-brand-purple hover:border-brand-purple/20 px-6 py-3 rounded-xl font-black text-[9px] uppercase tracking-widest transition-all flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak Rapor
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12">
            <!-- Radar Chart (Spider Web) -->
            <div class="lg:col-span-12 bg-white rounded-[2.5rem] p-8 shadow-premium border border-white relative overflow-hidden">
                <div class="grid grid-cols-1 xl:grid-cols-5 gap-12 items-center">
                    <div class="xl:col-span-3 relative h-[400px] flex items-center justify-center">
                        <canvas id="assessmentChart"></canvas>
                    </div>
                    
                    <div class="xl:col-span-2 space-y-6">
                        <div>
                            <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4 flex items-center">
                                <span class="w-8 h-[2px] bg-brand-purple rounded-full mr-3"></span>
                                Ringkasan Skor
                            </h4>
                            <p class="text-xs text-gray-500 font-medium leading-relaxed mb-4">
                                Grafik radar ini menunjukkan performa karakter berdasarkan kualifikasi kategori penilaian sikap tahun ajaran ini.
                            </p>
                            @if(count($stats) > 0)
                                @php
                                    $overallScore = $stats->avg('avg');
                                    $fullStarsTotal = floor($overallScore);
                                    $hasHalfTotal = $overallScore - $fullStarsTotal >= 0.5;
                                @endphp
                                <div class="flex items-center space-x-2 bg-brand-purple/5 p-3 rounded-2xl w-max border border-brand-purple/10">
                                    <span class="text-xs font-black text-brand-purple uppercase tracking-widest mr-2">Overall:</span>
                                    <div class="flex text-brand-orange">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $fullStarsTotal)
                                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            @elseif($i == $fullStarsTotal + 1 && $hasHalfTotal)
                                                <!-- Half Star -->
                                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20" style="clip-path: polygon(0 0, 50% 0, 50% 100%, 0 100%); position: absolute;"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                <svg class="w-5 h-5 text-gray-200 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            @else
                                                <svg class="w-5 h-5 text-gray-200 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-sm font-black text-brand-purple ml-2">{{ number_format($overallScore, 1) }}</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="grid grid-cols-1 gap-3">
                            @foreach($stats as $stat)
                                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100/50 flex items-center justify-between hover:bg-white hover:shadow-md hover:border-brand-purple/10 transition-all group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-1.5 h-1.5 rounded-full bg-brand-purple group-hover:scale-125 transition-transform"></div>
                                        <span class="text-[9px] font-black text-gray-700 uppercase tracking-widest">{{ $stat['name'] }}</span>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <div class="flex text-brand-orange">
                                            @php
                                                $fullStars = floor($stat['avg']);
                                                $hasHalf = $stat['avg'] - $fullStars >= 0.5;
                                            @endphp
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $fullStars)
                                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                @elseif($i == $fullStars + 1 && $hasHalf)
                                                    <div class="relative w-4 h-4">
                                                        <svg class="w-4 h-4 fill-current absolute top-0 left-0" viewBox="0 0 20 20" style="clip-path: polygon(0 0, 50% 0, 50% 100%, 0 100%);"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                        <svg class="w-4 h-4 text-gray-200 fill-current absolute top-0 left-0" viewBox="0 0 20 20" style="clip-path: polygon(50% 0, 100% 0, 100% 100%, 50% 100%);"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                    </div>
                                                @else
                                                    <svg class="w-4 h-4 text-gray-200 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                @endif
                                            @endfor
                                        </div>
                                        <div class="text-xl font-black text-brand-purple tracking-tighter">{{ number_format($stat['avg'], 1) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- History Section (Requirement: Tabel Timeline) -->
        <div class="bg-white rounded-[2.5rem] shadow-premium border border-white overflow-hidden mb-8">
            <div class="p-8 border-b border-gray-50 bg-gray-50/20">
                <h3 class="text-xl font-black text-gray-800 tracking-tight">Riwayat Catatan & Feedback</h3>
                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-1">Timeline evaluasi bulanan dari Bapak/Ibu Guru</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[9px] font-black uppercase tracking-widest border-b border-gray-50">
                            <th class="px-8 py-6">Periode</th>
                            <th class="px-8 py-6">Evaluator</th>
                            <th class="px-8 py-6">Feedback</th>
                            <th class="px-8 py-6 text-center">Score</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($history as $record)
                            <tr class="group hover:bg-gray-50/30 transition-all">
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        <span class="text-md font-black text-gray-800 tracking-tight leading-none mb-1">{{ $record->period }}</span>
                                        <span class="text-[8px] text-gray-400 font-bold uppercase tracking-widest">{{ $record->tanggal->format('d M Y') }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-6 h-6 rounded-lg bg-orange-100 flex items-center justify-center text-[9px] font-black text-orange-600">
                                            {{ substr($record->guru->name, 0, 1) }}
                                        </div>
                                        <span class="text-[10px] font-black text-gray-800">{{ $record->guru->name }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="text-xs text-gray-600 font-medium leading-relaxed bg-brand-purple/[0.02] p-4 rounded-xl border border-gray-100 group-hover:bg-white group-hover:shadow-sm transition-all italic">
                                        {{ $record->general_notes ?? 'Tidak ada catatan khusus.' }}
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="text-xl font-black text-brand-purple tracking-tighter leading-none">{{ $record->average_score }}</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-16 text-center">
                                    <p class="text-xs font-black text-gray-300 uppercase tracking-widest">Belum Ada Riwayat Penilaian</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('assessmentChart').getContext('2d');
            const stats = {!! $stats->toJson() !!};
            
            new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: stats.map(s => s.name),
                    datasets: [{
                        label: 'Skor Karakter',
                        data: stats.map(s => s.avg),
                        fill: true,
                        backgroundColor: 'rgba(108, 93, 211, 0.15)',
                        borderColor: 'rgb(108, 93, 211)',
                        borderWidth: 3,
                        pointBackgroundColor: 'rgb(108, 93, 211)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgb(108, 93, 211)',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            angleLines: { color: 'rgba(0,0,0,0.05)' },
                            grid: { color: 'rgba(0,0,0,0.05)' },
                            pointLabels: {
                                color: '#999',
                                font: { family: "'Inter', sans-serif", size: 9, weight: '800' }
                            },
                            suggestedMin: 0,
                            suggestedMax: 5,
                            ticks: { display: false, stepSize: 1 }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });
    </script>

    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 1.5cm;
            }
            body { 
                background: white !important; 
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            /* Hide UI Elements */
            .no-print, nav, header, aside { 
                display: none !important; 
            }
            /* Reset Layout for Print */
            .min-h-screen {
                min-height: auto !important;
                background: white !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
            }
            .py-12, .pb-20, .px-4, .lg\:px-8, .sm\:px-6 { 
                padding: 0 !important; 
            }
            .mb-10, .mb-12, .mb-8 {
                margin-bottom: 20px !important;
            }
            /* Simplify styling for printer */
            .shadow-premium, .shadow-2xl, .shadow-xl { 
                box-shadow: none !important; 
                border: 1px solid #e5e7eb !important; 
            }
            .rounded-\[2\.5rem\] {
                border-radius: 1rem !important;
            }
            /* Chart Optimization */
            #assessmentChart {
                max-height: 350px !important;
                width: auto !important;
                margin: 0 auto !important;
            }
            /* Fix Table and Overflow Issues */
            .overflow-hidden, .overflow-x-auto {
                overflow: visible !important;
                height: auto !important;
            }
            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }
            th, td {
                white-space: normal !important;
                word-wrap: break-word !important;
            }
            /* Page Breaks */
            tr, .page-break-inside-avoid {
                page-break-inside: avoid !important;
            }
            h3, h2, h4 {
                page-break-after: avoid !important;
            }
        }
    </style>
</x-app-layout>
