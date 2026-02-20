<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <!-- Dashboard Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 tracking-tight">{{ __('Selamat Pagi') }}, {{ explode(' ', Auth::user()->name)[0] }}</h2>
                <p class="text-gray-500 mt-1">{{ __('Kelola pengguna, pantau absensi, dan lacak kemajuan sekolah.') }}</p>
            </div>
            <div class="mt-4 md:mt-0 flex space-x-3">
                <a href="{{ route('admin.report.export') }}" class="flex items-center space-x-2 bg-white px-5 py-2.5 rounded-2xl shadow-premium border border-white hover:border-brand-purple/20 transition-all font-semibold text-sm text-gray-700">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>{{ __('Ekspor') }}</span>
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
            <div class="bg-brand-purple p-6 rounded-4xl shadow-premium relative overflow-hidden group hover:scale-[1.02] transition-all">
                <div class="relative z-10 flex flex-col justify-between h-full text-white">
                    <div>
                        <p class="text-white/70 text-xs font-bold uppercase tracking-wider mb-1">{{ __('Total Pengguna') }}</p>
                        <h4 class="text-2xl font-black">{{ $totalUsers }}</h4>
                        <p class="text-[10px] text-white/50 font-bold mt-1">↑ 5% <span class="text-white/30 font-normal">{{ __('dari bulan lalu') }}</span></p>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xs font-bold px-2 py-1 bg-white/20 rounded-lg">Platform Growth</span>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-xl">👥</div>
                    </div>
                </div>
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
            </div>

            <!-- Total Students Card -->
            <div class="bg-brand-orange p-6 rounded-4xl shadow-premium relative overflow-hidden group hover:scale-[1.02] transition-all">
                <div class="relative z-10 flex flex-col justify-between h-full text-white">
                    <div>
                        <p class="text-white/70 text-xs font-bold uppercase tracking-wider mb-1">{{ __('Total Siswa') }}</p>
                        <h4 class="text-2xl font-black">{{ $totalStudents }}</h4>
                        <p class="text-[10px] text-white/50 font-bold mt-1">{{ __('Siswa') }} <span class="text-white/30 font-normal">{{ __('reguler') }}</span></p>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xs font-bold px-2 py-1 bg-white/20 rounded-lg">Active Now</span>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-xl">🎓</div>
                    </div>
                </div>
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
            </div>

            <!-- Teachers Card -->
            <div class="bg-brand-blue p-6 rounded-4xl shadow-premium relative overflow-hidden group hover:scale-[1.02] transition-all">
                <div class="relative z-10 flex flex-col justify-between h-full text-white">
                    <div>
                        <p class="text-white/70 text-xs font-bold uppercase tracking-wider mb-1">{{ __('Guru') }}</p>
                        <h4 class="text-2xl font-black">{{ $totalTeachers }}</h4>
                        <p class="text-[10px] text-white/50 font-bold mt-1">{{ __('Staf') }} <span class="text-white/30 font-normal">{{ __('pengajar') }}</span></p>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xs font-bold px-2 py-1 bg-white/20 rounded-lg">Verified</span>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-xl">👨‍🏫</div>
                    </div>
                </div>
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
            </div>

            <!-- Today Sessions Card -->
            <div class="bg-brand-green p-6 rounded-4xl shadow-premium relative overflow-hidden group hover:scale-[1.02] transition-all">
                <div class="relative z-10 flex flex-col justify-between h-full text-white">
                    <div>
                        <p class="text-white/70 text-xs font-bold uppercase tracking-wider mb-1">{{ __('Sesi Hari Ini') }}</p>
                        <h4 class="text-2xl font-black">{{ $todaySessions }}</h4>
                        <p class="text-[10px] text-white/50 font-bold mt-1">{{ __('Berhasil') }} <span class="text-white/30 font-normal">{{ __('dicatat') }}</span></p>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xs font-bold px-2 py-1 bg-white/20 rounded-lg">Live Tracker</span>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-xl">📅</div>
                    </div>
                </div>
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            <!-- Attendance Chart -->
            <div class="lg:col-span-2 bg-white rounded-5xl p-8 shadow-premium border border-white">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-black text-gray-800">{{ __('Tren Kehadiran') }}</h3>
                        <p class="text-xs text-gray-400 mt-1">{{ __('Perbandingan 7 hari terakhir') }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <span class="flex items-center text-[10px] font-bold text-brand-purple"><span class="w-2 h-2 bg-brand-purple rounded-full mr-1.5"></span> {{ __('Hadir') }}</span>
                        <span class="flex items-center text-[10px] font-bold text-gray-300"><span class="w-2 h-2 bg-gray-200 rounded-full mr-1.5"></span> {{ __('Terlambat') }}</span>
                    </div>
                </div>
                <div id="attendanceChart" class="min-h-[350px]"></div>
            </div>

            <!-- User Distribution Chart -->
            <div class="bg-white rounded-5xl p-8 shadow-premium border border-white">
                <h3 class="text-xl font-black text-gray-800 mb-2">{{ __('Grup Pengguna') }}</h3>
                <p class="text-xs text-gray-400 mb-8">{{ __('Distribusi data per peran') }}</p>
                <div id="userChart" class="min-h-[300px]"></div>
            </div>
        </div>

        <!-- Recent Activities Table -->
        <div class="bg-white rounded-5xl shadow-premium border border-white overflow-hidden pb-4">
            <div class="p-8 flex flex-col sm:flex-row sm:items-center justify-between">
                <div>
                    <h3 class="text-xl font-black text-gray-800">{{ __('Aktivitas Terbaru') }}</h3>
                    <p class="text-xs text-gray-400 mt-1">{{ __('log absensi dan pembaruan sistem terbaru') }}</p>
                </div>
                <div class="mt-4 sm:mt-0 flex items-center space-x-3">
                    <div class="relative">
                        <input type="text" placeholder="{{ __('Cari aktivitas...') }}" class="pl-10 pr-4 py-2 bg-gray-50 rounded-2xl text-xs border-transparent focus:border-brand-purple focus:ring-0 w-48 transition-all">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <button class="p-2 bg-gray-50 rounded-xl text-gray-400 hover:text-brand-purple transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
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
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold 
                                    @if($detail->status == 'hadir') bg-green-50 text-green-500 @elseif($detail->status == 'terlambat') bg-orange-50 text-orange-500 @else bg-red-50 text-red-500 @endif">
                                    {{ ucfirst($detail->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-400">
                                {{ $detail->created_at->format('d M, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button class="p-1 text-gray-300 hover:text-gray-600 transition-all">• • •</button>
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
