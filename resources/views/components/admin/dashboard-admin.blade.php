<?php

use App\Support\SiteContentManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Dashboard Administrator — Wisata Alam Buntu Pasang')] class extends Component
{
    use WithFileUploads;

    public string $activeMenu = 'overview';

    public string $flashMessage = '';

    // =========================================================================
    // 1. STATE GALERI FOTO PENGUNJUNG (Terintegrasi Section 4 & Section 3)
    // =========================================================================
    /** @var array<int, array<string, mixed>> */
    public array $gallery = [];

    public string $newGalleryName = '';

    public string $newGallerySpot = 'Puncak Buntu Pasang';

    public string $newGalleryDate = 'Kunjungan Wisata';

    public string $newGalleryUrl = '';

    public mixed $newGalleryFile = null;

    // =========================================================================
    // 2. STATE GAMBAR DESTINASI & KONTEN SECTION 1 - 5
    // =========================================================================
    /** @var array<string, mixed> */
    public array $destinations = [];

    public mixed $sec1BgFile = null;

    public mixed $sec1JourneyFile = null;

    public mixed $sec2BgFile = null;

    public mixed $sec2CardFile = null;

    public mixed $sec3BgFile = null;

    public mixed $sec3CenterFile = null;

    public mixed $sec4BgFile = null;

    public mixed $sec5BgFile = null;

    public mixed $sec5CardBgFile = null;

    public string $sec3ThumbsText = '';

    // =========================================================================
    // 3. STATE PROMO GAMBAR DI IKON LONCENG NOTIFIKASI (LEFT NAVBAR)
    // =========================================================================
    /** @var array<string, mixed> */
    public array $notificationPromo = [];

    public mixed $promoPosterFile = null;

    // =========================================================================
    // 4. STATE HARGA TIKET, DISKON RESERVASI, VOUCHER & QRIS/REKENING
    // =========================================================================
    /** @var array<string, mixed> */
    public array $pricing = [];

    public mixed $qrisFile = null;

    public string $bankAccountsText = '';

    public string $snkIndividuText = '';

    public string $snkRombonganText = '';

    // =========================================================================
    // 5. STATE BERITA SECTION 3, CUACA & KONTAK SOSIAL MEDIA SECTION 5
    // =========================================================================
    /** @var array<string, mixed> */
    public array $info = [];

    public mixed $newsImageFile = null;

    // =========================================================================
    // 6. STATE DAFTAR RESERVASI, FILTER PENCARIAN, KOREKSI DATA & ANALITIK
    // =========================================================================
    /** @var array<int, array<string, mixed>> */
    public array $reservations = [];

    /** @var array<int, array<string, mixed>> */
    public array $deletedReservations = [];

    // Filter Pencarian Data Reservasi (Untuk Mencari Data Salah Input)
    public string $searchReservation = '';

    public string $filterStatus = 'all';

    public string $filterKategori = 'all';

    public string $filterVisitDate = '';

    // Filter Rentang Waktu Analisis Jumlah Pengunjung (1x24 Jam s/d 1 Bulan)
    public string $analyticsPeriod = '24h'; // '24h', '7d', '30d', 'month', 'all'

    public string $analyticsMonth = '';

    // State Modal Koreksi / Edit Data Reservasi yang Salah Input
    public bool $showEditReservationModal = false;

    public ?int $editingReservationIndex = null;

    public string $edit_booking_code = '';

    public string $edit_nama = '';

    public string $edit_telepon = '';

    public string $edit_asal = '';

    public string $edit_tanggal = '';

    public string $edit_kategori = 'individu';

    public int $edit_jumlah = 1;

    public string $edit_metode_bayar = 'qris';

    public string $edit_status = 'Menunggu Verifikasi';

    public int $edit_total_harga = 0;

    public bool $autoRecalculatePrice = true;

    public function mount(): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'));

            return;
        }

        if (Auth::user()->role !== 'admin') {
            if (Auth::user()->role === 'petugas') {
                $this->redirect(route('petugas.dashboard'));

                return;
            }

            Auth::logout();
            $this->redirect(route('login'));

            return;
        }

        $this->loadCmsState();
    }

    public function loadCmsState(): void
    {
        $all = SiteContentManager::getAll();

        $this->destinations = $all['destinations'];
        $this->notificationPromo = $all['notification_promo'];
        $this->pricing = $all['pricing'];
        $this->gallery = $all['gallery'];
        $this->info = $all['info'];
        $this->reservations = $all['reservations'];
        $this->deletedReservations = $all['deleted_reservations'] ?? [];

        $this->sec3ThumbsText = implode("\n", $this->destinations['sec3_thumbs'] ?? []);
        $this->bankAccountsText = implode("\n", $this->pricing['bank_accounts'] ?? []);
        $this->snkIndividuText = implode("\n", $this->pricing['snk_individu'] ?? []);
        $this->snkRombonganText = implode("\n", $this->pricing['snk_rombongan'] ?? []);

        if ($this->analyticsMonth === '') {
            $this->analyticsMonth = now()->format('Y-m');
        }
    }

    protected function persistAll(string $message): void
    {
        SiteContentManager::saveAll([
            'destinations' => $this->destinations,
            'notification_promo' => $this->notificationPromo,
            'pricing' => $this->pricing,
            'gallery' => array_values($this->gallery),
            'info' => $this->info,
            'reservations' => array_values($this->reservations),
            'deleted_reservations' => array_values($this->deletedReservations),
        ]);

        $this->flashMessage = $message;
    }

    public function switchMenu(string $menu): void
    {
        $this->activeMenu = $menu;
        $this->flashMessage = '';
    }

    /**
     * Sinkronisasi otomatis data reservasi lintas perangkat (saat Pengunjung mendaftar / Petugas scan QR dari HP lain).
     */
    public function syncRealtimeReservations(): void
    {
        if ($this->showEditReservationModal) {
            return;
        }

        $all = SiteContentManager::getAll();
        $this->reservations = $all['reservations'];
        $this->deletedReservations = $all['deleted_reservations'] ?? [];
    }

    // =========================================================================
    // AKSI 1: UPLOAD & KELOLA GALERI FOTO PENGUNJUNG
    // =========================================================================
    public function addGalleryPhoto(): void
    {
        $this->validate([
            'newGalleryName' => 'required|string|min:2|max:80',
            'newGallerySpot' => 'required|string|min:2|max:80',
            'newGalleryDate' => 'required|string|min:2|max:60',
        ], [
            'newGalleryName.required' => 'Nama pengunjung atau komunitas wajib diisi.',
            'newGallerySpot.required' => 'Lokasi spot foto wajib diisi.',
        ]);

        $imagePath = '';

        if (trim($this->newGalleryUrl) !== '') {
            $imagePath = trim($this->newGalleryUrl);
        } elseif ($this->newGalleryFile instanceof UploadedFile) {
            $imagePath = SiteContentManager::storeUploadedImage($this->newGalleryFile, 'gallery');
        } else {
            $this->addError('newGalleryFile', 'Silakan pilih file foto untuk diunggah atau masukkan URL gambar.');

            return;
        }

        array_unshift($this->gallery, [
            'id' => 'gal-'.uniqid(),
            'img' => $imagePath,
            'name' => trim($this->newGalleryName),
            'spot' => trim($this->newGallerySpot),
            'date' => trim($this->newGalleryDate),
        ]);

        $this->reset(['newGalleryName', 'newGalleryUrl', 'newGalleryFile']);
        $this->newGallerySpot = 'Puncak Buntu Pasang';
        $this->newGalleryDate = 'Kunjungan Wisata';

        $this->persistAll('Foto pengunjung baru berhasil diunggah dan langsung tampil di Beranda Pengunjung (Section 3 & Section 4)!');
    }

    public function deleteGalleryPhoto(int $index): void
    {
        if (isset($this->gallery[$index])) {
            unset($this->gallery[$index]);
            $this->gallery = array_values($this->gallery);
            $this->persistAll('Foto berhasil dihapus dari Galeri Pengunjung.');
        }
    }

    // =========================================================================
    // AKSI 2: SIMPAN GAMBAR DESTINASI & TEKS SECTION 1 S/D 5
    // =========================================================================
    public function saveDestinations(): void
    {
        if ($this->sec1BgFile instanceof UploadedFile) {
            $this->destinations['sec1_bg'] = SiteContentManager::storeUploadedImage($this->sec1BgFile, 'destinations');
            $this->sec1BgFile = null;
        }

        if ($this->sec1JourneyFile instanceof UploadedFile) {
            $this->destinations['sec1_journey_img'] = SiteContentManager::storeUploadedImage($this->sec1JourneyFile, 'destinations');
            $this->sec1JourneyFile = null;
        }

        if ($this->sec2BgFile instanceof UploadedFile) {
            $this->destinations['sec2_bg'] = SiteContentManager::storeUploadedImage($this->sec2BgFile, 'destinations');
            $this->sec2BgFile = null;
        }

        if ($this->sec2CardFile instanceof UploadedFile) {
            $this->destinations['sec2_card_img'] = SiteContentManager::storeUploadedImage($this->sec2CardFile, 'destinations');
            $this->sec2CardFile = null;
        }

        if ($this->sec3BgFile instanceof UploadedFile) {
            $this->destinations['sec3_bg'] = SiteContentManager::storeUploadedImage($this->sec3BgFile, 'destinations');
            $this->sec3BgFile = null;
        }

        if ($this->sec3CenterFile instanceof UploadedFile) {
            $this->destinations['sec3_center_img'] = SiteContentManager::storeUploadedImage($this->sec3CenterFile, 'destinations');
            $this->sec3CenterFile = null;
        }

        if ($this->sec4BgFile instanceof UploadedFile) {
            $this->destinations['sec4_bg'] = SiteContentManager::storeUploadedImage($this->sec4BgFile, 'destinations');
            $this->sec4BgFile = null;
        }

        if ($this->sec5BgFile instanceof UploadedFile) {
            $this->destinations['sec5_bg'] = SiteContentManager::storeUploadedImage($this->sec5BgFile, 'destinations');
            $this->sec5BgFile = null;
        }

        if ($this->sec5CardBgFile instanceof UploadedFile) {
            $this->destinations['sec5_card_bg'] = SiteContentManager::storeUploadedImage($this->sec5CardBgFile, 'destinations');
            $this->sec5CardBgFile = null;
        }

        $thumbs = array_values(array_filter(array_map('trim', explode("\n", $this->sec3ThumbsText))));
        if (count($thumbs) > 0) {
            $this->destinations['sec3_thumbs'] = array_slice($thumbs, 0, 4);
        }

        $this->persistAll('Gambar destinasi dan konten Section 1 s/d Section 5 berhasil diperbarui di Beranda Pengunjung!');
    }

    // =========================================================================
    // AKSI 3: SIMPAN PROMO GAMBAR DI IKON LONCENG NOTIFIKASI
    // =========================================================================
    public function saveNotificationPromo(): void
    {
        if ($this->promoPosterFile instanceof UploadedFile) {
            $this->notificationPromo['poster_image'] = SiteContentManager::storeUploadedImage($this->promoPosterFile, 'promo');
            $this->promoPosterFile = null;
        }

        $this->notificationPromo['is_active'] = (bool) ($this->notificationPromo['is_active'] ?? true);

        $this->persistAll('Poster promo pada ikon lonceng notifikasi berhasil diperbarui!');
    }

    // =========================================================================
    // AKSI 4: SIMPAN HARGA TIKET, DISKON RESERVASI, VOUCHER & QRIS/REKENING
    // =========================================================================
    public function savePricingAndDiscounts(): void
    {
        $this->pricing['individu_normal_price'] = max(0, (int) ($this->pricing['individu_normal_price'] ?? 25000));
        $this->pricing['individu_discount_percent'] = min(100, max(0, (int) ($this->pricing['individu_discount_percent'] ?? 20)));

        $this->pricing['rombongan_normal_price'] = max(0, (int) ($this->pricing['rombongan_normal_price'] ?? 25000));
        $this->pricing['rombongan_discount_percent'] = min(100, max(0, (int) ($this->pricing['rombongan_discount_percent'] ?? 35)));
        $this->pricing['rombongan_min_pax'] = max(2, (int) ($this->pricing['rombongan_min_pax'] ?? 5));

        $this->pricing['voucher_code'] = strtoupper(trim((string) ($this->pricing['voucher_code'] ?? 'BUNTUCERIA')));
        $this->pricing['voucher_discount_percent'] = min(100, max(0, (int) ($this->pricing['voucher_discount_percent'] ?? 10)));
        $this->pricing['voucher_active'] = (bool) ($this->pricing['voucher_active'] ?? true);

        if ($this->qrisFile instanceof UploadedFile) {
            $this->pricing['qris_image'] = SiteContentManager::storeUploadedImage($this->qrisFile, 'qris');
            $this->qrisFile = null;
        }

        $banks = array_values(array_filter(array_map('trim', explode("\n", $this->bankAccountsText))));
        if (count($banks) > 0) {
            $this->pricing['bank_accounts'] = $banks;
        }

        $snkInd = array_values(array_filter(array_map('trim', explode("\n", $this->snkIndividuText))));
        if (count($snkInd) > 0) {
            $this->pricing['snk_individu'] = $snkInd;
        }

        $snkRom = array_values(array_filter(array_map('trim', explode("\n", $this->snkRombonganText))));
        if (count($snkRom) > 0) {
            $this->pricing['snk_rombongan'] = $snkRom;
        }

        $this->persistAll('Pengaturan harga tiket, diskon reservasi pengunjung, voucher promo, dan QRIS/Rekening berhasil disimpan!');
    }

    // =========================================================================
    // AKSI 5: SIMPAN BERITA, CUACA & KONTAK SOSIAL MEDIA
    // =========================================================================
    public function saveInfoAndSocials(): void
    {
        if ($this->newsImageFile instanceof UploadedFile) {
            $this->info['news_image'] = SiteContentManager::storeUploadedImage($this->newsImageFile, 'news');
            $this->newsImageFile = null;
        }

        $this->persistAll('Artikel berita Section 3, informasi cuaca, dan kontak sosial media Section 5 berhasil diperbarui!');
    }

    // =========================================================================
    // AKSI 6: FILTER PENCARIAN, KOREKSI SALAH INPUT & ANALITIK (1x24 JAM - 1 BULAN)
    // =========================================================================
    public function resetReservationFilters(): void
    {
        $this->searchReservation = '';
        $this->filterStatus = 'all';
        $this->filterKategori = 'all';
        $this->filterVisitDate = '';
    }

    public function setAnalyticsPeriod(string $period): void
    {
        if (in_array($period, ['24h', '7d', '30d', 'month', 'all'], true)) {
            $this->analyticsPeriod = $period;
        }
    }

    /**
     * Parse waktu masuk / tanggal kunjungan reservasi menjadi instance Carbon.
     *
     * @param  array<string, mixed>  $res
     */
    protected function resolveReservationTimestamp(array $res): \Illuminate\Support\Carbon
    {
        if (! empty($res['recorded_at'])) {
            try {
                return \Illuminate\Support\Carbon::parse((string) $res['recorded_at']);
            } catch (\Throwable) {
            }
        }

        if (! empty($res['tanggal'])) {
            try {
                return \Illuminate\Support\Carbon::parse((string) $res['tanggal']);
            } catch (\Throwable) {
            }
        }

        return now();
    }

    /**
     * Cek apakah suatu reservasi masuk dalam rentang periode analitik (1x24 Jam s/d 1 Bulan).
     *
     * @param  array<string, mixed>  $res
     */
    protected function matchesAnalyticsPeriod(array $res): bool
    {
        $ts = $this->resolveReservationTimestamp($res);
        $visitDate = ! empty($res['tanggal']) ? (string) $res['tanggal'] : $ts->format('Y-m-d');

        return match ($this->analyticsPeriod) {
            '24h' => $ts->greaterThanOrEqualTo(now()->subHours(24)) || $visitDate === now()->format('Y-m-d'),
            '7d' => $ts->greaterThanOrEqualTo(now()->subDays(7)->startOfDay()),
            '30d' => $ts->greaterThanOrEqualTo(now()->subDays(30)->startOfDay()),
            'month' => $this->analyticsMonth !== '' && (
                str_starts_with($visitDate, $this->analyticsMonth)
                || $ts->format('Y-m') === $this->analyticsMonth
            ),
            default => true,
        };
    }

    /**
     * Daftar reservasi yang telah difilter berdasarkan pencarian, status, kategori, tanggal, dan periode.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredReservationsProperty(): array
    {
        $query = mb_strtolower(trim($this->searchReservation));
        $result = [];

        foreach ($this->reservations as $originalIndex => $res) {
            // 1. Filter Periode Waktu (1x24 Jam s/d 1 Bulan)
            if (! $this->matchesAnalyticsPeriod($res)) {
                continue;
            }

            // 2. Filter Status Verifikasi
            if ($this->filterStatus !== 'all' && ($res['status'] ?? '') !== $this->filterStatus) {
                continue;
            }

            // 3. Filter Kategori Tiket
            if ($this->filterKategori !== 'all' && ($res['kategori'] ?? '') !== $this->filterKategori) {
                continue;
            }

            // 4. Filter Tanggal Kunjungan Spesifik
            if ($this->filterVisitDate !== '' && ($res['tanggal'] ?? '') !== $this->filterVisitDate) {
                continue;
            }

            // 5. Filter Pencarian Kata Kunci (Kode Booking, Nama, No WA, Kota Asal, Voucher)
            if ($query !== '') {
                $haystack = mb_strtolower(implode(' ', [
                    $res['booking_code'] ?? '',
                    $res['nama'] ?? '',
                    $res['telepon'] ?? '',
                    $res['asal'] ?? '',
                    $res['tanggal'] ?? '',
                    $res['kategori'] ?? '',
                    $res['metode_bayar'] ?? '',
                    $res['voucher'] ?? '',
                ]));

                if (! str_contains($haystack, $query)) {
                    continue;
                }
            }

            $result[$originalIndex] = $res;
        }

        return $result;
    }

    /**
     * Analitik lengkap jumlah pengunjung dari 1x24 Jam hingga 1 Bulan untuk evaluasi kualitas wisata.
     *
     * @return array<string, mixed>
     */
    public function getVisitorAnalyticsProperty(): array
    {
        $now = now();
        $pax24h = 0;
        $tx24h = 0;
        $pax7d = 0;
        $tx7d = 0;
        $pax30d = 0;
        $tx30d = 0;

        $periodPax = 0;
        $periodTx = 0;
        $periodVerifiedPax = 0;
        $periodIndividuPax = 0;
        $periodRombonganPax = 0;
        $periodRevenue = 0;
        $origins = [];
        $dailyBuckets = [];

        foreach ($this->reservations as $res) {
            $pax = max(1, (int) ($res['jumlah'] ?? 1));
            $ts = $this->resolveReservationTimestamp($res);
            $visitDate = ! empty($res['tanggal']) ? (string) $res['tanggal'] : $ts->format('Y-m-d');

            if ($ts->greaterThanOrEqualTo($now->copy()->subHours(24)) || $visitDate === $now->format('Y-m-d')) {
                $pax24h += $pax;
                $tx24h++;
            }

            if ($ts->greaterThanOrEqualTo($now->copy()->subDays(7)->startOfDay())) {
                $pax7d += $pax;
                $tx7d++;
            }

            if ($ts->greaterThanOrEqualTo($now->copy()->subDays(30)->startOfDay())) {
                $pax30d += $pax;
                $tx30d++;
            }

            if ($this->matchesAnalyticsPeriod($res)) {
                $periodPax += $pax;
                $periodTx++;
                $periodRevenue += (int) ($res['total_harga'] ?? 0);

                if (($res['status'] ?? '') === 'Terverifikasi') {
                    $periodVerifiedPax += $pax;
                }

                if (($res['kategori'] ?? 'individu') === 'rombongan') {
                    $periodRombonganPax += $pax;
                } else {
                    $periodIndividuPax += $pax;
                }

                $origin = trim((string) ($res['asal'] ?? 'Kota Palopo'));
                if ($origin !== '') {
                    $origins[$origin] = ($origins[$origin] ?? 0) + $pax;
                }

                $dayKey = $ts->format('d M');
                $dailyBuckets[$dayKey] = ($dailyBuckets[$dayKey] ?? 0) + $pax;
            }
        }

        arsort($origins);
        $topOrigin = count($origins) > 0 ? array_key_first($origins) : 'Kota Palopo';
        $topOriginPax = count($origins) > 0 ? $origins[$topOrigin] : 0;

        $daysDivisor = match ($this->analyticsPeriod) {
            '24h' => 1,
            '7d' => 7,
            '30d', 'month' => 30,
            default => max(1, count($dailyBuckets)),
        };

        $avgDailyPax = round($periodPax / max(1, $daysDivisor), 1);

        // Siapkan data grafik tren harian/mingguan
        $chartBars = [];
        if ($this->analyticsPeriod === '24h' || $this->analyticsPeriod === '7d') {
            for ($i = 6; $i >= 0; $i--) {
                $d = $now->copy()->subDays($i);
                $label = $i === 0 ? 'Hari Ini' : $d->format('d M');
                $key = $d->format('d M');
                $val = $dailyBuckets[$key] ?? 0;
                $chartBars[] = ['label' => $label, 'pax' => $val];
            }
        } else {
            // Kelompokkan 4 Minggu Terakhir dalam 1 Bulan
            for ($w = 3; $w >= 0; $w--) {
                $startW = $now->copy()->subDays(($w + 1) * 7)->startOfDay();
                $endW = $now->copy()->subDays($w * 7)->endOfDay();
                $wPax = 0;
                foreach ($this->reservations as $res) {
                    $ts = $this->resolveReservationTimestamp($res);
                    if ($ts->between($startW, $endW)) {
                        $wPax += max(1, (int) ($res['jumlah'] ?? 1));
                    }
                }
                $chartBars[] = [
                    'label' => $w === 0 ? 'Minggu Ini' : 'Minggu -'.$w,
                    'pax' => $wPax,
                ];
            }
        }

        $maxBarPax = max(1, ...array_map(fn ($b) => $b['pax'], $chartBars));

        // Rekomendasi peningkatan kualitas tempat wisata berdasarkan data
        $qualityRecommendation = $periodRombonganPax >= $periodIndividuPax
            ? 'Mayoritas pengunjung datang secara Rombongan/Keluarga. Disarankan memastikan ketersediaan lahan Camping Ground, paket sewa tenda 4 orang, serta kapasitas area parkir mobil & toilet bersih.'
            : 'Mayoritas pengunjung adalah wisatawan Individu/Pasangan. Disarankan mengoptimalkan spot foto gardu pandang, pelayanan Cafe Panorama, serta kelancaran verifikasi QRIS di loket masuk.';

        $monthFormatted = $this->analyticsMonth;
        if ($this->analyticsMonth !== '') {
            try {
                $monthFormatted = \Illuminate\Support\Carbon::parse($this->analyticsMonth.'-01')->translatedFormat('F Y');
            } catch (\Throwable) {
                $monthFormatted = $this->analyticsMonth;
            }
        }

        $periodLabel = match ($this->analyticsPeriod) {
            '24h' => '1x24 Jam Terakhir (Hari Ini)',
            '7d' => '7 Hari Terakhir (Mingguan)',
            '30d' => '1 Bulan (30 Hari Terakhir)',
            'month' => 'Bulan '.$monthFormatted,
            default => 'Seluruh Periode Waktu',
        };

        return [
            'period_label' => $periodLabel,
            'pax_24h' => $pax24h,
            'tx_24h' => $tx24h,
            'pax_7d' => $pax7d,
            'tx_7d' => $tx7d,
            'pax_30d' => $pax30d,
            'tx_30d' => $tx30d,
            'period_pax' => $periodPax,
            'period_tx' => $periodTx,
            'period_verified_pax' => $periodVerifiedPax,
            'period_individu_pax' => $periodIndividuPax,
            'period_rombongan_pax' => $periodRombonganPax,
            'period_revenue' => $periodRevenue,
            'avg_daily_pax' => $avgDailyPax,
            'top_origin' => $topOrigin,
            'top_origin_pax' => $topOriginPax,
            'chart_bars' => $chartBars,
            'max_bar_pax' => $maxBarPax,
            'recommendation' => $qualityRecommendation,
        ];
    }

    /**
     * Buka modal koreksi data reservasi jika ditemukan kesalahan input.
     */
    public function openEditReservationModal(int $index): void
    {
        if (! isset($this->reservations[$index])) {
            return;
        }

        $res = $this->reservations[$index];
        $this->editingReservationIndex = $index;
        $this->edit_booking_code = (string) ($res['booking_code'] ?? '');
        $this->edit_nama = (string) ($res['nama'] ?? '');
        $this->edit_telepon = (string) ($res['telepon'] ?? '');
        $this->edit_asal = (string) ($res['asal'] ?? '');
        $this->edit_tanggal = (string) ($res['tanggal'] ?? now()->format('Y-m-d'));
        $this->edit_kategori = (string) ($res['kategori'] ?? 'individu');
        $this->edit_jumlah = max(1, (int) ($res['jumlah'] ?? 1));
        $this->edit_metode_bayar = (string) ($res['metode_bayar'] ?? 'qris');
        $this->edit_status = (string) ($res['status'] ?? 'Menunggu Verifikasi');
        $this->edit_total_harga = max(0, (int) ($res['total_harga'] ?? 0));
        $this->autoRecalculatePrice = true;

        $this->showEditReservationModal = true;
    }

    public function updatedEditKategori(): void
    {
        if ($this->autoRecalculatePrice) {
            $this->recalculateEditPrice();
        }
    }

    public function updatedEditJumlah(): void
    {
        if ($this->autoRecalculatePrice) {
            $this->recalculateEditPrice();
        }
    }

    public function recalculateEditPrice(): void
    {
        $pricePerPerson = SiteContentManager::discountedPricePerPerson($this->edit_kategori, $this->pricing);
        $this->edit_total_harga = max(1, (int) $this->edit_jumlah) * $pricePerPerson;
    }

    public function closeEditReservationModal(): void
    {
        $this->showEditReservationModal = false;
        $this->editingReservationIndex = null;
    }

    public function saveEditedReservation(): void
    {
        if ($this->editingReservationIndex === null || ! isset($this->reservations[$this->editingReservationIndex])) {
            return;
        }

        $this->validate([
            'edit_nama' => 'required|string|min:2|max:80',
            'edit_telepon' => 'required|string|min:8|max:25',
            'edit_asal' => 'required|string|min:2|max:80',
            'edit_tanggal' => 'required|date',
            'edit_kategori' => 'required|in:individu,rombongan',
            'edit_jumlah' => 'required|integer|min:1|max:500',
            'edit_metode_bayar' => 'required|in:qris,rekening',
            'edit_status' => 'required|in:Terverifikasi,Menunggu Verifikasi',
            'edit_total_harga' => 'required|integer|min:0',
        ], [
            'edit_nama.required' => 'Nama pengunjung wajib diisi.',
            'edit_telepon.required' => 'Nomor WhatsApp wajib diisi.',
            'edit_asal.required' => 'Kota/daerah asal wajib diisi.',
            'edit_tanggal.required' => 'Tanggal kunjungan wajib diisi.',
            'edit_jumlah.min' => 'Jumlah pengunjung minimal 1 orang.',
        ]);

        $idx = $this->editingReservationIndex;
        $discPercent = $this->edit_kategori === 'rombongan'
            ? (int) ($this->pricing['rombongan_discount_percent'] ?? 35)
            : (int) ($this->pricing['individu_discount_percent'] ?? 20);

        $this->reservations[$idx]['nama'] = trim($this->edit_nama);
        $this->reservations[$idx]['telepon'] = trim($this->edit_telepon);
        $this->reservations[$idx]['asal'] = trim($this->edit_asal);
        $this->reservations[$idx]['tanggal'] = $this->edit_tanggal;
        $this->reservations[$idx]['kategori'] = $this->edit_kategori;
        $this->reservations[$idx]['jumlah'] = (int) $this->edit_jumlah;
        $this->reservations[$idx]['metode_bayar'] = $this->edit_metode_bayar;
        $this->reservations[$idx]['status'] = $this->edit_status;
        $this->reservations[$idx]['diskon_persen'] = $discPercent;
        $this->reservations[$idx]['total_harga'] = (int) $this->edit_total_harga;

        $code = $this->reservations[$idx]['booking_code'] ?? '';
        $this->showEditReservationModal = false;
        $this->editingReservationIndex = null;

        $this->persistAll("Koreksi data reservasi #{$code} berhasil disimpan!");
    }

    public function verifyReservation(int $index): void
    {
        if (isset($this->reservations[$index])) {
            $current = $this->reservations[$index]['status'] ?? 'Menunggu Verifikasi';
            $newStatus = $current === 'Terverifikasi' ? 'Menunggu Verifikasi' : 'Terverifikasi';
            $this->reservations[$index]['status'] = $newStatus;
            if ($newStatus === 'Terverifikasi') {
                $this->reservations[$index]['verified_at'] = now()->format('d M Y, H:i:s');
            }
            $this->persistAll('Status verifikasi reservasi #'.$this->reservations[$index]['booking_code'].' berhasil diperbarui.');
        }
    }

    public function deleteReservation(int $index): void
    {
        if (isset($this->reservations[$index])) {
            $deletedItem = $this->reservations[$index];
            $code = $deletedItem['booking_code'] ?? '';
            $nama = $deletedItem['nama'] ?? 'Pengunjung';

            // Simpan ke dalam Riwayat (History) Penghapusan Admin
            $deletedItem['deleted_at'] = now()->format('d M Y, H:i:s').' WITA';
            $deletedItem['deleted_by'] = (Auth::user()->name ?? 'admin').' ('.(Auth::user()->email ?? 'admin@gmail.com').')';
            array_unshift($this->deletedReservations, $deletedItem);

            unset($this->reservations[$index]);
            $this->reservations = array_values($this->reservations);
            $this->persistAll("Data reservasi #{$code} ({$nama}) berhasil dihapus dan dicatat ke dalam History Penghapusan Admin.");
        }
    }

    /**
     * Pulihkan (Restore) data reservasi dari History Penghapusan kembali ke Daftar Reservasi Aktif.
     */
    public function restoreDeletedReservation(int $historyIndex): void
    {
        if (isset($this->deletedReservations[$historyIndex])) {
            $restored = $this->deletedReservations[$historyIndex];
            $code = $restored['booking_code'] ?? '';
            $nama = $restored['nama'] ?? 'Pengunjung';

            unset($restored['deleted_at'], $restored['deleted_by']);
            array_unshift($this->reservations, $restored);

            unset($this->deletedReservations[$historyIndex]);
            $this->deletedReservations = array_values($this->deletedReservations);

            $this->persistAll("Data reservasi #{$code} ({$nama}) berhasil dipulihkan kembali ke daftar reservasi aktif!");
        }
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
        uploadingKey: '',
        uploadProgress: {},
        uploadErrors: {},
        uploadSuccess: {},
        csrfToken: @js(csrf_token()),
        uploadEndpoint: @js(route('pengunjung.upload-chunk', [], false)),
        async handleAdminImageUpload(event, key, folder, wireProperty, maxDim = 1280) {
            this.uploadErrors[key] = '';
            this.uploadSuccess[key] = '';
            this.uploadProgress[key] = 0;

            const file = event.target.files && event.target.files[0];
            if (!file) return;

            const validExt = /\.(jpe?g|png|webp|gif)$/i.test(file.name || '');
            if (!(file.type && file.type.startsWith('image/')) && !validExt) {
                this.uploadErrors[key] = 'File harus berupa gambar (JPG, JPEG, PNG, atau WEBP).';
                event.target.value = '';
                return;
            }
            if (file.size > 12 * 1024 * 1024) {
                this.uploadErrors[key] = 'Ukuran gambar maksimal 12 MB.';
                event.target.value = '';
                return;
            }

            this.uploadingKey = key;

            const reader = new FileReader();
            reader.onerror = () => {
                this.uploadingKey = '';
                this.uploadErrors[key] = 'Gagal membaca file gambar.';
            };
            reader.onload = (e) => {
                const rawDataUrl = e.target.result;
                const img = new Image();
                img.onload = async () => {
                    let finalDataUrl = rawDataUrl;
                    try {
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
                        finalDataUrl = canvas.toDataURL('image/jpeg', 0.82);
                    } catch (err) {
                        finalDataUrl = rawDataUrl;
                    }

                    try {
                        const chunkSize = 6000;
                        const totalChunks = Math.ceil(finalDataUrl.length / chunkSize);
                        const uploadId = 'adm_' + key + '_' + Date.now() + '_' + Math.random().toString(36).substring(2, 7);

                        for (let idx = 0; idx < totalChunks; idx++) {
                            const chunk = finalDataUrl.slice(idx * chunkSize, (idx + 1) * chunkSize);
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
                                    name: file.name || (key + '.jpg'),
                                    folder: folder,
                                    chunk: chunk
                                })
                            });

                            if (!response.ok) {
                                throw new Error('Gagal mengunggah bagian ' + (idx + 1));
                            }
                            const res = await response.json();
                            if (!res.ok) {
                                throw new Error(res.message || 'Gagal menyimpan gambar.');
                            }
                            this.uploadProgress[key] = Math.round(((idx + 1) / totalChunks) * 100);
                            if (res.done && res.path) {
                                await $wire.set(wireProperty, res.path);
                                this.uploadSuccess[key] = '✓ Foto siap digunakan: ' + (file.name || 'foto.jpg');
                            }
                        }
                    } catch (err) {
                        this.uploadErrors[key] = err.message || 'Gagal mengunggah gambar.';
                    } finally {
                        this.uploadingKey = '';
                    }
                };
                img.onerror = () => {
                    this.uploadingKey = '';
                    this.uploadErrors[key] = 'File gambar tidak dapat diproses.';
                };
                img.src = rawDataUrl;
            };
            reader.readAsDataURL(file);
        }
    }"
    class="admin-clean-ui min-h-screen bg-[#F8FAFC] text-[#111827] antialiased flex flex-col lg:flex-row"
>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        .admin-clean-ui {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #111827;
            letter-spacing: -0.01em;
            font-variant-numeric: tabular-nums;
        }

        .admin-clean-ui [x-cloak] {
            display: none !important;
        }

        .admin-clean-ui [x-cloak] {
            display: none !important;
        }

        .admin-clean-ui input[type="text"],
        .admin-clean-ui input[type="number"],
        .admin-clean-ui input[type="date"],
        .admin-clean-ui input[type="month"],
        .admin-clean-ui select,
        .admin-clean-ui textarea {
            background-color: #ffffff;
            border-color: #D1D5DB;
            color: #111827;
            font-size: 0.8125rem;
            line-height: 1.35rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .admin-clean-ui input[type="text"]:focus,
        .admin-clean-ui input[type="number"]:focus,
        .admin-clean-ui input[type="date"]:focus,
        .admin-clean-ui input[type="month"]:focus,
        .admin-clean-ui select:focus,
        .admin-clean-ui textarea:focus {
            outline: none;
            border-color: #15803D;
            box-shadow: 0 0 0 3px rgba(21, 128, 61, 0.10);
        }
    </style>
    
    <!-- =================================================================== -->
    <!-- 1. SIDEBAR NAVIGASI ADMIN (PUTIH BERSIH, SEDERHANA & STANDAR ADMIN) -->
    <!-- =================================================================== -->
    <aside class="w-full lg:w-64 shrink-0 bg-white border-b lg:border-b-0 lg:border-r border-gray-200 flex flex-col justify-between lg:sticky lg:top-0 lg:h-screen z-30">
        <div>
            <!-- Brand Header Sidebar -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <img 
                        src="{{ asset('images/logo-buntu-pasang.png') }}" 
                        alt="Logo Buntu Pasang"
                        class="h-9 w-9 rounded-lg object-cover border border-gray-200 bg-white"
                    >
                    <div>
                        <h1 class="text-sm font-semibold text-gray-900 leading-tight">
                            Buntu Pasang
                        </h1>
                        <span class="block text-[11px] font-normal text-gray-500">
                            Panel Administrator
                        </span>
                    </div>
                </div>
            </div>

            <!-- Daftar Menu Navigasi Terstruktur -->
            <div class="p-3 space-y-1">
                <p class="px-3 pt-2 pb-1.5 text-[11px] font-medium uppercase tracking-wider text-gray-400">
                    Menu Utama
                </p>

                <!-- Menu 1: Ringkasan & Reservasi -->
                <button
                    type="button"
                    wire:click="switchMenu('overview')"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-[13px] transition cursor-pointer {{ $activeMenu === 'overview' ? 'bg-green-50 text-green-800 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}"
                >
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 {{ $activeMenu === 'overview' ? 'text-green-700' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        <span>Ringkasan &amp; Reservasi</span>
                    </span>
                    <span class="rounded-md px-2 py-0.5 text-[11px] font-medium {{ $activeMenu === 'overview' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                        {{ count($reservations) }}
                    </span>
                </button>

                <!-- Menu 2: Galeri Foto Pengunjung -->
                <button
                    type="button"
                    wire:click="switchMenu('gallery')"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-[13px] transition cursor-pointer {{ $activeMenu === 'gallery' ? 'bg-green-50 text-green-800 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}"
                >
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 {{ $activeMenu === 'gallery' ? 'text-green-700' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        <span>Galeri Pengunjung</span>
                    </span>
                    <span class="rounded-md px-2 py-0.5 text-[11px] font-medium {{ $activeMenu === 'gallery' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                        {{ count($gallery) }}
                    </span>
                </button>

                <!-- Menu 3: Gambar Destinasi & Section (1-5) -->
                <button
                    type="button"
                    wire:click="switchMenu('destinations')"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-[13px] transition cursor-pointer {{ $activeMenu === 'destinations' ? 'bg-green-50 text-green-800 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}"
                >
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 {{ $activeMenu === 'destinations' ? 'text-green-700' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                        </svg>
                        <span>Konten Destinasi (Sec 1–5)</span>
                    </span>
                </button>

                <p class="px-3 pt-4 pb-1.5 text-[11px] font-medium uppercase tracking-wider text-gray-400">
                    Pengaturan Layanan
                </p>

                <!-- Menu 4: Promo Gambar Ikon Notifikasi -->
                <button
                    type="button"
                    wire:click="switchMenu('promo')"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-[13px] transition cursor-pointer {{ $activeMenu === 'promo' ? 'bg-green-50 text-green-800 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}"
                >
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 {{ $activeMenu === 'promo' ? 'text-green-700' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                        <span>Promo Notifikasi</span>
                    </span>
                    <span class="h-2 w-2 rounded-full {{ !empty($notificationPromo['is_active']) ? 'bg-green-600' : 'bg-gray-300' }}"></span>
                </button>

                <!-- Menu 5: Diskon Reservasi, Tiket & QRIS -->
                <button
                    type="button"
                    wire:click="switchMenu('pricing')"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-[13px] transition cursor-pointer {{ $activeMenu === 'pricing' ? 'bg-green-50 text-green-800 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}"
                >
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 {{ $activeMenu === 'pricing' ? 'text-green-700' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                        <span>Tiket, Diskon &amp; QRIS</span>
                    </span>
                </button>

                <!-- Menu 6: Berita, Cuaca & Kontak Sosmed -->
                <button
                    type="button"
                    wire:click="switchMenu('info')"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-[13px] transition cursor-pointer {{ $activeMenu === 'info' ? 'bg-green-50 text-green-800 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}"
                >
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 {{ $activeMenu === 'info' ? 'text-green-700' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                        </svg>
                        <span>Berita, Cuaca &amp; Kontak</span>
                    </span>
                </button>
            </div>
        </div>

        <!-- Footer Sidebar: Info Akun & Logout -->
        <div class="p-4 border-t border-gray-200 space-y-3 bg-white">
            <div class="flex items-center justify-between px-1">
                <div class="truncate">
                    <span class="block text-[13px] font-semibold text-gray-900 truncate">{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <span class="block text-xs text-gray-500 truncate">{{ auth()->user()->email ?? 'admin@gmail.com' }}</span>
                </div>
                <span class="rounded border border-gray-200 bg-gray-50 px-2 py-0.5 text-[11px] font-medium text-gray-600">
                    Admin
                </span>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <a 
                    href="{{ route('pengunjung.dashboard') }}" 
                    target="_blank"
                    class="flex items-center justify-center gap-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 transition cursor-pointer"
                >
                    <span>Lihat Web</span>
                    <svg class="h-3.5 w-3.5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                </a>

                <button 
                    type="button"
                    @click="showLogoutConfirm = true"
                    class="flex items-center justify-center gap-1.5 rounded-lg border border-gray-300 bg-white hover:bg-red-50 hover:text-red-700 hover:border-red-200 px-3 py-1.5 text-xs font-medium text-gray-700 transition cursor-pointer"
                >
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </div>
        </div>
    </aside>

    <!-- =================================================================== -->
    <!-- 2. AREA KONTEN UTAMA DASHBOARD ADMIN                                -->
    <!-- =================================================================== -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Top Header Bar -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 sticky top-0 z-20 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-semibold text-gray-900">
                    @if ($activeMenu === 'overview')
                        Ringkasan &amp; Reservasi Pengunjung
                    @elseif ($activeMenu === 'gallery')
                        Galeri Foto Pengunjung
                    @elseif ($activeMenu === 'destinations')
                        Konten &amp; Gambar Destinasi (Section 1–5)
                    @elseif ($activeMenu === 'promo')
                        Poster Promo Notifikasi
                    @elseif ($activeMenu === 'pricing')
                        Harga Tiket, Diskon &amp; Pembayaran QRIS
                    @elseif ($activeMenu === 'info')
                        Berita, Cuaca &amp; Kontak Sosial Media
                    @endif
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Perubahan yang disimpan langsung diperbarui pada halaman Beranda Pengunjung.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a 
                    href="{{ route('pengunjung.dashboard') }}" 
                    target="_blank"
                    class="inline-flex items-center gap-2 rounded-lg bg-green-700 hover:bg-green-800 px-4 py-2 text-xs font-medium text-white transition cursor-pointer"
                >
                    <span>Buka Beranda Pengunjung</span>
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                </a>
            </div>
        </header>

        <!-- Konten Dinamis Berdasarkan Menu Aktif -->
        <main class="p-6 sm:p-8 max-w-6xl w-full mx-auto space-y-6">

            <!-- Alert Notifikasi Sukses -->
            @if ($flashMessage)
                <div class="flex items-center justify-between gap-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-[13px] font-medium text-green-800">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-green-700 text-white text-[11px]">✓</span>
                        <span>{{ $flashMessage }}</span>
                    </div>
                    <button type="button" wire:click="$set('flashMessage', '')" class="text-green-700 hover:text-green-900 font-medium cursor-pointer">✕</button>
                </div>
            @endif

            <!-- =========================================================== -->
            <!-- TAB 1: RINGKASAN, ANALITIK KUNJUNGAN (1x24 JAM - 1 BULAN)   -->
            <!--        & FILTER PENCARIAN / KOREKSI DATA RESERVASI          -->
            <!-- =========================================================== -->
            @if ($activeMenu === 'overview')
                <div wire:poll.4s="syncRealtimeReservations" class="space-y-6">
                @php
                    $analytics = $this->visitorAnalytics;
                    $filteredList = $this->filteredReservations;
                    $currentBaseUrl = request()->getSchemeAndHttpHost();
                @endphp

                <!-- ======================================================= -->
                <!-- BAGIAN A: FILTER PERIODE ANALISIS PENGUNJUNG            -->
                <!--           (1x24 Jam s/d 1 Bulan untuk Evaluasi Wisata)  -->
                <!-- ======================================================= -->
                <div class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4">
                        <div>
                            <h3 class="text-[15px] font-semibold text-gray-900">
                                Ringkasan Kunjungan: {{ $analytics['period_label'] }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Pantau jumlah pengunjung dari rentang 1x24 jam hingga 1 bulan penuh.
                            </p>
                        </div>

                        <!-- Tombol Filter Rentang Waktu (Putih & Bersih) -->
                        <div class="flex flex-wrap items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 p-1">
                            <button
                                type="button"
                                wire:click="setAnalyticsPeriod('24h')"
                                class="rounded-md px-3 py-1.5 text-xs transition cursor-pointer {{ $analyticsPeriod === '24h' ? 'bg-white text-gray-900 font-semibold shadow-2xs border border-gray-200/80' : 'text-gray-600 font-medium hover:text-gray-900' }}"
                            >
                                1x24 Jam ({{ $analytics['tx_24h'] }})
                            </button>

                            <button
                                type="button"
                                wire:click="setAnalyticsPeriod('7d')"
                                class="rounded-md px-3 py-1.5 text-xs transition cursor-pointer {{ $analyticsPeriod === '7d' ? 'bg-white text-gray-900 font-semibold shadow-2xs border border-gray-200/80' : 'text-gray-600 font-medium hover:text-gray-900' }}"
                            >
                                7 Hari ({{ $analytics['tx_7d'] }})
                            </button>

                            <button
                                type="button"
                                wire:click="setAnalyticsPeriod('30d')"
                                class="rounded-md px-3 py-1.5 text-xs transition cursor-pointer {{ $analyticsPeriod === '30d' ? 'bg-white text-gray-900 font-semibold shadow-2xs border border-gray-200/80' : 'text-gray-600 font-medium hover:text-gray-900' }}"
                            >
                                1 Bulan ({{ $analytics['tx_30d'] }})
                            </button>

                            <button
                                type="button"
                                wire:click="setAnalyticsPeriod('month')"
                                class="rounded-md px-3 py-1.5 text-xs transition cursor-pointer {{ $analyticsPeriod === 'month' ? 'bg-white text-gray-900 font-semibold shadow-2xs border border-gray-200/80' : 'text-gray-600 font-medium hover:text-gray-900' }}"
                            >
                                Pilih Bulan
                            </button>

                            <button
                                type="button"
                                wire:click="setAnalyticsPeriod('all')"
                                class="rounded-md px-3 py-1.5 text-xs transition cursor-pointer {{ $analyticsPeriod === 'all' ? 'bg-white text-gray-900 font-semibold shadow-2xs border border-gray-200/80' : 'text-gray-600 font-medium hover:text-gray-900' }}"
                            >
                                Semua ({{ count($reservations) }})
                            </button>
                        </div>
                    </div>

                    @if ($analyticsPeriod === 'month')
                        <div class="flex flex-wrap items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5">
                            <label class="text-xs font-medium text-gray-700">Pilih Bulan &amp; Tahun:</label>
                            <input
                                type="month"
                                wire:model.live="analyticsMonth"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-900"
                            >
                        </div>
                    @endif

                    <!-- 4 Kartu Metrik Putih Bersih -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <!-- Metrik 1 -->
                        <div class="rounded-xl border border-gray-200 bg-white p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-gray-500">Pengunjung Masuk</span>
                                <span class="rounded bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-700">
                                    {{ $analytics['period_pax'] }} Orang
                                </span>
                            </div>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-2xl font-semibold text-gray-900">{{ $analytics['period_tx'] }}</span>
                                <span class="text-xs text-gray-500">Reservasi</span>
                            </div>
                            <div class="mt-3 flex items-center justify-between text-[11px] text-gray-500 border-t border-gray-100 pt-2">
                                <span>Individu: <strong class="font-medium text-gray-800">{{ $analytics['period_individu_pax'] }}</strong></span>
                                <span>Rombongan: <strong class="font-medium text-gray-800">{{ $analytics['period_rombongan_pax'] }}</strong></span>
                            </div>
                        </div>

                        <!-- Metrik 2 -->
                        <div class="rounded-xl border border-gray-200 bg-white p-4">
                            <span class="text-xs font-medium text-gray-500">Rekap Kunjungan</span>
                            <div class="mt-2.5 space-y-1.5 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-500">1x24 Jam:</span>
                                    <span class="font-medium text-gray-900">{{ $analytics['tx_24h'] }} ({{ $analytics['pax_24h'] }} org)</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-500">7 Hari:</span>
                                    <span class="font-medium text-gray-900">{{ $analytics['tx_7d'] }} ({{ $analytics['pax_7d'] }} org)</span>
                                </div>
                                <div class="flex items-center justify-between border-t border-gray-100 pt-1">
                                    <span class="text-gray-500">1 Bulan:</span>
                                    <span class="font-semibold text-green-700">{{ $analytics['tx_30d'] }} ({{ $analytics['pax_30d'] }} org)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Metrik 3 -->
                        <div class="rounded-xl border border-gray-200 bg-white p-4">
                            <span class="text-xs font-medium text-gray-500">Rata-Rata Harian</span>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-2xl font-semibold text-gray-900">{{ $analytics['avg_daily_pax'] }}</span>
                                <span class="text-xs text-gray-500">Orang / Hari</span>
                            </div>
                            <div class="mt-3 border-t border-gray-100 pt-2 text-[11px] text-gray-500 truncate">
                                Asal Terbanyak: <strong class="font-medium text-gray-800">{{ $analytics['top_origin'] }}</strong> ({{ $analytics['top_origin_pax'] }})
                            </div>
                        </div>

                        <!-- Metrik 4 -->
                        <div class="rounded-xl border border-gray-200 bg-white p-4">
                            <span class="text-xs font-medium text-gray-500">Pendapatan Periode</span>
                            <div class="mt-2">
                                <span class="text-2xl font-semibold text-gray-900">
                                    Rp {{ number_format((int) $analytics['period_revenue'], 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="mt-3 border-t border-gray-100 pt-2 flex items-center justify-between text-[11px] text-gray-500">
                                <span>Lunas: <strong class="font-medium text-gray-800">{{ $analytics['period_verified_pax'] }} Org</strong></span>
                                <button type="button" wire:click="switchMenu('pricing')" class="font-medium text-green-700 hover:underline cursor-pointer">
                                    Atur Harga →
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Grafik Visual Tren Pengunjung & Catatan Evaluasi (Tanpa Gradasi RGB) -->
                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 pt-1">
                        <!-- Visual Bar Chart Tren Pengunjung -->
                        <div class="lg:col-span-7 rounded-xl border border-gray-200 bg-white p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-xs font-semibold text-gray-800">
                                    Tren Jumlah Pengunjung ({{ $analyticsPeriod === '24h' || $analyticsPeriod === '7d' ? '7 Hari Terakhir' : '4 Minggu Terakhir' }})
                                </h4>
                                <span class="text-[11px] text-gray-400">Satuan: Orang</span>
                            </div>

                            <div 
                                style="grid-template-columns: repeat({{ max(1, count($analytics['chart_bars'])) }}, minmax(0, 1fr));"
                                class="grid gap-3 items-end h-36 pt-4 px-2 border-b border-gray-200"
                            >
                                @foreach ($analytics['chart_bars'] as $bar)
                                    @php
                                        $heightPercent = $analytics['max_bar_pax'] > 0
                                            ? max(8, (int) round(($bar['pax'] / $analytics['max_bar_pax']) * 100))
                                            : 8;
                                    @endphp
                                    <div class="flex flex-col items-center justify-end h-full gap-1.5">
                                        <span class="text-[11px] font-medium text-gray-700">{{ $bar['pax'] }}</span>
                                        <div 
                                            style="height: {{ $heightPercent }}%;"
                                            class="w-full max-w-[38px] rounded-t-md transition-all duration-300 {{ $bar['pax'] > 0 ? 'bg-green-700' : 'bg-gray-100' }}"
                                        ></div>
                                    </div>
                                @endforeach
                            </div>

                            <div 
                                style="grid-template-columns: repeat({{ max(1, count($analytics['chart_bars'])) }}, minmax(0, 1fr));"
                                class="grid gap-3 pt-2 px-2 text-center"
                            >
                                @foreach ($analytics['chart_bars'] as $bar)
                                    <span class="text-[11px] text-gray-500 truncate">{{ $bar['label'] }}</span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Insight & Evaluasi Layanan (Putih Bersih) -->
                        <div class="lg:col-span-5 rounded-xl border border-gray-200 bg-white p-4 flex flex-col justify-between space-y-3">
                            <div>
                                <h4 class="text-xs font-semibold text-gray-800">
                                    Catatan Evaluasi Layanan Wisata
                                </h4>
                                <p class="mt-2 text-xs leading-relaxed text-gray-600">
                                    {{ $analytics['recommendation'] }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 border border-gray-200 p-3 text-xs text-gray-600 space-y-1.5">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Status Keramaian:</span>
                                    <span class="font-medium text-gray-900">
                                        {{ $analytics['period_pax'] >= 20 ? 'Ramai • Siapkan Petugas' : 'Normal • Layanan Optimal' }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Fokus Fasilitas:</span>
                                    <span class="font-medium text-gray-900">
                                        {{ $analytics['period_rombongan_pax'] >= $analytics['period_individu_pax'] ? 'Area Kemah, Parkir & Toilet' : 'Spot Foto, Area Santai & Loket' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======================================================= -->
                <!-- BAGIAN B: TABEL RESERVASI + FILTER PENCARIAN & KOREKSI  -->
                <!-- ======================================================= -->
                <div class="rounded-xl border border-gray-200 bg-white overflow-hidden">
                    <div class="border-b border-gray-200 p-5 sm:p-6 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <h3 class="text-[15px] font-semibold text-gray-900">
                                    Data Reservasi Pengunjung ({{ count($filteredList) }})
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Cari data pengunjung dan gunakan tombol <strong>Edit</strong> bila terdapat kesalahan input saat pendaftaran.
                                </p>
                            </div>

                            @if ($searchReservation !== '' || $filterStatus !== 'all' || $filterKategori !== 'all' || $filterVisitDate !== '' || $analyticsPeriod !== 'all')
                                <button
                                    type="button"
                                    wire:click="resetReservationFilters(); setAnalyticsPeriod('all')"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 transition cursor-pointer"
                                >
                                    <span>✕ Reset Filter</span>
                                </button>
                            @endif
                        </div>

                        <!-- Baris Filter Pencarian Lengkap -->
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
                            <div class="lg:col-span-5 relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                </span>
                                <input
                                    type="text"
                                    wire:model.live.debounce.200ms="searchReservation"
                                    placeholder="Cari nama, kode booking (BP-...), no WA, atau kota asal..."
                                    class="w-full rounded-lg border border-gray-300 bg-white pl-9 pr-3.5 py-2 text-xs text-gray-900 placeholder-gray-400"
                                >
                            </div>

                            <div class="lg:col-span-2">
                                <select
                                    wire:model.live="filterStatus"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-700"
                                >
                                    <option value="all">Semua Status</option>
                                    <option value="Terverifikasi">Terverifikasi</option>
                                    <option value="Menunggu Verifikasi">Menunggu</option>
                                </select>
                            </div>

                            <div class="lg:col-span-2">
                                <select
                                    wire:model.live="filterKategori"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-700"
                                >
                                    <option value="all">Semua Kategori</option>
                                    <option value="individu">Individu</option>
                                    <option value="rombongan">Rombongan</option>
                                </select>
                            </div>

                            <div class="lg:col-span-3">
                                <input
                                    type="date"
                                    wire:model.live="filterVisitDate"
                                    title="Filter berdasarkan Tanggal Kunjungan"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-700"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-50 text-xs font-medium text-gray-500">
                                    <th class="py-3 px-4">Kode Booking</th>
                                    <th class="py-3 px-4">Pengunjung</th>
                                    <th class="py-3 px-4">Tgl Kunjungan</th>
                                    <th class="py-3 px-4">Kategori</th>
                                    <th class="py-3 px-4">Diskon</th>
                                    <th class="py-3 px-4">Total Tagihan</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($filteredList as $idx => $res)
                                    <tr wire:key="res-{{ $res['id'] ?? $res['booking_code'] ?? $idx }}" class="hover:bg-gray-50/70 transition">
                                        <td class="py-3.5 px-4">
                                            <span class="font-mono text-xs font-semibold text-gray-900 block">{{ $res['booking_code'] ?? '-' }}</span>
                                            <span class="text-[11px] text-gray-400">{{ $res['created_at'] ?? '-' }}</span>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-medium text-gray-900">{{ $res['nama'] ?? '-' }}</div>
                                            <div class="text-xs text-gray-500">{{ $res['telepon'] ?? '-' }} • {{ $res['asal'] ?? '' }}</div>
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-700">
                                            {{ $res['tanggal'] ?? '-' }}
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-block rounded border border-gray-200 bg-gray-50 px-2 py-0.5 text-xs font-medium capitalize text-gray-700">
                                                {{ $res['kategori'] ?? 'individu' }} ({{ $res['jumlah'] ?? 1 }} org)
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-xs text-gray-600">
                                            {{ $res['diskon_persen'] ?? 0 }}%
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="font-semibold text-gray-900 block">
                                                Rp {{ number_format((int) ($res['total_harga'] ?? 0), 0, ',', '.') }}
                                            </span>
                                            <span class="block text-[11px] uppercase text-gray-400">{{ $res['metode_bayar'] ?? 'qris' }}</span>
                                            @if (! empty($res['bukti_bayar']))
                                                <a 
                                                    href="{{ \App\Support\SiteContentManager::imageUrl($res['bukti_bayar']) }}" 
                                                    target="_blank" 
                                                    class="mt-1 inline-flex items-center gap-1 text-[11px] font-medium text-green-700 hover:underline"
                                                >
                                                    Lihat Bukti Bayar ↗
                                                </a>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4">
                                            @if (($res['status'] ?? '') === 'Terverifikasi')
                                                <span class="inline-flex items-center gap-1 rounded-md border border-green-200 bg-green-50 px-2 py-0.5 text-xs font-medium text-green-800">
                                                    Terverifikasi
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 rounded-md border border-gray-200 bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700">
                                                    Menunggu
                                                </span>
                                            @endif

                                            @if (($res['checkin_status'] ?? '') === 'Sudah Check-In')
                                                <span class="mt-1 block text-[11px] font-medium text-green-700">
                                                    ✓ Sudah Check-In
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                            <a
                                                href="{{ \App\Support\SiteContentManager::buildWhatsappTicketLink($res, $currentBaseUrl) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                title="Kirim Link E-Tiket QR ke WhatsApp Pengunjung"
                                                class="inline-block rounded-md border border-green-200 bg-green-50 hover:bg-green-100 text-green-800 px-2.5 py-1 text-xs font-medium transition cursor-pointer"
                                            >
                                                Kirim WA ↗
                                            </a>

                                            <button
                                                type="button"
                                                wire:click="openEditReservationModal({{ $idx }})"
                                                title="Koreksi / Perbaiki Data Ini"
                                                class="rounded-md border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 px-2.5 py-1 text-xs font-medium transition cursor-pointer"
                                            >
                                                Edit
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="verifyReservation({{ $idx }})"
                                                class="rounded-md px-2.5 py-1 text-xs font-medium transition cursor-pointer {{ ($res['status'] ?? '') === 'Terverifikasi' ? 'border border-gray-300 bg-white hover:bg-gray-50 text-gray-600' : 'bg-green-700 hover:bg-green-800 text-white' }}"
                                            >
                                                {{ ($res['status'] ?? '') === 'Terverifikasi' ? 'Batalkan' : 'Verifikasi' }}
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="deleteReservation({{ $idx }})"
                                                class="rounded-md border border-red-200 bg-white hover:bg-red-50 text-red-600 px-2.5 py-1 text-xs font-medium transition cursor-pointer"
                                            >
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-10 text-center space-y-2">
                                            <p class="text-sm text-gray-500">
                                                Tidak ada data reservasi yang cocok dengan filter pencarian ini.
                                            </p>
                                            <button
                                                type="button"
                                                wire:click="resetReservationFilters(); setAnalyticsPeriod('all')"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 px-3.5 py-1.5 text-xs font-medium text-gray-700 cursor-pointer"
                                            >
                                                Tampilkan Semua Data
                                            </button>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ======================================================= -->
                <!-- BAGIAN C: TAMPILAN HISTORY / RIWAYAT PENGHAPUSAN ADMIN  -->
                <!-- ======================================================= -->
                <div class="rounded-xl border border-gray-200 bg-white overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 bg-white px-6 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-600">
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-[15px] font-semibold text-gray-900">
                                        Riwayat Penghapusan Reservasi
                                    </h3>
                                    <span class="rounded border border-gray-200 bg-gray-50 px-2 py-0.5 text-[11px] font-medium text-gray-600">
                                        {{ count($deletedReservations) }} Data
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Catatan riwayat saat Admin menghapus data reservasi. Data dapat dipulihkan kembali bila diperlukan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-50 text-xs font-medium text-gray-500">
                                    <th class="py-3 px-4">Kode Booking</th>
                                    <th class="py-3 px-4">Pengunjung</th>
                                    <th class="py-3 px-4">Tgl Kunjungan &amp; Pax</th>
                                    <th class="py-3 px-4">Total Tagihan</th>
                                    <th class="py-3 px-4">Waktu Dihapus</th>
                                    <th class="py-3 px-4">Dihapus Oleh</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($deletedReservations as $hIdx => $del)
                                    <tr wire:key="del-hist-{{ $del['id'] ?? $del['booking_code'] ?? $hIdx }}" class="hover:bg-gray-50/70 transition">
                                        <td class="py-3.5 px-4">
                                            <span class="font-mono text-xs font-medium text-gray-500 line-through block">{{ $del['booking_code'] ?? '-' }}</span>
                                            <span class="inline-block mt-0.5 text-[11px] text-red-600">
                                                Dihapus
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-medium text-gray-900">{{ $del['nama'] ?? '-' }}</div>
                                            <div class="text-xs text-gray-500">{{ $del['telepon'] ?? '-' }} • {{ $del['asal'] ?? '' }}</div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="block text-gray-700">{{ $del['tanggal'] ?? '-' }}</span>
                                            <span class="text-xs text-gray-500 capitalize">{{ $del['kategori'] ?? 'individu' }} ({{ $del['jumlah'] ?? 1 }} org)</span>
                                        </td>
                                        <td class="py-3.5 px-4 font-medium text-gray-700">
                                            Rp {{ number_format((int) ($del['total_harga'] ?? 0), 0, ',', '.') }}
                                            <span class="block text-[11px] uppercase text-gray-400">{{ $del['metode_bayar'] ?? 'qris' }}</span>
                                        </td>
                                        <td class="py-3.5 px-4 text-xs text-gray-600">
                                            {{ $del['deleted_at'] ?? '-' }}
                                        </td>
                                        <td class="py-3.5 px-4 text-xs text-gray-600">
                                            {{ $del['deleted_by'] ?? 'admin' }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <button
                                                type="button"
                                                wire:click="restoreDeletedReservation({{ $hIdx }})"
                                                title="Kembalikan ke Daftar Reservasi Aktif"
                                                class="rounded-md border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 px-3 py-1 text-xs font-medium transition cursor-pointer"
                                            >
                                                ↺ Pulihkan Data
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-8 text-center text-xs text-gray-400">
                                            Belum ada riwayat penghapusan reservasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ======================================================= -->
                <!-- MODAL POP-UP KOREKSI / EDIT DATA RESERVASI SALAH INPUT  -->
                <!-- ======================================================= -->
                @if ($showEditReservationModal)
                    <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4 overflow-y-auto">
                        <div class="relative my-8 w-full max-w-xl rounded-xl border border-gray-200 bg-white p-6 text-gray-900 shadow-lg">
                            <div class="flex items-start justify-between gap-4 border-b border-gray-200 pb-4">
                                <div>
                                    <span class="inline-block rounded border border-gray-200 bg-gray-50 px-2.5 py-0.5 text-[11px] font-mono font-medium text-gray-700">
                                        {{ $edit_booking_code }}
                                    </span>
                                    <h3 class="mt-1.5 text-base font-semibold text-gray-900">
                                        Edit Data Reservasi Pengunjung
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Perbarui rincian data di bawah ini bila terdapat kesalahan pengisian.
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    wire:click="closeEditReservationModal"
                                    class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-700 cursor-pointer"
                                >
                                    ✕
                                </button>
                            </div>

                            <form wire:submit="saveEditedReservation" class="mt-5 space-y-4">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Nama Pengunjung / Rombongan *</label>
                                        <input type="text" wire:model="edit_nama" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                        @error('edit_nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Nomor WhatsApp *</label>
                                        <input type="text" wire:model="edit_telepon" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                        @error('edit_telepon') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Kota / Daerah Asal *</label>
                                        <input type="text" wire:model="edit_asal" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                        @error('edit_asal') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Kunjungan *</label>
                                        <input type="date" wire:model="edit_tanggal" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                        @error('edit_tanggal') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Kategori Tiket</label>
                                        <select wire:model.live="edit_kategori" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                            <option value="individu">Individu / Single</option>
                                            <option value="rombongan">Rombongan / Group</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah Pengunjung (Orang) *</label>
                                        <input type="number" min="1" max="500" wire:model.live="edit_jumlah" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                        @error('edit_jumlah') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                                        <select wire:model="edit_metode_bayar" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                            <option value="qris">QRIS</option>
                                            <option value="rekening">Transfer Rekening</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Status Verifikasi</label>
                                        <select wire:model="edit_status" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                            <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                                            <option value="Terverifikasi">Terverifikasi</option>
                                        </select>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <div class="flex items-center justify-between mb-1">
                                            <label class="text-xs font-medium text-gray-700">Total Tagihan (Rp)</label>
                                            <label class="inline-flex items-center gap-1.5 text-xs text-gray-500 cursor-pointer">
                                                <input type="checkbox" wire:model.live="autoRecalculatePrice" class="rounded border-gray-300 text-green-700">
                                                <span>Hitung otomatis sesuai jumlah &amp; kategori</span>
                                            </label>
                                        </div>
                                        <input type="number" min="0" wire:model="edit_total_harga" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-semibold text-gray-900">
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2.5 border-t border-gray-200 pt-4">
                                    <button
                                        type="button"
                                        wire:click="closeEditReservationModal"
                                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 cursor-pointer"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        class="rounded-lg bg-green-700 hover:bg-green-800 px-5 py-2 text-xs font-medium text-white cursor-pointer"
                                    >
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
                </div>
            @endif

            <!-- =========================================================== -->
            <!-- TAB 2: UPLOAD & KELOLA GALERI FOTO PENGUNJUNG               -->
            <!-- =========================================================== -->
            @if ($activeMenu === 'gallery')
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    
                    <!-- Form Upload Foto Pengunjung Baru (5 Kolom) -->
                    <div class="lg:col-span-5">
                        <form wire:submit="addGalleryPhoto" class="rounded-xl border border-gray-200 bg-white p-6 space-y-4 sticky top-24">
                            <div class="border-b border-gray-200 pb-3">
                                <h3 class="text-[15px] font-semibold text-gray-900">
                                    Upload Foto Pengunjung Baru
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Foto yang diunggah langsung tampil pada galeri Beranda Pengunjung (Section 3 &amp; Section 4).
                                </p>
                            </div>

                            <!-- Input File Foto dari Komputer/HP -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1.5">
                                    1. Pilih File Foto dari Perangkat *
                                </label>
                                <input
                                    type="file"
                                    @change="handleAdminImageUpload($event, 'gallery', 'gallery', 'newGalleryUrl', 1280)"
                                    accept="image/*"
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-2 text-xs text-gray-700 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer"
                                >
                                <div x-show="uploadingKey === 'gallery'" x-cloak class="mt-1.5 flex items-center gap-2 text-xs font-medium text-gray-600">
                                    <span class="h-3.5 w-3.5 rounded-full border-2 border-green-700 border-t-transparent animate-spin"></span>
                                    <span x-text="'Mengunggah foto (' + (uploadProgress['gallery'] || 0) + '%)...'"></span>
                                </div>
                                <p x-show="uploadErrors['gallery']" x-cloak x-text="uploadErrors['gallery']" class="mt-1 text-xs text-red-600 font-medium"></p>
                                <p x-show="uploadSuccess['gallery'] && newGalleryUrl" x-cloak x-text="uploadSuccess['gallery']" class="mt-1 text-xs text-green-700 font-medium"></p>
                                @error('newGalleryFile') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                                @if ($newGalleryUrl)
                                    <div class="mt-2.5 overflow-hidden rounded-lg border border-gray-200 bg-gray-50 h-40">
                                        <img src="{{ \App\Support\SiteContentManager::imageUrl($newGalleryUrl) }}" alt="Preview Upload" class="h-full w-full object-cover">
                                    </div>
                                @endif
                            </div>

                            <!-- Atau URL Gambar -->
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">
                                    Atau Tempel URL Gambar (Opsional)
                                </label>
                                <input
                                    type="text"
                                    wire:model="newGalleryUrl"
                                    placeholder="https://..."
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                            </div>

                            <!-- Nama Pengunjung / Komunitas -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">
                                    2. Nama Pengunjung / Rombongan *
                                </label>
                                <input
                                    type="text"
                                    wire:model="newGalleryName"
                                    placeholder="Contoh: Rombongan Sahabat Palopo"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                                @error('newGalleryName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Spot Lokasi -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">
                                    3. Spot Lokasi Foto *
                                </label>
                                <input
                                    type="text"
                                    wire:model="newGallerySpot"
                                    placeholder="Contoh: Puncak Buntu Pasang"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                                @error('newGallerySpot') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Momen / Tanggal Kunjungan -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">
                                    4. Keterangan Momen / Waktu *
                                </label>
                                <input
                                    type="text"
                                    wire:model="newGalleryDate"
                                    placeholder="Contoh: Kunjungan Akhir Pekan"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                            </div>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="w-full rounded-lg bg-green-700 hover:bg-green-800 py-2.5 px-4 text-xs sm:text-sm font-medium text-white transition cursor-pointer"
                            >
                                <span wire:loading.remove wire:target="addGalleryPhoto">
                                    + Simpan &amp; Tampilkan di Beranda
                                </span>
                                <span wire:loading wire:target="addGalleryPhoto">
                                    Menyimpan Foto...
                                </span>
                            </button>
                        </form>
                    </div>

                    <!-- Daftar Foto Galeri Pengunjung (Kartu Putih Bersih Tanpa Overlay Hitam) -->
                    <div class="lg:col-span-7 space-y-4">
                        <div class="rounded-xl border border-gray-200 bg-white p-6">
                            <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-5">
                                <div>
                                    <h3 class="text-[15px] font-semibold text-gray-900">
                                        Daftar Foto Galeri Aktif ({{ count($gallery) }} Foto)
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Ditampilkan dengan warna foto asli sesuai urutan di Beranda Pengunjung.
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach ($gallery as $index => $item)
                                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white flex flex-col justify-between">
                                        <div class="h-44 w-full overflow-hidden bg-gray-100 border-b border-gray-100">
                                            <img 
                                                src="{{ \App\Support\SiteContentManager::imageUrl($item['img'] ?? '') }}" 
                                                alt="{{ $item['name'] ?? '' }}"
                                                class="h-full w-full object-cover object-center"
                                            >
                                        </div>

                                        <div class="p-3.5 flex items-start justify-between gap-2 bg-white">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[10px] font-medium text-gray-600">
                                                        #{{ $index + 1 }}
                                                    </span>
                                                    <span class="text-[11px] font-medium text-green-700 truncate">
                                                        {{ $item['spot'] ?? 'Buntu Pasang' }}
                                                    </span>
                                                </div>
                                                <h4 class="mt-1 text-sm font-semibold text-gray-900 truncate">{{ $item['name'] ?? '' }}</h4>
                                                <p class="text-xs text-gray-500">{{ $item['date'] ?? '' }}</p>
                                            </div>

                                            <button
                                                type="button"
                                                wire:click="deleteGalleryPhoto({{ $index }})"
                                                title="Hapus Foto Ini"
                                                class="shrink-0 rounded-md border border-red-200 bg-white hover:bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 transition cursor-pointer"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            @endif

            <!-- =========================================================== -->
            <!-- TAB 3: GAMBAR DESTINASI & TEKS SECTION 1 S/D SECTION 5      -->
            <!-- =========================================================== -->
            @if ($activeMenu === 'destinations')
                <form wire:submit="saveDestinations" class="space-y-6">
                    
                    <!-- SECTION 1: BERANDA UTAMA & THE JOURNEY -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-5">
                        <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                            <div>
                                <span class="text-xs font-medium text-green-700">Section 1</span>
                                <h3 class="text-[15px] font-semibold text-gray-900">Beranda Utama &amp; Kartu "The Journey"</h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <!-- Background Utama Section 1 -->
                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Gambar Background Utama Section 1</label>
                                <div class="h-36 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($destinations['sec1_bg'] ?? '') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'sec1_bg', 'destinations', 'destinations.sec1_bg', 1600)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'sec1_bg'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah gambar (' + (uploadProgress['sec1_bg'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['sec1_bg']" x-cloak x-text="uploadSuccess['sec1_bg']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['sec1_bg']" x-cloak x-text="uploadErrors['sec1_bg']" class="text-xs font-medium text-red-600"></p>
                                <input type="text" wire:model="destinations.sec1_bg" placeholder="Atau masukkan URL / path gambar" class="w-full rounded-lg border border-gray-300 px-3 py-1.5">
                            </div>

                            <!-- Gambar Kartu The Journey -->
                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Gambar Kartu Kanan "The Journey"</label>
                                <div class="h-36 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($destinations['sec1_journey_img'] ?? '') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'sec1_journey', 'destinations', 'destinations.sec1_journey_img', 1000)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'sec1_journey'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah gambar (' + (uploadProgress['sec1_journey'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['sec1_journey']" x-cloak x-text="uploadSuccess['sec1_journey']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['sec1_journey']" x-cloak x-text="uploadErrors['sec1_journey']" class="text-xs font-medium text-red-600"></p>
                                <input type="text" wire:model="destinations.sec1_journey_img" placeholder="Atau masukkan URL / path gambar" class="w-full rounded-lg border border-gray-300 px-3 py-1.5">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Teks Lokasi Bawah Judul Section 1</label>
                                <input type="text" wire:model="destinations.sec1_location" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Judul &amp; Kutipan Kartu "The Journey"</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <input type="text" wire:model="destinations.sec1_journey_title" class="col-span-1 rounded-lg border border-gray-300 px-3 py-2">
                                    <input type="text" wire:model="destinations.sec1_journey_desc" class="col-span-2 rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: THE MAJESTIC BUNTU PASANG -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-5">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-xs font-medium text-green-700">Section 2</span>
                            <h3 class="text-[15px] font-semibold text-gray-900">The Majestic Buntu Pasang &amp; Kartu Pemandangan Kanan</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <!-- Background Section 2 -->
                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Gambar Background Sabana Section 2</label>
                                <div class="h-36 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($destinations['sec2_bg'] ?? '') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'sec2_bg', 'destinations', 'destinations.sec2_bg', 1600)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'sec2_bg'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah gambar (' + (uploadProgress['sec2_bg'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['sec2_bg']" x-cloak x-text="uploadSuccess['sec2_bg']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['sec2_bg']" x-cloak x-text="uploadErrors['sec2_bg']" class="text-xs font-medium text-red-600"></p>
                                <input type="text" wire:model="destinations.sec2_bg" class="w-full rounded-lg border border-gray-300 px-3 py-1.5">
                            </div>

                            <!-- Gambar Kartu Kanan Section 2 (view1.jpeg) -->
                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Gambar Kartu Kanan Section 2</label>
                                <div class="h-36 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($destinations['sec2_card_img'] ?? 'images/view1.jpeg') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'sec2_card', 'destinations', 'destinations.sec2_card_img', 1000)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'sec2_card'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah gambar (' + (uploadProgress['sec2_card'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['sec2_card']" x-cloak x-text="uploadSuccess['sec2_card']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['sec2_card']" x-cloak x-text="uploadErrors['sec2_card']" class="text-xs font-medium text-red-600"></p>
                                <input type="text" wire:model="destinations.sec2_card_img" class="w-full rounded-lg border border-gray-300 px-3 py-1.5">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi Kartu Kanan Section 2</label>
                                <textarea wire:model="destinations.sec2_card_desc" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: SEKILAS BUNTU PASANG & KOLEKSI FOTO ALAM -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-5">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-xs font-medium text-green-700">Section 3</span>
                            <h3 class="text-[15px] font-semibold text-gray-900">Sekilas Buntu Pasang &amp; Foto Tengah</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Gambar Background Hutan Section 3</label>
                                <div class="h-36 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($destinations['sec3_bg'] ?? '') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'sec3_bg', 'destinations', 'destinations.sec3_bg', 1600)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'sec3_bg'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah gambar (' + (uploadProgress['sec3_bg'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['sec3_bg']" x-cloak x-text="uploadSuccess['sec3_bg']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['sec3_bg']" x-cloak x-text="uploadErrors['sec3_bg']" class="text-xs font-medium text-red-600"></p>
                                <input type="text" wire:model="destinations.sec3_bg" class="w-full rounded-lg border border-gray-300 px-3 py-1.5">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Gambar Vertikal Utama (Tengah Section 3)</label>
                                <div class="h-36 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($destinations['sec3_center_img'] ?? '') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'sec3_center', 'destinations', 'destinations.sec3_center_img', 1200)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'sec3_center'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah gambar (' + (uploadProgress['sec3_center'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['sec3_center']" x-cloak x-text="uploadSuccess['sec3_center']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['sec3_center']" x-cloak x-text="uploadErrors['sec3_center']" class="text-xs font-medium text-red-600"></p>
                                <input type="text" wire:model="destinations.sec3_center_img" class="w-full rounded-lg border border-gray-300 px-3 py-1.5">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Sub-Judul Penjelasan Section 3</label>
                                <input type="text" wire:model="destinations.sec3_title" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">4 Gambar Thumbnail Kiri Bawah (1 URL per baris)</label>
                                <textarea wire:model="sec3ThumbsText" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-mono"></textarea>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Isi Penjelasan Singkat Objek Wisata Buntu Pasang</label>
                                <textarea wire:model="destinations.sec3_desc" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 4 & SECTION 5: BACKGROUND & DESKRIPSI BAWAH -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-5">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-xs font-medium text-green-700">Section 4 &amp; Section 5</span>
                            <h3 class="text-[15px] font-semibold text-gray-900">Background Galeri, Kartu Mt. Buntu Pasang &amp; Deskripsi</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Background Section 4</label>
                                <div class="h-32 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($destinations['sec4_bg'] ?? '') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'sec4_bg', 'destinations', 'destinations.sec4_bg', 1600)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2 py-1.5 text-xs text-gray-600 file:mr-2 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-2.5 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'sec4_bg'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah (' + (uploadProgress['sec4_bg'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['sec4_bg']" x-cloak x-text="uploadSuccess['sec4_bg']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['sec4_bg']" x-cloak x-text="uploadErrors['sec4_bg']" class="text-xs font-medium text-red-600"></p>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Background Utama Section 5</label>
                                <div class="h-32 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($destinations['sec5_bg'] ?? '') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'sec5_bg', 'destinations', 'destinations.sec5_bg', 1600)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2 py-1.5 text-xs text-gray-600 file:mr-2 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-2.5 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'sec5_bg'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah (' + (uploadProgress['sec5_bg'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['sec5_bg']" x-cloak x-text="uploadSuccess['sec5_bg']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['sec5_bg']" x-cloak x-text="uploadErrors['sec5_bg']" class="text-xs font-medium text-red-600"></p>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Background Kartu "Mt. Buntu Pasang"</label>
                                <div class="h-32 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($destinations['sec5_card_bg'] ?? '') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'sec5_card', 'destinations', 'destinations.sec5_card_bg', 1400)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2 py-1.5 text-xs text-gray-600 file:mr-2 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-2.5 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'sec5_card'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah (' + (uploadProgress['sec5_card'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['sec5_card']" x-cloak x-text="uploadSuccess['sec5_card']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['sec5_card']" x-cloak x-text="uploadErrors['sec5_card']" class="text-xs font-medium text-red-600"></p>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Judul Utama Section 4</label>
                                <input type="text" wire:model="destinations.sec4_heading" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Judul Deskripsi Kanan Bawah Section 5</label>
                                <input type="text" wire:model="destinations.sec5_desc_title" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            </div>

                            <div class="md:col-span-3">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Paragraf Deskripsi Section 5 (Lokasi &amp; Pesona Buntu Pasang)</label>
                                <textarea wire:model="destinations.sec5_desc_body" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="rounded-lg bg-green-700 hover:bg-green-800 px-5 py-2.5 text-xs sm:text-sm font-medium text-white transition cursor-pointer"
                        >
                            Simpan Perubahan Konten Destinasi
                        </button>
                    </div>
                </form>
            @endif

            <!-- =========================================================== -->
            <!-- TAB 4: PROMO GAMBAR DI IKON LONCENG NOTIFIKASI              -->
            <!-- =========================================================== -->
            @if ($activeMenu === 'promo')
                <form wire:submit="saveNotificationPromo" class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-7 rounded-xl border border-gray-200 bg-white p-6 space-y-5">
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-[15px] font-semibold text-gray-900">
                                Pengaturan Poster Promo Notifikasi
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Poster ini tampil saat pengunjung menekan ikon lonceng di navigasi Beranda Pengunjung.
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">
                                Upload Gambar Poster Promo Baru
                            </label>
                            <input
                                type="file"
                                @change="handleAdminImageUpload($event, 'promo_poster', 'promo', 'notificationPromo.poster_image', 1280)"
                                accept="image/*"
                                class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-2 text-xs text-gray-700 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer"
                            >
                            <div x-show="uploadingKey === 'promo_poster'" x-cloak class="mt-1 text-xs text-gray-600" x-text="'Mengunggah poster (' + (uploadProgress['promo_poster'] || 0) + '%)...'"></div>
                            <p x-show="uploadSuccess['promo_poster']" x-cloak x-text="uploadSuccess['promo_poster']" class="mt-1 text-xs font-medium text-green-700"></p>
                            <p x-show="uploadErrors['promo_poster']" x-cloak x-text="uploadErrors['promo_poster']" class="mt-1 text-xs font-medium text-red-600"></p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">
                                Path / URL Gambar Poster Saat Ini
                            </label>
                            <input
                                type="text"
                                wire:model="notificationPromo.poster_image"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Teks Judul Promo di Atas Poster
                            </label>
                            <input
                                type="text"
                                wire:model="notificationPromo.badge_text"
                                placeholder="Contoh: Promo Spesial Buntu Pasang"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Teks Tombol Aksi di Bawah Poster
                            </label>
                            <input
                                type="text"
                                wire:model="notificationPromo.cta_text"
                                placeholder="Contoh: Ambil Promo & Reservasi Sekarang"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2"
                            >
                        </div>

                        <div class="pt-1">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                                <input
                                    type="checkbox"
                                    wire:model="notificationPromo.is_active"
                                    class="h-4 w-4 rounded border-gray-300 text-green-700"
                                >
                                <span class="text-xs font-medium text-gray-700">
                                    Aktifkan indikator notifikasi promo baru pada ikon lonceng
                                </span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <button
                                type="submit"
                                class="w-full rounded-lg bg-green-700 hover:bg-green-800 py-2.5 px-5 text-xs sm:text-sm font-medium text-white transition cursor-pointer"
                            >
                                Simpan Pengaturan Promo
                            </button>
                        </div>
                    </div>

                    <!-- Preview Poster Promo (Kartu Putih Bersih Tanpa Background Hitam / Gradasi RGB) -->
                    <div class="lg:col-span-5">
                        <div class="rounded-xl border border-gray-200 bg-white p-5 flex flex-col items-center space-y-3">
                            <div class="w-full flex items-center justify-between border-b border-gray-100 pb-2.5">
                                <span class="text-xs font-semibold text-gray-800">Pratinjau Poster Promo</span>
                                <span class="rounded border border-gray-200 bg-gray-50 px-2 py-0.5 text-[11px] font-medium text-gray-600">
                                    Warna Asli
                                </span>
                            </div>

                            <span class="inline-flex items-center rounded-md border border-green-200 bg-green-50 px-3 py-1 text-xs font-medium text-green-800">
                                {{ $notificationPromo['badge_text'] ?? 'Promo Spesial Buntu Pasang' }}
                            </span>

                            <div class="w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-50 p-2">
                                <img 
                                    src="{{ \App\Support\SiteContentManager::imageUrl($notificationPromo['poster_image'] ?? 'images/promo.jpeg') }}" 
                                    alt="Preview Poster Promo"
                                    class="max-h-[400px] w-full object-contain rounded-md"
                                >
                            </div>

                            <div class="w-full rounded-lg bg-green-700 py-2.5 px-4 text-center text-xs font-medium text-white">
                                {{ $notificationPromo['cta_text'] ?? 'Ambil Promo & Reservasi Sekarang' }}
                            </div>
                        </div>
                    </div>
                </form>
            @endif

            <!-- =========================================================== -->
            <!-- TAB 5: DISKON RESERVASI PENGUNJUNG, TIKET & QRIS/REKENING   -->
            <!-- =========================================================== -->
            @if ($activeMenu === 'pricing')
                <form wire:submit="savePricingAndDiscounts" class="space-y-6">
                    
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                        <!-- KARTU 1: DISKON TIKET INDIVIDU / SINGLE -->
                        <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-4">
                            <div class="flex items-center justify-between border-b border-gray-200 pb-3 gap-2 flex-wrap">
                                <div>
                                    <span class="text-xs font-medium text-gray-500">Kategori 1</span>
                                    <h3 class="text-[15px] font-semibold text-gray-900">Tiket Individu / Single</h3>
                                </div>
                                <span class="rounded-md border border-green-200 bg-green-50 px-2.5 py-1 text-xs font-medium text-green-800">
                                    Harga Akhir: Rp {{ number_format(\App\Support\SiteContentManager::discountedPricePerPerson('individu', $pricing), 0, ',', '.') }}/org
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Harga Normal per Orang (Rp)</label>
                                    <input type="number" min="0" step="500" wire:model.live="pricing.individu_normal_price" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Diskon Individu (%)</label>
                                    <input type="number" min="0" max="100" wire:model.live="pricing.individu_discount_percent" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Label Promo Individu</label>
                                    <input type="text" wire:model="pricing.individu_badge" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Periode Berlaku</label>
                                    <input type="text" wire:model="pricing.individu_period" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Syarat &amp; Ketentuan Individu (1 poin per baris)</label>
                                    <textarea wire:model="snkIndividuText" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- KARTU 2: DISKON TIKET ROMBONGAN / GROUP -->
                        <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-4">
                            <div class="flex items-center justify-between border-b border-gray-200 pb-3 gap-2 flex-wrap">
                                <div>
                                    <span class="text-xs font-medium text-gray-500">Kategori 2</span>
                                    <h3 class="text-[15px] font-semibold text-gray-900">Tiket Rombongan / Group</h3>
                                </div>
                                <span class="rounded-md border border-green-200 bg-green-50 px-2.5 py-1 text-xs font-medium text-green-800">
                                    Harga Akhir: Rp {{ number_format(\App\Support\SiteContentManager::discountedPricePerPerson('rombongan', $pricing), 0, ',', '.') }}/org
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Harga Normal / Org (Rp)</label>
                                    <input type="number" min="0" step="500" wire:model.live="pricing.rombongan_normal_price" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Diskon Rombongan (%)</label>
                                    <input type="number" min="0" max="100" wire:model.live="pricing.rombongan_discount_percent" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Min. Jumlah Orang</label>
                                    <input type="number" min="2" max="100" wire:model="pricing.rombongan_min_pax" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Label Promo Rombongan</label>
                                    <input type="text" wire:model="pricing.rombongan_badge" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Periode Berlaku</label>
                                    <input type="text" wire:model="pricing.rombongan_period" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Syarat &amp; Ketentuan Rombongan (1 poin per baris)</label>
                                    <textarea wire:model="snkRombonganText" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU 3: KODE VOUCHER DISKON TAMBAHAN & BANNER REGISTRASI -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-xs font-medium text-gray-500">Voucher Promo</span>
                            <h3 class="text-[15px] font-semibold text-gray-900">Kode Voucher Diskon Tambahan pada Form Registrasi</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Kode Voucher Promo</label>
                                <input type="text" wire:model="pricing.voucher_code" placeholder="BUNTUCERIA" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-mono font-semibold uppercase">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Persentase Ekstra Diskon (%)</label>
                                <input type="number" min="0" max="100" wire:model="pricing.voucher_discount_percent" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-medium">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Teks Sub-Header Modal Registrasi</label>
                                <input type="text" wire:model="pricing.promo_banner_text" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            </div>

                            <div class="md:col-span-3">
                                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" wire:model="pricing.voucher_active" class="h-4 w-4 rounded border-gray-300 text-green-700">
                                    <span class="text-xs font-medium text-gray-700">
                                        Aktifkan kode voucher ini pada form reservasi pengunjung
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU 4: PENGATURAN QRIS & DAFTAR REKENING BANK -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-xs font-medium text-gray-500">Metode Pembayaran</span>
                            <h3 class="text-[15px] font-semibold text-gray-900">Gambar QRIS &amp; Daftar Rekening Tujuan</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
                            <div class="md:col-span-5 space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Gambar Barcode QRIS</label>
                                <div class="flex h-48 w-48 items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-gray-50 p-2">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($pricing['qris_image'] ?? 'images/QRIS.jpeg') }}" class="h-full w-full object-contain">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'qris_img', 'qris', 'pricing.qris_image', 1000)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'qris_img'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah QRIS (' + (uploadProgress['qris_img'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['qris_img']" x-cloak x-text="uploadSuccess['qris_img']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['qris_img']" x-cloak x-text="uploadErrors['qris_img']" class="text-xs font-medium text-red-600"></p>
                            </div>

                            <div class="md:col-span-7 space-y-2">
                                <label class="block text-xs font-medium text-gray-700">
                                    Daftar Rekening Bank Tujuan (1 Rekening per Baris)
                                </label>
                                <textarea wire:model="bankAccountsText" rows="6" class="w-full rounded-lg border border-gray-300 px-3 py-2"></textarea>
                                <p class="text-xs text-gray-500">
                                    Daftar rekening di atas otomatis tampil saat pengunjung memilih metode Transfer Rekening.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="rounded-lg bg-green-700 hover:bg-green-800 px-5 py-2.5 text-xs sm:text-sm font-medium text-white transition cursor-pointer"
                        >
                            Simpan Pengaturan Tiket, Diskon &amp; Pembayaran
                        </button>
                    </div>
                </form>
            @endif

            <!-- =========================================================== -->
            <!-- TAB 6: BERITA SECTION 3, CUACA & KONTAK SOSIAL MEDIA        -->
            <!-- =========================================================== -->
            @if ($activeMenu === 'info')
                <form wire:submit="saveInfoAndSocials" class="space-y-6">
                    
                    <!-- Kartu Berita Section 3 -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-xs font-medium text-gray-500">Section 3</span>
                            <h3 class="text-[15px] font-semibold text-gray-900">Kartu Artikel / Portal Berita Buntu Pasang</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-12">
                            <div class="md:col-span-5 space-y-2">
                                <label class="block text-xs font-medium text-gray-700">Gambar Thumbnail Berita</label>
                                <div class="h-44 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                    <img src="{{ \App\Support\SiteContentManager::imageUrl($info['news_image'] ?? 'images/berita.png') }}" class="h-full w-full object-cover">
                                </div>
                                <input type="file" @change="handleAdminImageUpload($event, 'news_img', 'news', 'info.news_image', 1200)" accept="image/*" class="block w-full rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                                <div x-show="uploadingKey === 'news_img'" x-cloak class="text-xs text-gray-600" x-text="'Mengunggah gambar (' + (uploadProgress['news_img'] || 0) + '%)...'"></div>
                                <p x-show="uploadSuccess['news_img']" x-cloak x-text="uploadSuccess['news_img']" class="text-xs font-medium text-green-700"></p>
                                <p x-show="uploadErrors['news_img']" x-cloak x-text="uploadErrors['news_img']" class="text-xs font-medium text-red-600"></p>
                            </div>

                            <div class="md:col-span-7 space-y-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Link URL Portal Berita Tujuan</label>
                                    <input type="text" wire:model="info.news_url" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Teks Label Pojok Kanan Atas Berita</label>
                                    <input type="text" wire:model="info.news_label" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Widget Cuaca & Ulasan Section 5 -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-xs font-medium text-gray-500">Section 5</span>
                            <h3 class="text-[15px] font-semibold text-gray-900">Informasi Cuaca &amp; Rating Ulasan Pengunjung</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Suhu &amp; Cuaca (Siang)</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <input type="text" wire:model="info.weather_day_temp" placeholder="21°" class="col-span-1 rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                    <input type="text" wire:model="info.weather_day_label" placeholder="Sejuk Berkabut" class="col-span-2 rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Suhu &amp; Cuaca (Malam)</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <input type="text" wire:model="info.weather_night_temp" placeholder="17°" class="col-span-1 rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                    <input type="text" wire:model="info.weather_night_label" placeholder="Malam Kemah Sejuk" class="col-span-2 rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Skor Rating &amp; Label Ulasan</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <input type="text" wire:model="info.review_score" placeholder="4,8" class="col-span-1 rounded-lg border border-gray-300 px-3 py-2 font-medium">
                                    <input type="text" wire:model="info.review_label" placeholder="Destinasi Favorit" class="col-span-2 rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kontak WhatsApp Admin, Sosial Media & Google Maps -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-xs font-medium text-gray-500">Kontak Resmi</span>
                            <h3 class="text-[15px] font-semibold text-gray-900">WhatsApp Admin, Sosial Media &amp; Google Maps</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nomor WA Admin (Format Internasional tanpa +)</label>
                                <input type="text" wire:model="info.wa_number" placeholder="6282343068067" class="w-full rounded-lg border border-gray-300 px-3 py-2 font-mono">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Teks Tampilan Nomor WA di Tombol</label>
                                <input type="text" wire:model="info.wa_display" placeholder="0823-4306-8067" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Username Instagram &amp; Link URL</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" wire:model="info.instagram_username" class="rounded-lg border border-gray-300 px-3 py-2">
                                    <input type="text" wire:model="info.instagram_url" class="rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Username TikTok &amp; Link URL</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" wire:model="info.tiktok_username" class="rounded-lg border border-gray-300 px-3 py-2">
                                    <input type="text" wire:model="info.tiktok_url" class="rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Halaman Facebook &amp; Link URL</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" wire:model="info.facebook_name" class="rounded-lg border border-gray-300 px-3 py-2">
                                    <input type="text" wire:model="info.facebook_url" class="rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Singkat Kartu Lokasi Map</label>
                                <input type="text" wire:model="info.address_short" placeholder="Batu Sitanduk, Kec. Walenrang, Kab. Luwu" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Link Tujuan Tombol Google Maps</label>
                                <input type="text" wire:model="info.gmaps_url" placeholder="https://maps.app.goo.gl/cUBNJFdM8SjN6hG79" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="rounded-lg bg-green-700 hover:bg-green-800 px-5 py-2.5 text-xs sm:text-sm font-medium text-white transition cursor-pointer"
                        >
                            Simpan Berita, Cuaca &amp; Kontak
                        </button>
                    </div>
                </form>
            @endif

        </main>
    </div>

    <!-- Modal Validasi Konfirmasi Keluar Sesi Login (Admin) -->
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
        aria-labelledby="admin-logout-title"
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
                    <h3 id="admin-logout-title" class="text-sm sm:text-base font-semibold text-gray-900">
                        Konfirmasi Keluar Sesi
                    </h3>
                    <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                        Apakah Anda yakin ingin keluar dari sesi login <strong class="text-gray-900">{{ auth()->user()->name ?? 'Administrator' }}</strong>? Anda harus masuk kembali untuk mengakses Panel Administrator.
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
                    @click="loggingOut = true; $wire.logout(true)"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-600 hover:bg-red-700 px-4 py-2 text-xs font-semibold text-white transition cursor-pointer disabled:opacity-60"
                >
                    <span x-text="loggingOut ? 'Mengakhiri Sesi...' : 'Ya, Keluar'"></span>
                </button>
            </div>
        </div>
    </div>
</div>
