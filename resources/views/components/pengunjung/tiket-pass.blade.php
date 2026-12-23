<?php

use App\Support\QrCodeSvg;
use App\Support\SiteContentManager;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('E-Tiket Resmi Kunjungan — Wisata Alam Buntu Pasang')] class extends Component
{
    public string $code = '';

    /** @var ?array<string, mixed> */
    public ?array $ticket = null;

    public function mount(string $code): void
    {
        $this->code = SiteContentManager::extractBookingCode($code) ?: strtoupper(trim($code));
        $this->refreshTicket();

        if ($this->ticket) {
            session(['bp_active_booking' => $this->ticket['booking_code']]);
        }
    }

    public function refreshTicket(): void
    {
        $this->ticket = SiteContentManager::findReservationByCode($this->code);
    }
};
?>

<div
    wire:poll.3s="refreshTicket"
    x-data="{
        copied: false,
        downloading: false,
        init() {
            @if ($ticket)
                try {
                    localStorage.setItem('bp_last_booking_code', @js($ticket['booking_code']));
                } catch (e) {}
            @endif
        },
        copyTicketLink() {
            navigator.clipboard?.writeText(window.location.href);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        },
        downloadTicketPng(bookingCode, visitorName, visitDate, categoryText, totalPaid) {
            const svgEl = this.$refs.qrSvgWrap?.querySelector('svg');
            if (!svgEl) return;
            this.downloading = true;

            const serializer = new XMLSerializer();
            const svgStr = serializer.serializeToString(svgEl);
            const svgBlob = new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(svgBlob);
            const img = new Image();

            img.onload = () => {
                const canvas = document.createElement('canvas');
                canvas.width = 800;
                canvas.height = 1080;
                const ctx = canvas.getContext('2d');

                // Latar putih bersih kartu tiket
                ctx.fillStyle = '#F8FAFC';
                ctx.fillRect(0, 0, 800, 1080);

                ctx.fillStyle = '#FFFFFF';
                ctx.strokeStyle = '#E5E7EB';
                ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.roundRect(40, 40, 720, 1000, 28);
                ctx.fill();
                ctx.stroke();

                // Header hijau khas Buntu Pasang
                ctx.fillStyle = '#15803D';
                ctx.beginPath();
                ctx.roundRect(40, 40, 720, 130, [28, 28, 0, 0]);
                ctx.fill();

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 28px Inter, Segoe UI, Arial, sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText('E-TIKET RESMI WISATA BUNTU PASANG', 400, 98);
                ctx.font = '500 18px Inter, Segoe UI, Arial, sans-serif';
                ctx.fillStyle = '#DCFCE7';
                ctx.fillText('Batu Sitanduk, Kec. Walenrang, Kab. Luwu • Tunjukkan QR ke Petugas Loket', 400, 134);

                // Gambar QR Code di Tengah
                ctx.strokeStyle = '#E5E7EB';
                ctx.lineWidth = 2;
                ctx.strokeRect(210, 210, 380, 380);
                ctx.drawImage(img, 225, 225, 350, 350);

                // Kode Booking
                ctx.fillStyle = '#6B7280';
                ctx.font = '600 16px Inter, Segoe UI, Arial, sans-serif';
                ctx.fillText('KODE TIKET / BOOKING', 400, 635);

                ctx.fillStyle = '#111827';
                ctx.font = 'bold 38px Consolas, monospace';
                ctx.fillText(bookingCode, 400, 682);

                // Garis putus-putus
                ctx.setLineDash([10, 8]);
                ctx.strokeStyle = '#D1D5DB';
                ctx.beginPath();
                ctx.moveTo(85, 720);
                ctx.lineTo(715, 720);
                ctx.stroke();
                ctx.setLineDash([]);

                // Detail Pengunjung
                const rows = [
                    ['Nama Pengunjung', visitorName],
                    ['Tanggal Kunjungan', visitDate],
                    ['Kategori & Jumlah', categoryText],
                    ['Total Pembayaran', totalPaid + ' (LUNAS)'],
                ];

                let y = 775;
                rows.forEach(([label, val]) => {
                    ctx.textAlign = 'left';
                    ctx.fillStyle = '#6B7280';
                    ctx.font = '500 20px Inter, Segoe UI, Arial, sans-serif';
                    ctx.fillText(label, 95, y);

                    ctx.textAlign = 'right';
                    ctx.fillStyle = '#111827';
                    ctx.font = 'bold 21px Inter, Segoe UI, Arial, sans-serif';
                    ctx.fillText(val, 705, y);
                    y += 56;
                });

                URL.revokeObjectURL(url);
                const pngUrl = canvas.toDataURL('image/png');
                const a = document.createElement('a');
                a.href = pngUrl;
                a.download = 'E-Tiket-BuntuPasang-' + bookingCode + '.png';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                this.downloading = false;
            };
            img.onerror = () => {
                URL.revokeObjectURL(url);
                this.downloading = false;
            };
            img.src = url;
        }
    }"
    class="min-h-screen bg-[#F8FAFC] text-gray-900 py-8 px-4 flex flex-col items-center justify-center font-sans antialiased"
>
    <div class="w-full max-w-md space-y-4">
        <!-- Navigasi Atas -->
        <div class="flex items-center justify-between">
            <a
                href="{{ route('pengunjung.dashboard') }}"
                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 transition"
            >
                ← Beranda Buntu Pasang
            </a>

            <button
                type="button"
                @click="copyTicketLink()"
                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 transition cursor-pointer"
            >
                <span x-text="copied ? '✓ Link Tersalin' : 'Salin Link Tiket'"></span>
            </button>
        </div>

        @if (! $ticket)
            <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center space-y-3 shadow-xs">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600 font-bold">
                    ✕
                </div>
                <h1 class="text-base font-semibold text-gray-900">E-Tiket Tidak Ditemukan</h1>
                <p class="text-xs text-gray-500">
                    Kode tiket <strong class="font-mono text-gray-800">{{ $code }}</strong> tidak terdaftar atau telah dihapus.
                </p>
                <a
                    href="{{ route('pengunjung.dashboard') }}"
                    class="inline-block rounded-lg bg-green-700 hover:bg-green-800 px-4 py-2 text-xs font-medium text-white transition"
                >
                    Kembali ke Beranda
                </a>
            </div>
        @else
            @php
                $isVerified = ($ticket['status'] ?? '') === 'Terverifikasi';
                $isCheckedIn = ($ticket['checkin_status'] ?? '') === 'Sudah Check-In';
                $bCode = (string) ($ticket['booking_code'] ?? $code);
                $catText = ucfirst((string) ($ticket['kategori'] ?? 'individu')).' ('.($ticket['jumlah'] ?? 1).' Orang)';
                $totalText = 'Rp '.number_format((int) ($ticket['total_harga'] ?? 0), 0, ',', '.');
            @endphp

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <!-- Header Kartu E-Tiket -->
                <div class="bg-green-700 px-5 py-4 text-white flex items-center justify-between">
                    <div>
                        <span class="block text-[11px] font-medium text-green-100 uppercase tracking-wider">
                            Official Digital Pass
                        </span>
                        <h1 class="text-base font-semibold leading-snug">
                            Wisata Alam Buntu Pasang
                        </h1>
                    </div>
                    <span class="rounded-lg bg-white/15 px-2.5 py-1 font-mono text-xs font-semibold text-white">
                        {{ $bCode }}
                    </span>
                </div>

                @if ($isVerified)
                    <!-- Status Check-In Real-Time (Otomatis Berubah Saat Di-Scan Petugas!) -->
                    @if ($isCheckedIn)
                        <div class="border-b border-green-200 bg-green-50 px-5 py-3 text-center">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-800">
                                ✓ SUDAH CHECK-IN DI GERBANG MASUK
                            </span>
                            @if (! empty($ticket['checkin_at']))
                                <span class="block text-[11px] text-green-700 mt-0.5">
                                    Waktu Masuk: {{ $ticket['checkin_at'] }}
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="border-b border-gray-100 bg-gray-50 px-5 py-2.5 text-center">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-green-800">
                                <span class="h-2 w-2 rounded-full bg-green-600 animate-ping"></span>
                                Pembayaran Terverifikasi • Siap Dipindai Petugas
                            </span>
                        </div>
                    @endif

                    <!-- Area Kode QR Asli -->
                    <div class="p-6 flex flex-col items-center border-b border-dashed border-gray-200">
                        <div
                            x-ref="qrSvgWrap"
                            class="p-3 rounded-xl border border-gray-200 bg-white h-52 w-52 flex items-center justify-center [&>svg]:h-full [&>svg]:w-full"
                        >
                            {!! QrCodeSvg::generate('BUNTUPASANG|'.$bCode, 200, '#111827', '#ffffff') !!}
                        </div>

                        <span class="mt-3 text-[11px] font-medium uppercase tracking-wider text-gray-400">
                            Kode Scan Loket Petugas
                        </span>
                        <span class="mt-0.5 font-mono text-xl font-bold tracking-wider text-gray-900">
                            {{ $bCode }}
                        </span>
                    </div>
                @else
                    <!-- Jika Masih Menunggu Verifikasi Admin (Otomatis Terbuka Begitu Admin Klik Verifikasi) -->
                    <div class="p-7 text-center space-y-3 border-b border-dashed border-gray-200">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                            <svg class="h-6 w-6 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3.5"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>
                        <span class="inline-block rounded-full bg-amber-50 border border-amber-200 px-3 py-0.5 text-[11px] font-semibold text-amber-800">
                            Menunggu Verifikasi Pembayaran Admin
                        </span>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Halaman ini memantau status secara <strong>real-time setiap 3 detik</strong>. Begitu Admin memverifikasi pembayaran Anda, Kode QR E-Tiket akan otomatis muncul di layar ini.
                        </p>
                    </div>
                @endif

                <!-- Rincian Data Pengunjung -->
                <div class="p-5 space-y-2.5 text-xs bg-white">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nama Pengunjung</span>
                        <span class="font-semibold text-gray-900">{{ $ticket['nama'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nomor WhatsApp</span>
                        <span class="font-medium text-gray-800">{{ $ticket['telepon'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kota / Daerah Asal</span>
                        <span class="font-medium text-gray-800">{{ $ticket['asal'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tanggal Kunjungan</span>
                        <span class="font-medium text-gray-800">{{ $ticket['tanggal'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kategori &amp; Jumlah</span>
                        <span class="font-semibold text-gray-900">{{ $catText }}</span>
                    </div>
                    <div class="flex justify-between border-t border-gray-100 pt-2.5 text-sm">
                        <span class="font-medium text-gray-700">Total Tagihan</span>
                        <span class="font-semibold text-green-700">{{ $totalText }}</span>
                    </div>
                </div>

                @if ($isVerified)
                    <div class="px-5 pb-5 pt-1 flex flex-col gap-2">
                        <button
                            type="button"
                            @click="downloadTicketPng(@js($bCode), @js($ticket['nama'] ?? '-'), @js($ticket['tanggal'] ?? '-'), @js($catText), @js($totalText))"
                            class="w-full rounded-lg bg-green-700 hover:bg-green-800 py-2.5 px-4 text-xs sm:text-sm font-medium text-white transition cursor-pointer"
                        >
                            <span x-text="downloading ? 'Menyiapkan Gambar PNG...' : '⬇ Simpan Gambar E-Tiket QR (.PNG)'"></span>
                        </button>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
