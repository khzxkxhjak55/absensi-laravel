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
                            '4xl': '2rem',
                            '5xl': '2.5rem',
                        },
                        boxShadow: {
                            'premium': '0 20px 50px rgba(0,0,0,0.03)',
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
            .shadow-premium { box-shadow: 0 20px 50px rgba(108, 93, 211, 0.05); }
            .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
            .active-pill { position: relative; }
            .active-pill::after { content: ''; position: absolute; bottom: -8px; left: 50%; transform: translateX(-50%); width: 4px; height: 4px; border-radius: 50%; background-color: #6C5DD3; }
            
            @keyframes slideUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-slide-up { animation: slideUp 0.5s ease-out forwards; }
            
            /* Custom scrollbar */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #CBD5E0; }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#F0F2F5] text-gray-900 scroll-smooth">
        <div class="flex h-screen overflow-hidden bg-[#F0F2F5]" x-data="{ sidebarOpen: false }">
            
            <!-- Narrow Sidebar (Dock) -->
            <aside class="w-24 bg-white hidden md:flex flex-col items-center py-8 shadow-premium z-30 transition-all duration-300">
                <div class="mb-10">
                    <a href="{{ route('dashboard') }}" class="group flex flex-col items-center">
                        <div class="w-14 h-14 bg-gradient-to-tr from-brand-purple to-brand-blue rounded-3xl flex items-center justify-center shadow-lg shadow-brand-purple/20 transform group-hover:rotate-12 transition-all duration-500">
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
                    @elseif($role === 'siswa')
                        <a href="{{ route('siswa.dashboard') }}" aria-label="{{ __('Dashboard') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('siswa.dashboard') ? 'bg-brand-purple text-white shadow-lg' : 'text-gray-400 hover:bg-brand-purple/10 hover:text-brand-purple' }}" title="{{ __('Beranda') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </a>
                        <a href="{{ route('siswa.scan') }}" aria-label="{{ __('Scan') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('siswa.scan') ? 'bg-brand-purple text-white shadow-lg' : 'text-gray-400 hover:bg-brand-purple/10 hover:text-brand-purple' }}" title="{{ __('Scan Presensi') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        </a>
                        <a href="{{ route('siswa.history') }}" aria-label="{{ __('History') }}" class="p-4 rounded-2xl transition-all duration-200 group {{ request()->routeIs('siswa.history') ? 'bg-brand-purple text-white shadow-lg' : 'text-gray-400 hover:bg-brand-purple/10 hover:text-brand-purple' }}" title="{{ __('Riwayat Saya') }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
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
                    @endif
                </nav>

                <div class="mt-auto flex flex-col space-y-4">
                    <a href="{{ route('profile.edit') }}" aria-label="{{ __('Settings') }}" class="p-4 {{ request()->routeIs('profile.edit') ? 'text-brand-purple bg-brand-purple/10 rounded-2xl' : 'text-gray-400 hover:text-brand-purple hover:bg-brand-purple/15' }} transition-colors" title="{{ __('Akun Saya') }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </a>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                
                <!-- Top Header -->
                <header class="h-20 flex items-center justify-between px-4 md:px-8 bg-[#F0F2F5]/80 backdrop-blur-md sticky top-0 z-20">
                    <div class="flex items-center space-x-4">
                        <button @click="sidebarOpen = true" class="md:hidden p-2 text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        
                        <!-- Page Tabs (Sub-nav) -->
                        <div class="hidden md:flex items-center bg-white/50 p-1 rounded-2xl border border-white shadow-sm overflow-hidden min-w-[300px]">
                            @if($role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex-1 px-4 py-2 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Ringkasan') }}</a>
                                <a href="{{ route('admin.report') }}" class="flex-1 px-4 py-2 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('admin.report') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Aktivitas') }}</a>
                                <a href="{{ route('admin.users.index') }}" class="flex-1 px-4 py-2 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('admin.users.*') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Manajer') }}</a>
                            @elseif($role === 'guru')
                                <a href="{{ route('guru.dashboard') }}" class="flex-1 px-4 py-2 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('guru.dashboard') ? 'bg-brand-orange text-white shadow-sm' : 'text-gray-400 hover:text-brand-orange' }}">{{ __('Overview') }}</a>
                                <a href="{{ route('guru.classes.index') }}" class="flex-1 px-4 py-2 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('guru.classes.*') ? 'bg-brand-orange text-white shadow-sm' : 'text-gray-400 hover:text-brand-orange' }}">{{ __('Kelas') }}</a>
                                <a href="{{ route('guru.history') }}" class="flex-1 px-4 py-2 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('guru.history') ? 'bg-brand-orange text-white shadow-sm' : 'text-gray-400 hover:text-brand-orange' }}">{{ __('Riwayat') }}</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="flex-1 px-4 py-2 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('dashboard') || request()->routeIs('siswa.dashboard') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Overview') }}</a>
                                <a href="{{ route('siswa.history') }}" class="flex-1 px-4 py-2 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('siswa.history') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Riwayat') }}</a>
                                <a href="{{ route('profile.edit') }}" class="flex-1 px-4 py-2 rounded-xl text-center text-[10px] font-black uppercase tracking-widest transition-all {{ request()->routeIs('profile.edit') ? 'bg-brand-purple text-white shadow-sm' : 'text-gray-400 hover:text-brand-purple' }}">{{ __('Profil') }}</a>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center space-x-6">
                        <!-- Language Switcher -->
                        <div class="hidden sm:flex items-center bg-white px-2 py-1 rounded-2xl shadow-premium border border-white mr-4">
                            <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-brand-purple text-white' : 'text-gray-400 hover:text-brand-purple' }}">ID</a>
                            <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-brand-purple text-white' : 'text-gray-400 hover:text-brand-purple' }}">EN</a>
                        </div>

                        <!-- Search Bar -->
                        <div class="hidden lg:flex items-center">
                            @php
                                $searchRoute = $role === 'admin' ? route('admin.users.index') : '#';
                                $placeholder = $role === 'admin' ? 'Cari pengguna...' : 'Search...';
                            @endphp
                            <form action="{{ $searchRoute }}" method="GET" class="flex items-center bg-white px-4 py-2 rounded-2xl shadow-premium border border-transparent focus-within:border-brand-purple/30 group transition-all">
                                <svg class="w-5 h-5 text-gray-400 group-focus-within:text-brand-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <input type="text" name="search" placeholder="{{ $placeholder }}" class="border-none focus:ring-0 text-sm bg-transparent ml-2 w-48" value="{{ request('search') }}">
                            </form>
                        </div>

                        <!-- User Profile Wrapper -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-3 bg-white p-1 pr-4 rounded-full shadow-premium border border-white hover:border-brand-purple/20 transition-all focus:outline-none">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center bg-brand-orange text-white font-bold overflow-hidden shadow-sm">
                                    @if(Auth::user()->avatar)
                                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    @endif
                                </div>
                                <div class="hidden sm:flex flex-col text-left">
                                    <span class="text-xs font-bold text-gray-800 leading-none">{{ Auth::user()->name }}</span>
                                    <span class="text-[10px] text-gray-400 mt-1 capitalize">{{ Auth::user()->role }}</span>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>

                            <!-- Dropdown -->
                            <div x-show="open" @click.away="open = false" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                class="absolute right-0 mt-3 w-56 bg-white rounded-3xl shadow-2xl border border-gray-50 p-2 z-50">
                                <div class="px-4 py-3 border-b border-gray-50 mb-2">
                                    <p class="text-xs text-gray-400">Signed in as</p>
                                    <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                     <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl text-sm text-gray-600 hover:bg-brand-purple/10 hover:text-brand-purple transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <span>{{ __('Profile Settings') }}</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-2xl text-sm text-red-500 hover:bg-red-50 transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        <span>{{ __('Sign Out') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto px-4 md:px-8 pb-32 md:pb-8">
                     @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r-lg mb-6 shadow-sm" role="alert">
                            <p class="font-bold">Berhasil</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg mb-6 shadow-sm" role="alert">
                            <p class="font-bold">Error</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif
 
                    @if ($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg mb-6 shadow-sm">
                             <p class="font-bold">Perhatian</p>
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot }}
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
                    @elseif($role === 'guru')
                        <a href="{{ route('guru.dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('guru.dashboard') ? 'bg-brand-orange text-white' : 'text-gray-500' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            <span class="font-semibold">{{ __('Dashboard') }}</span>
                        </a>
                        <a href="{{ route('guru.classes.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('guru.classes.*') ? 'bg-brand-orange text-white' : 'text-gray-500' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            <span class="font-semibold">{{ __('Kelas Saya') }}</span>
                        </a>
                        <a href="{{ route('guru.history') }}" class="flex items-center space-x-4 p-4 rounded-2xl {{ request()->routeIs('guru.history') ? 'bg-brand-orange text-white' : 'text-gray-500' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-semibold">{{ __('Riwayat') }}</span>
                        </a>
                    @endif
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
                <a href="{{ route('guru.classes.index') }}" class="w-14 h-14 bg-brand-orange rounded-full flex items-center justify-center text-white shadow-lg shadow-brand-orange/30 -mt-10 border-4 border-[#F0F2F5]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="p-3 {{ request()->routeIs('profile.edit') ? 'text-brand-purple' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </a>
            </nav>
        </div>
    </body>
</html>
