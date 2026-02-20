<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Scan QR Kehadiran
        </h2>
    </x-slot>

    <div class="animate-slide-up max-w-2xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-10">
            <h2 class="text-3xl font-black text-gray-800 tracking-tight mb-2">Presensi QR Code</h2>
            <p class="text-xs text-gray-400">Arahkan kamera Anda ke QR Code yang ditampilkan oleh Guru</p>
        </div>

        <!-- Scan Container -->
        <div class="relative group">
            <div class="bg-white rounded-[3rem] p-8 shadow-premium border border-white relative z-10 overflow-hidden">
                <!-- Camera Status -->
                <div id="camera-status" class="mb-6 flex justify-center">
                    <div class="inline-flex items-center px-4 py-2 bg-indigo-50 text-brand-purple rounded-2xl text-[10px] font-black uppercase tracking-widest">
                        <svg class="animate-spin h-3 w-3 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Inisialisasi Kamera...
                    </div>
                </div>

                <!-- Reader -->
                <div class="relative rounded-4xl overflow-hidden bg-gray-900 aspect-square shadow-inner border-4 border-gray-50">
                    <div id="reader" class="w-full h-full"></div>
                    <!-- Overlay Decorations -->
                    <div class="absolute inset-0 border-[40px] border-black/20 pointer-events-none"></div>
                    <div class="absolute inset-10 border-2 border-white/20 border-dashed rounded-3xl pointer-events-none"></div>
                    <!-- Scanning line -->
                    <div class="absolute left-0 right-0 top-0 h-1 bg-brand-purple/50 shadow-[0_0_15px_rgba(108,93,211,0.5)] animate-scan pointer-events-none"></div>
                </div>

                <!-- Instructions -->
                <div class="mt-8 grid grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center mx-auto mb-2 text-lg">💡</div>
                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-tight">Cahaya Cukup</p>
                    </div>
                    <div class="text-center">
                        <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center mx-auto mb-2 text-lg">📏</div>
                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-tight">Jarak Sesuai</p>
                    </div>
                    <div class="text-center">
                        <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center mx-auto mb-2 text-lg">✨</div>
                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-tight">QR Jelas</p>
                    </div>
                </div>
            </div>
            <!-- Background Decoration -->
            <div class="absolute -inset-4 bg-brand-purple/5 blur-3xl rounded-[4rem] -z-10 transition-all group-hover:bg-brand-purple/10"></div>
        </div>

        <!-- Alert Container -->
        <div id="alert-container" class="fixed top-8 left-1/2 -translate-x-1/2 z-50 w-full max-w-sm px-4"></div>

        <!-- Troubleshooting -->
        <div id="troubleshooting" class="mt-10 hidden">
            <div class="bg-red-50 rounded-3xl p-6 border border-red-100">
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-red-500 shadow-sm shrink-0">⚠️</div>
                    <div>
                        <h4 class="text-sm font-black text-red-800 mb-1">Kamera Bermasalah</h4>
                        <p class="text-xs text-red-600 leading-relaxed mb-4">Pastikan Anda telah memberikan izin akses kamera pada browser ini.</p>
                        <button onclick="retryCamera()" class="px-5 py-2 bg-red-500 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 transition-all shadow-lg shadow-red-500/20">Coba Lagi</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" type="text/javascript"></script>
    <script>
        let html5Qrcode = null;
        let scannerStarted = false;
        let currentCameraId = null;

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
            
            // Stop scanning
            if (html5Qrcode && scannerStarted) {
                html5Qrcode.stop().then(() => {
                    scannerStarted = false;
                }).catch(err => console.log('Stop error:', err));
            }
            
            // Show success message
            showAlert('✅ QR Code berhasil dipindai! Mencatat koordinat...', 'success');
            updateCameraStatus('QR Code terdeteksi!', false);
            
            // Capture Geolocation and Device Info
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const accuracy = position.coords.accuracy;
                    const timestamp = position.timestamp; // GPS Timestamp
                    
                    // Persistent Device ID
                    let deviceId = localStorage.getItem('device_id');
                    if (!deviceId) {
                        deviceId = crypto.randomUUID();
                        localStorage.setItem('device_id', deviceId);
                    }

                    // Construct target URL with extra params
                    const finalUrl = new URL(decodedText);
                    finalUrl.searchParams.append('lat', lat);
                    finalUrl.searchParams.append('lng', lng);
                    finalUrl.searchParams.append('accuracy', accuracy);
                    finalUrl.searchParams.append('gps_time', timestamp);
                    finalUrl.searchParams.append('device_id', deviceId);

                    window.location.href = finalUrl.toString();
                },
                (error) => {
                    console.warn('Geolocation failed:', error);
                    showAlert('⚠️ Gagal mengambil lokasi, tetap mengalihkan...', 'warning');
                    window.location.href = decodedText;
                },
                { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
            );
        }

        function onScanFailure(error) {
            // Silently ignore scan failures (this is normal when no QR code is in view)
            // console.warn(`Code scan error = ${error}`);
        }

        async function startScanner() {
            try {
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
            
            let errorMessage = 'Tidak dapat mengakses kamera. ';
            
            if (error.name === 'NotAllowedError' || error.message.includes('Permission') || error.message.includes('permission')) {
                errorMessage += 'Anda menolak izin akses kamera. Silakan izinkan akses kamera dan coba lagi.';
            } else if (error.name === 'NotFoundError' || error.message.includes('NotFoundError') || error.message.includes('tidak ada kamera')) {
                errorMessage += 'Kamera tidak ditemukan. Pastikan perangkat Anda memiliki kamera.';
            } else if (error.name === 'NotReadableError' || error.message.includes('NotReadableError') || error.message.includes('in use')) {
                errorMessage += 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi lain dan coba lagi.';
            } else if (error.name === 'OverconstrainedError' || error.message.includes('OverconstrainedError')) {
                errorMessage += 'Kamera tidak mendukung pengaturan yang diminta.';
            } else if (error.name === 'SecurityError' || error.message.includes('secure') || error.message.includes('https')) {
                errorMessage += 'Akses kamera memerlukan koneksi aman (HTTPS).';
                document.getElementById('https-warning').classList.remove('hidden');
            } else {
                errorMessage += error.message || 'Terjadi kesalahan yang tidak diketahui.';
            }
            
            updateCameraStatus('✗ Kamera tidak dapat diakses', true);
            showAlert(errorMessage, 'error');
            document.getElementById('troubleshooting').classList.remove('hidden');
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
            updateCameraStatus('Mempersiapkan scanner...', false);
            
            // Small delay to ensure DOM is ready
            setTimeout(() => {
                startScanner();
            }, 300);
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
