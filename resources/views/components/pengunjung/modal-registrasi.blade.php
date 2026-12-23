@php
    $showRegistrationModal = $this->showRegistrationModal;
    $registrationSuccess = $this->registrationSuccess;
    $paymentStep = $this->paymentStep ?? 'form';
    $modalMode = $this->modalMode ?? 'register';
    $ticketCheckinStatus = $this->ticketCheckinStatus ?? 'Belum Check-In';
    $ticketCheckinAt = $this->ticketCheckinAt ?? '';
    $reg_nama = $this->reg_nama;
    $bookingCode = $this->bookingCode;
    $paymentRefId = $this->paymentRefId ?? '';
    $paidAt = $this->paidAt ?? '';
    $reg_tanggal = $this->reg_tanggal;
    $reg_asal = $this->reg_asal;
    $reg_kategori = $this->reg_kategori;
    $reg_jumlah = $this->reg_jumlah;
    $reg_kode_voucher = $this->reg_kode_voucher;
    $reg_metode_bayar = $this->reg_metode_bayar;
    $reg_bank_tujuan = $this->reg_bank_tujuan;

    $pricing = $this->pricingConfig;
    $indNormal = (int) ($pricing['individu_normal_price'] ?? 25000);
    $indDisc = (int) ($pricing['individu_discount_percent'] ?? 20);
    $indFinal = \App\Support\SiteContentManager::discountedPricePerPerson('individu', $pricing);

    $romNormal = (int) ($pricing['rombongan_normal_price'] ?? 25000);
    $romDisc = (int) ($pricing['rombongan_discount_percent'] ?? 35);
    $romMin = max(2, (int) ($pricing['rombongan_min_pax'] ?? 5));
    $romFinal = \App\Support\SiteContentManager::discountedPricePerPerson('rombongan', $pricing);

    $qrisImageUrl = \App\Support\SiteContentManager::imageUrl($pricing['qris_image'] ?? 'images/QRIS.jpeg', 'images/QRIS.jpeg');
    $bankAccounts = is_array($pricing['bank_accounts'] ?? null) ? $pricing['bank_accounts'] : [];

    // Payload Kode QR E-Tiket Asli (Standar ISO/IEC 18004) yang dipindai Kamera HP Petugas Wisata
    $qrScanText = 'BUNTUPASANG|'.($bookingCode ?: 'BP-TICKET');
    $realQrSvg = \App\Support\QrCodeSvg::generate($qrScanText, 196, '#0f172a', '#ffffff');
@endphp

<!-- =================================================================== -->
<!-- MODAL POP-UP PENDAFTARAN, VERIFIKASI PEMBAYARAN OTOMATIS & QR TIKET -->
<!-- =================================================================== -->
@if ($showRegistrationModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-md p-4 overflow-y-auto">
        <div 
            :class="nightMode 
                ? 'border-[#e6dec8]/30 bg-[#121513] text-[#f4efe6] shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_25px_70px_rgba(0,0,0,0.95)]' 
                : 'border-white/20 bg-white text-slate-900 shadow-2xl'"
            class="relative my-8 w-full max-w-2xl overflow-hidden rounded-3xl border transition-colors duration-300"
        >
            
            <!-- Header Modal -->
            <div class="relative bg-gradient-to-r from-sky-900 via-indigo-900 to-slate-900 px-6 py-5 text-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/15 border border-white/25 backdrop-blur-md">
                            <svg class="h-5 w-5 text-amber-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-base sm:text-lg font-bold tracking-tight">
                                    @if ($paymentStep === 'checking')
                                        Memeriksa Pembayaran Anda...
                                    @elseif ($paymentStep === 'completed')
                                        Pembayaran Selesai • E-Tiket QR Resmi
                                    @else
                                        Registrasi Kunjungan Wisata Buntu Pasang
                                    @endif
                                </h3>
                                @if ($paymentStep === 'form' && $this->diskonKategoriPersen > 0)
                                    <span class="rounded-full bg-amber-400 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-950">
                                        Diskon {{ $this->diskonKategoriPersen }}% Aktif
                                    </span>
                                @elseif ($paymentStep === 'completed')
                                    <span class="rounded-full bg-emerald-400 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-950">
                                        ✓ Terverifikasi Sistem
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-sky-200/90">
                                @if ($paymentStep === 'checking')
                                    Mohon tunggu sebentar, sistem sedang memverifikasi mutasi pembayaran {{ strtoupper($reg_metode_bayar) }} Anda secara otomatis
                                @elseif ($paymentStep === 'completed')
                                    Tunjukkan Kode QR E-Tiket di bawah ini untuk di-scan oleh Petugas Loket Buntu Pasang
                                @else
                                    {{ $pricing['promo_banner_text'] ?? 'Isi data pengunjung & selesaikan pembayaran via QRIS atau Transfer Rekening' }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="closeRegistrationModal"
                        class="rounded-full bg-white/10 p-1.5 text-white/80 hover:bg-white/20 hover:text-white transition cursor-pointer"
                    >
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Tab Switcher Cepat: Reservasi Baru vs Cek E-Tiket / Ambil Ulang QR -->
                <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl bg-white/10 p-1">
                    <button
                        type="button"
                        wire:click="switchModalMode('register')"
                        class="rounded-lg py-2 px-3 text-xs font-bold transition cursor-pointer {{ $modalMode !== 'lookup' ? 'bg-white text-slate-900 shadow-xs' : 'text-white/85 hover:text-white' }}"
                    >
                        {{ ($paymentStep === 'completed' || $paymentStep === 'checking') && $bookingCode !== '' ? 'E-Tiket Aktif ('.$bookingCode.')' : '+ Buat Reservasi Baru' }}
                    </button>
                    <button
                        type="button"
                        wire:click="switchModalMode('lookup')"
                        class="rounded-lg py-2 px-3 text-xs font-bold transition cursor-pointer {{ $modalMode === 'lookup' ? 'bg-white text-slate-900 shadow-xs' : 'text-white/85 hover:text-white' }}"
                    >
                        🎫 Cek Tiket / Ambil Ulang QR
                    </button>
                </div>
            </div>

            <!-- =============================================================== -->
            <!-- MODE CEK E-TIKET / AMBIL ULANG KODE QR VIA NOMOR WHATSAPP       -->
            <!-- =============================================================== -->
            @if ($modalMode === 'lookup')
                <div class="max-h-[78vh] overflow-y-auto p-6 sm:p-7 space-y-5 text-slate-900 bg-white">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 space-y-1">
                        <h4 class="text-sm font-bold text-emerald-900">
                            Ambil Kembali Kode QR E-Tiket Anda
                        </h4>
                        <p class="text-xs text-emerald-800/90 leading-relaxed">
                            Halaman ter-refresh atau belum sempat menyimpan QR? Masukkan <strong>Nomor WhatsApp</strong> yang Anda gunakan saat reservasi (atau <strong>Kode Tiket BP-...</strong>) untuk menampilkan kembali E-Tiket QR Anda.
                        </p>
                    </div>

                    <form wire:submit="searchMyTickets" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Nomor WhatsApp atau Kode Tiket *
                                </label>
                                <input
                                    type="text"
                                    wire:model="lookupPhoneOrCode"
                                    placeholder="Contoh: 081234567890 atau BP-7030DD"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:border-emerald-600 focus:outline-none"
                                >
                                @error('lookupPhoneOrCode') <p class="mt-1 text-xs text-rose-600 font-semibold">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Nama Pendaftar (Opsional)
                                </label>
                                <input
                                    type="text"
                                    wire:model="lookupName"
                                    placeholder="Ketik sebagian nama untuk memfilter..."
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:border-emerald-600 focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <button
                                type="button"
                                wire:click="startNewReservationModal"
                                class="text-xs font-semibold text-slate-500 hover:text-slate-800 underline cursor-pointer"
                            >
                                + Buat Reservasi Kunjungan Baru
                            </button>

                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow transition cursor-pointer"
                            >
                                <span>Cari E-Tiket &amp; Kode QR</span>
                            </button>
                        </div>
                    </form>

                    @if (count($this->lookupResults) > 0)
                        <div class="border-t border-slate-200 pt-4 space-y-3">
                            <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                                Daftar Transaksi Ditemukan ({{ count($this->lookupResults) }})
                            </span>

                            @foreach ($this->lookupResults as $foundTicket)
                                @php
                                    $fCode = (string) ($foundTicket['booking_code'] ?? '');
                                    $fVerified = ($foundTicket['status'] ?? '') === 'Terverifikasi';
                                    $fCheckedIn = ($foundTicket['checkin_status'] ?? '') === 'Sudah Check-In';
                                @endphp
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 flex flex-wrap items-center justify-between gap-3">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-mono text-sm font-extrabold text-indigo-700">{{ $fCode }}</span>
                                            @if ($fVerified)
                                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-800">
                                                    ✓ Lunas • QR Tersedia
                                                </span>
                                            @else
                                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold text-amber-800">
                                                    ⏳ Menunggu Verifikasi
                                                </span>
                                            @endif
                                            @if ($fCheckedIn)
                                                <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-[10px] font-bold text-sky-800">
                                                    Sudah Check-In
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs font-bold text-slate-900">
                                            {{ $foundTicket['nama'] ?? '-' }} • {{ $foundTicket['jumlah'] ?? 1 }} Orang ({{ ucfirst($foundTicket['kategori'] ?? 'individu') }})
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Tgl Kunjungan: {{ $foundTicket['tanggal'] ?? '-' }} • Total: Rp {{ number_format((int) ($foundTicket['total_harga'] ?? 0), 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        wire:click="loadExistingReservation(@js($fCode), true)"
                                        class="rounded-xl bg-slate-900 hover:bg-emerald-600 px-4 py-2 text-xs font-bold text-white transition cursor-pointer"
                                    >
                                        {{ $fVerified ? 'Buka Kode QR →' : 'Pantau Verifikasi →' }}
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @elseif ($this->lookupSearched)
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-center space-y-1">
                            <p class="text-xs font-bold text-rose-700">
                                Tidak ditemukan data reservasi untuk nomor WhatsApp / kode tersebut.
                            </p>
                            <p class="text-[11px] text-rose-600">
                                Pastikan nomor WhatsApp sama persis dengan saat Anda mendaftar, atau masukkan Kode Tiket (BP-...).
                            </p>
                        </div>
                    @endif
                </div>

            <!-- =============================================================== -->
            <!-- TAHAP 2: MEMERIKSA PEMBAYARAN ANDA (REAL-TIME POLLING SERVER)   -->
            <!-- TIDAK OTOMATIS LUNAS! Menunggu Verifikasi Nyata (Webhook/Admin) -->
            <!-- =============================================================== -->
            @elseif ($paymentStep === 'checking')
                <div 
                    wire:poll.3s="checkPaymentStatus"
                    class="p-7 sm:p-9 text-center space-y-6"
                >
                    <!-- Animasi Radar Pengecekan Status Pembayaran -->
                    <div class="relative mx-auto flex h-24 w-24 items-center justify-center">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400/30"></span>
                        <span class="absolute inline-flex h-20 w-20 animate-pulse rounded-full bg-amber-500/20"></span>
                        <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-500 text-white shadow-lg shadow-amber-500/30">
                            <svg class="h-8 w-8 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3.5"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 border border-amber-300 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider text-amber-800">
                            <span class="h-2 w-2 rounded-full bg-amber-500 animate-ping"></span>
                            Status: Menunggu Verifikasi Pembayaran Nyata
                        </span>
                        <h4 class="text-xl font-extrabold text-slate-900">
                            Memeriksa Pembayaran {{ strtoupper($reg_metode_bayar) }} Anda...
                        </h4>
                        <p class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto">
                            Bukti pembayaran Anda telah diterima dengan Kode Booking <strong class="font-mono text-indigo-700">{{ $bookingCode }}</strong>. Sistem sedang mengecek status verifikasi setiap <strong>3 detik secara otomatis</strong>.
                        </p>
                    </div>

                    <!-- Rincian Status Pemeriksaan Nyata -->
                    <div class="mx-auto max-w-md rounded-2xl border border-slate-200 bg-slate-50 p-4 text-left space-y-3 text-xs">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <span class="text-slate-500">Kode Booking:</span>
                            <span class="font-mono font-extrabold text-indigo-700">{{ $bookingCode }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Nominal Pembayaran:</span>
                            <span class="font-extrabold text-emerald-600">Rp {{ number_format($this->totalHarga, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Status Saat Ini:</span>
                            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">⏳ Menunggu Verifikasi</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Kode QR E-Tiket:</span>
                            <span class="font-semibold text-slate-600">🔒 Terkunci (Muncul Otomatis Setelah Lunas)</span>
                        </div>

                        @if ($this->uploadedProofPath)
                            <div class="pt-2 border-t border-slate-200">
                                <span class="block text-[11px] font-bold text-slate-600 mb-1.5">Bukti Pembayaran yang Diunggah:</span>
                                <img 
                                    src="{{ \App\Support\SiteContentManager::imageUrl($this->uploadedProofPath) }}" 
                                    alt="Bukti Pembayaran" 
                                    class="h-32 w-full rounded-xl object-contain bg-white border border-slate-200 p-1"
                                >
                            </div>
                        @endif
                    </div>

                    <div class="rounded-xl border border-indigo-100 bg-indigo-50/70 px-4 py-3 text-[11px] text-indigo-900 max-w-md mx-auto leading-relaxed">
                        <strong>Jangan tutup jendela ini.</strong> Begitu pembayaran Anda terverifikasi oleh sistem / Admin Buntu Pasang, pop-up ini akan <strong>otomatis berubah</strong> menampilkan <strong>Pembayaran Selesai &amp; Kode QR E-Tiket</strong>.
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <button
                            type="button"
                            wire:click="checkPaymentStatus"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-2.5 text-xs font-extrabold text-white shadow transition cursor-pointer"
                        >
                            <span>↻ Cek Status Sekarang</span>
                        </button>
                        <button
                            type="button"
                            wire:click="closeRegistrationModal"
                            class="rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                        >
                            Tutup Sementara
                        </button>
                    </div>
                </div>

            <!-- =============================================================== -->
            <!-- TAHAP 3: POP-UP PEMBAYARAN SELESAI + KODE QR E-TIKET RESMI      -->
            <!--          (Real-Time Poll Check-In + Unduh PNG ke Galeri HP)     -->
            <!-- =============================================================== -->
            @elseif ($paymentStep === 'completed' || $registrationSuccess)
                <div
                    wire:poll.3s="checkPaymentStatus"
                    x-data="{
                        downloadingPng: false,
                        downloadQrTicketPng(bCode, vName, vDate, vCat, vTotal) {
                            const svgEl = this.$refs.modalQrWrap?.querySelector('svg');
                            if (!svgEl) return;
                            this.downloadingPng = true;

                            const serializer = new XMLSerializer();
                            const svgStr = serializer.serializeToString(svgEl);
                            const blob = new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' });
                            const url = URL.createObjectURL(blob);
                            const img = new Image();

                            img.onload = () => {
                                const canvas = document.createElement('canvas');
                                canvas.width = 800;
                                canvas.height = 1060;
                                const ctx = canvas.getContext('2d');

                                ctx.fillStyle = '#F8FAFC';
                                ctx.fillRect(0, 0, 800, 1060);

                                ctx.fillStyle = '#FFFFFF';
                                ctx.strokeStyle = '#CBD5E1';
                                ctx.lineWidth = 3;
                                ctx.beginPath();
                                ctx.roundRect(40, 40, 720, 980, 28);
                                ctx.fill();
                                ctx.stroke();

                                ctx.fillStyle = '#0F172A';
                                ctx.beginPath();
                                ctx.roundRect(40, 40, 720, 125, [28, 28, 0, 0]);
                                ctx.fill();

                                ctx.fillStyle = '#FFFFFF';
                                ctx.font = 'bold 27px Inter, Segoe UI, Arial, sans-serif';
                                ctx.textAlign = 'center';
                                ctx.fillText('E-TIKET RESMI WISATA BUNTU PASANG', 400, 96);
                                ctx.font = '500 18px Inter, Segoe UI, Arial, sans-serif';
                                ctx.fillStyle = '#6EE7B7';
                                ctx.fillText('Batu Sitanduk, Kec. Walenrang, Kab. Luwu • Scan QR di Loket Masuk', 400, 132);

                                ctx.strokeStyle = '#E2E8F0';
                                ctx.lineWidth = 2;
                                ctx.strokeRect(210, 200, 380, 380);
                                ctx.drawImage(img, 225, 215, 350, 350);

                                ctx.fillStyle = '#64748B';
                                ctx.font = '600 16px Inter, Segoe UI, Arial, sans-serif';
                                ctx.fillText('KODE TIKET / BOOKING', 400, 622);

                                ctx.fillStyle = '#0F172A';
                                ctx.font = 'bold 38px Consolas, monospace';
                                ctx.fillText(bCode, 400, 668);

                                ctx.setLineDash([10, 8]);
                                ctx.strokeStyle = '#CBD5E1';
                                ctx.beginPath();
                                ctx.moveTo(85, 706);
                                ctx.lineTo(715, 706);
                                ctx.stroke();
                                ctx.setLineDash([]);

                                const rows = [
                                    ['Nama Pengunjung', vName],
                                    ['Tanggal Kunjungan', vDate],
                                    ['Kategori & Jumlah', vCat],
                                    ['Status Pembayaran', vTotal + ' (LUNAS)'],
                                ];

                                let y = 762;
                                rows.forEach(([lbl, val]) => {
                                    ctx.textAlign = 'left';
                                    ctx.fillStyle = '#64748B';
                                    ctx.font = '500 20px Inter, Segoe UI, Arial, sans-serif';
                                    ctx.fillText(lbl, 95, y);

                                    ctx.textAlign = 'right';
                                    ctx.fillStyle = '#0F172A';
                                    ctx.font = 'bold 21px Inter, Segoe UI, Arial, sans-serif';
                                    ctx.fillText(val, 705, y);
                                    y += 55;
                                });

                                URL.revokeObjectURL(url);
                                const pngData = canvas.toDataURL('image/png');
                                const link = document.createElement('a');
                                link.href = pngData;
                                link.download = 'E-Tiket-BuntuPasang-' + bCode + '.png';
                                document.body.appendChild(link);
                                link.click();
                                document.body.removeChild(link);
                                this.downloadingPng = false;
                            };
                            img.onerror = () => {
                                URL.revokeObjectURL(url);
                                this.downloadingPng = false;
                            };
                            img.src = url;
                        }
                    }"
                    class="max-h-[82vh] overflow-y-auto p-6 sm:p-8 text-center space-y-5 bg-white text-slate-900"
                >
                    @if ($ticketCheckinStatus === 'Sudah Check-In')
                        <div class="rounded-2xl border-2 border-emerald-400 bg-emerald-50 p-4 text-emerald-900 space-y-1">
                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-emerald-800">
                                ✓ CHECK-IN GERBANG BERHASIL DIVALIDASI PETUGAS!
                            </span>
                            <p class="text-xs text-emerald-700">
                                Selamat berwisata di Buntu Pasang! {{ $ticketCheckinAt ? 'Waktu Check-In: '.$ticketCheckinAt : '' }}
                            </p>
                        </div>
                    @endif
                    
                    <!-- Header Status Pembayaran Selesai -->
                    <div class="space-y-2">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 shadow-inner ring-4 ring-emerald-50">
                            <svg class="h-8 w-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>

                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 border border-emerald-300 px-3.5 py-0.5 text-xs font-extrabold text-emerald-800 uppercase tracking-wider">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-ping"></span>
                            Pembayaran Selesai &amp; Terverifikasi
                        </span>

                        <h4 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                            E-Tiket Kunjungan Wisata Buntu Pasang
                        </h4>
                        <p class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto">
                            Tunjukkan <strong>Kode QR</strong> di bawah ini kepada <strong>Petugas Loket Wisata Buntu Pasang</strong> untuk di-scan saat memasuki kawasan wisata.
                        </p>
                    </div>

                    <!-- ======================================================= -->
                    <!-- KARTU E-TIKET QR RESMI (SCANNABLE BY PETUGAS WISATA)    -->
                    <!-- ======================================================= -->
                    <div class="mx-auto max-w-md overflow-hidden rounded-3xl border-2 border-slate-200 bg-gradient-to-b from-white to-slate-50 shadow-xl text-slate-900">
                        
                        <!-- Pita Atas E-Tiket -->
                        <div class="bg-slate-900 px-5 py-3 text-white flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                <span class="font-bold tracking-wider uppercase">Official E-Ticket Pass</span>
                            </div>
                            <span class="font-mono font-bold text-amber-300">{{ $bookingCode }}</span>
                        </div>

                        <!-- Area Utama Kode QR (Untuk Di-Scan Petugas) -->
                        <div class="p-6 flex flex-col items-center justify-center bg-white border-b border-dashed border-slate-300 relative">
                            <!-- Lekukan Sobekan Tiket Kiri & Kanan -->
                            <div class="absolute -bottom-3 -left-3 h-6 w-6 rounded-full bg-slate-900/80"></div>
                            <div class="absolute -bottom-3 -right-3 h-6 w-6 rounded-full bg-slate-900/80"></div>

                            <!-- Bingkai Scanner Kode QR -->
                            <div class="relative p-3.5 rounded-2xl border-2 border-slate-900 bg-white shadow-md">
                                <!-- Sudut Penanda Scan -->
                                <span class="pointer-events-none absolute -top-1 -left-1 h-4 w-4 border-t-4 border-l-4 border-emerald-600 rounded-tl-md"></span>
                                <span class="pointer-events-none absolute -top-1 -right-1 h-4 w-4 border-t-4 border-r-4 border-emerald-600 rounded-tr-md"></span>
                                <span class="pointer-events-none absolute -bottom-1 -left-1 h-4 w-4 border-b-4 border-l-4 border-emerald-600 rounded-bl-md"></span>
                                <span class="pointer-events-none absolute -bottom-1 -right-1 h-4 w-4 border-b-4 border-r-4 border-emerald-600 rounded-br-md"></span>

                                <!-- Kode QR SVG Standar ISO/IEC 18004 Asli (100% Dapat Dipindai Kamera HP Petugas & Offline) -->
                                <div x-ref="modalQrWrap" class="h-44 w-44 sm:h-48 sm:w-48 flex items-center justify-center [&>svg]:h-full [&>svg]:w-full">
                                    {!! $realQrSvg !!}
                                </div>
                            </div>

                            <!-- Kode Booking & Payload untuk Scanner Petugas -->
                            <div class="mt-3 text-center">
                                <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-400">
                                    Kode Scan Loket Petugas
                                </span>
                                <span class="mt-0.5 inline-block rounded-xl bg-slate-100 border border-slate-200 px-4 py-1 font-mono text-lg font-extrabold tracking-wider text-indigo-700">
                                    {{ $bookingCode }}
                                </span>
                            </div>
                        </div>

                        <!-- Rincian Data Pengunjung & Bukti Lunas -->
                        <div class="p-5 text-left text-xs space-y-2.5 bg-slate-50/80">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Nama Pengunjung:</span>
                                <span class="font-extrabold text-slate-900">{{ $reg_nama }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Tanggal Kunjungan:</span>
                                <span class="font-bold text-slate-800">{{ $reg_tanggal }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Kategori &amp; Jumlah:</span>
                                <span class="font-bold text-slate-800">{{ ucfirst($reg_kategori) }} ({{ $reg_jumlah }} Orang)</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Metode &amp; No. Referensi:</span>
                                <span class="font-mono font-semibold uppercase text-slate-700">{{ $paymentRefId ?: strtoupper($reg_metode_bayar) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Waktu Verifikasi:</span>
                                <span class="font-semibold text-slate-700">{{ $paidAt ?: now()->format('d M Y, H:i').' WITA' }}</span>
                            </div>
                            @if ($this->totalHemat > 0)
                                <div class="flex justify-between text-rose-600">
                                    <span>Potongan Diskon Promo:</span>
                                    <span class="font-bold">- Rp {{ number_format($this->totalHemat, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between border-t border-slate-200 pt-2.5 text-sm">
                                <span class="font-extrabold text-slate-800">Total Pembayaran Lunas:</span>
                                <span class="font-extrabold text-emerald-600">Rp {{ number_format($this->totalHarga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Unduh Gambar PNG ke HP, Link Permanen, Buat Baru & Tutup -->
                    <div class="flex flex-wrap items-center justify-center gap-2.5 pt-1">
                        <button
                            type="button"
                            @click="downloadQrTicketPng(@js($bookingCode), @js($reg_nama), @js($reg_tanggal), @js(ucfirst($reg_kategori).' ('.$reg_jumlah.' Orang)'), @js('Rp '.number_format($this->totalHarga, 0, ',', '.')))"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 px-4 py-2.5 text-xs font-extrabold text-white shadow-md transition cursor-pointer"
                        >
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            <span x-text="downloadingPng ? 'Menyimpan PNG...' : 'Simpan Gambar QR (.PNG)'"></span>
                        </button>

                        <a
                            href="{{ route('pengunjung.ticket-pass', ['code' => $bookingCode ?: 'BP-TICKET']) }}"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 px-3.5 py-2.5 text-xs font-bold text-slate-700 transition"
                        >
                            <span>Buka Link Tiket Permanen ↗</span>
                        </a>

                        <button
                            type="button"
                            wire:click="startNewReservationModal"
                            class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                        >
                            + Buat Reservasi Baru
                        </button>

                        <button
                            type="button"
                            wire:click="closeRegistrationModal"
                            class="rounded-xl bg-slate-900 hover:bg-slate-800 px-5 py-2.5 text-xs font-bold text-white transition cursor-pointer"
                        >
                            Tutup
                        </button>
                    </div>
                </div>

            <!-- =============================================================== -->
            <!-- TAHAP 1: FORM PENDAFTARAN & PEMBAYARAN QRIS / REKENING          -->
            <!-- =============================================================== -->
            @else
                <form
                    wire:key="registration-form-wrapper"
                    x-data="{
                        proofPreview: '',
                        uploadedServerPath: '',
                        proofName: '',
                        proofSizeText: '',
                        proofError: '',
                        isReadingProof: false,
                        uploadProgress: 0,
                        csrfToken: @js(csrf_token()),
                        uploadEndpoint: @js(route('pengunjung.upload-chunk', [], false)),
                        async uploadInSmallChunks(dataUrl, fileName) {
                            // Potong per 6.000 karakter (~6 KB) agar total POST body selalu < 16 KB
                            // sehingga PHP menyimpannya 100% di RAM dan tidak pernah membuat file temp di Windows Temp
                            const chunkSize = 6000;
                            const totalChunks = Math.ceil(dataUrl.length / chunkSize);
                            const uploadId = 'up_' + Date.now() + '_' + Math.random().toString(36).substring(2, 8);

                            for (let idx = 0; idx < totalChunks; idx++) {
                                const chunk = dataUrl.slice(idx * chunkSize, (idx + 1) * chunkSize);
                                const response = await fetch(this.uploadEndpoint, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || this.csrfToken
                                    },
                                    body: JSON.stringify({
                                        id: uploadId,
                                        idx: idx,
                                        total: totalChunks,
                                        name: fileName,
                                        folder: 'payments',
                                        chunk: chunk
                                    })
                                });

                                if (!response.ok) {
                                    throw new Error('Gagal mengunggah bagian ' + (idx + 1));
                                }

                                const res = await response.json();
                                if (!res.ok) {
                                    throw new Error(res.message || 'Gagal menyimpan bukti pembayaran.');
                                }

                                this.uploadProgress = Math.round(((idx + 1) / totalChunks) * 100);

                                if (res.done && res.path) {
                                    this.uploadedServerPath = res.path;
                                }
                            }
                        },
                        handleProofChange(event) {
                            this.proofError = '';
                            this.uploadedServerPath = '';
                            this.uploadProgress = 0;
                            const file = event.target.files && event.target.files[0];
                            if (!file) {
                                this.clearProof();
                                return;
                            }
                            const validExt = /\.(jpe?g|png|webp|gif)$/i.test(file.name || '');
                            if (!(file.type && file.type.startsWith('image/')) && !validExt) {
                                this.clearProof();
                                this.proofError = 'File harus berupa gambar (JPG, JPEG, PNG, atau WEBP).';
                                return;
                            }
                            if (file.size > 10 * 1024 * 1024) {
                                this.clearProof();
                                this.proofError = 'Ukuran gambar maksimal 10 MB.';
                                return;
                            }
                            this.isReadingProof = true;
                            this.proofName = file.name || 'bukti-pembayaran.jpg';
                            const reader = new FileReader();
                            reader.onerror = () => {
                                this.isReadingProof = false;
                                this.proofError = 'Gagal membaca file gambar. Silakan pilih ulang.';
                            };
                            reader.onload = (e) => {
                                const rawDataUrl = e.target.result;
                                const img = new Image();
                                img.onload = async () => {
                                    let finalDataUrl = rawDataUrl;
                                    try {
                                        const maxDim = 960;
                                        let w = img.naturalWidth || img.width;
                                        let h = img.naturalHeight || img.height;
                                        if (w > maxDim || h > maxDim) {
                                            if (w >= h) {
                                                h = Math.round(h * (maxDim / w));
                                                w = maxDim;
                                            } else {
                                                w = Math.round(w * (maxDim / h));
                                                h = maxDim;
                                            }
                                        }
                                        const canvas = document.createElement('canvas');
                                        canvas.width = w;
                                        canvas.height = h;
                                        const ctx = canvas.getContext('2d');
                                        ctx.fillStyle = '#ffffff';
                                        ctx.fillRect(0, 0, w, h);
                                        ctx.drawImage(img, 0, 0, w, h);
                                        finalDataUrl = canvas.toDataURL('image/jpeg', 0.78);
                                    } catch (err) {
                                        finalDataUrl = rawDataUrl;
                                    }

                                    this.proofPreview = finalDataUrl;
                                    const kb = Math.max(1, Math.round((finalDataUrl.length * 3 / 4) / 1024));
                                    this.proofSizeText = kb + ' KB';

                                    try {
                                        await this.uploadInSmallChunks(finalDataUrl, this.proofName);
                                    } catch (uploadErr) {
                                        this.uploadedServerPath = '';
                                        this.proofError = uploadErr.message || 'Gagal mengunggah bukti pembayaran. Silakan pilih ulang file.';
                                    } finally {
                                        this.isReadingProof = false;
                                    }
                                };
                                img.onerror = () => {
                                    this.isReadingProof = false;
                                    this.proofError = 'File gambar tidak dapat diproses. Gunakan screenshot JPG atau PNG.';
                                };
                                img.src = rawDataUrl;
                            };
                            reader.readAsDataURL(file);
                        },
                        clearProof() {
                            this.proofPreview = '';
                            this.uploadedServerPath = '';
                            this.proofName = '';
                            this.proofSizeText = '';
                            this.uploadProgress = 0;
                            if (this.$refs.proofFileInput) {
                                this.$refs.proofFileInput.value = '';
                            }
                        },
                        submitWithProof() {
                            if (this.isReadingProof) return;
                            if (!this.uploadedServerPath) {
                                this.proofError = 'Bukti pembayaran (screenshot struk QRIS / transfer) wajib diunggah sebelum melanjutkan.';
                                return;
                            }
                            this.proofError = '';
                            $wire.submitRegistration(this.uploadedServerPath);
                        }
                    }"
                    @submit.prevent="submitWithProof()"
                    class="max-h-[78vh] overflow-y-auto p-6 sm:p-7 space-y-6"
                >
                    
                    <!-- Banner Info Diskon Aktif dari Admin -->
                    <div class="rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 via-orange-50 to-rose-50 p-3.5 text-slate-800 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-white font-extrabold text-xs shadow-xs">
                                %
                            </span>
                            <div class="text-xs">
                                <p class="font-extrabold text-slate-900">
                                    Promo Diskon Tiket: Individu Hemat {{ $indDisc }}% • Rombongan Hemat {{ $romDisc }}%
                                </p>
                                <p class="text-[11px] text-slate-600">
                                    @if (!empty($pricing['voucher_active']) && !empty($pricing['voucher_code']))
                                        Gunakan kode voucher <strong class="text-rose-600 font-mono">{{ $pricing['voucher_code'] }}</strong> untuk ekstra diskon <strong>{{ $pricing['voucher_discount_percent'] }}%</strong>!
                                    @else
                                        Potongan harga diskon langsung diterapkan otomatis pada total tagihan Anda.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 1: Data Diri Pengunjung -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-indigo-600 mb-3">
                            1. Data Diri Pengunjung / Ketua Rombongan
                        </h4>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <!-- Nama Lengkap -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                                <input
                                    type="text"
                                    wire:model="reg_nama"
                                    placeholder="Masukkan nama lengkap"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                >
                                @error('reg_nama') <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Nomor WhatsApp -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif *</label>
                                <input
                                    type="tel"
                                    wire:model="reg_telepon"
                                    placeholder="Contoh: 081234567890"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                >
                                @error('reg_telepon') <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Tanggal Kunjungan -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Kunjungan *</label>
                                <input
                                    type="date"
                                    wire:model="reg_tanggal"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                >
                                @error('reg_tanggal') <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Kota / Daerah Asal -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Asal Kota / Daerah *</label>
                                <input
                                    type="text"
                                    wire:model="reg_asal"
                                    placeholder="Contoh: Kota Palopo"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                >
                                @error('reg_asal') <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Kategori Kunjungan -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Tiket &amp; Diskon</label>
                                <select
                                    wire:model.live="reg_kategori"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                >
                                    <option value="individu">
                                        Individu / Single — Rp {{ number_format($indFinal, 0, ',', '.') }}/org (Diskon {{ $indDisc }}%)
                                    </option>
                                    <option value="rombongan">
                                        Rombongan Min. {{ $romMin }} Org — Rp {{ number_format($romFinal, 0, ',', '.') }}/org (Diskon {{ $romDisc }}%)
                                    </option>
                                </select>
                            </div>

                            <!-- Jumlah Pengunjung -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Pengunjung (Orang) *</label>
                                <input
                                    type="number"
                                    min="1"
                                    max="100"
                                    wire:model.live="reg_jumlah"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                >
                                @error('reg_jumlah') <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Kode Voucher Diskon Tambahan (Opsional) -->
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">
                                    Kode Voucher Diskon Tambahan (Opsional)
                                </label>
                                <div class="flex items-center gap-2">
                                    <input
                                        type="text"
                                        wire:model.live.debounce.300ms="reg_kode_voucher"
                                        placeholder="Masukkan kode promo jika ada (contoh: {{ $pricing['voucher_code'] ?? 'BUNTUCERIA' }})"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm font-mono uppercase text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                    >
                                    @if ($this->voucherValid)
                                        <span class="shrink-0 rounded-xl bg-emerald-100 border border-emerald-300 px-3 py-2 text-xs font-extrabold text-emerald-700">
                                            ✓ Diskon +{{ $this->voucherPersen }}% Aktif!
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 2: Rincian Diskon & Metode Pembayaran (QRIS / Rekening Bank) -->
                    <div class="border-t border-slate-200 pt-5 space-y-4">
                        
                        <!-- Ringkasan Perhitungan Harga & Potongan Diskon -->
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-xs space-y-1.5 text-slate-700">
                            <div class="flex justify-between">
                                <span>Harga Normal ({{ $reg_jumlah }} org × Rp {{ number_format($this->hargaNormalPerOrang, 0, ',', '.') }}):</span>
                                <span class="line-through text-slate-400">Rp {{ number_format($this->totalHargaNormal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-emerald-700 font-semibold">
                                <span>Diskon Kategori {{ ucfirst($reg_kategori) }} ({{ $this->diskonKategoriPersen }}%):</span>
                                <span>- Rp {{ number_format($this->totalHargaNormal - $this->subtotalSetelahDiskonKategori, 0, ',', '.') }}</span>
                            </div>
                            @if ($this->voucherValid)
                                <div class="flex justify-between text-rose-600 font-semibold">
                                    <span>Ekstra Diskon Voucher ({{ strtoupper($reg_kode_voucher) }} • {{ $this->voucherPersen }}%):</span>
                                    <span>- Rp {{ number_format($this->nominalPotonganVoucher, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between border-t border-slate-200 pt-2 text-sm font-extrabold text-slate-900">
                                <span>Total Tagihan Setelah Diskon:</span>
                                <span class="text-emerald-600">Rp {{ number_format($this->totalHarga, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                                2. Pilih Metode Pembayaran &amp; Scan QRIS
                            </h4>
                            @if ($this->totalHemat > 0)
                                <span class="rounded-full bg-rose-100 px-3 py-0.5 text-[11px] font-bold text-rose-600">
                                    Anda Hemat Rp {{ number_format($this->totalHemat, 0, ',', '.') }}!
                                </span>
                            @endif
                        </div>

                        <!-- Tab Pilihan QRIS vs Transfer Rekening -->
                        <div class="grid grid-cols-2 gap-3 p-1 bg-slate-100 rounded-2xl">
                            <button
                                type="button"
                                wire:click="$set('reg_metode_bayar', 'qris')"
                                class="flex items-center justify-center gap-2 rounded-xl py-2.5 px-4 text-xs sm:text-sm font-bold transition cursor-pointer {{ $reg_metode_bayar === 'qris' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                            >
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                                </svg>
                                <span>QRIS (Deteksi Otomatis)</span>
                            </button>

                            <button
                                type="button"
                                wire:click="$set('reg_metode_bayar', 'rekening')"
                                class="flex items-center justify-center gap-2 rounded-xl py-2.5 px-4 text-xs sm:text-sm font-bold transition cursor-pointer {{ $reg_metode_bayar === 'rekening' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                            >
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                                </svg>
                                <span>Transfer Rekening</span>
                            </button>
                        </div>

                        @if ($reg_metode_bayar === 'qris')
                            <!-- TAMPILAN PEMBAYARAN QRIS -->
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center space-y-3">
                                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-0.5 text-[11px] font-bold text-emerald-700">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-ping"></span>
                                    <span>QRIS Auto-Verify • Semua E-Wallet &amp; Mobile Banking</span>
                                </div>

                                <p class="text-xs font-semibold text-slate-800">
                                    WISATA ALAM BUNTU PASANG PALOPO
                                </p>

                                <div class="mx-auto flex h-72 w-72 items-center justify-center overflow-hidden rounded-2xl border-2 border-slate-300 bg-white p-3 shadow-sm">
                                    <img
                                        src="{{ $qrisImageUrl }}"
                                        alt="QRIS Wisata Buntu Pasang"
                                        class="h-full w-full object-contain"
                                    >
                                </div>

                                <p class="text-[11px] text-slate-600 max-w-md mx-auto">
                                    Scan QRIS di atas sesuai nominal <strong>Rp {{ number_format($this->totalHarga, 0, ',', '.') }}</strong>. Setelah membayar, unggah screenshot struk pembayaran di bawah lalu klik <strong>&ldquo;Kirim Bukti &amp; Periksa Verifikasi Pembayaran&rdquo;</strong>.
                                </p>
                            </div>
                        @else
                            <!-- TAMPILAN PEMBAYARAN TRANSFER REKENING BANK -->
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                                <label class="block text-xs font-semibold text-slate-700">
                                    Pilih Rekening Bank Tujuan:
                                </label>
                                <select
                                    wire:model="reg_bank_tujuan"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-900 focus:border-indigo-600 focus:outline-none"
                                >
                                    @foreach ($bankAccounts as $bank)
                                        <option value="{{ $bank }}">{{ $bank }}</option>
                                    @endforeach
                                </select>

                                <div class="rounded-xl bg-white border border-slate-200 p-3 flex items-center justify-between">
                                    <div>
                                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Rekening Aktif</span>
                                        <span class="text-xs sm:text-sm font-bold text-slate-800">{{ $reg_bank_tujuan }}</span>
                                    </div>
                                    <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                        Auto-Check Mutasi
                                    </span>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Bagian 3: WAJIB Upload Bukti Pembayaran (Agar Tidak Bisa Asal Klik Tanpa Bayar) -->
                        <div class="rounded-2xl border-2 border-dashed border-indigo-200 bg-indigo-50/40 p-4 space-y-3">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-indigo-700">
                                3. Upload Bukti Pembayaran (Screenshot Struk QRIS / Transfer) *
                            </label>
                            <p class="text-[11px] text-slate-600">
                                Wajib mengunggah bukti transaksi pembayaran yang sah agar sistem/admin dapat memverifikasi pembayaran Anda dan menerbitkan <strong>Kode QR E-Tiket</strong>.
                            </p>

                            <div wire:ignore>
                                <input
                                    type="file"
                                    x-ref="proofFileInput"
                                    @change="handleProofChange($event)"
                                    accept="image/*"
                                    class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-indigo-500 cursor-pointer"
                                >
                            </div>

                            <div x-show="isReadingProof" x-cloak class="flex items-center gap-2 text-[11px] font-semibold text-indigo-600">
                                <span class="h-3.5 w-3.5 rounded-full border-2 border-indigo-600 border-t-transparent animate-spin"></span>
                                <span x-text="'Mengunggah bukti pembayaran (' + uploadProgress + '%)...'"></span>
                            </div>

                            <p x-show="proofError" x-cloak x-text="proofError" class="text-xs font-bold text-rose-600"></p>

                            @error('reg_bukti_bayar')
                                <p class="text-xs font-bold text-rose-600">{{ $message }}</p>
                            @enderror

                            <div x-show="proofPreview && !isReadingProof && uploadedServerPath" x-cloak class="mt-2 rounded-xl border border-emerald-200 bg-white p-3 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 text-xs font-extrabold">✓</span>
                                        <span class="truncate text-xs font-bold text-emerald-800" x-text="'Bukti berhasil diunggah: ' + proofName"></span>
                                        <span class="shrink-0 rounded-md bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600" x-text="proofSizeText"></span>
                                    </div>
                                    <button
                                        type="button"
                                        @click="clearProof()"
                                        class="shrink-0 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-600 hover:bg-rose-100 transition cursor-pointer"
                                    >
                                        Ganti
                                    </button>
                                </div>
                                <div class="overflow-hidden rounded-lg border border-slate-200 bg-slate-50 p-1.5 max-w-xs">
                                    <img :src="proofPreview" alt="Preview Bukti Bayar" class="max-h-40 w-full object-contain rounded-md">
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Tombol Aksi Modal -->
                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 pt-4">
                        <button
                            type="button"
                            wire:click="closeRegistrationModal"
                            class="rounded-xl border border-slate-300 px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="isReadingProof"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 disabled:opacity-60 px-6 py-2.5 text-xs sm:text-sm font-extrabold text-white shadow-lg shadow-emerald-600/25 transition cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="submitRegistration" class="inline-flex items-center gap-2">
                                <span>Kirim Bukti &amp; Periksa Verifikasi Pembayaran</span>
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </span>
                            <span wire:loading wire:target="submitRegistration">
                                Mengirim Bukti Pembayaran...
                            </span>
                        </button>
                    </div>

                </form>
            @endif

        </div>
    </div>
@endif
