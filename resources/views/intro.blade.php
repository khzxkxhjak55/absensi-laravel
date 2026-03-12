<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome - Absensi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .blob {
            position: absolute;
            filter: blur(40px);
            z-index: -1;
            opacity: 0.5;
            animation: float 10s infinite ease-in-out;
        }
        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(20px, 20px) rotate(10deg); }
            100% { transform: translate(0, 0) rotate(0deg); }
        }
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Added CSS class for the floating 3D illustration */
        .floating-img {
            animation: floatObject 6s ease-in-out infinite;
        }
        @keyframes floatObject {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        @keyframes scan {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(50%); }
        }
        @keyframes popIn {
            to { transform: scale(1); }
        }
    </style>
</head>
<body class="bg-[#F3F0FF] h-screen flex flex-col items-center justify-center overflow-hidden relative">

    <!-- Background Blobs -->
    <div class="blob w-96 h-96 bg-purple-300 rounded-full -top-20 -left-20"></div>
    <div class="blob w-80 h-80 bg-blue-200 rounded-full bottom-0 -right-10 animation-delay-2000"></div>

    <div class="z-10 text-center w-full max-w-md px-6">
        
        <!-- Language Switcher -->
        <div class="flex justify-center mb-8 fade-in-up">
            <div class="flex items-center bg-white/50 backdrop-blur-md px-2 py-1 rounded-2xl border border-white/30 shadow-sm">
                <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-[#6C5DD3] text-white shadow-lg' : 'text-gray-400 hover:text-[#6C5DD3]' }}">ID</a>
                <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-[#6C5DD3] text-white shadow-lg' : 'text-gray-400 hover:text-[#6C5DD3]' }}">EN</a>
            </div>
        </div>

        <!-- Premium HTML/CSS ID Card Illustration -->
        <div class="relative w-48 h-64 mx-auto mb-10 pt-6 floating-img" style="perspective: 1000px;">
            
            <!-- Card Body -->
            <div class="w-full h-full bg-white/60 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/80 overflow-hidden relative z-10 flex flex-col transform rotate-[-3deg] transition-transform duration-500 hover:rotate-0 hover:scale-105">
                
                <!-- Header / School Colors -->
                <div class="h-16 bg-gradient-to-r from-indigo-600 to-purple-600 relative overflow-hidden">
                    <div class="absolute bottom-0 left-0 w-full h-3 bg-white/20"></div>
                    <div class="p-3 flex justify-between items-center relative z-10">
                        <div class="w-7 h-7 bg-white/30 rounded-full flex justify-center items-center backdrop-blur-sm">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path></svg>
                        </div>
                        <div class="text-white text-right">
                            <div class="text-[8px] font-black uppercase tracking-widest opacity-90">Kartu Pelajar</div>
                            <div class="text-[6px] font-bold opacity-75">High School</div>
                        </div>
                    </div>
                    
                    <!-- Diagonal Cut Effect -->
                    <div class="absolute -bottom-6 -right-6 w-20 h-20 bg-orange-400/80 rounded-full blur-xl mix-blend-overlay opacity-50"></div>
                </div>

                <!-- Student Info -->
                <div class="flex-1 p-4 flex flex-col items-center relative z-10 bg-gradient-to-b from-white/40 to-white/10">
                    <!-- Avatar Profile -->
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-[14px] border-[3px] border-white shadow-md overflow-hidden flex items-center justify-center -mt-8 mb-2 relative group">
                        <!-- Generic Avatar SVG -->
                        <svg class="w-10 h-10 text-indigo-300 mt-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        
                        <!-- Scanning Effect Overlay (Animates) -->
                        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-green-400/30 to-transparent h-[200%] animate-[scan_2s_ease-in-out_infinite]"></div>
                    </div>

                    <!-- Fake Text Lines -->
                    <div class="w-3/4 h-2 bg-gray-200 rounded-full mb-1.5 shadow-inner"></div>
                    <div class="w-1/2 h-1.5 bg-gray-100 rounded-full mb-3 shadow-inner"></div>

                    <div class="w-full space-y-1.5">
                        <div class="flex items-center gap-1.5">
                            <div class="w-3 h-3 rounded box-border border-2 border-indigo-100 bg-indigo-50 flex items-center justify-center"><div class="w-1 h-1 rounded-full bg-indigo-400"></div></div>
                            <div class="flex-1 h-1.5 bg-gray-100 rounded-full"></div>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <div class="w-3 h-3 rounded box-border border-2 border-orange-100 bg-orange-50 flex items-center justify-center"><div class="w-1 h-1 rounded-full bg-orange-400"></div></div>
                            <div class="flex-1 h-1.5 bg-gray-100 rounded-full"></div>
                        </div>
                    </div>

                    <div class="mt-auto w-full pt-2">
                        <!-- Fake Barcode -->
                        <div class="w-full h-6 flex items-center justify-between opacity-50 px-1">
                            <div class="w-1 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-1.5 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-0.5 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-1 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-2 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-0.5 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-1.5 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-0.5 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-1.5 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-0.5 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-1 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-1.5 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-2 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-0.5 h-full bg-gray-800 rounded-sm"></div>
                            <div class="w-1 h-full bg-gray-800 rounded-sm"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Badge -->
                <div class="absolute top-12 right-2 w-7 h-7 bg-green-500 border-2 border-white rounded-full shadow-lg flex items-center justify-center text-white scale-0" style="animation: popIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 1s forwards;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>
            
            <!-- Decorative Floating Elements -->
            <div class="absolute -z-10 -right-6 top-1/2 w-14 h-14 bg-orange-400/20 rounded-xl rotate-12 backdrop-blur-md" style="animation: float 3s ease-in-out infinite;"></div>
            <div class="absolute -z-10 -left-6 bottom-4 w-16 h-16 bg-indigo-500/20 rounded-full backdrop-blur-md" style="animation: float 4s ease-in-out infinite 1s;"></div>
        </div>

        <!-- Title & Text -->
        <div class="mb-10 fade-in-up delay-100">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">{{ __('Absensi.') }}</h1>
            <p class="text-gray-500 text-lg">{{ __('Kelola kehadiran semudah mengedipkan mata.') }}</p>
        </div>

        <!-- Action Button -->
        <div class="fade-in-up delay-200">
             <a href="{{ route('welcome') }}" class="block w-full bg-[#6C5DD3] hover:bg-[#5a4cb5] text-white font-bold py-4 rounded-2xl shadow-lg shadow-indigo-500/30 transition-all transform hover:scale-[1.02] active:scale-95 text-lg">
                {{ __('Get Started') }}
            </a>
            
            <p class="mt-6 text-sm text-gray-400">
                {{ __('Sudah punya akun?') }} <a href="{{ route('login') }}" class="text-[#6C5DD3] font-semibold hover:underline">{{ __('Masuk') }}</a>
            </p>
        </div>

    </div>

</body>
</html>
