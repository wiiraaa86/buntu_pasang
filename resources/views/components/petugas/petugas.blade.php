<?php

use App\Support\QrCodeSvg;
use App\Support\SiteContentManager;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Portal Petugas Validasi QR E-Tiket — Wisata Buntu Pasang')] class extends Component
{
    public string $scanInput = '';

    public string $statusType = 'idle'; // 'idle', 'ready', 'checked_in', 'already_checked_in', 'unpaid', 'not_found'

    public string $scanMessage = '';

    /** @var ?array<string, mixed> */
    public ?array $scannedTicket = null;

    public string $filterQueue = 'all'; // 'all', 'pending', 'checked_in'

    public string $searchQueue = '';

    public ?string $previewQrCode = null;

    public string $previewQrName = '';

    /** @var array<int, array<string, mixed>> */
    public array $reservations = [];

    public function mount(): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'));

            return;
        }

        if (Auth::user()->role !== 'petugas') {
            if (Auth::user()->role === 'admin') {
                $this->redirect(route('admin.dashboard'));

                return;
            }

            Auth::logout();
            $this->redirect(route('login'));

            return;
        }

        $this->loadReservations();
    }

    public function loadReservations(): void
    {
        $this->reservations = SiteContentManager::getAll()['reservations'];
    }

    public function syncRealtimeQueue(): void
    {
        $this->loadReservations();

        if ($this->scannedTicket && ! empty($this->scannedTicket['booking_code'])) {
            $fresh = SiteContentManager::findReservationByCode((string) $this->scannedTicket['booking_code']);
            if ($fresh) {
                $this->scannedTicket = $fresh;
            }
        }
    }
    public function updatedScanInput(string $value): void
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            $this->statusType = 'idle';
            $this->scanMessage = '';
            $this->scannedTicket = null;

            return;
        }

        $lookup = SiteContentManager::lookupTicket($trimmed);
        if ($lookup['found']) {
            $this->scannedTicket = $lookup['reservation'];
            $this->statusType = $lookup['status_type'];
            $this->scanMessage = $lookup['message'];

            return;
        }

        // Tampilkan pesan tidak ditemukan hanya bila panjang kode sudah cukup (>= 6 karakter)
        if (strlen($trimmed) >= 6) {
            $this->scannedTicket = null;
            $this->statusType = 'not_found';
            $this->scanMessage = $lookup['message'];
        } else {
            $this->scannedTicket = null;
            $this->statusType = 'idle';
            $this->scanMessage = '';
        }
    }

    public function checkTicketManual(): void
    {
        $trimmed = trim($this->scanInput);
        if ($trimmed === '') {
            $this->statusType = 'not_found';
            $this->scanMessage = 'Silakan pindai Kode QR pengunjung dengan kamera atau ketik Kode Booking (contoh: BP-7030DD).';
            $this->scannedTicket = null;

            return;
        }

        $lookup = SiteContentManager::lookupTicket($trimmed);
        $this->scanInput = $lookup['code'] ?: strtoupper($trimmed);
        $this->scannedTicket = $lookup['reservation'];
        $this->statusType = $lookup['status_type'];
        $this->scanMessage = $lookup['message'];
    }

    public function handleCameraScan(string $rawQrPayload, bool $autoConfirm = false): void
    {
        $extracted = SiteContentManager::extractBookingCode($rawQrPayload);
        $this->scanInput = $extracted !== '' ? $extracted : trim($rawQrPayload);

        if ($autoConfirm) {
            $result = SiteContentManager::confirmTicketCheckIn($rawQrPayload);
            $this->scannedTicket = $result['reservation'];
            $this->statusType = $result['status_type'];
            $this->scanMessage = $result['message'];
            $this->loadReservations();

            return;
        }

        $lookup = SiteContentManager::lookupTicket($rawQrPayload);
        $this->scannedTicket = $lookup['reservation'];
        $this->statusType = $lookup['status_type'];
        $this->scanMessage = $lookup['message'];
        $this->loadReservations();
    }

    public function confirmCheckIn(?string $bookingCode = null): void
    {
        $target = $bookingCode ?: ($this->scannedTicket['booking_code'] ?? $this->scanInput);
        if (trim((string) $target) === '') {
            return;
        }

        $result = SiteContentManager::confirmTicketCheckIn((string) $target);
        $this->scanInput = SiteContentManager::extractBookingCode((string) $target);
        $this->scannedTicket = $result['reservation'];
        $this->statusType = $result['status_type'];
        $this->scanMessage = $result['message'];
        $this->loadReservations();
    }

    public function cancelCheckIn(string $bookingCode): void
    {
        $updated = SiteContentManager::cancelTicketCheckIn($bookingCode);
        $this->loadReservations();

        if ($updated) {
            $this->scannedTicket = $updated;
            $this->statusType = ($updated['status'] ?? '') === 'Terverifikasi' ? 'ready' : 'unpaid';
            $this->scanMessage = 'Status Check-In untuk tiket #'.$updated['booking_code'].' telah dikembalikan menjadi Belum Check-In.';
        }
    }

    public function selectTicket(string $bookingCode): void
    {
        $this->scanInput = $bookingCode;
        $lookup = SiteContentManager::lookupTicket($bookingCode);
        $this->scannedTicket = $lookup['reservation'];
        $this->statusType = $lookup['status_type'];
        $this->scanMessage = $lookup['message'];
    }

    public function clearCurrentTicket(): void
    {
        $this->scanInput = '';
        $this->statusType = 'idle';
        $this->scanMessage = '';
        $this->scannedTicket = null;
    }

    public function openQrPreview(string $bookingCode, string $nama): void
    {
        $this->previewQrCode = $bookingCode;
        $this->previewQrName = $nama;
    }

    public function closeQrPreview(): void
    {
        $this->previewQrCode = null;
        $this->previewQrName = '';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredReservationsProperty(): array
    {
        $q = mb_strtolower(trim($this->searchQueue));

        return array_values(array_filter($this->reservations, function (array $res) use ($q): bool {
            $isCheckedIn = ($res['checkin_status'] ?? '') === 'Sudah Check-In';

            if ($this->filterQueue === 'pending' && $isCheckedIn) {
                return false;
            }
            if ($this->filterQueue === 'checked_in' && ! $isCheckedIn) {
                return false;
            }

            if ($q !== '') {
                $haystack = mb_strtolower(implode(' ', [
                    $res['booking_code'] ?? '',
                    $res['nama'] ?? '',
                    $res['telepon'] ?? '',
                    $res['asal'] ?? '',
                    $res['tanggal'] ?? '',
                ]));

                if (! str_contains($haystack, $q)) {
                    return false;
                }
            }

            return true;
        }));
    }

    /**
     * @return array{ready_count: int, checked_in_count: int, checked_in_pax: int, unpaid_count: int}
     */
    public function getGateStatsProperty(): array
    {
        $ready = 0;
        $checkedIn = 0;
        $checkedInPax = 0;
        $unpaid = 0;

        foreach ($this->reservations as $res) {
            $isVerified = ($res['status'] ?? '') === 'Terverifikasi';
            $isDone = ($res['checkin_status'] ?? '') === 'Sudah Check-In';
            $pax = max(1, (int) ($res['jumlah'] ?? 1));

            if ($isDone) {
                $checkedIn++;
                $checkedInPax += $pax;
            } elseif ($isVerified) {
                $ready++;
            } else {
                $unpaid++;
            }
        }

        return [
            'ready_count' => $ready,
            'checked_in_count' => $checkedIn,
            'checked_in_pax' => $checkedInPax,
            'unpaid_count' => $unpaid,
        ];
    }

    public function logout(bool $confirmed = false): void
    {
        if (! $confirmed) {
            return;
        }

        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        $this->redirect(route('login'));
    }
};
?>

<div
    x-data="{
        showLogoutConfirm: false,
        loggingOut: false,
        cameraActive: false,
        cameraStarting: false,
        cameraError: '',
        facingMode: 'environment',
        autoCheckInOnScan: false,
        lastScannedText: '',
        lastScanAt: 0,
        stream: null,
        scanTimer: null,
        barcodeDetector: null,

        init() {
            if ('BarcodeDetector' in window) {
                try {
                    this.barcodeDetector = new window.BarcodeDetector({ formats: ['qr_code'] });
                } catch (e) {
                    this.barcodeDetector = null;
                }
            }
        },

        playBeep() {
            try {
                if (navigator.vibrate) navigator.vibrate(120);
                const Ctx = window.AudioContext || window.webkitAudioContext;
                if (!Ctx) return;
                const ctx = new Ctx();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.value = 880;
                gain.gain.value = 0.08;
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                setTimeout(() => { osc.stop(); ctx.close(); }, 110);
            } catch (e) {}
        },

        async startCamera() {
            this.cameraError = '';
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                if (this.$refs.nativePhotoQrInput) {
                    this.$refs.nativePhotoQrInput.click();
                    return;
                }
                this.cameraError = 'Browser HP membatasi kamera video langsung pada koneksi non-HTTPS. Gunakan tombol Ambil Foto QR atau ketik kode QR.';
                return;
            }

            this.stopCamera();
            this.cameraStarting = true;

            try {
                let mediaStream;
                try {
                    mediaStream = await navigator.mediaDevices.getUserMedia({
                        audio: false,
                        video: {
                            facingMode: { ideal: this.facingMode },
                            width: { ideal: 1280 },
                            height: { ideal: 720 }
                        }
                    });
                } catch (firstErr) {
                    mediaStream = await navigator.mediaDevices.getUserMedia({ audio: false, video: true });
                }

                this.stream = mediaStream;
                this.cameraActive = true;

                await this.$nextTick();
                const video = this.$refs.qrVideo;
                if (video) {
                    video.srcObject = mediaStream;
                    video.setAttribute('playsinline', 'true');
                    await video.play();
                }

                this.scanTimer = setInterval(() => this.scanVideoFrame(), 180);
            } catch (err) {
                this.cameraActive = false;
                if (err && (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError')) {
                    this.cameraError = 'Izin kamera ditolak. Silakan klik ikon kunci/kamera di address bar browser HP Anda lalu pilih Izinkan (Allow).';
                } else if (err && err.name === 'NotFoundError') {
                    this.cameraError = 'Perangkat kamera tidak ditemukan pada perangkat ini.';
                } else {
                    this.cameraError = 'Tidak dapat membuka kamera (' + (err?.message || 'periksa izin kamera browser') + '). Anda tetap dapat memakai tombol Ambil Foto QR atau mengetik kode.';
                }
            } finally {
                this.cameraStarting = false;
            }
        },

        stopCamera() {
            if (this.scanTimer) {
                clearInterval(this.scanTimer);
                this.scanTimer = null;
            }
            if (this.stream) {
                this.stream.getTracks().forEach(track => track.stop());
                this.stream = null;
            }
            if (this.$refs.qrVideo) {
                this.$refs.qrVideo.srcObject = null;
            }
            this.cameraActive = false;
        },

        async switchCamera() {
            this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
            if (this.cameraActive) {
                await this.startCamera();
            }
        },

        async scanVideoFrame() {
            const video = this.$refs.qrVideo;
            if (!video || video.readyState < 2) return;

            const vw = video.videoWidth;
            const vh = video.videoHeight;
            if (!vw || !vh) return;

            try {
                // 1. Prioritas: Native BarcodeDetector (sangat cepat di Chrome Android / Edge)
                if (this.barcodeDetector) {
                    const codes = await this.barcodeDetector.detect(video);
                    if (codes && codes.length > 0 && codes[0].rawValue) {
                        this.onQrDetected(codes[0].rawValue);
                        return;
                    }
                }

                // 2. Universal Fallback: jsQR (mendukung iOS Safari, Firefox, Desktop & semua HP)
                if (typeof window.jsQR === 'function') {
                    const canvas = this.$refs.qrCanvas;
                    const maxSide = 640;
                    const scale = Math.min(1, maxSide / Math.max(vw, vh));
                    const cw = Math.max(1, Math.round(vw * scale));
                    const ch = Math.max(1, Math.round(vh * scale));
                    canvas.width = cw;
                    canvas.height = ch;
                    const ctx = canvas.getContext('2d', { willReadFrequently: true });
                    ctx.drawImage(video, 0, 0, cw, ch);
                    const imageData = ctx.getImageData(0, 0, cw, ch);
                    const result = window.jsQR(imageData.data, cw, ch, { inversionAttempts: 'attemptBoth' });
                    if (result && result.data) {
                        this.onQrDetected(result.data);
                    }
                }
            } catch (e) {}
        },

        async handlePhotoScan(event) {
            this.cameraError = '';
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = async () => {
                try {
                    if (this.barcodeDetector) {
                        const codes = await this.barcodeDetector.detect(img);
                        if (codes && codes.length > 0 && codes[0].rawValue) {
                            this.onQrDetected(codes[0].rawValue);
                            URL.revokeObjectURL(url);
                            event.target.value = '';
                            return;
                        }
                    }

                    if (typeof window.jsQR === 'function') {
                        const canvas = this.$refs.qrCanvas;
                        const ctx = canvas.getContext('2d', { willReadFrequently: true });
                        const sizes = [900, 1400, 500];
                        for (const maxDim of sizes) {
                            const scale = Math.min(1, maxDim / Math.max(img.naturalWidth || img.width, img.naturalHeight || img.height));
                            const w = Math.max(1, Math.round((img.naturalWidth || img.width) * scale));
                            const h = Math.max(1, Math.round((img.naturalHeight || img.height) * scale));
                            canvas.width = w;
                            canvas.height = h;
                            ctx.fillStyle = '#ffffff';
                            ctx.fillRect(0, 0, w, h);
                            ctx.drawImage(img, 0, 0, w, h);
                            const imgData = ctx.getImageData(0, 0, w, h);
                            const decoded = window.jsQR(imgData.data, w, h, { inversionAttempts: 'attemptBoth' });
                            if (decoded && decoded.data) {
                                this.onQrDetected(decoded.data);
                                URL.revokeObjectURL(url);
                                event.target.value = '';
                                return;
                            }
                        }
                    }

                    this.cameraError = 'Kode QR tidak terbaca dari gambar tersebut. Pastikan QR terlihat jelas dan terang, atau ketik kode BP-... secara manual.';
                } catch (err) {
                    this.cameraError = 'Gagal memproses gambar QR. Silakan coba lagi atau ketik kode secara manual.';
                } finally {
                    URL.revokeObjectURL(url);
                    event.target.value = '';
                }
            };
            img.onerror = () => {
                URL.revokeObjectURL(url);
                this.cameraError = 'File gambar tidak dapat dibaca.';
            };
            img.src = url;
        },

        onQrDetected(rawValue) {
            const cleanVal = (rawValue || '').trim();
            if (!cleanVal) return;

            const now = Date.now();
            if (cleanVal === this.lastScannedText && (now - this.lastScanAt) < 2500) {
                return;
            }
            this.lastScannedText = cleanVal;
            this.lastScanAt = now;

            this.playBeep();
            this.stopCamera();
            $wire.handleCameraScan(cleanVal, this.autoCheckInOnScan);
        }
    }"
    @beforeunload.window="stopCamera()"
    class="petugas-clean-ui min-h-screen bg-[#F8FAFC] text-[#111827] antialiased"
>
    <!-- Library Pemindai QR Universal (jsQR) untuk iOS Safari, Android Chrome & Desktop -->
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js" defer></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        .petugas-clean-ui {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #111827;
            letter-spacing: -0.01em;
            font-variant-numeric: tabular-nums;
        }

        .petugas-clean-ui [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Canvas Tersembunyi untuk Pemrosesan Frame QR -->
    <canvas x-ref="qrCanvas" class="hidden"></canvas>

    <!-- =================================================================== -->
    <!-- HEADER PORTAL PETUGAS (BERSIH, RINGKAS & OPTIMAL DI LAYAR HP)       -->
    <!-- =================================================================== -->
    <header class="border-b border-gray-200 bg-white sticky top-0 z-40">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 sm:px-6 py-3.5 gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <img 
                    src="{{ asset('images/logo-buntu-pasang.png') }}" 
                    alt="Logo Buntu Pasang"
                    class="h-9 w-9 shrink-0 rounded-lg object-cover border border-gray-200 bg-white"
                >
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h1 class="text-sm sm:text-base font-semibold text-gray-900 truncate">
                            Validasi Tiket &amp; Pemindai QR
                        </h1>
                        <span class="hidden sm:inline-block rounded border border-green-200 bg-green-50 px-2 py-0.5 text-[11px] font-medium text-green-800">
                            Petugas Loket
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 truncate">
                        Wisata Alam Buntu Pasang • {{ auth()->user()->name ?? 'Petugas' }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button 
                    type="button"
                    @click="showLogoutConfirm = true"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white hover:bg-red-50 hover:text-red-700 hover:border-red-200 px-3 py-1.5 text-xs font-medium text-gray-700 transition cursor-pointer"
                >
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </div>
        </div>
    </header>

    @php
        $stats = $this->gateStats;
        $queueList = $this->filteredReservations;
    @endphp

    <!-- =================================================================== -->
    <!-- KONTEN UTAMA (MOBILE-FIRST: SCANNER & DATA PENGUNJUNG DI ATAS)      -->
    <!-- =================================================================== -->
    <main wire:poll.4s="syncRealtimeQueue" class="mx-auto max-w-6xl px-4 sm:px-6 py-5 sm:py-7 space-y-5">

        <!-- Ringkasan Cepat Gerbang (3 Kartu Putih Bersih) -->
        <div class="grid grid-cols-3 gap-2.5 sm:gap-4">
            <div class="rounded-xl border border-gray-200 bg-white p-3 sm:p-4">
                <span class="block text-[11px] sm:text-xs font-medium text-gray-500">Siap Check-In</span>
                <div class="mt-1 flex items-baseline gap-1">
                    <span class="text-lg sm:text-2xl font-semibold text-gray-900">{{ $stats['ready_count'] }}</span>
                    <span class="text-[11px] text-gray-500">Tiket</span>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-3 sm:p-4">
                <span class="block text-[11px] sm:text-xs font-medium text-gray-500">Sudah Masuk</span>
                <div class="mt-1 flex items-baseline gap-1.5 flex-wrap">
                    <span class="text-lg sm:text-2xl font-semibold text-green-700">{{ $stats['checked_in_count'] }}</span>
                    <span class="text-[11px] text-gray-500">({{ $stats['checked_in_pax'] }} Org)</span>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-3 sm:p-4">
                <span class="block text-[11px] sm:text-xs font-medium text-gray-500">Belum Verifikasi</span>
                <div class="mt-1 flex items-baseline gap-1">
                    <span class="text-lg sm:text-2xl font-semibold text-gray-900">{{ $stats['unpaid_count'] }}</span>
                    <span class="text-[11px] text-gray-500">Tiket</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">

            <!-- =========================================================== -->
            <!-- KOLOM KIRI / ATAS HP (5 Kolom): KAMERA QR + INPUT KODE      -->
            <!-- =========================================================== -->
            <div class="lg:col-span-5 space-y-5">

                <!-- KARTU PEMINDAI KAMERA HP & INPUT KODE BOOKING -->
                <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5 space-y-4">
                    <div>
                        <h2 class="text-[15px] font-semibold text-gray-900">
                            Pindai Kode QR atau Ketik Kode Tiket
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Izinkan akses kamera pada handphone untuk memindai QR E-Tiket pengunjung, atau ketik kode yang tertera di bawah QR.
                        </p>
                    </div>

                    <!-- Tombol Aksi Kamera HP -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <button
                            type="button"
                            x-show="!cameraActive"
                            @click="startCamera()"
                            :disabled="cameraStarting"
                            class="flex items-center justify-center gap-2 rounded-lg bg-green-700 hover:bg-green-800 disabled:opacity-60 px-4 py-2.5 text-xs sm:text-[13px] font-medium text-white transition cursor-pointer"
                        >
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                            </svg>
                            <span x-text="cameraStarting ? 'Meminta Izin Kamera...' : 'Buka Kamera Pemindai QR'"></span>
                        </button>

                        <button
                            type="button"
                            x-show="cameraActive"
                            x-cloak
                            @click="stopCamera()"
                            class="flex items-center justify-center gap-2 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 px-4 py-2.5 text-xs sm:text-[13px] font-medium text-red-700 transition cursor-pointer"
                        >
                            <span>Tutup Kamera</span>
                        </button>

                        <!-- Alternatif Foto Kamera Langsung / Galeri HP -->
                        <label class="flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 px-4 py-2.5 text-xs sm:text-[13px] font-medium text-gray-700 transition cursor-pointer">
                            <svg class="h-4 w-4 shrink-0 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                            </svg>
                            <span>Ambil Foto / Galeri QR</span>
                            <input
                                type="file"
                                x-ref="nativePhotoQrInput"
                                accept="image/*"
                                capture="environment"
                                @change="handlePhotoScan($event)"
                                class="hidden"
                            >
                        </label>
                    </div>

                    <!-- Layar Live Viewfinder Kamera HP -->
                    <div x-show="cameraActive" x-cloak class="space-y-2.5">
                        <div class="relative overflow-hidden rounded-xl border border-gray-300 bg-gray-900 aspect-[4/3]">
                            <video
                                x-ref="qrVideo"
                                playsinline
                                autoplay
                                muted
                                class="h-full w-full object-cover"
                            ></video>

                            <!-- Bingkai Fokus Pemindai QR di Tengah -->
                            <div class="pointer-events-none absolute inset-0 flex items-center justify-center p-6">
                                <div class="relative h-48 w-48 sm:h-52 sm:w-52 rounded-xl border border-white/40 shadow-[0_0_0_9999px_rgba(0,0,0,0.38)]">
                                    <span class="absolute -top-0.5 -left-0.5 h-6 w-6 border-t-4 border-l-4 border-green-400 rounded-tl-md"></span>
                                    <span class="absolute -top-0.5 -right-0.5 h-6 w-6 border-t-4 border-r-4 border-green-400 rounded-tr-md"></span>
                                    <span class="absolute -bottom-0.5 -left-0.5 h-6 w-6 border-b-4 border-l-4 border-green-400 rounded-bl-md"></span>
                                    <span class="absolute -bottom-0.5 -right-0.5 h-6 w-6 border-b-4 border-r-4 border-green-400 rounded-br-md"></span>
                                </div>
                            </div>

                            <!-- Kontrol Atas Kamera (Ganti Kamera Belakang/Depan) -->
                            <div class="absolute top-2.5 left-2.5 right-2.5 flex items-center justify-between">
                                <span class="rounded-md bg-black/65 px-2.5 py-1 text-[11px] font-medium text-white">
                                    Arahkan ke Kode QR Pengunjung...
                                </span>
                                <button
                                    type="button"
                                    @click="switchCamera()"
                                    class="rounded-md bg-white/90 hover:bg-white px-2.5 py-1 text-[11px] font-medium text-gray-900 shadow-xs cursor-pointer"
                                >
                                    Putar Kamera
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Pesan Kendala Izin Kamera bila Ditolak -->
                    <div x-show="cameraError" x-cloak class="rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700 leading-relaxed">
                        <span x-text="cameraError"></span>
                    </div>

                    <!-- Opsi Check-In Langsung saat Scan Kamera -->
                    <label class="flex items-center gap-2.5 pt-0.5 cursor-pointer select-none">
                        <input
                            type="checkbox"
                            x-model="autoCheckInOnScan"
                            class="h-4 w-4 rounded border-gray-300 text-green-700"
                        >
                        <span class="text-xs text-gray-600">
                            Langsung konfirmasi Check-In otomatis saat QR valid dipindai kamera
                        </span>
                    </label>

                    <!-- Input Ketik Kode QR / Kode Booking (Otomatis Memuat Data Saat Diketik) -->
                    <form wire:submit="checkTicketManual" class="border-t border-gray-100 pt-3.5 space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-medium text-gray-700">
                                Atau Ketik Kode pada QR Pengunjung
                            </label>
                            <span wire:loading wire:target="scanInput,checkTicketManual,handleCameraScan" class="text-[11px] font-medium text-green-700">
                                Memuat data...
                            </span>
                        </div>

                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <input
                                    type="text"
                                    wire:model.live.debounce.250ms="scanInput"
                                    placeholder="Ketik BP-7030DD atau 7030DD..."
                                    autocomplete="off"
                                    class="w-full rounded-lg border border-gray-300 bg-white pl-3.5 pr-9 py-2.5 font-mono text-sm font-semibold uppercase text-gray-900 placeholder:font-sans placeholder:font-normal placeholder:normal-case placeholder:text-gray-400 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/15"
                                >
                                @if ($scanInput !== '')
                                    <button
                                        type="button"
                                        wire:click="clearCurrentTicket"
                                        title="Bersihkan Kode"
                                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-700 cursor-pointer"
                                    >
                                        ✕
                                    </button>
                                @endif
                            </div>

                            <button
                                type="submit"
                                class="shrink-0 rounded-lg border border-gray-300 bg-gray-50 hover:bg-gray-100 px-4 py-2.5 text-xs font-medium text-gray-800 transition cursor-pointer"
                            >
                                Cek Kode
                            </button>
                        </div>
                        <p class="text-[11px] text-gray-400">
                            Data pengunjung otomatis dimuat begitu kode selesai dipindai atau diketik.
                        </p>
                    </form>
                </div>

                <!-- ======================================================= -->
                <!-- HASIL PEMUATAN OTOMATIS DATA PENGUNJUNG                 -->
                <!-- ======================================================= -->
                @if ($scannedTicket)
                    <div class="rounded-xl border border-gray-200 bg-white overflow-hidden">
                        <!-- Banner Status Tiket -->
                        @if ($statusType === 'ready')
                            <div class="border-b border-green-200 bg-green-50 px-5 py-3.5 flex items-start justify-between gap-3">
                                <div>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-800">
                                        <span class="h-2 w-2 rounded-full bg-green-600"></span>
                                        TIKET VALID &amp; PEMBAYARAN LUNAS
                                    </span>
                                    <p class="text-xs text-green-700 mt-0.5">{{ $scanMessage }}</p>
                                </div>
                                <span class="shrink-0 rounded border border-green-200 bg-white px-2 py-0.5 font-mono text-xs font-semibold text-green-800">
                                    {{ $scannedTicket['booking_code'] }}
                                </span>
                            </div>
                        @elseif ($statusType === 'checked_in')
                            <div class="border-b border-green-200 bg-green-700 px-5 py-3.5 text-white flex items-start justify-between gap-3">
                                <div>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                                        ✓ CHECK-IN BERHASIL DIVALIDASI
                                    </span>
                                    <p class="text-xs text-green-50 mt-0.5">{{ $scanMessage }}</p>
                                </div>
                                <span class="shrink-0 rounded bg-white/15 px-2 py-0.5 font-mono text-xs font-semibold text-white">
                                    {{ $scannedTicket['booking_code'] }}
                                </span>
                            </div>
                        @elseif ($statusType === 'already_checked_in')
                            <div class="border-b border-gray-200 bg-gray-100 px-5 py-3.5 flex items-start justify-between gap-3">
                                <div>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-900">
                                        ℹ️ TIKET SUDAH PERNAH CHECK-IN
                                    </span>
                                    <p class="text-xs text-gray-600 mt-0.5">{{ $scanMessage }}</p>
                                </div>
                                <span class="shrink-0 rounded border border-gray-300 bg-white px-2 py-0.5 font-mono text-xs font-semibold text-gray-800">
                                    {{ $scannedTicket['booking_code'] }}
                                </span>
                            </div>
                        @elseif ($statusType === 'unpaid')
                            <div class="border-b border-red-200 bg-red-50 px-5 py-3.5 flex items-start justify-between gap-3">
                                <div>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-800">
                                        ✕ PEMBAYARAN BELUM DIVERIFIKASI ADMIN
                                    </span>
                                    <p class="text-xs text-red-700 mt-0.5">{{ $scanMessage }}</p>
                                </div>
                                <span class="shrink-0 rounded border border-red-200 bg-white px-2 py-0.5 font-mono text-xs font-semibold text-red-700">
                                    {{ $scannedTicket['booking_code'] }}
                                </span>
                            </div>
                        @endif

                        <!-- Rincian Lengkap Data Pengunjung yang Telah Diinput -->
                        <div class="p-5 space-y-4">
                            <div class="flex items-start justify-between gap-3 border-b border-gray-100 pb-3.5">
                                <div>
                                    <span class="block text-[11px] font-medium uppercase tracking-wider text-gray-400">
                                        Nama Pengunjung / Ketua Rombongan
                                    </span>
                                    <h3 class="mt-0.5 text-base sm:text-lg font-semibold text-gray-900">
                                        {{ $scannedTicket['nama'] ?? '-' }}
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $scannedTicket['telepon'] ?? '-' }} • {{ $scannedTicket['asal'] ?? '-' }}
                                    </p>
                                </div>

                                <!-- Sorotan Jumlah Orang untuk Dihitung Petugas di Gerbang -->
                                <div class="shrink-0 rounded-lg border border-gray-200 bg-gray-50 px-3.5 py-2 text-center">
                                    <span class="block text-lg font-semibold text-gray-900 leading-none">
                                        {{ $scannedTicket['jumlah'] ?? 1 }}
                                    </span>
                                    <span class="block text-[10px] font-medium text-gray-500 mt-0.5">
                                        Orang
                                    </span>
                                </div>
                            </div>

                            <!-- Tabel Data Inputan Reservasi -->
                            <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
                                <div>
                                    <dt class="text-gray-500">Tanggal Kunjungan</dt>
                                    <dd class="mt-0.5 font-medium text-gray-900">{{ $scannedTicket['tanggal'] ?? '-' }}</dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Kategori Tiket</dt>
                                    <dd class="mt-0.5 font-medium capitalize text-gray-900">
                                        {{ $scannedTicket['kategori'] ?? 'individu' }} ({{ $scannedTicket['jumlah'] ?? 1 }} Orang)
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Kota / Daerah Asal</dt>
                                    <dd class="mt-0.5 font-medium text-gray-900">{{ $scannedTicket['asal'] ?? '-' }}</dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Waktu Pendaftaran</dt>
                                    <dd class="mt-0.5 font-medium text-gray-900">{{ $scannedTicket['created_at'] ?? '-' }}</dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Total &amp; Metode Bayar</dt>
                                    <dd class="mt-0.5 font-semibold text-gray-900">
                                        Rp {{ number_format((int) ($scannedTicket['total_harga'] ?? 0), 0, ',', '.') }}
                                        <span class="font-normal uppercase text-gray-500">({{ $scannedTicket['metode_bayar'] ?? 'qris' }})</span>
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Status Pembayaran</dt>
                                    <dd class="mt-0.5">
                                        @if (($scannedTicket['status'] ?? '') === 'Terverifikasi')
                                            <span class="inline-block rounded border border-green-200 bg-green-50 px-2 py-0.5 text-[11px] font-medium text-green-800">
                                                Terverifikasi
                                            </span>
                                        @else
                                            <span class="inline-block rounded border border-red-200 bg-red-50 px-2 py-0.5 text-[11px] font-medium text-red-700">
                                                Menunggu Verifikasi
                                            </span>
                                        @endif
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Status Gerbang</dt>
                                    <dd class="mt-0.5 font-medium {{ ($scannedTicket['checkin_status'] ?? '') === 'Sudah Check-In' ? 'text-green-700' : 'text-gray-700' }}">
                                        {{ $scannedTicket['checkin_status'] ?? 'Belum Check-In' }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Waktu Check-In</dt>
                                    <dd class="mt-0.5 font-medium text-gray-900">
                                        {{ $scannedTicket['checkin_at'] ?? '-' }}
                                    </dd>
                                </div>
                            </dl>

                            @if (! empty($scannedTicket['bukti_bayar']))
                                <div class="border-t border-gray-100 pt-3 flex items-center justify-between">
                                    <span class="text-xs text-gray-500">Lampiran Bukti Pembayaran:</span>
                                    <a
                                        href="{{ SiteContentManager::imageUrl($scannedTicket['bukti_bayar']) }}"
                                        target="_blank"
                                        class="text-xs font-medium text-green-700 hover:underline"
                                    >
                                        Lihat Foto Bukti Bayar ↗
                                    </a>
                                </div>
                            @endif

                            <!-- Tombol Konfirmasi Validasi Masuk -->
                            <div class="border-t border-gray-100 pt-4 space-y-2">
                                @if (($scannedTicket['status'] ?? '') === 'Terverifikasi' && ($scannedTicket['checkin_status'] ?? '') !== 'Sudah Check-In')
                                    <button
                                        type="button"
                                        wire:click="confirmCheckIn('{{ $scannedTicket['booking_code'] }}')"
                                        class="w-full rounded-lg bg-green-700 hover:bg-green-800 py-3 px-4 text-sm font-medium text-white transition cursor-pointer"
                                    >
                                        ✓ Validasi &amp; Izinkan Masuk ({{ $scannedTicket['jumlah'] ?? 1 }} Orang)
                                    </button>
                                @elseif (($scannedTicket['checkin_status'] ?? '') === 'Sudah Check-In')
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button
                                            type="button"
                                            @click="startCamera()"
                                            wire:click="clearCurrentTicket"
                                            class="flex-1 rounded-lg bg-green-700 hover:bg-green-800 py-2.5 px-4 text-xs sm:text-sm font-medium text-white transition cursor-pointer"
                                        >
                                            Pindai Pengunjung Berikutnya
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="cancelCheckIn('{{ $scannedTicket['booking_code'] }}')"
                                            class="rounded-lg border border-gray-300 bg-white hover:bg-gray-50 py-2.5 px-3 text-xs font-medium text-gray-600 transition cursor-pointer"
                                        >
                                            Batalkan Check-In
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @elseif ($statusType === 'not_found' && $scanMessage !== '')
                    <div class="rounded-xl border border-red-200 bg-white p-5 space-y-1.5">
                        <span class="text-xs font-semibold text-red-700 block">
                            ✕ Data Tiket Tidak Ditemukan
                        </span>
                        <p class="text-xs text-gray-600">
                            {{ $scanMessage }}
                        </p>
                    </div>
                @endif

            </div>

            <!-- =========================================================== -->
            <!-- KOLOM KANAN / BAWAH HP (7 Kolom): DAFTAR RESERVASI PENGUNJUNG -->
            <!-- =========================================================== -->
            <div class="lg:col-span-7">
                <div class="rounded-xl border border-gray-200 bg-white overflow-hidden">
                    <div class="border-b border-gray-200 p-4 sm:p-5 space-y-3.5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-[15px] font-semibold text-gray-900">
                                    Daftar Tiket Pengunjung ({{ count($queueList) }})
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Ketuk salah satu pengunjung untuk langsung memuat rincian datanya ke panel validasi.
                                </p>
                            </div>

                            <!-- Filter Tab Status Check-In -->
                            <div class="flex items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 p-1">
                                <button
                                    type="button"
                                    wire:click="$set('filterQueue', 'all')"
                                    class="rounded-md px-2.5 py-1 text-xs transition cursor-pointer {{ $filterQueue === 'all' ? 'bg-white text-gray-900 font-semibold shadow-2xs border border-gray-200/80' : 'text-gray-600 font-medium hover:text-gray-900' }}"
                                >
                                    Semua ({{ count($reservations) }})
                                </button>
                                <button
                                    type="button"
                                    wire:click="$set('filterQueue', 'pending')"
                                    class="rounded-md px-2.5 py-1 text-xs transition cursor-pointer {{ $filterQueue === 'pending' ? 'bg-white text-gray-900 font-semibold shadow-2xs border border-gray-200/80' : 'text-gray-600 font-medium hover:text-gray-900' }}"
                                >
                                    Belum Masuk
                                </button>
                                <button
                                    type="button"
                                    wire:click="$set('filterQueue', 'checked_in')"
                                    class="rounded-md px-2.5 py-1 text-xs transition cursor-pointer {{ $filterQueue === 'checked_in' ? 'bg-white text-gray-900 font-semibold shadow-2xs border border-gray-200/80' : 'text-gray-600 font-medium hover:text-gray-900' }}"
                                >
                                    Sudah Masuk
                                </button>
                            </div>
                        </div>

                        <!-- Pencarian Nama / Kode di Daftar Antrean -->
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </span>
                            <input
                                type="text"
                                wire:model.live.debounce.200ms="searchQueue"
                                placeholder="Cari nama pengunjung, kode booking, atau asal daerah..."
                                class="w-full rounded-lg border border-gray-300 bg-white pl-9 pr-3.5 py-2 text-xs text-gray-900 placeholder-gray-400 focus:border-green-700 focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-50 text-xs font-medium text-gray-500">
                                    <th class="py-3 px-4">Kode Tiket</th>
                                    <th class="py-3 px-4">Data Pengunjung</th>
                                    <th class="py-3 px-4">Pax</th>
                                    <th class="py-3 px-4">Pembayaran</th>
                                    <th class="py-3 px-4">Gerbang</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($queueList as $res)
                                    @php
                                        $code = $res['booking_code'] ?? '';
                                        $isSelected = ($scannedTicket['booking_code'] ?? '') === $code && $code !== '';
                                    @endphp
                                    <tr wire:key="gate-{{ $res['id'] ?? $code }}" class="{{ $isSelected ? 'bg-green-50/50' : 'hover:bg-gray-50/70' }} transition">
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="font-mono text-xs font-semibold text-gray-900 block">{{ $code ?: '-' }}</span>
                                            <button
                                                type="button"
                                                wire:click="openQrPreview(@js($code), @js($res['nama'] ?? 'Pengunjung'))"
                                                class="mt-0.5 text-[11px] font-medium text-green-700 hover:underline cursor-pointer"
                                            >
                                                Lihat QR
                                            </button>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-medium text-gray-900">{{ $res['nama'] ?? '-' }}</div>
                                            <div class="text-xs text-gray-500">{{ $res['tanggal'] ?? '-' }} • {{ $res['asal'] ?? '-' }}</div>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap font-medium text-gray-700">
                                            {{ $res['jumlah'] ?? 1 }} Org
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if (($res['status'] ?? '') === 'Terverifikasi')
                                                <span class="inline-block rounded border border-green-200 bg-green-50 px-2 py-0.5 text-[11px] font-medium text-green-800">
                                                    Lunas
                                                </span>
                                            @else
                                                <span class="inline-block rounded border border-gray-200 bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-600">
                                                    Menunggu
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if (($res['checkin_status'] ?? '') === 'Sudah Check-In')
                                                <span class="inline-block rounded border border-green-200 bg-green-50 px-2 py-0.5 text-[11px] font-medium text-green-800">
                                                    ✓ Sudah Masuk
                                                </span>
                                            @else
                                                <span class="inline-block rounded border border-gray-200 bg-gray-50 px-2 py-0.5 text-[11px] font-medium text-gray-600">
                                                    Belum Scan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <button
                                                type="button"
                                                wire:click="selectTicket('{{ $code }}')"
                                                class="rounded-md border border-gray-300 bg-white hover:bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-800 transition cursor-pointer"
                                            >
                                                Cek Data
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-xs text-gray-400">
                                            Tidak ada tiket pengunjung yang sesuai dengan pencarian ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- =================================================================== -->
    <!-- MODAL PRATINJAU KODE QR ASLI (UNTUK UJI PINDAI KAMERA HP PETUGAS)    -->
    <!-- =================================================================== -->
    @if ($previewQrCode)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4" wire:click.self="closeQrPreview">
            <div class="w-full max-w-sm rounded-xl border border-gray-200 bg-white p-6 text-center space-y-4 shadow-lg">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <div class="text-left">
                        <h4 class="text-sm font-semibold text-gray-900">Kode QR E-Tiket Pengunjung</h4>
                        <p class="text-xs text-gray-500">{{ $previewQrName }}</p>
                    </div>
                    <button
                        type="button"
                        wire:click="closeQrPreview"
                        class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700 cursor-pointer"
                    >
                        ✕
                    </button>
                </div>

                <div class="mx-auto flex h-52 w-52 items-center justify-center rounded-xl border border-gray-200 bg-white p-2 [&>svg]:h-full [&>svg]:w-full">
                    {!! QrCodeSvg::generate('BUNTUPASANG|'.$previewQrCode, 200, '#111827', '#ffffff') !!}
                </div>

                <div>
                    <span class="block text-[11px] text-gray-400">Kode Tiket</span>
                    <span class="font-mono text-base font-semibold text-gray-900">{{ $previewQrCode }}</span>
                </div>

                <button
                    type="button"
                    wire:click="closeQrPreview"
                    class="w-full rounded-lg border border-gray-300 bg-white hover:bg-gray-50 py-2 text-xs font-medium text-gray-700 cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    @endif

    <!-- Modal Validasi Konfirmasi Keluar Sesi Login (Petugas) -->
    <div
        x-show="showLogoutConfirm"
        x-cloak
        style="display: none;"
        x-transition.opacity.duration.150ms
        @keydown.escape.window="if (!loggingOut) showLogoutConfirm = false"
        @click.self="if (!loggingOut) showLogoutConfirm = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="petugas-logout-title"
    >
        <div
            x-show="showLogoutConfirm"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="w-full max-w-sm rounded-2xl border border-gray-200 bg-white p-6 shadow-xl space-y-4"
        >
            <div class="flex items-start gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 border border-red-100 text-red-600">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 id="petugas-logout-title" class="text-sm sm:text-base font-semibold text-gray-900">
                        Konfirmasi Keluar Sesi
                    </h3>
                    <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                        Apakah Anda yakin ingin keluar dari sesi login <strong class="text-gray-900">{{ auth()->user()->name ?? 'Petugas' }}</strong>? Anda harus masuk kembali untuk memindai QR E-Tiket pengunjung.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-gray-100">
                <button
                    type="button"
                    :disabled="loggingOut"
                    @click="showLogoutConfirm = false"
                    class="rounded-lg border border-gray-300 bg-white hover:bg-gray-50 px-4 py-2 text-xs font-medium text-gray-700 transition cursor-pointer disabled:opacity-50"
                >
                    Batal
                </button>
                <button
                    type="button"
                    :disabled="loggingOut"
                    @click="loggingOut = true; stopCamera(); $wire.logout(true)"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-600 hover:bg-red-700 px-4 py-2 text-xs font-semibold text-white transition cursor-pointer disabled:opacity-60"
                >
                    <span x-text="loggingOut ? 'Mengakhiri Sesi...' : 'Ya, Keluar'"></span>
                </button>
            </div>
        </div>
    </div>
</div>
