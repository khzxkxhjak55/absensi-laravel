<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Scan QR Kehadiran
        </h2>
    </x-slot>

    <div class="animate-slide-up max-w-2xl mx-auto space-y-8">
        <!-- Header -->
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-purple/10 backdrop-blur-md rounded-full mb-6 border border-brand-purple/20">
                <span class="flex h-2 w-2 rounded-full bg-brand-purple animate-ping mr-3"></span>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-brand-purple">
                    Ready to Scan
                </span>
            </div>
            <h2 class="text-3xl md:text-4xl font-black text-gray-800 tracking-tighter leading-none mb-3">Presensi QR Code</h2>
            <p class="text-[11px] text-gray-400 font-bold max-w-xs mx-auto">Arahkan kamera Anda ke QR Code yang ditampilkan oleh Guru untuk mencatat kehadiran.</p>
        </div>

        <!-- Cyber Scan Container -->
        <div class="relative group">
            <div class="bg-white/90 backdrop-blur-xl rounded-[3rem] p-6 md:p-10 shadow-premium border border-white relative z-10 overflow-hidden">
                <!-- Camera Status Badge -->
                <div id="camera-status" class="mb-8 flex flex-col items-center gap-4">
                    <div class="inline-flex items-center px-5 py-2.5 bg-indigo-50 text-brand-purple rounded-2xl text-[10px] font-black uppercase tracking-widest border border-indigo-100 shadow-sm">
                        <svg class="animate-spin h-3.5 w-3.5 mr-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Sinkronisasi Kamera...
                    </div>
                    <button onclick="playBeep()" class="px-4 py-2 bg-white text-indigo-600 rounded-xl text-[9px] font-black uppercase tracking-[0.2em] hover:bg-indigo-50 transition-all border border-indigo-100 flex items-center shadow-sm active:scale-95">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path></svg>
                        Test Beep
                    </button>
                </div>

                <!-- Reader High-Tech Interface -->
                <div class="relative rounded-[2.5rem] overflow-hidden bg-gray-900 shadow-2xl border-[12px] border-white max-w-sm mx-auto group/scanner">
                    <div id="reader" class="w-full h-full aspect-square"></div>
                    
                    <!-- Cyber Decorations -->
                    <div class="absolute inset-0 pointer-events-none">
                        <!-- Corner Accents -->
                        <div class="absolute top-6 left-6 w-10 h-10 border-t-4 border-l-4 border-brand-purple rounded-tl-xl opacity-60 group-hover/scanner:opacity-100 transition-all"></div>
                        <div class="absolute top-6 right-6 w-10 h-10 border-t-4 border-r-4 border-brand-purple rounded-tr-xl opacity-60 group-hover/scanner:opacity-100 transition-all"></div>
                        <div class="absolute bottom-6 left-6 w-10 h-10 border-b-4 border-l-4 border-brand-purple rounded-bl-xl opacity-60 group-hover/scanner:opacity-100 transition-all"></div>
                        <div class="absolute bottom-6 right-6 w-10 h-10 border-b-4 border-r-4 border-brand-purple rounded-br-xl opacity-60 group-hover/scanner:opacity-100 transition-all"></div>
                        
                        <!-- HUD Vignette -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/20"></div>
                        <div class="absolute inset-x-8 top-1/2 h-[1px] bg-brand-purple/20"></div>
                        <div class="absolute inset-y-8 left-1/2 w-[1px] bg-brand-purple/20"></div>

                        <!-- Scanning horizontal line -->
                        <div class="absolute left-0 right-0 top-0 h-1.5 bg-brand-purple shadow-[0_0_20px_rgba(108,93,211,0.8)] animate-scan z-20"></div>
                    </div>
                </div>

                <!-- Modern Instructions -->
                <div class="mt-10 grid grid-cols-3 gap-6">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-brand-purple mb-2 shadow-sm border border-indigo-100 transition-transform group-hover:scale-110">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                        </div>
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-widest text-center">Bright Light</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-brand-purple mb-2 shadow-sm border border-indigo-100 transition-transform group-hover:scale-110" style="transition-delay: 0.1s">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                        </div>
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-widest text-center">Steady Hand</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-brand-purple mb-2 shadow-sm border border-indigo-100 transition-transform group-hover:scale-110" style="transition-delay: 0.2s">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.143-7.857L1 12l7.714-2.143L11 3z"></path></svg>
                        </div>
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-widest text-center">Focus Center</p>
                    </div>
                </div>
            </div>
            
            <!-- Floating Background Blobs -->
            <div class="absolute top-1/2 left-0 w-64 h-64 bg-brand-purple/5 blur-[100px] rounded-full -z-10 animate-pulse"></div>
            <div class="absolute top-1/4 right-0 w-48 h-48 bg-brand-blue/5 blur-[80px] rounded-full -z-10 animate-pulse" style="animation-delay: 1s"></div>
        </div>

        <!-- File Upload Fallback -->
        <div id="file-fallback" class="hidden animate-slide-up">
            <div class="bg-indigo-50 rounded-[2.5rem] p-8 border border-indigo-100 text-center shadow-inner">
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-brand-purple shadow-sm mx-auto mb-4 border border-indigo-50">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <h4 class="text-lg font-black text-indigo-800 mb-2 leading-none">Ops, Gunakan Foto Saja</h4>
                <p class="text-[11px] text-indigo-600/70 font-bold leading-relaxed mb-6 max-w-xs mx-auto">Jika kamera bermasalah, ambil foto QR Code secara manual atau pilih dari galeri.</p>
                
                <label for="qr-file-input" class="inline-flex items-center px-8 py-4 bg-brand-purple text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] cursor-pointer hover:bg-brand-purple/90 transition-all shadow-xl shadow-brand-purple/30 transform active:scale-95">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                    Pilih Foto QR
                </label>
                <input type="file" id="qr-file-input" accept="image/*" class="hidden" onchange="handleFileSelect(event)">
            </div>
        </div>

        <!-- Alert Container -->
        <div id="alert-container" class="fixed top-8 left-1/2 -translate-x-1/2 z-50 w-full max-w-sm px-4"></div>

        <!-- HTTPS Warning -->
        <div id="https-warning" class="mt-6 hidden">
            <div class="bg-amber-50 rounded-3xl p-6 border border-amber-100">
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-amber-500 shadow-sm shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-amber-800 mb-1">Mode Testing (Non-HTTPS)</h4>
                        <p class="text-xs text-amber-600 leading-relaxed mb-4">Browser HP memblokir kamera di link HTTP. Silakan gunakan tombol di bawah untuk mengambil foto QR Code secara manual.</p>
                        <div class="flex flex-wrap gap-2">
                            <label for="qr-file-input-alt" class="px-5 py-2 bg-amber-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest cursor-pointer hover:bg-amber-700 transition-all shadow-lg shadow-amber-600/20">
                                📸 Ambil Foto QR
                            </label>
                            <input type="file" id="qr-file-input-alt" accept="image/*" class="hidden" onchange="handleFileSelect(event)">
                            <button onclick="togglePermissionGuide()" class="px-5 py-2 bg-white text-amber-600 border border-amber-200 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-amber-50 transition-all">Panduan Ngrok</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Troubleshooting -->
        <div id="troubleshooting" class="mt-6 hidden">
            <div class="bg-red-50 rounded-3xl p-6 border border-red-100">
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-red-500 shadow-sm shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-red-800 mb-1">Akses Kamera Gagal</h4>
                        <p id="error-message-text" class="text-xs text-red-600 leading-relaxed mb-4">Pastikan Anda telah memberikan izin akses kamera pada browser ini.</p>
                        
                        <div class="flex flex-wrap gap-2">
                            <button onclick="retryCamera()" class="px-5 py-2 bg-red-500 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 transition-all shadow-lg shadow-red-500/20">Coba Lagi</button>
                            <button onclick="togglePermissionGuide()" class="px-5 py-2 bg-white text-red-500 border border-red-200 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-50 transition-all">Panduan Izin</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Permission Guide (Initially Hidden) -->
        <div id="permission-guide" class="mt-6 hidden animate-slide-up">
            <div class="bg-white rounded-[2rem] p-6 shadow-premium border border-gray-100">
                <h4 class="text-sm font-black text-gray-800 mb-4 flex items-center">
                    <span class="w-8 h-8 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-500 mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </span>
                    Cara Mengizinkan Kamera
                </h4>
                
                <div class="space-y-4">
                    <!-- Chrome Android -->
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                        <p class="text-[10px] font-black text-indigo-600 uppercase mb-2">Google Chrome (Android)</p>
                        <ol class="text-xs text-gray-600 space-y-2 list-decimal ml-4">
                            <li>Klik ikon <b>tiga titik</b> di pojok kanan atas.</li>
                            <li>Pilih <b>Setelan</b> > <b>Setelan Situs</b>.</li>
                            <li>Pilih <b>Kamera</b> dan pastikan statusnya <b>Diizinkan</b>.</li>
                        </ol>
                    </div>

                    <!-- Development/Testing Bypass -->
                    <div class="p-4 bg-amber-50 rounded-2xl border border-amber-100">
                        <p class="text-[10px] font-black text-amber-600 uppercase mb-2">Mode Developer (Testing HP)</p>
                        <p class="text-[10px] text-amber-700 leading-relaxed mb-2">Cara terbaik tes di HP adalah menggunakan <b>ngrok</b> untuk mendapatkan HTTPS gratis:</p>
                        <ol class="text-[10px] text-amber-600 space-y-1 list-decimal ml-4">
                            <li>Install <a href="https://ngrok.com" target="_blank" class="underline font-bold">ngrok</a> di laptop.</li>
                            <li>Jalankan: <code>ngrok http 8000</code></li>
                            <li>Buka link <b>https://...ngrok-free.app</b> tersebut di HP Anda.</li>
                        </ol>
                        <p class="text-[10px] text-amber-700 mt-2 font-bold italic">Kamera akan terbuka otomatis jika menggunakan link HTTPS Ngrok!</p>
                    </div>

                    <!-- Safari iOS -->
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                        <p class="text-[10px] font-black text-indigo-600 uppercase mb-2">Safari (iPhone/iOS)</p>
                        <p class="text-[10px] text-red-500 mb-2 font-bold uppercase tracking-tight">Peringatan: Safari WAJIB menggunakan HTTPS!</p>
                        <ol class="text-xs text-gray-600 space-y-2 list-decimal ml-4">
                            <li>Klik ikon <b>'AA'</b> di sebelah kiri kolom alamat.</li>
                            <li>Pilih <b>Pengaturan Situs Web</b>.</li>
                            <li>Cari <b>Kamera</b> dan ubah menjadi <b>Izinkan</b>.</li>
                            <li>Refresh/Muat ulang halaman ini.</li>
                        </ol>
                    </div>
                </div>

                <button onclick="togglePermissionGuide()" class="w-full mt-4 py-3 bg-gray-100 text-gray-400 rounded-2xl text-[10px] font-black uppercase tracking-widest">Tutup Panduan</button>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" type="text/javascript"></script>
    <script>
        let html5Qrcode = null;
        let scannerStarted = false;
        let currentCameraId = null;
        let audioCtx = null;

        function playBeep() {
            try {
                if (!audioCtx) {
                    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                
                if (audioCtx.state === 'suspended') {
                    audioCtx.resume();
                }
                
                const oscillator = audioCtx.createOscillator();
                const gain = audioCtx.createGain();

                // 'square' gives that extremely sharp "TIIT" bite
                oscillator.type = 'square';
                oscillator.frequency.setValueAtTime(2800, audioCtx.currentTime); // Even sharper TIIT
                
                gain.gain.setValueAtTime(0, audioCtx.currentTime);
                // Instant peak volume
                gain.gain.linearRampToValueAtTime(1.0, audioCtx.currentTime + 0.005);
                // Very abrupt "TIIT" fade
                gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.12);

                oscillator.connect(gain);
                gain.connect(audioCtx.destination);

                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.12); // Short aggressive "TIIT" sound
            } catch (e) {
                console.warn("Audio beep failed:", e);
            }
        }

        // Global unlock for AudioContext on mobile
        ['click', 'touchstart', 'mousedown'].forEach(event => {
            document.addEventListener(event, function() {
                if (!audioCtx) {
                    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                if (audioCtx.state === 'suspended') {
                    audioCtx.resume();
                }
            }, { once: true });
        });

        function showAlert(message, type = 'info') {
            const alertContainer = document.getElementById('alert-container');
            const alertColors = {
                'success': 'bg-green-100 border-green-400 text-green-700',
                'error': 'bg-red-100 border-red-400 text-red-700',
                'warning': 'bg-yellow-100 border-yellow-400 text-yellow-700',
                'info': 'bg-blue-100 border-blue-400 text-blue-700'
            };
            
            const alert = document.createElement('div');
            alert.className = `${alertColors[type]} border-l-4 p-4 mb-4`;
            alert.innerHTML = `
                <div class="flex justify-between items-center">
                    <p>${message}</p>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-xl font-bold">&times;</button>
                </div>
            `;
            alertContainer.appendChild(alert);
            
            // Auto remove after 5 seconds
            setTimeout(() => alert.remove(), 5000);
        }

        function updateCameraStatus(message, isError = false) {
            const statusDiv = document.getElementById('camera-status');
            if (message === null) {
                statusDiv.classList.add('hidden');
                return;
            }
            
            statusDiv.classList.remove('hidden');
            const colorClass = isError ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800';
            const icon = isError ? 
                '<svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>' :
                '<svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>';
            
            statusDiv.innerHTML = `
                <div class="inline-flex items-center px-4 py-2 ${colorClass} rounded-lg">
                    ${icon}
                    ${message}
                </div>
            `;
        }

        function onScanSuccess(decodedText, decodedResult) {
            console.log(`Code matched = ${decodedText}`, decodedResult);
            
            // Play beep sound immediately
            playBeep();
            
            // Stop scanning
            if (html5Qrcode && scannerStarted) {
                html5Qrcode.stop().then(() => {
                    scannerStarted = false;
                }).catch(err => console.log('Stop error:', err));
            }
            
            // Show success message
            showAlert('✅ QR Code berhasil dipindai! Mengoptimalkan GPS...', 'info');
            updateCameraStatus('Mengecek Lokasi Anda...', false);
            
            // Persistent Device ID
            let deviceId = localStorage.getItem('device_id');
            if (!deviceId) {
                deviceId = crypto.randomUUID();
                localStorage.setItem('device_id', deviceId);
            }

            // GET GPS FIRST before redirect
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        updateCameraStatus('✓ Lokasi Didapat', false);
                        showAlert('Geolokasi berhasil. Meneruskan...', 'success');
                        
                        try {
                            const finalUrl = new URL(decodedText);
                            finalUrl.searchParams.append('device_id', deviceId);
                            finalUrl.searchParams.append('lat', position.coords.latitude);
                            finalUrl.searchParams.append('lng', position.coords.longitude);
                            finalUrl.searchParams.append('accuracy', position.coords.accuracy);
                            finalUrl.searchParams.append('gps_time', position.timestamp || Date.now());
                            window.location.href = finalUrl.toString();
                        } catch (e) {
                            // Fallback for non-URL QR codes
                            window.location.href = decodedText;
                        }
                    },
                    function(error) {
                        console.error('GPS Error:', error);
                        showAlert('Gagal mendapatkan lokasi GPS. Pastikan GPS HP Anda aktif!', 'error');
                        updateCameraStatus('✗ GPS Tidak Ditemukan', true);
                        
                        // Fallback (opsional: bisa diarahkan, tapi sistem akan menolak jika lat/lng kosong dan tidak ngrok)
                        try {
                            const finalUrl = new URL(decodedText);
                            finalUrl.searchParams.append('device_id', deviceId);
                            window.location.href = finalUrl.toString();
                        } catch (e) {
                            window.location.href = decodedText;
                        }
                    },
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            } else {
                showAlert('Browser Anda tidak mendukung fitur GPS.', 'error');
                updateCameraStatus('✗ GPS Tidak Didukung', true);
                
                // Fallback
                try {
                    const finalUrl = new URL(decodedText);
                    finalUrl.searchParams.append('device_id', deviceId);
                    window.location.href = finalUrl.toString();
                } catch (e) {
                    window.location.href = decodedText;
                }
            }
        }

        function onScanFailure(error) {
            // Silently ignore scan failures (this is normal when no QR code is in view)
            // console.warn(`Code scan error = ${error}`);
        }

        function bypassHttpsAndStart() {
            document.getElementById('https-warning').classList.add('hidden');
            document.getElementById('troubleshooting').classList.add('hidden');
            updateCameraStatus('Mencoba memulai dalam mode HTTP...', false);
            setTimeout(() => {
                startScanner(true);
            }, 500);
        }

        async function startScanner(forceFallback = false) {
            try {
                // Initial security check
                if (!window.isSecureContext && !forceFallback && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
                    throw { name: 'SecurityError', message: 'HTTPS Required' };
                }

                updateCameraStatus('Mencari kamera...', false);
                
                // Initialize Html5Qrcode
                html5Qrcode = new Html5Qrcode("reader");
                
                // Get available cameras
                const devices = await Html5Qrcode.getCameras();
                
                if (!devices || devices.length === 0) {
                    throw new Error('Tidak ada kamera yang ditemukan');
                }
                
                console.log('Available cameras:', devices);
                
                // Prefer back camera on mobile, any camera on desktop
                let selectedCamera = devices[0];
                
                // Try to find back camera (for mobile)
                const backCamera = devices.find(device => 
                    device.label.toLowerCase().includes('back') || 
                    device.label.toLowerCase().includes('rear') ||
                    device.label.toLowerCase().includes('environment')
                );
                
                if (backCamera) {
                    selectedCamera = backCamera;
                    console.log('Using back camera:', backCamera.label);
                } else {
                    console.log('Using camera:', selectedCamera.label);
                }
                
                currentCameraId = selectedCamera.id;
                
                updateCameraStatus('Meminta izin kamera...', false);
                
                // Start scanning with relaxed constraints
                const config = {
                    fps: 10,
                    qrbox: { width: 250, height: 250 },
                    aspectRatio: 1.0,
                    // Relaxed video constraints for better compatibility
                    videoConstraints: {
                        facingMode: { ideal: "environment" },
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    }
                };
                
                await html5Qrcode.start(
                    currentCameraId,
                    config,
                    onScanSuccess,
                    onScanFailure
                );
                
                scannerStarted = true;
                updateCameraStatus('✓ Kamera aktif - Arahkan ke QR Code', false);
                document.getElementById('troubleshooting').classList.add('hidden');
                console.log('Scanner started successfully');
                
            } catch (error) {
                handleCameraError(error);
            }
        }

        function handleCameraError(error) {
            console.error('Camera error:', error);
            scannerStarted = false;
            
            let errorMessage = '';
            const errorTextElement = document.getElementById('error-message-text');
            
            // Show file fallback for ANY camera error as a last resort
            document.getElementById('file-fallback').classList.remove('hidden');
            
            if (!window.isSecureContext) {
                errorMessage = 'Kamera diblokir browser karena bukan HTTPS (Koneksi Tidak Aman).';
                document.getElementById('https-warning').classList.remove('hidden');
            } else if (error.name === 'NotAllowedError' || error.message.includes('Permission') || error.message.includes('permission')) {
                errorMessage = 'Izin kamera ditolak. Perangkat membutuhkan izin Anda untuk memindai QR Code.';
                document.getElementById('permission-guide').classList.remove('hidden');
            } else if (error.name === 'NotFoundError' || error.message.includes('NotFoundError')) {
                errorMessage = 'Kamera tidak ditemukan atau kabel dicabut.';
            } else if (error.name === 'NotReadableError' || error.message.includes('NotReadableError')) {
                errorMessage = 'Kamera sedang "In Use" (digunakan aplikasi lain). Tutup tab/aplikasi lain.';
            } else {
                errorMessage = 'Gagal mengakses kamera: ' + (error.message || 'Error tidak dikenal');
            }
            
            if (errorTextElement) errorTextElement.innerText = errorMessage;
            
            updateCameraStatus('✗ Kamera Gagal', true);
            showAlert(errorMessage, 'error');
            document.getElementById('troubleshooting').classList.remove('hidden');
        }

        async function handleFileSelect(event) {
            const file = event.target.files[0];
            if (!file) return;

            updateCameraStatus('🔍 Memproses gambar...', false);
            showAlert('Sedang memindai gambar QR...', 'info');

            try {
                const html5QrCode = new Html5Qrcode("reader");
                const decodedText = await html5QrCode.scanFile(file, true);
                onScanSuccess(decodedText);
            } catch (err) {
                console.error("File Scan Error:", err);
                showAlert("Gagal mendeteksi QR Code di gambar tersebut. Pastikan gambar jelas.", "error");
                updateCameraStatus('✗ Scan Gambar Gagal', true);
            }
        }

        function togglePermissionGuide() {
            const guide = document.getElementById('permission-guide');
            guide.classList.toggle('hidden');
            if (!guide.classList.contains('hidden')) {
                guide.scrollIntoView({ behavior: 'smooth' });
            }
        }

        async function retryCamera() {
            try {
                // Clear previous instance
                if (html5Qrcode && scannerStarted) {
                    await html5Qrcode.stop();
                    scannerStarted = false;
                }
                
                // Hide troubleshooting
                document.getElementById('troubleshooting').classList.add('hidden');
                
                // Reset status
                updateCameraStatus('Memuat kamera...', false);
                
                // Restart scanner
                setTimeout(() => {
                    startScanner();
                }, 500);
                
            } catch (err) {
                console.log('Retry error:', err);
                // Still try to restart
                setTimeout(() => {
                    startScanner();
                }, 500);
            }
        }

        // Start scanner when page loads
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded, initializing scanner...');
            
            // Initial security check
            if (!window.isSecureContext && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
                updateCameraStatus('✗ Koneksi Tidak Aman', true);
                document.getElementById('https-warning').classList.remove('hidden');
            } else {
                updateCameraStatus('Mempersiapkan scanner...', false);
                // Small delay to ensure DOM is ready
                setTimeout(() => {
                    startScanner();
                }, 300);
            }
        });

        // Cleanup on page unload
        window.addEventListener('beforeunload', async function() {
            if (html5Qrcode && scannerStarted) {
                try {
                    await html5Qrcode.stop();
                } catch (err) {
                    console.log('Cleanup error:', err);
                }
            }
        });
    </script>
</x-app-layout>
