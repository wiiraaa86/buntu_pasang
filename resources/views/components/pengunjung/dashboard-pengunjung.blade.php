<?php

use App\Support\SiteContentManager;
use Illuminate\Http\UploadedFile;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Wisata Buntu Pasang - Beranda Pengunjung')] class extends Component
{
    use WithFileUploads;

    public string $selectedPromo = 'single';

    public bool $showSnkModal = false;

    // State Modal Pop-Up Registrasi & Pembayaran Kunjungan
    public bool $showRegistrationModal = false;

    public bool $registrationSuccess = false;

    // Tahapan Pembayaran Nyata: 'form' -> 'checking' (Menunggu Verifikasi Sistem/Admin/Webhook) -> 'completed' (Lunas + QR)
    public string $paymentStep = 'form';

    public string $bookingCode = '';

    public string $paymentRefId = '';

    public string $paidAt = '';

    public string $uploadedProofPath = '';

    // State Fitur Pemulihan E-Tiket & Cek Ulang QR via Nomor WA / Kode Booking (Solusi 1 & 2)
    public string $modalMode = 'register'; // 'register' | 'lookup'

    public string $lookupPhoneOrCode = '';

    public string $lookupName = '';

    public bool $lookupSearched = false;

    /** @var array<int, array<string, mixed>> */
    public array $lookupResults = [];

    public string $rememberedBookingCode = '';

    public string $ticketCheckinStatus = 'Belum Check-In';

    public string $ticketCheckinAt = '';

    public int $restoredTotalHarga = 0;

    public function mount(): void
    {
        // 1. Jika dibuka melalui link tiket khusus /?tiket=BP-XXXXXX, langsung buka modal QR-nya
        $queryTicket = trim((string) request()->query('tiket', ''));
        if ($queryTicket !== '') {
            $this->loadExistingReservation($queryTicket, true);

            return;
        }

        // 2. Pulihkan pengingat tiket aktif dari Session Laravel jika halaman di-refresh
        $sessionCode = trim((string) session('bp_active_booking', ''));
        if ($sessionCode !== '') {
            $existing = SiteContentManager::findReservationByCode($sessionCode);
            if ($existing) {
                $this->rememberedBookingCode = (string) ($existing['booking_code'] ?? $sessionCode);
                $this->hydrateFromReservationRecord($existing, false);
            } else {
                session()->forget('bp_active_booking');
            }
        }
    }

    // Field Form Pendaftaran Lengkap
    public string $reg_nama = '';

    public string $reg_telepon = '';

    public string $reg_tanggal = '';

    public string $reg_asal = '';

    public string $reg_kategori = 'individu';

    public int $reg_jumlah = 1;

    public string $reg_kode_voucher = '';

    public string $reg_metode_bayar = 'qris';

    public string $reg_bank_tujuan = 'BRI - 7391 0102 8849 531 (a.n. Wisata Buntu Pasang)';

    public $reg_bukti_bayar = null;

    public string $reg_bukti_bayar_data = '';

    public string $reg_bukti_bayar_name = '';

    public string $reg_nama_pengirim = '';

    public string $reg_catatan = '';

    /**
     * Ambil pengaturan harga & diskon terkini yang diatur oleh Admin.
     *
     * @return array<string, mixed>
     */
    public function getPricingConfigProperty(): array
    {
        return SiteContentManager::getAll()['pricing'];
    }

    /**
     * Daftar promo diskon berdasarkan pengaturan dari Dashboard Admin.
     *
     * @return array<string, array<string, mixed>>
     */
    public function getPromosProperty(): array
    {
        $p = $this->pricingConfig;

        $indNormal = (int) ($p['individu_normal_price'] ?? 25000);
        $indDisc = (int) ($p['individu_discount_percent'] ?? 20);
        $indFinal = SiteContentManager::discountedPricePerPerson('individu', $p);

        $romNormal = (int) ($p['rombongan_normal_price'] ?? 25000);
        $romDisc = (int) ($p['rombongan_discount_percent'] ?? 35);
        $romMin = max(2, (int) ($p['rombongan_min_pax'] ?? 5));
        $romFinal = SiteContentManager::discountedPricePerPerson('rombongan', $p);

        return [
            'single' => [
                'label' => 'Single',
                'badge' => (string) ($p['individu_badge'] ?? 'Promo Wisatawan Individu'),
                'discount_percent' => $indDisc.'%',
                'original_price' => 'IDR '.number_format($indNormal, 0, ',', ','),
                'final_price' => 'IDR '.number_format($indFinal, 0, ',', ','),
                'period' => (string) ($p['individu_period'] ?? '16 Nov – 30 Nov 2026'),
                'quota_info' => 'Tersedia untuk kunjungan Hari Kerja & Akhir Pekan',
                'snk' => is_array($p['snk_individu'] ?? null) ? $p['snk_individu'] : [],
            ],
            'group' => [
                'label' => 'Group',
                'badge' => (string) ($p['rombongan_badge'] ?? 'Promo Rombongan & Keluarga'),
                'discount_percent' => $romDisc.'%',
                'original_price' => 'IDR '.number_format($romNormal * $romMin, 0, ',', ','),
                'final_price' => 'IDR '.number_format($romFinal * $romMin, 0, ',', ','),
                'period' => (string) ($p['rombongan_period'] ?? '16 Nov – 15 Des 2026'),
                'quota_info' => "Paket Hemat Min. {$romMin} Orang (Rp ".number_format($romFinal, 0, ',', '.').' / orang)',
                'snk' => is_array($p['snk_rombongan'] ?? null) ? $p['snk_rombongan'] : [],
            ],
        ];
    }

    public function getHargaNormalPerOrangProperty(): int
    {
        $p = $this->pricingConfig;

        return $this->reg_kategori === 'rombongan'
            ? max(0, (int) ($p['rombongan_normal_price'] ?? 25000))
            : max(0, (int) ($p['individu_normal_price'] ?? 25000));
    }

    public function getDiskonKategoriPersenProperty(): int
    {
        $p = $this->pricingConfig;

        return $this->reg_kategori === 'rombongan'
            ? min(100, max(0, (int) ($p['rombongan_discount_percent'] ?? 35)))
            : min(100, max(0, (int) ($p['individu_discount_percent'] ?? 20)));
    }

    public function getHargaSetelahDiskonPerOrangProperty(): int
    {
        return SiteContentManager::discountedPricePerPerson($this->reg_kategori, $this->pricingConfig);
    }

    public function getVoucherValidProperty(): bool
    {
        $p = $this->pricingConfig;
        if (empty($p['voucher_active'])) {
            return false;
        }

        $code = strtoupper(trim($this->reg_kode_voucher));
        $target = strtoupper(trim((string) ($p['voucher_code'] ?? '')));

        return $code !== '' && $target !== '' && $code === $target;
    }

    public function getVoucherPersenProperty(): int
    {
        if (! $this->voucherValid) {
            return 0;
        }

        return min(100, max(0, (int) ($this->pricingConfig['voucher_discount_percent'] ?? 0)));
    }

    public function getTotalHargaNormalProperty(): int
    {
        return max(1, (int) $this->reg_jumlah) * $this->hargaNormalPerOrang;
    }

    public function getSubtotalSetelahDiskonKategoriProperty(): int
    {
        return max(1, (int) $this->reg_jumlah) * $this->hargaSetelahDiskonPerOrang;
    }

    public function getNominalPotonganVoucherProperty(): int
    {
        if (! $this->voucherValid) {
            return 0;
        }

        return (int) round($this->subtotalSetelahDiskonKategori * $this->voucherPersen / 100);
    }

    public function getTotalHematProperty(): int
    {
        return max(0, $this->totalHargaNormal - $this->totalHarga);
    }

    public function getTotalHargaProperty(): int
    {
        if (($this->paymentStep === 'checking' || $this->paymentStep === 'completed') && $this->restoredTotalHarga > 0) {
            return $this->restoredTotalHarga;
        }

        return max(0, $this->subtotalSetelahDiskonKategori - $this->nominalPotonganVoucher);
    }

    public function updatedRegKategori(string $value): void
    {
        $minPax = max(2, (int) ($this->pricingConfig['rombongan_min_pax'] ?? 5));
        if ($value === 'rombongan' && $this->reg_jumlah < $minPax) {
            $this->reg_jumlah = $minPax;
        }
        $this->selectedPromo = $value === 'rombongan' ? 'group' : 'single';
    }

    public function selectPromo(string $key): void
    {
        if (array_key_exists($key, $this->promos)) {
            $this->selectedPromo = $key;
        }
    }

    public function openSnkModal(): void
    {
        $this->showSnkModal = true;
    }

    public function closeSnkModal(): void
    {
        $this->showSnkModal = false;
    }

    public function openRegistrationModal(): void
    {
        $this->modalMode = 'register';
        // Jika pengunjung sudah punya transaksi yang sedang dicek/selesai pada sesi ini, tampilkan langsung tiketnya
        if ($this->bookingCode !== '' && ($this->paymentStep === 'checking' || $this->paymentStep === 'completed')) {
            $this->showRegistrationModal = true;

            return;
        }

        $this->registrationSuccess = false;
        $this->paymentStep = 'form';
        if (! $this->reg_tanggal) {
            $this->reg_tanggal = now()->addDay()->format('Y-m-d');
        }
        $banks = $this->pricingConfig['bank_accounts'] ?? [];
        if (is_array($banks) && count($banks) > 0 && ! in_array($this->reg_bank_tujuan, $banks, true)) {
            $this->reg_bank_tujuan = (string) $banks[0];
        }
        $this->showRegistrationModal = true;
    }

    public function startNewReservationModal(): void
    {
        $this->modalMode = 'register';
        $this->restoredTotalHarga = 0;
        $this->resetRegistrationForm();
        if (! $this->reg_tanggal) {
            $this->reg_tanggal = now()->addDay()->format('Y-m-d');
        }
        $this->showRegistrationModal = true;
    }

    public function openTicketLookupModal(): void
    {
        $this->modalMode = 'lookup';
        $this->showRegistrationModal = true;

        // Jika sudah ada tiket tersimpan di sesi HP ini, langsung tampilkan juga di daftar hasil agar mudah diklik
        if ($this->rememberedBookingCode !== '' && $this->lookupPhoneOrCode === '') {
            $rec = SiteContentManager::findReservationByCode($this->rememberedBookingCode);
            if ($rec) {
                $this->lookupResults = [$rec];
                $this->lookupSearched = false;
            }
        }
    }

    public function switchModalMode(string $mode): void
    {
        $this->modalMode = $mode === 'lookup' ? 'lookup' : 'register';
        if ($this->modalMode === 'register' && $this->bookingCode === '') {
            $this->paymentStep = 'form';
            if (! $this->reg_tanggal) {
                $this->reg_tanggal = now()->addDay()->format('Y-m-d');
            }
        }
    }

    /**
     * Cari kembali E-Tiket pengunjung menggunakan Nomor WhatsApp atau Kode Booking (Solusi 1).
     */
    public function searchMyTickets(): void
    {
        $this->validate([
            'lookupPhoneOrCode' => 'required|min:4',
        ], [
            'lookupPhoneOrCode.required' => 'Masukkan Nomor WhatsApp saat mendaftar atau Kode Tiket (BP-...).',
            'lookupPhoneOrCode.min' => 'Masukkan minimal 4 karakter Nomor WhatsApp atau Kode Tiket.',
        ]);

        $this->lookupResults = SiteContentManager::findReservationsForVisitor($this->lookupPhoneOrCode, $this->lookupName);
        $this->lookupSearched = true;
    }

    /**
     * Sinkronisasi otomatis dari localStorage browser HP pengunjung saat halaman habis di-refresh (Solusi 2).
     */
    public function syncRememberedTicketFromBrowser(string $savedCode): void
    {
        $clean = trim($savedCode);
        if ($clean === '' || $this->rememberedBookingCode !== '') {
            return;
        }

        $record = SiteContentManager::findReservationByCode($clean);
        if ($record) {
            $this->rememberedBookingCode = (string) ($record['booking_code'] ?? $clean);
            session(['bp_active_booking' => $this->rememberedBookingCode]);
            $this->hydrateFromReservationRecord($record, false);
        }
    }

    /**
     * Muat dan tampilkan kembali Kode QR / status pembayaran dari reservasi yang dipilih.
     */
    public function loadExistingReservation(string $bookingCode, bool $openModal = true): void
    {
        $record = SiteContentManager::findReservationByCode($bookingCode);
        if (! $record) {
            return;
        }

        $this->hydrateFromReservationRecord($record, $openModal);
    }

    /**
     * @param  array<string, mixed>  $record
     */
    protected function hydrateFromReservationRecord(array $record, bool $openModal = true): void
    {
        $this->bookingCode = (string) ($record['booking_code'] ?? '');
        $this->rememberedBookingCode = $this->bookingCode;
        $this->paymentRefId = (string) ($record['payment_ref'] ?? '');
        $this->reg_nama = (string) ($record['nama'] ?? '');
        $this->reg_telepon = (string) ($record['telepon'] ?? '');
        $this->reg_tanggal = (string) ($record['tanggal'] ?? '');
        $this->reg_asal = (string) ($record['asal'] ?? '');
        $this->reg_kategori = (string) ($record['kategori'] ?? 'individu');
        $this->reg_jumlah = max(1, (int) ($record['jumlah'] ?? 1));
        $this->reg_metode_bayar = (string) ($record['metode_bayar'] ?? 'qris');
        $this->uploadedProofPath = (string) ($record['bukti_bayar'] ?? '');
        $this->restoredTotalHarga = (int) ($record['total_harga'] ?? 0);
        $this->ticketCheckinStatus = (string) ($record['checkin_status'] ?? 'Belum Check-In');
        $this->ticketCheckinAt = (string) ($record['checkin_at'] ?? '');

        if (($record['status'] ?? '') === 'Terverifikasi') {
            $this->paidAt = ! empty($record['verified_at']) ? $record['verified_at'].' WITA' : ($record['created_at'] ?? '');
            $this->paymentStep = 'completed';
            $this->registrationSuccess = true;
        } else {
            $this->paymentStep = 'checking';
            $this->registrationSuccess = false;
        }

        session(['bp_active_booking' => $this->bookingCode]);
        $this->dispatch('bp-ticket-saved', code: $this->bookingCode);

        if ($openModal) {
            $this->modalMode = 'register';
            $this->showRegistrationModal = true;
        }
    }

    public function closeRegistrationModal(): void
    {
        $this->showRegistrationModal = false;
    }

    public function submitRegistration(string $uploadedPath = ''): void
    {
        if ($uploadedPath !== '') {
            $this->uploadedProofPath = trim($uploadedPath);
        }

        $this->validate([
            'reg_nama' => 'required|min:3',
            'reg_telepon' => 'required|min:9',
            'reg_tanggal' => 'required|date',
            'reg_asal' => 'required|min:2',
            'reg_jumlah' => 'required|integer|min:1',
            'reg_metode_bayar' => 'required|in:qris,rekening',
        ], [
            'reg_nama.required' => 'Nama lengkap wajib diisi.',
            'reg_nama.min' => 'Nama lengkap minimal 3 karakter.',
            'reg_telepon.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'reg_telepon.min' => 'Nomor WhatsApp minimal 9 digit.',
            'reg_tanggal.required' => 'Tanggal kunjungan wajib dipilih.',
            'reg_asal.required' => 'Kota/daerah asal wajib diisi.',
            'reg_jumlah.min' => 'Jumlah pengunjung minimal 1 orang.',
        ]);

        // Pastikan file bukti pembayaran sudah berhasil diunggah ke public/uploads/payments/
        $proofPath = trim($this->uploadedProofPath);
        $isValidPath = str_starts_with($proofPath, 'uploads/payments/')
            && ! str_contains($proofPath, '..')
            && file_exists(public_path($proofPath));

        if (! $isValidPath) {
            $this->addError('reg_bukti_bayar', 'Bukti pembayaran (screenshot struk QRIS / transfer) wajib diunggah sebelum melanjutkan.');

            return;
        }

        $this->bookingCode = 'BP-'.strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 6));
        $this->paymentRefId = strtoupper($this->reg_metode_bayar).'-'.now()->format('Ymd').'-'.mt_rand(1000, 9999);
        $this->uploadedProofPath = $proofPath;

        // Simpan data reservasi dengan status WAJIB "Menunggu Verifikasi" (TIDAK otomatis lunas!)
        SiteContentManager::addReservation([
            'id' => 'res-'.uniqid(),
            'booking_code' => $this->bookingCode,
            'payment_ref' => $this->paymentRefId,
            'nama' => $this->reg_nama,
            'telepon' => $this->reg_telepon,
            'tanggal' => $this->reg_tanggal,
            'asal' => $this->reg_asal,
            'kategori' => $this->reg_kategori,
            'jumlah' => (int) $this->reg_jumlah,
            'metode_bayar' => $this->reg_metode_bayar,
            'bukti_bayar' => $proofPath,
            'voucher' => $this->voucherValid ? strtoupper(trim($this->reg_kode_voucher)) : '-',
            'diskon_persen' => $this->diskonKategoriPersen + ($this->voucherValid ? $this->voucherPersen : 0),
            'total_harga' => $this->totalHarga,
            'status' => 'Menunggu Verifikasi',
            'checkin_status' => 'Belum Check-In',
            'created_at' => now()->format('d M Y, H:i'),
            'recorded_at' => now()->toIso8601String(),
        ]);

        $this->reg_bukti_bayar = null;
        $this->reg_bukti_bayar_data = '';
        $this->reg_bukti_bayar_name = '';
        $this->restoredTotalHarga = $this->totalHarga;
        $this->ticketCheckinStatus = 'Belum Check-In';
        $this->ticketCheckinAt = '';

        // Simpan kode tiket ke Session & localStorage HP agar tidak hilang saat refresh (Solusi 2)
        $this->rememberedBookingCode = $this->bookingCode;
        session(['bp_active_booking' => $this->bookingCode]);
        $this->dispatch('bp-ticket-saved', code: $this->bookingCode);

        // Masuk ke Tahap 2: Menunggu & Memeriksa Status Verifikasi Nyata dari Sistem/Admin/Payment Gateway
        $this->paymentStep = 'checking';
        $this->registrationSuccess = false;
    }

    /**
     * Dipanggil otomatis setiap 3 detik (wire:poll.3s) pada layar tunggu & layar E-Tiket QR.
     * - Saat Admin klik Verifikasi di HP Admin -> otomatis membuka Kode QR di HP Pengunjung!
     * - Saat Petugas scan QR di HP Petugas -> otomatis menampilkan status "Sudah Check-In" di HP Pengunjung!
     */
    public function checkPaymentStatus(): void
    {
        if ($this->bookingCode === '') {
            return;
        }

        $record = SiteContentManager::findReservationByCode($this->bookingCode);
        if (! $record) {
            return;
        }

        $this->ticketCheckinStatus = (string) ($record['checkin_status'] ?? 'Belum Check-In');
        $this->ticketCheckinAt = (string) ($record['checkin_at'] ?? '');

        if ($this->paymentStep === 'checking' && ($record['status'] ?? '') === 'Terverifikasi') {
            $this->paidAt = ($record['verified_at'] ?? now()->format('d M Y, H:i:s')).' WITA';
            $this->paymentStep = 'completed';
            $this->registrationSuccess = true;
        }
    }

    public function resetRegistrationForm(): void
    {
        $this->reset([
            'reg_nama',
            'reg_telepon',
            'reg_asal',
            'reg_kode_voucher',
            'reg_bukti_bayar',
            'reg_bukti_bayar_data',
            'reg_bukti_bayar_name',
            'uploadedProofPath',
            'reg_nama_pengirim',
            'reg_catatan',
            'registrationSuccess',
            'bookingCode',
            'paymentRefId',
            'paidAt',
            'restoredTotalHarga',
            'ticketCheckinAt',
        ]);
        $this->ticketCheckinStatus = 'Belum Check-In';
        $this->paymentStep = 'form';
        $this->reg_kategori = 'individu';
        $this->reg_jumlah = 1;
        $this->reg_metode_bayar = 'qris';
    }
};
?>

<div 
    x-data="{ 
        pageLoaded: false,
        nightMode: false,
        searchQuery: '',
        scrollProgress: 0,
        updateScrollBlur() {
            const vh = window.innerHeight || 1;
            this.scrollProgress = Math.min(Math.max(window.scrollY / (vh * 0.75), 0), 1);
        }
    }"
    x-init="
        setTimeout(() => pageLoaded = true, 80);
        updateScrollBlur();
        try {
            const savedCode = localStorage.getItem('bp_last_booking_code');
            if (savedCode) {
                $wire.syncRememberedTicketFromBrowser(savedCode);
            }
        } catch (e) {}
    "
    @bp-ticket-saved.window="try { if ($event.detail?.code) localStorage.setItem('bp_last_booking_code', $event.detail.code); } catch (e) {}"
    @scroll.window.passive="updateScrollBlur()"
    class="relative min-h-screen w-full overflow-x-hidden bg-stone-950 text-white select-none"
>

    <!-- =================================================================== -->
    <!-- TOP NAVBAR & LEFT NAVBAR TETAP (FIXED) DI SEMUA SECTION             -->
    <!-- =================================================================== -->
    <x-ui.top-navbar-pengunjung />
    <x-ui.left-navbar />

    <!-- =================================================================== -->
    <!-- PEMANGGILAN SECTION 1 SAMPAI SECTION 5 SECARA BERURUTAN             -->
    <!-- =================================================================== -->
    <main>
        <x-pengunjung.section-1 />
        <x-pengunjung.section-2 />
        <x-pengunjung.section-3 />
        <x-pengunjung.section-4 />
        <x-pengunjung.section-5 />
    </main>

    <!-- =================================================================== -->
    <!-- TOMBOL MELAYANG PENGINGAT TIKET AKTIF (ANTI-HILANG SAAT REFRESH)     -->
    <!-- =================================================================== -->
    @if ($rememberedBookingCode !== '' && ! $showRegistrationModal)
        <div class="fixed bottom-5 right-5 z-40">
            <button
                type="button"
                wire:click="loadExistingReservation(@js($rememberedBookingCode), true)"
                class="flex items-center gap-3 rounded-2xl border border-emerald-400/50 bg-slate-900/95 hover:bg-slate-800 px-4 py-3 text-left text-white shadow-2xl backdrop-blur-xl transition-all hover:scale-[1.02] cursor-pointer"
            >
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white font-bold text-sm shadow">
                    QR
                </span>
                <div>
                    <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                        {{ $paymentStep === 'completed' ? 'E-Tiket QR Anda Tersedia' : 'Pantau Status Pembayaran' }}
                    </span>
                    <span class="block text-xs sm:text-sm font-bold text-white">
                        Tiket <span class="font-mono text-amber-300">{{ $rememberedBookingCode }}</span> • Buka Sekarang
                    </span>
                </div>
            </button>
        </div>
    @endif

    <!-- =================================================================== -->
    <!-- PEMANGGILAN MODAL POP-UP REGISTRASI & SYARAT KETENTUAN (S&K)        -->
    <!-- =================================================================== -->
    <x-pengunjung.modal-registrasi />
    <x-pengunjung.modal-snk />

</div>
