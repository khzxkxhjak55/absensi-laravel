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

        /* CSS Robot Character */
        .robot-container {
            width: 200px;
            height: 300px;
            position: relative;
            margin: 0 auto;
        }
        .head {
            width: 120px;
            height: 100px;
            background: #E0E7FF; /* Indigo 100 */
            border-radius: 40px 40px 20px 20px;
            position: absolute;
            top: 20px;
            left: 40px;
            border: 4px solid #4338CA; /* Indigo 700 */
            z-index: 2;
            overflow: hidden;
        }
        .face {
            width: 80%;
            height: 60%;
            background: #4338CA;
            border-radius: 20px;
            position: absolute;
            top: 20px;
            left: 10%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        .eye {
            width: 12px;
            height: 12px;
            background: #fff;
            border-radius: 50%;
            animation: blink 4s infinite;
        }
        @keyframes blink {
            90% { transform: scaleY(1); }
            95% { transform: scaleY(0.1); }
            100% { transform: scaleY(1); }
        }
        .body {
            width: 140px;
            height: 160px;
            background: #C7D2FE; /* Indigo 200 */
            border-radius: 30px;
            position: absolute;
            top: 110px;
            left: 30px;
            border: 4px solid #4338CA;
            z-index: 1;
        }
        .arm-l, .arm-r {
            width: 30px;
            height: 100px;
            background: #E0E7FF;
            border: 4px solid #4338CA;
            border-radius: 15px;
            position: absolute;
            top: 130px;
        }
        .arm-l { left: -10px; transform: rotate(10deg); }
        .arm-r { right: -10px; transform: rotate(-10deg); }
        .antenna {
            width: 8px;
            height: 30px;
            background: #4338CA;
            position: absolute;
            top: -10px;
            left: 96px;
            z-index: 0;
        }
        .antenna::after {
            content: '';
            width: 16px;
            height: 16px;
            background: #EF4444;
            border-radius: 50%;
            position: absolute;
            top: -16px;
            left: -4px;
            border: 2px solid #4338CA;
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

        <!-- Animated Character -->
        <div class="robot-container fade-in-up mb-8">
            <div class="antenna"></div>
            <div class="head">
                <div class="face">
                    <div class="eye"></div>
                    <div class="eye"></div>
                </div>
            </div>
            <div class="arm-l"></div>
            <div class="body"></div>
            <div class="arm-r"></div>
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
