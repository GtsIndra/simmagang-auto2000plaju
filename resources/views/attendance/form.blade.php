<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- HERO -->
            <div class="rounded-[2rem] bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-700 p-8 text-white shadow-[0_35px_60px_rgba(14,165,233,0.18)] overflow-hidden relative">
                <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_top_left,rgba(255,255,255,0.45),transparent_35%)]"></div>
                <div class="relative flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="flex-1">
                        <p class="uppercase tracking-[0.3em] text-sky-200 text-sm">FORM ABSENSI</p>
                        <h1 class="mt-3 text-4xl font-bold leading-tight">Absensi Peserta</h1>
                        <p class="mt-3 text-sky-100 max-w-xl">Catat kehadiran Anda dengan mudah, cepat, dan akurat.</p>
                        <div class="mt-6">
                            <a href="{{ route('attendance.index') }}" class="inline-flex items-center gap-2 rounded-[1rem] bg-white/15 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-white/25">← Kembali ke Dashboard</a>
                        </div>
                    </div>

                    <div class="flex-shrink-0">
                        <div class="bg-white/95 text-slate-900 rounded-[1.75rem] px-6 py-5 shadow-2xl text-center w-36">
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ now()->translatedFormat('l') }}</p>
                            <div class="mt-4 text-5xl font-bold tracking-tight text-slate-900">{{ now()->format('d') }}</div>
                            <p class="mt-1 text-sm text-slate-500">{{ now()->translatedFormat('F Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success') || session('error') || $errors->any())
                <div class="rounded-2xl border px-5 py-4 text-sm shadow-sm {{ session('success') ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    @if(session('success') || session('error'))
                        {{ session('success') ?? session('error') }}
                    @else
                        {{ $errors->first() }}
                    @endif
                </div>
            @endif

            <!-- STAT CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-[1.75rem] bg-white p-6 shadow-xl border border-slate-200 flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l2 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.28em] text-sky-500">Jam Masuk</p>
                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $todayAttendance?->jam_masuk ? substr($todayAttendance->jam_masuk,0,5) : '--:--' }}</p>
                        <p class="text-sm text-slate-500 mt-1">Waktu Check In</p>
                    </div>
                </div>

                <div class="rounded-[1.75rem] bg-white p-6 shadow-xl border border-slate-200 flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11V7m-6 4V7a2 2 0 012-2h8a2 2 0 012 2v4M4 13h16v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.28em] text-emerald-500">Jam Pulang</p>
                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $todayAttendance?->jam_pulang ? substr($todayAttendance->jam_pulang,0,5) : '--:--' }}</p>
                        <p class="text-sm text-slate-500 mt-1">Waktu Check Out</p>
                    </div>
                </div>

                <div class="rounded-[1.75rem] bg-white p-6 shadow-xl border border-slate-200 flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 0v4m8-8a8 8 0 11-16 0 8 8 0 0116 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.28em] text-amber-500">Batas Terlambat</p>
                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $lateLimitTime }}</p>
                        <p class="text-sm text-slate-500 mt-1">Batas Waktu Terlambat</p>
                    </div>
                </div>
            </div>

            <!-- GPS + Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-1 rounded-[2rem] bg-white p-6 shadow-xl border border-slate-200">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="p-3 rounded-2xl bg-slate-50 text-sky-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11c1.657 0 3-1.567 3-3.5S13.657 4 12 4 9 5.567 9 7.5 10.343 11 12 11z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-[0.22em] text-slate-400">GPS ABSENSI</p>
                                <h3 class="mt-1 text-lg font-semibold text-slate-900">Verifikasi Lokasi</h3>
                                <p class="mt-2 text-sm text-slate-500">Pastikan lokasi berhasil didapatkan sebelum melakukan absensi.</p>
                            </div>
                        </div>
                        <button id="getLocationBtn" type="button" class="rounded-2xl bg-blue-600 px-6 py-3 font-semibold text-white shadow hover:bg-blue-700">Ambil Lokasi</button>
                    </div>
                    <div id="locationStatus" class="mt-5 rounded-2xl bg-slate-50 p-4 text-slate-600 text-sm">Belum mengambil lokasi.</div>
                </div>

                <div class="lg:col-span-2 rounded-[2rem] bg-white p-6 shadow-xl border border-slate-200">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-2xl bg-slate-50 text-slate-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-3-9v18"/></svg>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-[0.22em] text-slate-400">ABSENSI SAAT INI</p>
                                <h3 class="mt-1 text-2xl font-semibold text-slate-900">{{ $todayStatus }}</h3>
                                <p class="mt-1 text-sm text-slate-500">Jam Masuk: <span class="font-semibold">{{ $todayAttendance?->jam_masuk ? substr($todayAttendance->jam_masuk,0,5) : '--:--' }}</span></p>
                            </div>
                        </div>
                        <div>
                            @if($todayAttendance && $todayAttendance->jam_pulang)
                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-700">Selesai</span>
                            @elseif($todayAttendance)
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-700">Sudah Check In</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-sky-100 px-4 py-2 text-sm font-semibold text-sky-700">Belum Absen</span>
                            @endif
                        </div>
                    </div>

                    @if(!$activeLeaveRequest && empty($isHoliday))
                        @if(!$todayAttendance)
                            <form id="checkinForm" class="mt-6" method="POST" action="{{ route('attendance.checkIn') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="latitude" id="attendanceLatitude" value="" />
                                <input type="hidden" name="longitude" id="attendanceLongitude" value="" />

                                <div class="mt-6">
                                    <div id="checkinPhotoContainer" class="rounded-[1.5rem] border-2 border-dashed border-slate-200 bg-slate-50 h-72 relative overflow-hidden">
                                        <div id="checkinPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 px-6 text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A2 2 0 0122 9.618V16a2 2 0 01-2 2H4a2 2 0 01-2-2V9.618a2 2 0 011.447-1.894L8 10m7 0V6a3 3 0 00-6 0v4"/></svg>
                                            <p class="mt-1 text-lg font-semibold text-slate-700">Belum ada foto</p>
                                            <p class="mt-2 text-sm text-slate-500">Ambil atau upload foto untuk absensi {{ ($setting->photo_validation_enabled ?? true) ? '(wajib)' : '(opsional)' }}</p>
                                        </div>

                                        <img id="checkinPhotoImg" src="" alt="Preview" class="hidden w-full h-full object-cover" />

                                        <button type="button" id="removeCheckinPhotoBtn" class="hidden absolute bottom-3 left-1/2 transform -translate-x-1/2 bg-rose-600 px-3 py-2 text-xs font-semibold text-white rounded-md">Hapus Foto</button>
                                    </div>
                                </div>

                                <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div class="flex gap-3">
                                        <button type="button" id="captureCheckinBtn" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">Ambil Foto</button>
                                        <input type="file" id="checkinPhotoInput" name="checkin_photo" accept="image/*" capture="environment" class="hidden" />
                                        <button type="button" id="uploadCheckinBtn" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Upload Foto</button>
                                    </div>
                                    <button type="submit" class="w-full sm:w-auto rounded-[1.5rem] bg-gradient-to-r from-sky-600 to-blue-700 px-8 py-3 text-lg font-bold text-white shadow-xl hover:opacity-95">Absen Masuk</button>
                                </div>

                            </form>
                        @elseif($todayAttendance && ! $todayAttendance->jam_pulang)
                            <form id="checkoutForm" class="mt-6" method="POST" action="{{ route('attendance.checkOut') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="latitude" id="attendanceLatitude" value="" />
                                <input type="hidden" name="longitude" id="attendanceLongitude" value="" />

                                <div class="mt-6">
                                    <div id="checkoutPhotoContainer" class="rounded-[1.5rem] border-2 border-dashed border-slate-200 bg-slate-50 h-72 relative overflow-hidden">
                                        <div id="checkoutPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 px-6 text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A2 2 0 0122 9.618V16a2 2 0 01-2 2H4a2 2 0 01-2-2V9.618a2 2 0 011.447-1.894L8 10m7 0V6a3 3 0 00-6 0v4"/></svg>
                                            <p class="mt-1 text-lg font-semibold text-slate-700">Belum ada foto</p>
                                            <p class="mt-2 text-sm text-slate-500">Ambil atau upload foto untuk absensi {{ ($setting->photo_validation_enabled ?? true) ? '(wajib)' : '(opsional)' }}</p>
                                        </div>

                                        <img id="checkoutPhotoImg" src="" alt="Preview" class="hidden w-full h-full object-cover" />

                                        <button type="button" id="removeCheckoutPhotoBtn" class="hidden absolute bottom-3 left-1/2 transform -translate-x-1/2 bg-rose-600 px-3 py-2 text-xs font-semibold text-white rounded-md">Hapus Foto</button>
                                    </div>
                                </div>

                                <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div class="flex gap-3">
                                        <button type="button" id="captureCheckoutBtn" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">Ambil Foto</button>
                                        <input type="file" id="checkoutPhotoInput" name="checkout_photo" accept="image/*" capture="environment" class="hidden" />
                                        <button type="button" id="uploadCheckoutBtn" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Upload Foto</button>
                                    </div>
                                    <button type="submit" class="w-full sm:w-auto rounded-[1.5rem] bg-gradient-to-r from-emerald-500 to-emerald-600 px-8 py-3 text-lg font-bold text-white shadow-xl hover:opacity-95">Absen Pulang</button>
                                </div>

                            </form>
                        @else
                            <div class="mt-6 rounded-[1.5rem] bg-slate-50 p-6">
                                <p class="font-semibold text-slate-900">Absensi hari ini telah selesai.</p>
                                <p class="mt-3 text-sm text-slate-600">Jam Masuk: <span class="font-semibold">{{ substr($todayAttendance->jam_masuk, 0, 5) }}</span></p>
                                <p class="mt-1 text-sm text-slate-600">Jam Pulang: <span class="font-semibold">{{ substr($todayAttendance->jam_pulang, 0, 5) }}</span></p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="rounded-[2rem] bg-white p-6 shadow-xl border border-slate-200">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-3-9v18"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Tidak bisa hadir hari ini?</p>
                            <p class="text-sm text-slate-500">Anda dapat mengajukan izin atau sakit jika tidak dapat melakukan absensi.</p>
                        </div>
                    </div>
                    <a href="{{ route('attendance.leave') }}" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Ajukan Izin / Sakit</a>
                </div>
            </div>
        </div>
    </div>

    <div id="cameraModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-3xl overflow-hidden rounded-[2rem] bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Kamera Absensi</h3>
                    <p class="text-sm text-slate-500">Tutup jika tidak ingin mengambil foto.</p>
                </div>
                <button id="cameraCloseBtn" type="button" class="rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Tutup</button>
            </div>
            <div class="p-6 space-y-4">
                <div class="relative overflow-hidden rounded-[1.5rem] bg-slate-900 aspect-[4/3]">
                    <video id="cameraVideo" class="h-full w-full object-cover" autoplay playsinline muted></video>
                    <canvas id="cameraCanvas" class="hidden"></canvas>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <button id="cameraCaptureBtn" type="button" class="w-full rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">Ambil Foto</button>
                    <button id="cameraCloseActionBtn" type="button" class="w-full rounded-2xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-300">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const getLocationBtn = document.getElementById('getLocationBtn');
        const statusText = document.getElementById('locationStatus');
        const latitudeInputs = document.querySelectorAll('input[name="latitude"]');
        const longitudeInputs = document.querySelectorAll('input[name="longitude"]');
        const checkinForm = document.getElementById('checkinForm');
        const checkoutForm = document.getElementById('checkoutForm');
        const checkinPhotoInput = document.getElementById('checkinPhotoInput');
        const checkoutPhotoInput = document.getElementById('checkoutPhotoInput');
        const photoValidationEnabled = @json((bool) ($setting->photo_validation_enabled ?? true));
        const cameraModal = document.getElementById('cameraModal');
        const cameraVideo = document.getElementById('cameraVideo');
        const cameraCanvas = document.getElementById('cameraCanvas');
        const cameraCaptureActionBtn = document.getElementById('cameraCaptureBtn');
        const cameraCloseBtn = document.getElementById('cameraCloseBtn');
        const cameraCloseActionBtn = document.getElementById('cameraCloseActionBtn');
        let currentCameraType = null;
        let cameraStream = null;

        if (!getLocationBtn || !statusText || !latitudeInputs.length || !longitudeInputs.length) {
            return;
        }

        if (checkinForm && checkinPhotoInput) {
            checkinForm.addEventListener('submit', function (event) {
                if (photoValidationEnabled && !checkinPhotoInput.files.length) {
                    event.preventDefault();
                    showPhotoAlert('Foto kehadiran wajib diisi terlebih dahulu.');
                }
            });
        }

        if (checkoutForm && checkoutPhotoInput) {
            checkoutForm.addEventListener('submit', function (event) {
                if (photoValidationEnabled && !checkoutPhotoInput.files.length) {
                    event.preventDefault();
                    showPhotoAlert('Foto kehadiran wajib diisi terlebih dahulu.');
                }
            });
        }

        getLocationBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                statusText.textContent = 'Geolocation tidak didukung browser Anda.';
                statusText.classList.add('text-rose-600');
                return;
            }

            statusText.textContent = 'Mencari lokasi...';
            statusText.classList.remove('text-rose-600');
            statusText.classList.add('text-slate-700');

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const lat = position.coords.latitude.toFixed(6);
                    const lng = position.coords.longitude.toFixed(6);

                    latitudeInputs.forEach(input => input.value = lat);
                    longitudeInputs.forEach(input => input.value = lng);

                    statusText.textContent = 'Lokasi berhasil didapatkan.';
                    statusText.classList.remove('text-rose-600');
                    statusText.classList.add('text-emerald-700');
                },
                function () {
                    statusText.textContent = 'Lokasi gagal didapatkan. Pastikan izin lokasi diaktifkan.';
                    statusText.classList.remove('text-emerald-700');
                    statusText.classList.add('text-rose-600');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );
        });

        setupPhotoCapture('checkin');
        setupPhotoCapture('checkout');

        if (cameraCaptureActionBtn) {
            cameraCaptureActionBtn.addEventListener('click', function () {
                captureCameraPhoto();
            });
        }

        if (cameraCloseBtn) {
            cameraCloseBtn.addEventListener('click', closeCameraModal);
        }

        if (cameraCloseActionBtn) {
            cameraCloseActionBtn.addEventListener('click', closeCameraModal);
        }
    });

    function showPhotoAlert(message) {
        if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: message,
            });
            return;
        }

        if (window.swal && typeof window.swal === 'function') {
            window.swal({
                title: 'Perhatian',
                text: message,
                icon: 'warning',
            });
            return;
        }

        alert(message);
    }

    function openCameraModal(type) {
        if (!cameraModal || !cameraVideo) {
            showPhotoAlert('Fitur kamera tidak tersedia pada perangkat ini.');
            return;
        }

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showPhotoAlert('Browser Anda tidak mendukung kamera.');
            return;
        }

        currentCameraType = type;
        cameraModal.classList.remove('hidden');

        navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false })
            .then(function (stream) {
                cameraStream = stream;
                cameraVideo.srcObject = stream;
                cameraVideo.play();
            })
            .catch(function () {
                showPhotoAlert('Tidak dapat mengakses kamera. Pastikan izin kamera diaktifkan.');
                closeCameraModal();
            });
    }

    function closeCameraModal() {
        if (cameraModal) {
            cameraModal.classList.add('hidden');
        }

        if (cameraStream) {
            cameraStream.getTracks().forEach(function (track) {
                track.stop();
            });
            cameraStream = null;
        }

        if (cameraVideo) {
            cameraVideo.srcObject = null;
        }

        currentCameraType = null;
    }

    function captureCameraPhoto() {
        if (!currentCameraType) {
            showPhotoAlert('Tipe absensi tidak dikenali.');
            return;
        }

        if (!cameraVideo || cameraVideo.readyState < 2) {
            showPhotoAlert('Kamera belum siap. Silakan coba lagi.');
            return;
        }

        if (!cameraCanvas) {
            showPhotoAlert('Tidak dapat memproses foto.');
            return;
        }

        cameraCanvas.width = cameraVideo.videoWidth;
        cameraCanvas.height = cameraVideo.videoHeight;
        const context = cameraCanvas.getContext('2d');
        context.drawImage(cameraVideo, 0, 0, cameraCanvas.width, cameraCanvas.height);

        cameraCanvas.toBlob(function (blob) {
            if (!blob) {
                showPhotoAlert('Gagal mengambil foto.');
                return;
            }

            const fileName = currentCameraType + '-attendance-' + Date.now() + '.jpg';
            const file = new File([blob], fileName, { type: 'image/jpeg' });
            const photoInput = document.getElementById(currentCameraType + 'PhotoInput');

            if (!photoInput) {
                showPhotoAlert('Input foto tidak ditemukan.');
                closeCameraModal();
                return;
            }

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            photoInput.files = dataTransfer.files;

            setPhotoPreview(currentCameraType, URL.createObjectURL(blob));
            closeCameraModal();
        }, 'image/jpeg', 0.95);
    }

    function setPhotoPreview(type, previewUrl) {
        const uc = type.charAt(0).toUpperCase() + type.slice(1);
        const photoImg = document.getElementById(type + 'PhotoImg');
        const placeholder = document.getElementById(type + 'Placeholder');
        const removeBtn = document.getElementById('remove' + uc + 'PhotoBtn');

        if (photoImg && placeholder && removeBtn) {
            photoImg.src = previewUrl;
            photoImg.classList.remove('hidden');
            placeholder.classList.add('hidden');
            removeBtn.classList.remove('hidden');
        }
    }

    function setupPhotoCapture(type) {
        const uc = type.charAt(0).toUpperCase() + type.slice(1);
        const captureBtn = document.getElementById(`capture${uc}Btn`);
        const uploadBtn = document.getElementById(`upload${uc}Btn`);
        const photoInput = document.getElementById(`${type}PhotoInput`);
        const container = document.getElementById(`${type}PhotoContainer`);
        const placeholder = document.getElementById(`${type}Placeholder`);
        const photoImg = document.getElementById(`${type}PhotoImg`);
        const removeBtn = document.getElementById(`remove${uc}PhotoBtn`);

        if (!captureBtn || !uploadBtn || !photoInput || !container || !placeholder || !photoImg || !removeBtn) {
            return;
        }

        captureBtn.addEventListener('click', function (e) {
            e.preventDefault();
            openCameraModal(type);
        });

        uploadBtn.addEventListener('click', function (e) {
            e.preventDefault();
            photoInput.click();
        });

        photoInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            const maxSize = 5 * 1024 * 1024;

            if (!validTypes.includes(file.type)) {
                alert('Format file harus JPG, JPEG, atau PNG');
                return;
            }

            if (file.size > maxSize) {
                alert('Ukuran file maksimal 5MB');
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                photoImg.src = e.target.result;
                photoImg.classList.remove('hidden');
                placeholder.classList.add('hidden');
                removeBtn.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });

        removeBtn.addEventListener('click', function (e) {
            e.preventDefault();
            photoInput.value = '';
            photoImg.src = '';
            photoImg.classList.add('hidden');
            placeholder.classList.remove('hidden');
            removeBtn.classList.add('hidden');
        });
    }
</script>
