<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Peran - Absensi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-[#F3F0FF] min-h-screen flex flex-col items-center justify-center p-6">

    <div class="w-full max-w-4xl">
        <div class="flex justify-center mb-12">
            <!-- Language Switcher -->
            <div class="flex items-center bg-white px-2 py-1 rounded-2xl border border-gray-100 shadow-sm">
                <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-[#6C5DD3] text-white shadow-lg' : 'text-gray-400 hover:text-[#6C5DD3]' }}">ID</a>
                <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-[#6C5DD3] text-white shadow-lg' : 'text-gray-400 hover:text-[#6C5DD3]' }}">EN</a>
            </div>
        </div>

        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ __('Siapa yang Masuk?') }}</h1>
            <p class="text-gray-500">{{ __('Pilih peran Anda untuk melanjutkan.') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Siswa Card -->
            <a href="{{ route('login.role', ['role' => 'siswa']) }}" class="group relative bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border-2 border-transparent hover:border-[#6C5DD3] transform hover:-translate-y-1">
                <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                </div>
                <div class="mt-8 text-center">
                    <h3 class="text-xl font-bold text-gray-800 mb-1">{{ __('Siswa') }}</h3>
                    <p class="text-sm text-gray-400">{{ __('Cek absensi & riwayat') }}</p>
                </div>
            </a>

            <!-- Guru Card -->
            <a href="{{ route('login.role', ['role' => 'guru']) }}" class="group relative bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border-2 border-transparent hover:border-[#6C5DD3] transform hover:-translate-y-1">
                <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform text-orange-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="mt-8 text-center">
                    <h3 class="text-xl font-bold text-gray-800 mb-1">{{ __('Guru') }}</h3>
                    <p class="text-sm text-gray-400">{{ __('Kelola kelas & sesi') }}</p>
                </div>
            </a>

            <!-- Admin Card -->
            <a href="{{ route('login.role', ['role' => 'admin']) }}" class="group relative bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border-2 border-transparent hover:border-[#6C5DD3] transform hover:-translate-y-1">
                <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform text-purple-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div class="mt-8 text-center">
                    <h3 class="text-xl font-bold text-gray-800 mb-1">{{ __('Admin') }}</h3>
                    <p class="text-sm text-gray-400">{{ __('Pengaturan sistem') }}</p>
                </div>
            </a>
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('intro') }}" class="text-gray-400 hover:text-[#6C5DD3] text-sm font-medium transition-colors">
                &larr; {{ __('Kembali ke Intro') }}
            </a>
        </div>
    </div>

</body>
</html>
