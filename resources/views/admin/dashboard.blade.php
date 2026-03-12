<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div>
        <!-- Dashboard Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 animate-slide-up">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight leading-none mb-2">{{ __('Selamat Pagi') }}, {{ explode(' ', Auth::user()->name)[0] }}</h2>
                <p class="text-gray-400 text-sm font-medium">{{ __('Kelola pengguna, pantau absensi, dan lacak kemajuan sekolah.') }}</p>
            </div>
            <div class="mt-4 md:mt-0 flex space-x-3">
                <a href="{{ route('admin.report.export') }}" class="flex items-center space-x-2 bg-white px-5 py-2.5 rounded-2xl shadow-premium border border-white hover:border-brand-purple/20 transition-all font-semibold text-sm text-gray-700">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>{{ __('Ekspor') }}</span>
                </a>
                <a href="{{ route('admin.assessments.categories') }}" class="flex items-center space-x-2 bg-orange-500 px-5 py-2.5 rounded-2xl shadow-lg shadow-orange-500/20 hover:bg-orange-600 transition-all font-semibold text-sm text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span>{{ __('Kelola Kategori') }}</span>
                </a>
                <a href="{{ route('admin.users.create') }}" class="flex items-center space-x-2 bg-brand-purple px-5 py-2.5 rounded-2xl shadow-lg shadow-brand-purple/20 hover:bg-brand-purple/90 transition-all font-semibold text-sm text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <span>{{ __('Tambah Pengguna') }}</span>
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Total Users Card -->
            <div class="bg-gradient-to-br from-brand-purple to-indigo-600 p-6 rounded-3xl shadow-premium relative overflow-hidden group hover:scale-[1.03] transition-all animate-slide-up stagger-1">
                <div class="relative z-10 flex flex-col justify-between h-full text-white">
                    <div>
                        <p class="text-white/80 text-[10px] font-black uppercase tracking-widest mb-1">{{ __('Total Pengguna') }}</p>
                        <h4 class="text-3xl font-black tracking-tighter">{{ $totalUsers }}</h4>
                        <p class="text-[10px] text-white/50 font-bold mt-1 inline-flex items-center">
                            <svg class="w-2.5 h-2.5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7"></path></svg>
                            5% <span class="text-white/30 font-normal ml-1">{{ __('dari bulan lalu') }}</span>
                        </p>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xs font-bold px-2 py-1 bg-white/20 rounded-lg">Platform Growth</span>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
            </div>

            <!-- Total Students Card -->
            <div class="bg-gradient-to-br from-brand-orange to-pink-500 p-6 rounded-3xl shadow-premium relative overflow-hidden group hover:scale-[1.03] transition-all animate-slide-up stagger-2">
                <div class="relative z-10 flex flex-col justify-between h-full text-white">
                    <div>
                        <p class="text-white/80 text-[10px] font-black uppercase tracking-widest mb-1">{{ __('Total Siswa') }}</p>
                        <h4 class="text-3xl font-black tracking-tighter">{{ $totalStudents }}</h4>
                        <p class="text-[10px] text-white/50 font-bold mt-1">{{ __('Siswa') }} <span class="text-white/30 font-normal">{{ __('reguler') }}</span></p>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xs font-bold px-2 py-1 bg-white/20 rounded-lg">Active Now</span>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
            </div>

            <!-- Teachers Card -->
            <div class="bg-gradient-to-br from-brand-blue to-blue-600 p-5 rounded-3xl shadow-premium relative overflow-hidden group hover:scale-[1.03] transition-all animate-slide-up stagger-3">
                <div class="relative z-10 flex flex-col justify-between h-full text-white">
                    <div>
                        <p class="text-white/70 text-xs font-bold uppercase tracking-wider mb-1">{{ __('Guru') }}</p>
                        <h4 class="text-2xl font-black leading-tight">{{ $totalTeachers }}</h4>
                        <p class="text-[10px] text-white/50 font-bold mt-1 tracking-tight">{{ __('Staf') }} <span class="text-white/30 font-normal">{{ __('pengajar') }}</span></p>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xs font-bold px-2 py-1 bg-white/20 rounded-lg">Verified</span>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
            </div>

            <!-- Today Sessions Card -->
            <div class="bg-gradient-to-br from-brand-green to-emerald-600 p-5 rounded-3xl shadow-premium relative overflow-hidden group hover:scale-[1.03] transition-all animate-slide-up stagger-4">
                <div class="relative z-10 flex flex-col justify-between h-full text-white">
                    <div>
                        <p class="text-white/70 text-xs font-bold uppercase tracking-wider mb-1">{{ __('Sesi Hari Ini') }}</p>
                        <h4 class="text-2xl font-black leading-tight">{{ $todaySessions }}</h4>
                        <p class="text-[10px] text-white/50 font-bold mt-1 tracking-tight">{{ __('Berhasil') }} <span class="text-white/30 font-normal">{{ __('dicatat') }}</span></p>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <a href="#recent-activities" class="text-xs font-bold px-2 py-1 bg-white/20 rounded-lg flex items-center hover:bg-white/30 transition-all cursor-pointer group/tracker">
                            <span class="w-1.5 h-1.5 bg-white rounded-full mr-2 animate-pulse shadow-[0_0_8px_rgba(255,255,255,0.8)]"></span>
                            Live Tracker
                            <svg class="w-3 h-3 ml-1 opacity-0 group-hover/tracker:opacity-100 transition-all transform translate-y-1 group-hover/tracker:translate-y-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </a>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            <!-- Attendance Chart -->
            <div class="lg:col-span-2 bg-white rounded-3xl p-6 shadow-premium border border-white animate-slide-up stagger-4">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-black text-gray-800 leading-none">{{ __('Tren Kehadiran') }}</h3>
                        <p class="text-[10px] text-gray-400 mt-1">{{ __('Perbandingan 7 hari terakhir') }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <span class="flex items-center text-[10px] font-bold text-brand-purple"><span class="w-2 h-2 bg-brand-purple rounded-full mr-1.5"></span> {{ __('Hadir') }}</span>
                        <span class="flex items-center text-[10px] font-bold text-gray-300"><span class="w-2 h-2 bg-gray-200 rounded-full mr-1.5"></span> {{ __('Terlambat') }}</span>
                    </div>
                </div>
                <div id="attendanceChart" class="min-h-[350px]"></div>
            </div>

            <!-- User Distribution Chart -->
            <div class="bg-white rounded-3xl p-6 shadow-premium border border-white animate-slide-up stagger-4">
                <h3 class="text-lg font-black text-gray-800 leading-none mb-1">{{ __('Grup Pengguna') }}</h3>
                <p class="text-[10px] text-gray-400 mb-6">{{ __('Distribusi data per peran') }}</p>
                <div id="userChart" class="min-h-[250px]"></div>
            </div>
        </div>

        <!-- Recent Activities Table -->
        <div id="recent-activities" class="bg-white rounded-3xl shadow-premium border border-white overflow-hidden pb-4 animate-slide-up stagger-5 scroll-mt-6">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between">
                <div>
                    <h3 class="text-lg font-black text-gray-800 leading-none">{{ __('Aktivitas Terbaru') }}</h3>
                    <p class="text-[10px] text-gray-400 mt-1">{{ __('log absensi dan pembaruan sistem terbaru') }}</p>
                </div>
                <div class="mt-4 sm:mt-0 flex items-center space-x-3">
                    <button onclick="window.location.reload()" class="p-1.5 bg-gray-50 rounded-lg text-gray-400 hover:text-brand-purple hover:bg-brand-purple/5 transition-all group" title="Refresh Data">
                        <svg class="w-4 h-4 group-hover:rotate-180 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </button>
                    <div class="relative">
                        <input type="text" placeholder="{{ __('Cari aktivitas...') }}" class="pl-10 pr-4 py-1.5 bg-gray-50 rounded-xl text-[10px] border-transparent focus:border-brand-purple focus:ring-0 w-44 transition-all">
                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <button class="p-1.5 bg-gray-50 rounded-lg text-gray-400 hover:text-brand-purple transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto px-4">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-widest border-b border-gray-50">
                            <th class="px-6 py-4">{{ __('Siswa') }}</th>
                            <th class="px-6 py-4">{{ __('Mata Pelajaran') }}</th>
                            <th class="px-6 py-4">{{ __('Status') }}</th>
                            <th class="px-6 py-4">{{ __('Waktu SCAN') }}</th>
                            <th class="px-6 py-4 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentActivities as $detail)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold overflow-hidden">
                                        @if($detail->student->user->avatar)
                                            <img src="{{ asset('storage/' . $detail->student->user->avatar) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr($detail->student->user->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <span class="text-sm font-bold text-gray-800">{{ $detail->student->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs text-gray-500 font-medium">{{ $detail->attendance->subject->name }}</span>
                            </td>
                            <td class="px-6 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-widest 
                                    @if($detail->status == 'hadir') bg-green-50 text-green-500 @elseif($detail->status == 'terlambat') bg-orange-50 text-orange-500 @else bg-red-50 text-red-500 @endif">
                                    {{ ucfirst($detail->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-[10px] text-gray-400 font-medium">
                                {{ $detail->created_at->format('d M, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="p-2 text-gray-400 hover:text-brand-purple hover:bg-brand-purple/5 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                                    </button>
                                    
                                    <div x-show="open" @click.away="open = false" 
                                        x-transition:enter="transition ease-out duration-100"
                                        x-transition:enter-start="opacity-0 scale-95"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-gray-50 p-2 z-50 text-left">
                                        
                                        <a href="{{ route('admin.report', ['search' => $detail->student->user->name]) }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-brand-purple/10 hover:text-brand-purple transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            <span>Lihat Detail</span>
                                        </a>

                                        <a href="{{ route('admin.users.edit', $detail->student->user->id) }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-brand-blue/10 hover:text-brand-blue transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            <span>Edit Profil</span>
                                        </a>

                                        <div class="h-px bg-gray-50 my-1"></div>

                                        <form action="{{ route('admin.report.destroy', $detail->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data presensi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2.5 rounded-xl text-xs font-bold text-red-500 hover:bg-red-50 transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                <span>Hapus Presensi</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
        </div>
    </div>

    <!-- ApexCharts Script -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Attendance Chart
        var optionsAttendance = {
            series: [{
                name: '{{ __("Hadir") }}',
                data: @json($chartHadirData)
            }, {
                name: '{{ __("Terlambat") }}',
                data: @json($chartTerlambatData)
            }],
            chart: {
                height: 350,
                type: 'bar',
                stacked: true,
                fontFamily: 'Poppins, sans-serif',
                toolbar: { show: false }
            },
            colors: ['#6C5DD3', '#FF754C'],
            plotOptions: {
                bar: {
                    horizontal: false,
                    borderRadius: 10,
                    columnWidth: '40%',
                },
            },
            dataLabels: { enabled: false },
            stroke: { 
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: @json($chartAttendanceLabels),
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: { show: false },
            grid: {
                borderColor: '#f1f1f1',
                strokeDashArray: 4,
            },
            fill: { opacity: 1 },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
                offsetX: 40
            },
        };

        var chartAttendance = new ApexCharts(document.querySelector("#attendanceChart"), optionsAttendance);
        chartAttendance.render();

        // User Distribution Chart
        var optionsUser = {
            series: @json($chartUserData),
            chart: {
                type: 'donut',
                fontFamily: 'Poppins, sans-serif',
            },
            labels: @json($chartUserLabels),
            colors: ['#6C5DD3', '#FF754C', '#3F8CFF'],
            legend: { position: 'bottom' },
            dataLabels: { enabled: false },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                color: '#333',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => {
                                        return a + b
                                    }, 0)
                                }
                            }
                        }
                    }
                }
            }
        };

        var chartUser = new ApexCharts(document.querySelector("#userChart"), optionsUser);
        chartUser.render();
    </script>
</x-app-layout>
