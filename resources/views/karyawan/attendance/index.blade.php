@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto space-y-5">
    <!-- Header Section -->
    <div class="text-center pt-2">
        <h1 id="live-clock" class="text-4xl font-bold text-black tracking-tight mb-1">{{ now()->format('H:i:s') }}</h1>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-[#F6E3B0] rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-[#8B1A1A]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            <span class="text-xs font-medium text-[#8B1A1A]">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
        </div>
    </div>

    <!-- Attendance Stats -->
    <div class="grid grid-cols-2 gap-3">
        <!-- Jam Masuk -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-2 transition-transform hover:scale-[1.02]">
            <div class="p-2.5 bg-[#F6E3B0] rounded-full text-[#8B1A1A]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" /></svg>
            </div>
            <div class="text-center">
                <span class="block text-[10px] text-gray-400 font-semibold uppercase tracking-wider mb-0.5">Jam Masuk</span>
                <span class="block text-lg font-bold text-gray-800">{{ $attendance?->jam_masuk ?? '--:--:--' }}</span>
            </div>
        </div>

        <!-- Jam Keluar -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-2 transition-transform hover:scale-[1.02]">
            <div class="p-2.5 bg-[#F6E3B0] rounded-full text-[#8B1A1A]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
            </div>
            <div class="text-center">
                <span class="block text-[10px] text-gray-400 font-semibold uppercase tracking-wider mb-0.5">Jam Keluar</span>
                <span class="block text-lg font-bold text-gray-800">{{ $attendance?->jam_keluar ?? '--:--:--' }}</span>
            </div>
        </div>
    </div>

    <!-- Main Action Area -->
    <div class="relative">
        @if($leaveToday)
            <!-- State: Sedang Cuti/Izin -->
            <div class="bg-orange-50 border border-orange-100 rounded-3xl p-6 text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-orange-100 rounded-full mb-3 text-orange-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-800">Sedang {{ ucfirst(str_replace('_', ' ', $leaveToday->tipe)) }}</h2>
                <p class="text-gray-500 mt-1 text-xs">Anda sedang dalam masa {{ str_replace('_', ' ', $leaveToday->tipe) }} hari ini.</p>
            </div>
        
        @elseif(!$attendance)
            <!-- State: Belum Absen -->
            <button onclick="openCamera('in')" class="group w-full relative overflow-hidden bg-[#F6E3B0] rounded-3xl p-6 shadow-lg shadow-[#e8cccc] transition-all hover:shadow-xl hover:bg-[#F0D9A0] hover:scale-[1.01] active:scale-95">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-[#8B1A1A]/10 rounded-full blur-2xl"></div>
                <div class="absolute -left-8 -bottom-8 w-32 h-32 bg-[#8B1A1A]/10 rounded-full blur-2xl"></div>

                <div class="relative z-10 flex flex-col items-center gap-3 text-[#8B1A1A]">
                    <div class="p-3 bg-[#8B1A1A] text-[#F6E3B0] rounded-2xl border border-[#6B1010] group-hover:scale-110 transition-transform duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" /></svg>
                    </div>
                    <div class="text-center">
                        <h3 class="text-xl font-bold tracking-tight">CLOCK IN</h3>
                        <p class="text-[#6B1010] text-xs mt-0.5">Absen Masuk</p>
                    </div>
                </div>
            </button>

        @elseif($attendance->jam_masuk && !$attendance->jam_keluar)
            <!-- State: Sudah Absen Masuk, Belum Keluar -->
            <button onclick="openCamera('out')" class="group w-full relative overflow-hidden bg-white border-2 border-[#8B1A1A] rounded-3xl p-6 shadow-sm transition-all hover:shadow-md hover:bg-[#F6E3B0] active:scale-95">
                <div class="relative z-10 flex flex-col items-center gap-3">
                    <div class="p-3 bg-[#F6E3B0] rounded-2xl text-[#8B1A1A] group-hover:scale-110 transition-transform duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    </div>
                    <div class="text-center">
                        <h3 class="text-xl font-bold text-black tracking-tight">CLOCK OUT</h3>
                        <p class="text-gray-500 text-xs mt-0.5">Absen Pulang</p>
                    </div>
                </div>
            </button>

        @else
            <!-- State: Sudah Selesai -->
            <div class="bg-gray-50 border border-gray-100 rounded-3xl p-6 text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-white shadow-sm rounded-full mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#8B1A1A]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-800">Selesai</h2>
                <p class="text-gray-500 mt-1 text-xs">Terima kasih atas kerja keras Anda hari ini!</p>
            </div>
        @endif
    </div>

    <!-- Jarak dari Kantor -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <div class="flex items-center justify-center gap-2 text-[#8B1A1A] mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            <span class="text-xs font-semibold uppercase tracking-wide">Jarak dari Kantor</span>
        </div>
        <p id="distance-text" class="text-sm font-medium text-gray-500">Memeriksa lokasi…</p>
    </div>

</div>

<!-- Fullscreen Camera Modal -->
<div id="camera-modal" class="fixed inset-0 bg-black z-[60] hidden flex flex-col">
    <!-- Camera Header -->
    <div class="absolute top-0 left-0 right-0 p-6 flex justify-between items-center z-10 bg-gradient-to-b from-black/80 to-transparent">
        <button onclick="closeCamera()" class="text-white p-2 hover:bg-white/10 rounded-full transition backdrop-blur-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
        <div class="text-white font-bold text-lg tracking-wide" id="camera-modal-title">Ambil Foto</div>
        <button onclick="switchCamera()" class="text-white p-2 hover:bg-white/10 rounded-full transition backdrop-blur-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
        </button>
    </div>

    <!-- Video Feed -->
    <div class="flex-1 relative bg-black flex items-center justify-center overflow-hidden">
        <video id="video-feed" autoplay playsinline class="w-full h-full object-cover"></video>
        <canvas id="canvas-process" class="hidden"></canvas>
        <img id="photo-preview" class="hidden w-full h-full object-cover absolute inset-0 z-20">
        
        <!-- Loading Overlay -->
        <div id="loading-overlay" class="absolute inset-0 z-30 bg-black/60 backdrop-blur-sm flex flex-col items-center justify-center hidden">
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-black border-t-transparent mb-4"></div>
            <div class="text-white font-medium tracking-wide">Memproses Lokasi...</div>
        </div>
    </div>

    <!-- Camera Controls -->
    <div class="bg-black p-8 pb-12 flex flex-col items-center gap-6">
        <!-- Capture Button -->
        <button id="btn-capture" onclick="takeSnapshot()" class="w-20 h-20 rounded-full border-4 border-white flex items-center justify-center active:scale-95 transition-all hover:bg-white/10">
            <div class="w-16 h-16 bg-black rounded-full pointer-events-none"></div>
        </button>

        <!-- Preview Actions (Hidden by default) -->
        <div id="preview-actions" class="hidden w-full flex flex-col gap-4 max-w-sm">
            <div class="flex items-center justify-center gap-2 text-green-400 text-sm py-2 px-4 rounded-xl bg-green-500/10 border border-green-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                Lokasi & Waktu terkunci
            </div>
            
            <form id="attendance-form" method="POST" enctype="multipart/form-data" class="w-full">
                @csrf
                <input type="hidden" name="lat" id="form-lat">
                <input type="hidden" name="lng" id="form-lng">
                <input type="file" name="photo" id="form-file" class="hidden"> 
                
                <button type="submit" class="w-full bg-black text-white font-bold py-4 rounded-2xl text-lg shadow-lg shadow-[#6B1010]/20 active:bg-[#6B1010] hover:bg-[#6B1010] transition flex items-center justify-center gap-2">
                    <span>Kirim Absensi</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </button>
            </form>

            <button onclick="resetCamera()" class="text-gray-400 py-2 font-medium hover:text-white transition text-sm">Ambil Ulang Foto</button>
        </div>
    </div>
</div>

<script>
    // Real-time Clock
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('live-clock').textContent = `${hours}:${minutes}:${seconds}`;
    }
    setInterval(updateClock, 1000);
    updateClock(); // Initial call

    // ===== Ping jarak dari kantor (per 2 detik, hanya selama halaman absensi terbuka) =====
    const office = @json($office);
    const distanceText = document.getElementById('distance-text');

    function haversineMeters(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const toRad = (d) => d * Math.PI / 180;
        const dLat = toRad(lat2 - lat1);
        const dLon = toRad(lon2 - lon1);
        const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function pingDistance() {
        if (!distanceText) return;
        if (!office) {
            distanceText.innerHTML = 'Anda dapat absen dari mana saja (tidak terikat lokasi kantor).';
            distanceText.className = 'text-sm font-medium text-gray-500';
            return;
        }
        if (!navigator.geolocation) {
            distanceText.textContent = 'Perangkat tidak mendukung GPS.';
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const dist = Math.round(haversineMeters(pos.coords.latitude, pos.coords.longitude, office.lat, office.lng));
                const inside = dist <= office.radius;
                distanceText.innerHTML = 'Jarak Anda <b>' + dist + ' m</b> dari ' + office.name +
                    ' (radius ' + office.radius + ' m) — ' +
                    (inside
                        ? '<span class="text-green-600 font-semibold">Dalam radius &check;</span>'
                        : '<span class="text-[#8B1A1A] font-semibold">Di luar radius &times;</span>');
                distanceText.className = 'text-sm font-medium ' + (inside ? 'text-gray-600' : 'text-[#8B1A1A]');
            },
            () => {
                distanceText.textContent = 'Tidak bisa mendapatkan lokasi. Aktifkan GPS / izin lokasi.';
                distanceText.className = 'text-sm font-medium text-gray-400';
            },
            { enableHighAccuracy: true, maximumAge: 1000, timeout: 1900 }
        );
    }

    pingDistance();
    setInterval(pingDistance, 2000); // ping hanya berjalan selama halaman ini terbuka

    let currentStream = null;
    let facingMode = 'user';
    let currentType = 'in'; // 'in' or 'out'

    function openCamera(type) {
        currentType = type;
        document.getElementById('camera-modal-title').innerText = type === 'in' ? 'Absen Masuk' : 'Absen Pulang';
        document.getElementById('camera-modal').classList.remove('hidden');
        
        // Prepare form action and input name
        const form = document.getElementById('attendance-form');
        const fileInput = document.getElementById('form-file');
        
        if (type === 'in') {
            form.action = "{{ route('karyawan.attendance.clock_in') }}";
            fileInput.name = "foto_masuk";
        } else {
            form.action = "{{ route('karyawan.attendance.clock_out') }}";
            fileInput.name = "foto_keluar";
        }

        startCamera();
    }

    function closeCamera() {
        stopStream();
        document.getElementById('camera-modal').classList.add('hidden');
        resetCamera();
    }

    async function startCamera() {
        try {
            if (currentStream) stopStream();
            
            const constraints = {
                video: { 
                    facingMode: facingMode,
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                }
            };
            
            const stream = await navigator.mediaDevices.getUserMedia(constraints);
            const video = document.getElementById('video-feed');
            video.srcObject = stream;
            currentStream = stream;
        } catch (err) {
            alert('Gagal membuka kamera: ' + err.message);
            closeCamera();
        }
    }

    function stopStream() {
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
            currentStream = null;
        }
    }

    async function switchCamera() {
        facingMode = facingMode === 'user' ? 'environment' : 'user';
        await startCamera();
    }

    function takeSnapshot() {
        const video = document.getElementById('video-feed');
        const canvas = document.getElementById('canvas-process');
        const photoPreview = document.getElementById('photo-preview');
        
        // Set canvas size to match video
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        
        // Draw video frame to canvas
        const ctx = canvas.getContext('2d');
        if (facingMode === 'user') {
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // Show preview
        photoPreview.src = canvas.toDataURL('image/jpeg');
        photoPreview.classList.remove('hidden');
        
        // Hide capture button, show processing
        document.getElementById('btn-capture').classList.add('hidden');
        document.getElementById('loading-overlay').classList.remove('hidden');
        
        // Get Location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    // Success
                    document.getElementById('form-lat').value = position.coords.latitude;
                    document.getElementById('form-lng').value = position.coords.longitude;
                    
                    // Convert canvas to file
                    canvas.toBlob((blob) => {
                        const file = new File([blob], "attendance_photo.jpg", { type: "image/jpeg" });
                        const container = new DataTransfer();
                        container.items.add(file);
                        document.getElementById('form-file').files = container.files;
                        
                        // Show actions
                        document.getElementById('loading-overlay').classList.add('hidden');
                        document.getElementById('preview-actions').classList.remove('hidden');
                    }, 'image/jpeg', 0.8);
                },
                (error) => {
                    alert("Gagal mendapatkan lokasi. Pastikan GPS aktif.");
                    resetCamera();
                },
                { enableHighAccuracy: true }
            );
        } else {
            alert("Browser tidak mendukung geolokasi.");
            resetCamera();
        }
    }

    function resetCamera() {
        document.getElementById('photo-preview').classList.add('hidden');
        document.getElementById('btn-capture').classList.remove('hidden');
        document.getElementById('preview-actions').classList.add('hidden');
        document.getElementById('loading-overlay').classList.add('hidden');
    }
</script>
@endsection
