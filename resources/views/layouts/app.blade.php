<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            'brand-purple': '#6C5DD3',
                            'brand-orange': '#FF754C',
                            'brand-blue': '#3F8CFF',
                            'brand-green': '#7BC67E',
                            'brand-yellow': '#FFCE73',
                        },
                        borderRadius: {
                            '3xl': '1.5rem',
                            '4xl': '2rem',
                        },
                        boxShadow: {
                            'premium': '0 10px 30px rgba(0,0,0,0.02)',
                        },
                        fontFamily: {
                            sans: ['Poppins', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
        <style>
            [x-cloak] { display: none !important; }
            /* Vibrant & Fun Shadow */
            .shadow-premium {
                box-shadow: 0 10px 30px -5px rgba(108, 93, 211, 0.15), 0 4px 12px -4px rgba(108, 93, 211, 0.1);
            }
            .bg-dot-pattern {
                background-image: radial-gradient(rgba(255, 255, 255, 0.2) 1px, transparent 1px);
                background-size: 20px 20px;
            }
            .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.4); }
            
            @keyframes slideUp {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            @keyframes scaleIn {
                from { opacity: 0; transform: scale(0.9); }
                to { opacity: 1; transform: scale(1); }
            }
            
            /* Persistent Select fix */
            .appearance-none {
                -webkit-appearance: none !important;
                -moz-appearance: none !important;
                appearance: none !important;
                background-image: none !important;
            }
            .appearance-none::-ms-expand {
                display: none !important;
            }

            .animate-slide-up { animation: slideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both; }
            .animate-fade-in { animation: fadeIn 0.6s ease-out both; }
            .animate-scale-in { animation: scaleIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) both; }
            
            @keyframes float {
                0%, 100% { transform: translateY(0) translateX(0); }
                50% { transform: translateY(-20px) translateX(10px); }
            }
            @keyframes floatSlow {
                0%, 100% { transform: translateY(0) translateX(0); }
                50% { transform: translateY(-10px) translateX(-5px); }
            }
            @keyframes scan {
                0% { top: 0; opacity: 0; }
                50% { opacity: 1; }
                100% { top: 100%; opacity: 0; }
            }
            .animate-float { animation: float 6s ease-in-out infinite; }
            .animate-float-slow { animation: floatSlow 8s ease-in-out infinite; }
            .animate-scan { animation: scan 3s linear infinite; }
            
            .stagger-1 { animation-delay: 0.05s; }
            .stagger-2 { animation-delay: 0.1s; }
            .stagger-3 { animation-delay: 0.15s; }
            .stagger-4 { animation-delay: 0.2s; }

            /* Custom scrollbar */
            ::-webkit-scrollbar { width: 5px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: rgba(108, 93, 211, 0.1); border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: rgba(108, 93, 211, 0.2); }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#F0F2F5] text-gray-900 scroll-smooth">
        <div class="flex h-screen overflow-hidden bg-[#F0F2F5]" x-data="{ sidebarOpen: false }">
            
            <!-- Narrow Sidebar (Dock) -->
            <aside class="w-20 bg-white hidden md:flex flex-col items-center py-6 shadow-premium z-30 transition-all duration-300">
                <div class="mb-8">
                    <a href="{{ route('dashboard') }}" class="group flex flex-col items-center">
                        <div class="w-12 h-12 bg-gradient-to-tr from-brand-purple to-brand-blue rounded-2xl flex items-center justify-center shadow-lg shadow-brand-purple/10 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <span class="text-[8px] font-black uppercase tracking-widest text-brand-purple mt-2 opacity-0 group-hover:opacity-100 transition-opacity">RAbsensi</span>
                    </a>
                </div>
                
                <nav class="flex-1 flex flex-col space-y-4">
                    @php
                        $role = Auth::user()->role;
                    @endphp

                    @if($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" aria-label="{{ __('Dashboard') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-brand-purple/10 text-brand-purple' : 'text-gray-400 hover:bg-brand-purple/5 hover:text-brand-purple' }}" title="{{ __('Dashboard Overview') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </a>
                        
                        <a href="{{ route('admin.report') }}" aria-label="{{ __('Reports') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('admin.report') ? 'bg-brand-orange/10 text-brand-orange' : 'text-gray-400 hover:bg-brand-orange/5 hover:text-brand-orange' }}" title="{{ __('Laporan Absensi') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </a>

                        <a href="{{ route('admin.users.index') }}" aria-label="{{ __('Users') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('admin.users.*') ? 'bg-brand-blue/10 text-brand-blue' : 'text-gray-400 hover:bg-brand-blue/5 hover:text-brand-blue' }}" title="{{ __('Manajemen Pengguna') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </a>
                        <a href="{{ route('admin.classes.index') }}" aria-label="{{ __('Classes') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('admin.classes.*') ? 'bg-brand-green/10 text-brand-green' : 'text-gray-400 hover:bg-brand-green/5 hover:text-brand-green' }}" title="{{ __('Data Kelas') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </a>
                        <a href="{{ route('admin.locations.index') }}" aria-label="{{ __('Locations') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('admin.locations.*') ? 'bg-brand-orange/10 text-brand-orange' : 'text-gray-400 hover:bg-brand-orange/5 hover:text-brand-orange' }}" title="{{ __('Lokasi GPS') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </a>
                        <a href="{{ route('admin.assessments.categories') }}" aria-label="{{ __('Assessment') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('admin.assessments.*') ? 'bg-orange-500/10 text-orange-600' : 'text-gray-400 hover:bg-orange-500/5 hover:text-orange-600' }}" title="{{ __('Kategori Penilaian') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                        </a>
                    @elseif($role === 'siswa')
                        <a href="{{ route('siswa.dashboard') }}" aria-label="{{ __('Dashboard') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('siswa.dashboard') ? 'bg-brand-purple text-white shadow-lg' : 'text-gray-400 hover:bg-brand-purple/10 hover:text-brand-purple' }}" title="{{ __('Beranda') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </a>
                        <a href="{{ route('siswa.scan') }}" aria-label="{{ __('Scan') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('siswa.scan') ? 'bg-brand-purple text-white shadow-lg' : 'text-gray-400 hover:bg-brand-purple/10 hover:text-brand-purple' }}" title="{{ __('Scan Presensi') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        </a>
                        <a href="{{ route('siswa.schedules') }}" aria-label="{{ __('Jadwal') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('siswa.schedules') ? 'bg-brand-purple text-white shadow-lg' : 'text-gray-400 hover:bg-brand-purple/10 hover:text-brand-purple' }}" title="{{ __('Jadwal Pelajaran') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        </a>
                        <a href="{{ route('siswa.history') }}" aria-label="{{ __('History') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('siswa.history') ? 'bg-brand-purple text-white shadow-lg' : 'text-gray-400 hover:bg-brand-purple/10 hover:text-brand-purple' }}" title="{{ __('Riwayat Saya') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </a>
                        <a href="{{ route('siswa.assessments.report') }}" aria-label="{{ __('Rapor') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('siswa.assessments.report') ? 'bg-brand-purple text-white shadow-lg' : 'text-gray-400 hover:bg-brand-purple/10 hover:text-brand-purple' }}" title="{{ __('Rapor Sikap') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        </a>
                    @elseif($role === 'guru')
                        <a href="{{ route('guru.dashboard') }}" aria-label="{{ __('Dashboard') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('guru.dashboard') ? 'bg-brand-orange text-white shadow-lg shadow-brand-orange/20' : 'text-gray-400 hover:bg-brand-orange/10 hover:text-brand-orange' }}" title="{{ __('Beranda') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </a>
                        <a href="{{ route('guru.classes.index') }}" aria-label="{{ __('Classes') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('guru.classes.*') ? 'bg-brand-orange text-white shadow-lg shadow-brand-orange/20' : 'text-gray-400 hover:bg-brand-orange/10 hover:text-brand-orange' }}" title="{{ __('Kelas Saya') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </a>
                        <a href="{{ route('guru.history') }}" aria-label="{{ __('History') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('guru.history') ? 'bg-brand-orange text-white shadow-lg shadow-brand-orange/20' : 'text-gray-400 hover:bg-brand-orange/10 hover:text-brand-orange' }}" title="{{ __('Riwayat Sesi') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </a>
                        <a href="{{ route('guru.assessments.index') }}" aria-label="{{ __('Assessment') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('guru.assessments.*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-400 hover:bg-orange-500/10 hover:text-orange-500' }}" title="{{ __('Evaluasi Sikap') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                        </a>
                    @endif
                </nav>

                <div class="mt-auto flex flex-col space-y-4 pb-4">
                    <a href="{{ route('profile.edit') }}" aria-label="{{ __('Settings') }}" class="p-3 {{ request()->routeIs('profile.edit') ? 'text-brand-purple bg-brand-purple/5 rounded-xl' : 'text-gray-400 hover:text-brand-purple' }} transition-colors" title="{{ __('Akun Saya') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </a>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                
                <!-- Top Header -->
                @if($role === 'guru')
                <!-- Floating Island Header (Guru Mobile) -->
                <header class="md:hidden fixed top-4 left-4 right-4 h-16 bg-white/80 backdrop-blur-2xl rounded-[2rem] border border-white/40 shadow-[0_8px_32px_rgba(255,117,76,0.12)] flex items-center justify-between px-4 z-50 animate-slide-up">
                    <div class="flex items-center">
                        <button @click="sidebarOpen = true" class="p-2.5 text-brand-orange bg-brand-orange/5 rounded-2xl transition-all active:scale-95">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="flex items-center space-x-1.5">
                            <div class="w-6 h-6 bg-gradient-to-tr from-brand-orange to-pink-500 rounded-lg flex items-center justify-center shadow-lg shadow-brand-orange/20">
                                <span class="text-white font-black text-[9px]">R</span>
                            </div>
                            <span class="text-[10px] font-black tracking-tight text-gray-800">RAbsensi</span>
                        </div>
                        <div class="mt-0.5 flex items-center space-x-1">
                            <span class="w-1 h-1 bg-brand-orange rounded-full"></span>
                            <span class="text-[6px] font-black uppercase tracking-[0.2em] text-brand-orange/60">Pengajar</span>
                        </div>
                    </div>

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="relative group">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-brand-orange to-pink-500 p-0.5 shadow-lg shadow-brand-orange/20">
                                <div class="w-full h-full rounded-[14px] bg-white overflow-hidden">
                                     @if(Auth::user()->avatar)
                                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-brand-orange/10 text-brand-orange font-black text-xs">
                                            {{ substr(Auth::user()->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <!-- Live Status Dot -->
                            <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-white rounded-full flex items-center justify-center">
                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse shadow-sm shadow-green-500/50"></span>
                            </div>
                        </button>

                        <!-- Mobile Dropdown -->
                        <div x-show="open" @click.away="open = false" 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute right-0 mt-4 w-56 bg-white/95 backdrop-blur-xl rounded-[2rem] shadow-2xl border border-white/40 p-2 z-50">
                            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-3 rounded-[1.5rem] text-xs font-bold text-gray-600 hover:bg-brand-orange/5 hover:text-brand-orange transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span>{{ __('Profil') }}</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-[1.5rem] text-xs font-bold text-red-500 hover:bg-red-50 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    <span>{{ __('Keluar') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <!-- Desktop Header (Guru) -->
                <header class="hidden md:flex h-16 items-center justify-between px-8 bg-white/70 backdrop-blur-xl sticky top-0 z-20 border-b border-brand-orange/10">
                    <div class="flex items-center bg-gray-100/50 p-1 rounded-2xl border border-white shadow-sm overflow-hidden">
                        <a href="{{ route('guru.dashboard') }}" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('guru.dashboard') ? 'bg-brand-orange text-white shadow-sm' : 'text-gray-400 hover:text-brand-orange' }}">{{ __('Overview') }}</a>
                        <a href="{{ route('guru.classes.index') }}" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('guru.classes.*') ? 'bg-brand-orange text-white shadow-sm' : 'text-gray-400 hover:text-brand-orange' }}">{{ __('Kelas') }}</a>
                        <a href="{{ route('guru.assessments.index') }}" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('guru.assessments.*') ? 'bg-brand-orange text-white shadow-sm' : 'text-gray-400 hover:text-brand-orange' }}">{{ __('Evaluasi') }}</a>
                    </div>

                    <div class="flex items-center space-x-6">
                        <div class="flex items-center bg-white px-2 py-1 rounded-xl shadow-premium border border-white">
                            <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-brand-purple text-white' : 'text-gray-400 hover:text-brand-purple' }}">ID</a>
                            <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-brand-purple text-white' : 'text-gray-400 hover:text-brand-purple' }}">EN</a>
                        </div>

                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 bg-white p-1 rounded-full shadow-premium border border-white hover:border-brand-orange/20 transition-all focus:outline-none">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center bg-gradient-to-tr from-brand-orange to-pink-500 text-white font-bold overflow-hidden">
                                    @if(Auth::user()->avatar)
                                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    @endif
                                </div>
                                <div class="flex flex-col text-left pr-2">
                                    <span class="text-[9px] font-black text-gray-800 leading-none">{{ Auth::user()->name }}</span>
                                    <span class="text-[8px] text-gray-400 mt-0.5 capitalize font-bold">Guru</span>
                                </div>
                                <svg class="w-3 h-3 text-gray-400 mr-2 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <!-- Dropdown code inherited/same as before but optimized -->
                             <div x-show="open" @click.away="open = false" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="absolute right-0 mt-4 w-64 bg-white rounded-[2rem] shadow-2xl border border-gray-50 p-3 z-50">
                                <div class="px-5 py-4 border-b border-gray-50 mb-3">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Akun Terhubung</p>
                                    <p class="text-xs font-bold text-gray-800 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-xs font-bold text-gray-600 hover:bg-brand-orange/5 hover:text-brand-orange transition-all">
                                    <div class="w-8 h-8 rounded-lg bg-brand-orange/10 flex items-center justify-center text-brand-orange">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <span>{{ __('Pengaturan Profil') }}</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-xs font-bold text-red-500 hover:bg-red-50 transition-all">
                                        <div class="w-8 h-8 rounded-lg bg-red-100/50 flex items-center justify-center uppercase">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        </div>
                                        <span>{{ __('Keluar Sesi') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>
                @else
                <!-- Original Header for Admin/Siswa -->
                <header class="h-20 md:h-16 flex items-center justify-between px-4 md:px-8 bg-white/70 backdrop-blur-xl sticky top-0 z-20 border-b border-gray-100">
                    <div class="flex items-center">
                        <button @click="sidebarOpen = true" class="md:hidden p-2.5 text-gray-400 hover:text-brand-purple hover:bg-brand-purple/5 rounded-2xl transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        
                        <div class="hidden md:flex items-center bg-gray-100/50 p-1 rounded-2xl border border-white shadow-sm overflow-hidden ml-4">
                            @if($role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Ringkasan') }}</a>
                                <a href="{{ route('admin.report') }}" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('admin.report') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Aktivitas') }}</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('dashboard') || request()->routeIs('siswa.dashboard') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Overview') }}</a>
                                <a href="{{ route('siswa.history') }}" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('siswa.history') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Riwayat') }}</a>
                            @endif
                        </div>
                    </div>

                    <div class="absolute left-1/2 -translate-x-1/2 md:hidden flex flex-col items-center">
                        <div class="flex items-center mb-1">
                            <div class="w-7 h-7 bg-brand-purple rounded-xl flex items-center justify-center shadow-lg shadow-brand-purple/20">
                                <span class="text-white font-black text-[10px]">R</span>
                            </div>
                            <span class="ml-2 text-[11px] font-black tracking-tight text-gray-800">RAbsensi</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 md:space-x-6">
                        <div class="hidden lg:flex items-center space-x-4">
                            <div class="flex items-center bg-white px-2 py-1 rounded-xl shadow-premium border border-white">
                                <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-brand-purple text-white' : 'text-gray-400 hover:text-brand-purple' }}">ID</a>
                                <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-brand-purple text-white' : 'text-gray-400 hover:text-brand-purple' }}">EN</a>
                            </div>
                        </div>

                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 bg-white p-1 rounded-full shadow-premium border border-white hover:border-brand-purple/20 transition-all focus:outline-none">
                                <div class="w-9 h-9 md:w-8 md:h-8 rounded-full flex items-center justify-center bg-brand-purple text-white font-bold overflow-hidden shadow-inner">
                                    @if(Auth::user()->avatar)
                                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    @endif
                                </div>
                                <div class="hidden sm:flex flex-col text-left pr-2">
                                    <span class="text-[9px] font-black text-gray-800 leading-none">{{ Auth::user()->name }}</span>
                                    <span class="text-[8px] text-gray-400 mt-0.5 capitalize font-bold">{{ Auth::user()->role }}</span>
                                </div>
                                <svg class="hidden md:block w-3 h-3 text-gray-400 mr-2 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                             <div x-show="open" @click.away="open = false" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="absolute right-0 mt-4 w-64 bg-white rounded-[2rem] shadow-2xl border border-gray-50 p-3 z-50">
                                <div class="px-5 py-4 border-b border-gray-50 mb-3">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Akun Terhubung</p>
                                    <p class="text-xs font-bold text-gray-800 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-xs font-bold text-gray-600 hover:bg-brand-purple/5 hover:text-brand-purple transition-all">
                                    <div class="w-8 h-8 rounded-lg bg-brand-purple/10 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <span>{{ __('Pengaturan Profil') }}</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-xs font-bold text-red-500 hover:bg-red-50 transition-all">
                                        <div class="w-8 h-8 rounded-lg bg-red-100/50 flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        </div>
                                        <span>{{ __('Keluar Sesi') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>
                @endif

                <!-- Page Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto px-4 md:px-8 pb-32 md:pb-8 {{ $role === 'guru' ? 'pt-24 md:pt-0' : '' }}">
                    <div class="flex flex-col xl:flex-row gap-8 py-6">
                        <!-- Main Central Content -->
                        <div class="flex-1 min-w-0 {{ $hideSidebar ? 'max-w-4xl mx-auto' : '' }}">
                            @if(session('success'))
                                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r-lg mb-6 shadow-sm animate-scale-in" role="alert">
                                    <p class="font-bold">Berhasil</p>
                                    <p>{{ session('success') }}</p>
                                </div>
                            @endif
                            @if(session('error'))
                                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg mb-6 shadow-sm animate-scale-in" role="alert">
                                    <p class="font-bold">Error</p>
                                    <p>{{ session('error') }}</p>
                                </div>
                            @endif
        
                            @if ($errors->any())
                                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg mb-6 shadow-sm animate-scale-in">
                                    <p class="font-bold">Perhatian</p>
                                    <ul class="list-disc pl-5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
 
                            {{ $slot }}
                        </div>
 
                        @if(!$hideSidebar)

                        @endif
                    </div>
                </main>
            </div>

            <!-- Mobile Sidebar Overlay -->
            <div x-show="sidebarOpen" 
                x-transition:enter="transition ease-in-out duration-300 transform"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in-out duration-300 transform"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="fixed inset-y-0 left-0 w-64 bg-white shadow-2xl z-50 md:hidden p-6" x-cloak>
                <div class="flex items-center justify-between mb-10">
                    <div class="w-10 h-10 bg-brand-purple rounded-xl flex items-center justify-center text-white font-bold">A</div>
                    
                    <!-- Mobile Language Switcher -->
                    <div class="flex items-center bg-gray-50 px-2 py-1 rounded-2xl border border-gray-100">
                        <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">ID</a>
                        <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">EN</a>
                    </div>

                    <button @click="sidebarOpen = false" class="text-gray-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                <nav class="space-y-4">
                    <!-- Mobile Links (Simplified version of sidebar) -->
                    @if($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('admin.dashboard') ? 'bg-brand-purple text-white' : 'text-gray-500' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            <span class="font-semibold">{{ __('Dashboard') }}</span>
                        </a>
                        <a href="{{ route('admin.locations.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('admin.locations.*') ? 'bg-brand-orange text-white' : 'text-gray-500' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span class="font-semibold">{{ __('Lokasi GPS') }}</span>
                        </a>
                    @elseif($role === 'guru')
                        <a href="{{ route('guru.dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('guru.dashboard') ? 'bg-brand-orange text-white shadow-lg shadow-brand-orange/20' : 'text-gray-500 hover:bg-brand-orange/10 hover:text-brand-orange transition-all' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            <span class="font-semibold">{{ __('Beranda') }}</span>
                        </a>
                        <a href="{{ route('guru.classes.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('guru.classes.*') ? 'bg-brand-orange text-white shadow-lg shadow-brand-orange/20' : 'text-gray-500 hover:bg-brand-orange/10 hover:text-brand-orange transition-all' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            <span class="font-semibold">{{ __('Kelas Saya') }}</span>
                        </a>
                        <a href="{{ route('guru.history') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('guru.history') ? 'bg-brand-orange text-white shadow-lg shadow-brand-orange/20' : 'text-gray-500 hover:bg-brand-orange/10 hover:text-brand-orange transition-all' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-semibold">{{ __('Riwayat') }}</span>
                        </a>
                        <a href="{{ route('guru.assessments.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('guru.assessments.*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-500 hover:bg-orange-500/10 hover:text-orange-500 transition-all' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                            <span class="font-semibold">{{ __('Evaluasi Sikap') }}</span>
                        </a>
                    @elseif($role === 'siswa')
                        <a href="{{ route('siswa.dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('siswa.dashboard') ? 'bg-brand-purple text-white shadow-lg shadow-brand-purple/20' : 'text-gray-500 hover:bg-brand-purple/10 hover:text-brand-purple transition-all' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            <span class="font-semibold">{{ __('Beranda') }}</span>
                        </a>
                        <a href="{{ route('siswa.scan') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('siswa.scan') ? 'bg-brand-purple text-white shadow-lg shadow-brand-purple/20' : 'text-gray-500 hover:bg-brand-purple/10 hover:text-brand-purple transition-all' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            <span class="font-semibold">{{ __('Scan Presensi') }}</span>
                        </a>
                        <a href="{{ route('siswa.history') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('siswa.history') ? 'bg-brand-purple text-white shadow-lg shadow-brand-purple/20' : 'text-gray-500 hover:bg-brand-purple/10 hover:text-brand-purple transition-all' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                            <span class="font-semibold">{{ __('Riwayat Saya') }}</span>
                        </a>
                        <a href="{{ route('siswa.assessments.report') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('siswa.assessments.report') ? 'bg-brand-purple text-white shadow-lg shadow-brand-purple/20' : 'text-gray-500 hover:bg-brand-purple/10 hover:text-brand-purple transition-all' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            <span class="font-semibold">{{ __('Rapor Sikap') }}</span>
                        </a>
                    @endif

                    <div class="pt-6 mt-6 border-t border-gray-100">
                        <a href="{{ route('profile.edit') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-500 hover:bg-gray-50 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="font-semibold">{{ __('Pengaturan Profil') }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center space-x-4 p-4 rounded-2xl text-red-500 hover:bg-red-50 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                <span class="font-semibold">{{ __('Keluar Aplikasi') }}</span>
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
            <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/20 backdrop-blur-sm z-40 md:hidden" x-cloak></div>

            <!-- Bottom Mobile Navigation -->
            <nav class="md:hidden fixed bottom-6 left-6 right-6 h-20 bg-white/80 backdrop-blur-xl border border-white/20 rounded-[2.5rem] shadow-premium flex items-center justify-around px-4 z-40">
                <a href="{{ $role === 'admin' ? route('admin.dashboard') : ($role === 'guru' ? route('guru.dashboard') : route('siswa.dashboard')) }}" class="p-3 {{ request()->routeIs('*.dashboard') ? 'text-brand-purple' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </a>
                @if($role === 'siswa')
                <a href="{{ route('siswa.scan') }}" class="w-14 h-14 bg-brand-purple rounded-full flex items-center justify-center text-white shadow-lg shadow-brand-purple/30 -mt-10 border-4 border-[#F0F2F5]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                </a>
                @elseif($role === 'guru')
                <a href="{{ route('guru.classes.index') }}" class="p-3 {{ request()->routeIs('guru.classes.*') ? 'text-brand-orange' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </a>
                <a href="{{ route('guru.assessments.index') }}" class="w-14 h-14 bg-orange-500 rounded-full flex items-center justify-center text-white shadow-lg shadow-orange-500/30 -mt-10 border-4 border-[#F0F2F5]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                </a>
                <a href="{{ route('guru.history') }}" class="p-3 {{ request()->routeIs('guru.history') ? 'text-brand-orange' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="p-3 {{ request()->routeIs('profile.edit') ? 'text-brand-purple' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </a>
            </nav>
        </div>
    </body>
</html>
