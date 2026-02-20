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
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div class="flex flex-col items-center">
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>

                <!-- Language Switcher -->
                <div class="mt-4 flex items-center bg-white px-2 py-1 rounded-2xl border border-gray-100 shadow-sm">
                    <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-[#6C5DD3] text-white' : 'text-gray-400 hover:text-[#6C5DD3]' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-[#6C5DD3] text-white' : 'text-gray-400 hover:text-[#6C5DD3]' }}">EN</a>
                </div>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
