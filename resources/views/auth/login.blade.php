<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Absensi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-[#F3F0FF] min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-white rounded-[40px] shadow-2xl overflow-hidden p-8 relative">


        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <a href="{{ url('/') }}" class="text-gray-400 hover:text-gray-600 text-sm inline-block">&larr; {{ __('Kembali') }}</a>
                
                <!-- Language Switcher -->
                <div class="flex items-center bg-gray-50 px-2 py-1 rounded-2xl border border-gray-100">
                    <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-[#6C5DD3] text-white shadow-lg' : 'text-gray-400 hover:text-[#6C5DD3]' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-[#6C5DD3] text-white shadow-lg' : 'text-gray-400 hover:text-[#6C5DD3]' }}">EN</a>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">{{ __($title ?? 'Selamat Datang') }}</h1>
            <p class="text-gray-400 text-sm">{{ __('Masuk untuk melanjutkan aktivitas-mu.') }}</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        @if(session('error'))
            <div class="mb-4 font-medium text-sm text-red-600 bg-red-50 p-3 rounded-xl border border-red-100 italic">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
            @csrf
            
            @if(isset($role))
                <input type="hidden" name="role" value="{{ $role }}">
            @endif

            <div>
                <label for="username" class="block text-sm font-medium text-gray-600 mb-1">{{ __('Username / NISN / NIP') }}</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus 
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-100 focus:border-[#6C5DD3] focus:ring-2 focus:ring-[#6C5DD3]/20 outline-none transition-all text-gray-700 placeholder-gray-300"
                    placeholder="Masukkan NISN atau NIP">
                <x-input-error :messages="$errors->get('username')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-600 mb-1">{{ __('Kata Sandi') }}</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-100 focus:border-[#6C5DD3] focus:ring-2 focus:ring-[#6C5DD3]/20 outline-none transition-all text-gray-700 placeholder-gray-300"
                    placeholder="••••••••">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-[#6C5DD3] shadow-sm focus:ring-[#6C5DD3]">
                    <span class="ml-2 text-sm text-gray-500">{{ __('Ingat saya') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-[#6C5DD3] hover:underline" href="{{ route('password.request') }}">
                        {{ __('Lupa password?') }}
                    </a>
                @endif
            </div>

            <button type="submit" class="w-full bg-[#6C5DD3] hover:bg-[#5a4cb5] text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-500/30 transition-all transform hover:scale-[1.02] active:scale-95">
                {{ __('Masuk Sekarang') }}
            </button>
        </form>

        <div class="mt-8 text-center text-[10px]">
            <p class="text-gray-400">© {{ date('Y') }} {{ config('app.name') }}. Secure Login.</p>
        </div>
    </div>

</body>
</html>
