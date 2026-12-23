<?php

namespace App\Support;

use App\Models\GaleriWisata;
use App\Models\KontenSitus;
use App\Models\KuotaHarian;
use App\Models\PaketWisata;
use App\Models\Pembayaran;
use App\Models\ReservasiPengunjung;
use App\Models\RiwayatHapusReservasi;
use App\Models\User;
use App\Models\VerifikasiTiket;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SiteContentManager
{
    protected static bool $checkedDbSync = false;

    protected static function storagePath(): string
    {
        return storage_path('app/buntu_pasang_cms.json');
    }

    protected static function syncFlagPath(): string
    {
        return storage_path('app/mysql_schema_tahap2_synced.flag');
    }

    /**
     * Data default seluruh tampilan Beranda Pengunjung (Section 1 s/d 5, Navbar, Promo & Diskon Reservasi).
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            // 1. Pengaturan Section 1 & 2 & 3 & 5 (Gambar Destinasi & Teks)
            'destinations' => [
                'sec1_bg' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=2000&q=85',
                'sec1_subtitle' => 'objek wisata buntu pasang',
                'sec1_location' => 'Batu Sitanduk, Kec. Walenrang, Kabupaten Luwu, Sulawesi Selatan',
                'sec1_journey_img' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=600&q=80',
                'sec1_journey_title' => 'The Journey',
                'sec1_journey_desc' => 'Every step feels lighter when shared with friends on the trail.',

                'sec2_bg' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=2000&q=85',
                'sec2_card_img' => 'images/view1.jpeg',
                'sec2_card_desc' => 'Kunjungan ke Buntu Pasang dipilih karena keindahan pemandangannya, terutama hamparan sabana perbukitan dan view lautan awan pegunungan Walenrang yang menakjubkan dari jalur wisata.',

                'sec3_bg' => 'images/1(1).jpeg',
                'sec3_title' => 'Pesona Wisata Alam Buntu Pasang & Camping Ground Pegunungan',
                'sec3_desc' => 'Objek Wisata Buntu Pasang yang berlokasi di Batu Sitanduk, Kec. Walenrang, Kabupaten Luwu, Sulawesi Selatan ramai dikunjungi wisatawan karena menyuguhkan panorama pegunungan hijau, lautan kabut pagi, serta area berkemah yang sejuk dan asri.',
                'sec3_center_img' => 'images/1(2).jpeg',
                'sec3_thumbs' => [
                    'https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=1000&q=85',
                    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1000&q=85',
                    'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1000&q=85',
                    'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1000&q=85',
                ],

                'sec4_bg' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80',
                'sec4_heading' => 'Perjalanan Singkat Kunjungan Wisata Buntu Pasang',

                'sec5_bg' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80',
                'sec5_card_bg' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1800&q=85',
                'sec5_desc_title' => 'Buntu Pasang • Batu Sitanduk, Walenrang',
                'sec5_desc_body' => 'Buntu Pasang berdiri megah di kawasan perbukitan Batu Sitanduk, Kecamatan Walenrang, Kabupaten Luwu, Sulawesi Selatan, menghadirkan keindahan alam yang memadukan hutan berkabut, hamparan sabana hijau, serta kesejukan udara pegunungan. Setiap langkah di Buntu Pasang menyuguhkan harmoni antara ketenangan alam dan panorama lautan awan, menjadikannya salah satu destinasi wisata alam dan camping paling memikat di Sulawesi Selatan.',
            ],

            // 2. Promo Poster di Ikon Lonceng Notifikasi (Left Navbar)
            'notification_promo' => [
                'badge_text' => '🔥 Promo Spesial Buntu Pasang!',
                'poster_image' => 'images/promo.jpeg',
                'cta_text' => 'Ambil Promo & Reservasi Sekarang',
                'is_active' => true,
            ],

            // 3. Pengaturan Harga Tiket, Diskon Reservasi & Pembayaran (Modal Registrasi & S&K)
            'pricing' => [
                'individu_normal_price' => 25000,
                'individu_discount_percent' => 20,
                'individu_period' => '16 Nov – 30 Nov 2026',
                'individu_badge' => 'Promo Wisatawan Individu',

                'rombongan_normal_price' => 25000,
                'rombongan_discount_percent' => 35,
                'rombongan_min_pax' => 5,
                'rombongan_period' => '16 Nov – 15 Des 2026',
                'rombongan_badge' => 'Promo Rombongan & Keluarga',

                // Diskon Tambahan / Voucher Promo Saat Reservasi
                'voucher_code' => 'BUNTUCERIA',
                'voucher_discount_percent' => 10,
                'voucher_active' => true,
                'promo_banner_text' => 'Diskon Spesial Kunjungan Buntu Pasang Aktif!',

                // Pembayaran QRIS & Daftar Rekening Bank
                'qris_image' => 'images/QRIS.jpeg',
                'bank_accounts' => [
                    'BRI - 7391 0102 8849 531 (a.n. Wisata Buntu Pasang)',
                    'BNI - 0842 9912 31 (a.n. Wisata Buntu Pasang)',
                    'Mandiri - 1520 0988 2311 4 (a.n. Wisata Buntu Pasang)',
                    'Bank Sulselbar - 090 202 0019283 (a.n. Wisata Buntu Pasang)',
                ],
                'snk_individu' => [
                    'Berlaku untuk 1 (satu) orang pengunjung selama periode promo aktif.',
                    'Wajib menunjukkan bukti kode booking pada loket petugas Buntu Pasang.',
                    'Tiket yang sudah dipesan berlaku sesuai tanggal kunjungan yang dipilih.',
                ],
                'snk_rombongan' => [
                    'Berlaku minimal untuk 5 (lima) orang dalam 1 kali transaksi pendaftaran.',
                    'Perwakilan rombongan wajib melakukan verifikasi di loket petugas saat tiba.',
                    'Harga otomatis terpotong diskon rombongan pada saat reservasi.',
                ],
            ],

            // 4. Galeri Foto Pengunjung (Muncul Otomatis di Section 4 3D Carousel & Section 3 Mini Galeri)
            'gallery' => [
                [
                    'id' => 'gal-1',
                    'img' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=900&q=85',
                    'name' => 'Rombongan Sahabat Palopo',
                    'spot' => 'Puncak Buntu Pasang',
                    'date' => 'Kunjungan Akhir Pekan',
                ],
                [
                    'id' => 'gal-2',
                    'img' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=85',
                    'name' => 'Komunitas Trekking Luwu Raya',
                    'spot' => 'Jalur Sabana Bukit Kambo',
                    'date' => 'Ekspedisi Pagi',
                ],
                [
                    'id' => 'gal-3',
                    'img' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=900&q=85',
                    'name' => 'Camping Ceria Keluarga',
                    'spot' => 'Camping Ground Buntu Pasang',
                    'date' => 'Paket Camping Malam',
                ],
                [
                    'id' => 'gal-4',
                    'img' => 'https://images.unsplash.com/photo-1533240332313-0db49b459ad6?auto=format&fit=crop&w=900&q=85',
                    'name' => 'Andi & Rekan Mahasiswa',
                    'spot' => 'Spot Lautan Awan Kambo',
                    'date' => 'Sunrise Hunting',
                ],
                [
                    'id' => 'gal-5',
                    'img' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=900&q=85',
                    'name' => 'Petualang Alam Sulawesi',
                    'spot' => 'Punggung Bukit Buntu Pasang',
                    'date' => 'Kunjungan Wisata',
                ],
                [
                    'id' => 'gal-6',
                    'img' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=85',
                    'name' => 'Komunitas Fotografi Palopo',
                    'spot' => 'Gardu Pandang Buntu Pasang',
                    'date' => 'Sesi Golden Hour',
                ],
                [
                    'id' => 'gal-7',
                    'img' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=900&q=85',
                    'name' => 'Tim Night Camp Buntu Pasang',
                    'spot' => 'Area Tenda Utama',
                    'date' => 'Malam Bintang Kambo',
                ],
            ],

            // 5. Berita Section 3, Cuaca & Kontak Sosial Media Section 5
            'info' => [
                'news_image' => 'images/berita.png',
                'news_url' => 'https://makassar.tribunnews.com/travel/1823173/buntu-pasang-palopo-destinasi-wisata-baru-dengan-panorama-kota-dari-ketinggian',
                'news_label' => 'Lihat Foto',

                'weather_day_temp' => '21°',
                'weather_day_label' => 'Sejuk Berkabut',
                'weather_night_temp' => '17°',
                'weather_night_label' => 'Malam Kemah Sejuk',
                'review_score' => '4,8',
                'review_label' => 'Destinasi Favorit',

                'wa_number' => '6282343068067',
                'wa_display' => '0823-4306-8067',
                'instagram_username' => '@buntupasangpalopo.official.ks',
                'instagram_url' => 'https://www.instagram.com/buntupasangpalopo.official.ks',
                'tiktok_username' => '@buntupasangpalopo.official.ks',
                'tiktok_url' => 'https://www.tiktok.com/@buntupasangpalopo.official.ks',
                'facebook_name' => 'Wisata Buntu Pasang Palopo',
                'facebook_url' => 'https://www.facebook.com/search/top?q=buntu%20pasang%20palopo',
                'gmaps_url' => 'https://maps.app.goo.gl/cUBNJFdM8SjN6hG79',
                'address_short' => 'Batu Sitanduk, Kec. Walenrang, Kab. Luwu',
            ],

            // 6. Data Reservasi Pengunjung yang Masuk dari Modal Registrasi
            'reservations' => [
                [
                    'id' => 'res-default-1',
                    'booking_code' => 'BP-8F4A21',
                    'nama' => 'Rizky Pratama',
                    'telepon' => '081241558901',
                    'tanggal' => now()->format('Y-m-d'),
                    'asal' => 'Kota Palopo',
                    'kategori' => 'rombongan',
                    'jumlah' => 6,
                    'metode_bayar' => 'qris',
                    'voucher' => 'BUNTUCERIA',
                    'diskon_persen' => 35,
                    'total_harga' => 87750,
                    'status' => 'Terverifikasi',
                    'created_at' => now()->subHours(2)->format('d M Y, H:i'),
                    'recorded_at' => now()->subHours(2)->toIso8601String(),
                ],
                [
                    'id' => 'res-default-2',
                    'booking_code' => 'BP-3C9D10',
                    'nama' => 'Siti Nurhaliza',
                    'telepon' => '085299341120',
                    'tanggal' => now()->format('Y-m-d'),
                    'asal' => 'Masamba, Luwu Utara',
                    'kategori' => 'individu',
                    'jumlah' => 3,
                    'metode_bayar' => 'rekening',
                    'voucher' => '-',
                    'diskon_persen' => 20,
                    'total_harga' => 60000,
                    'status' => 'Menunggu Verifikasi',
                    'created_at' => now()->subHours(9)->format('d M Y, H:i'),
                    'recorded_at' => now()->subHours(9)->toIso8601String(),
                ],
                [
                    'id' => 'res-default-3',
                    'booking_code' => 'BP-7E2B94',
                    'nama' => 'Komunitas Jelajah Luwu',
                    'telepon' => '082194882310',
                    'tanggal' => now()->subDays(2)->format('Y-m-d'),
                    'asal' => 'Belopa, Kab. Luwu',
                    'kategori' => 'rombongan',
                    'jumlah' => 12,
                    'metode_bayar' => 'qris',
                    'voucher' => 'BUNTUCERIA',
                    'diskon_persen' => 45,
                    'total_harga' => 175500,
                    'status' => 'Terverifikasi',
                    'created_at' => now()->subDays(2)->format('d M Y, H:i'),
                    'recorded_at' => now()->subDays(2)->toIso8601String(),
                ],
                [
                    'id' => 'res-default-4',
                    'booking_code' => 'BP-5A1K88',
                    'nama' => 'Andi Hendra Wijaya',
                    'telepon' => '081355671290',
                    'tanggal' => now()->subDays(5)->format('Y-m-d'),
                    'asal' => 'Kota Makassar',
                    'kategori' => 'individu',
                    'jumlah' => 4,
                    'metode_bayar' => 'qris',
                    'voucher' => '-',
                    'diskon_persen' => 20,
                    'total_harga' => 80000,
                    'status' => 'Terverifikasi',
                    'created_at' => now()->subDays(5)->format('d M Y, H:i'),
                    'recorded_at' => now()->subDays(5)->toIso8601String(),
                ],
                [
                    'id' => 'res-default-5',
                    'booking_code' => 'BP-9M4P12',
                    'nama' => 'Keluarga Besar H. Darwis',
                    'telepon' => '085342119087',
                    'tanggal' => now()->subDays(14)->format('Y-m-d'),
                    'asal' => 'Malili, Luwu Timur',
                    'kategori' => 'rombongan',
                    'jumlah' => 10,
                    'metode_bayar' => 'rekening',
                    'voucher' => '-',
                    'diskon_persen' => 35,
                    'total_harga' => 162500,
                    'status' => 'Terverifikasi',
                    'created_at' => now()->subDays(14)->format('d M Y, H:i'),
                    'recorded_at' => now()->subDays(14)->toIso8601String(),
                ],
                [
                    'id' => 'res-default-6',
                    'booking_code' => 'BP-2L8V65',
                    'nama' => 'Rombongan Mahasiswa Toraja',
                    'telepon' => '082291827364',
                    'tanggal' => now()->subDays(22)->format('Y-m-d'),
                    'asal' => 'Rantepao, Toraja Utara',
                    'kategori' => 'rombongan',
                    'jumlah' => 8,
                    'metode_bayar' => 'qris',
                    'voucher' => 'BUNTUCERIA',
                    'diskon_persen' => 45,
                    'total_harga' => 117000,
                    'status' => 'Terverifikasi',
                    'created_at' => now()->subDays(22)->format('d M Y, H:i'),
                    'recorded_at' => now()->subDays(22)->toIso8601String(),
                ],
            ],
            // 7. Riwayat (History) Reservasi yang Dihapus oleh Admin
            'deleted_reservations' => [],
        ];
    }

    /**
     * Ambil seluruh data CMS (gabungan default + perubahan dari Admin).
     *
     * @return array<string, mixed>
     */
    public static function getAll(): array
    {
        $defaults = self::defaults();
        $path = self::storagePath();

        if (! File::exists($path)) {
            $result = $defaults;
        } else {
            $decoded = json_decode((string) File::get($path), true);
            if (! is_array($decoded)) {
                $result = $defaults;
            } else {
                $result = [
                    'destinations' => array_replace($defaults['destinations'], $decoded['destinations'] ?? []),
                    'notification_promo' => array_replace($defaults['notification_promo'], $decoded['notification_promo'] ?? []),
                    'pricing' => array_replace($defaults['pricing'], $decoded['pricing'] ?? []),
                    'gallery' => isset($decoded['gallery']) && is_array($decoded['gallery']) ? $decoded['gallery'] : $defaults['gallery'],
                    'info' => array_replace($defaults['info'], $decoded['info'] ?? []),
                    'reservations' => isset($decoded['reservations']) && is_array($decoded['reservations']) ? $decoded['reservations'] : $defaults['reservations'],
                    'deleted_reservations' => isset($decoded['deleted_reservations']) && is_array($decoded['deleted_reservations']) ? $decoded['deleted_reservations'] : [],
                ];
            }
        }

        if (! self::$checkedDbSync && ! File::exists(self::syncFlagPath())) {
            self::$checkedDbSync = true;
            self::syncToMysql($result);
        }

        return $result;
    }

    /**
     * Simpan perubahan data CMS ke file JSON dan sinkronkan otomatis ke tabel relasional MySQL.
     *
     * @param  array<string, mixed>  $data
     */
    public static function saveAll(array $data): void
    {
        $path = self::storagePath();
        $dir = dirname($path);

        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        File::put($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        self::syncToMysql($data);
    }

    /**
     * Jalankan migrasi otomatis jika tabel Tahap 2 belum tersedia dan sinkronkan seluruh data ke MySQL (buntu-pasang01).
     *
     * @param  array<string, mixed>  $data
     */
    public static function syncToMysql(array $data): void
    {
        try {
            DB::connection()->getPdo();

            if (! Schema::hasTable('reservasi_pengunjungs') || ! Schema::hasTable('verifikasi_tikets')) {
                if (Schema::hasTable('migrations')) {
                    DB::table('migrations')
                        ->where('migration', '0001_01_01_000003_create_buntu_pasang_tables')
                        ->delete();
                }
                Artisan::call('migrate', ['--force' => true]);
            }

            if (! Schema::hasTable('reservasi_pengunjungs') || ! Schema::hasTable('verifikasi_tikets')) {
                return;
            }

            // 1. Pastikan akun Admin & Petugas tersedia di tabel users serta password ter-hash Bcrypt
            foreach (User::query()->get() as $u) {
                $rawPass = (string) $u->getRawOriginal('password');
                if ($rawPass !== '' && ! Str::startsWith($rawPass, ['$2y$', '$2a$', '$2b$'])) {
                    DB::table('users')->where('id', $u->id)->update([
                        'password' => Hash::make($rawPass),
                    ]);
                }
            }

            $admin = User::query()->where('role', 'admin')->first();
            if (! $admin) {
                $admin = User::updateOrCreate(
                    ['email' => 'admin@gmail.com'],
                    [
                        'name' => 'admin',
                        'role' => 'admin',
                        'password' => Hash::make('password'),
                    ]
                );
            }

            $petugas = User::query()->where('role', 'petugas')->first();
            if (! $petugas) {
                $petugas = User::updateOrCreate(
                    ['email' => 'petugas@gmail.com'],
                    [
                        'name' => 'petugas',
                        'role' => 'petugas',
                        'password' => Hash::make('password'),
                    ]
                );
            }

            $adminId = $admin->id;
            $petugasId = $petugas->id;

            // 2. Sinkronkan tabel paket_wisatas (Individu / Tiket Masuk & Rombongan / Menginap Bukit)
            $pricing = is_array($data['pricing'] ?? null) ? $data['pricing'] : [];

            $paketIndividu = PaketWisata::updateOrCreate(
                ['kode_paket' => 'individu'],
                [
                    'nama_paket' => Str::limit((string) ($pricing['individu_badge'] ?? 'Tiket Masuk Individu / Single'), 100, ''),
                    'jenis_kunjungan' => 'tiket_masuk',
                    'harga_tiket' => max(0, (int) ($pricing['individu_normal_price'] ?? 25000)),
                    'diskon_persen' => min(100, max(0, (int) ($pricing['individu_discount_percent'] ?? 20))),
                    'harga_sewa_tenda' => 35000,
                    'deskripsi' => 'Periode promo: '.(string) ($pricing['individu_period'] ?? 'Berlaku Harian').'. Voucher aktif: '.(string) ($pricing['voucher_code'] ?? 'BUNTUCERIA'),
                ]
            );

            $paketRombongan = PaketWisata::updateOrCreate(
                ['kode_paket' => 'rombongan'],
                [
                    'nama_paket' => Str::limit((string) ($pricing['rombongan_badge'] ?? 'Paket Rombongan & Camping Bukit'), 100, ''),
                    'jenis_kunjungan' => 'menginap_bukit',
                    'harga_tiket' => max(0, (int) ($pricing['rombongan_normal_price'] ?? 25000)),
                    'diskon_persen' => min(100, max(0, (int) ($pricing['rombongan_discount_percent'] ?? 35))),
                    'harga_sewa_tenda' => 50000,
                    'deskripsi' => 'Minimal '.max(2, (int) ($pricing['rombongan_min_pax'] ?? 5)).' orang. Periode: '.(string) ($pricing['rombongan_period'] ?? 'Berlaku Harian'),
                ]
            );

            // 3. Sinkronkan tabel kuota_harians, reservasi_pengunjungs, pembayarans (1:1), dan verifikasi_tikets (1:1)
            $reservations = is_array($data['reservations'] ?? null) ? $data['reservations'] : [];
            $activeCodes = [];
            $paxPerDate = [];
            $tendaPerDate = [];

            // Pastikan kuota hari ini selalu tersedia
            $todayStr = now()->format('Y-m-d');
            $paxPerDate[$todayStr] = 0;
            $tendaPerDate[$todayStr] = 0;

            foreach ($reservations as $res) {
                $visitDate = $todayStr;
                if (! empty($res['tanggal'])) {
                    try {
                        $visitDate = Carbon::parse((string) $res['tanggal'])->format('Y-m-d');
                    } catch (\Throwable) {
                    }
                }
                $pax = max(1, (int) ($res['jumlah'] ?? 1));
                $isRombongan = ($res['kategori'] ?? 'individu') === 'rombongan';
                $tenda = $isRombongan ? max(1, (int) ceil($pax / 4)) : 0;

                $paxPerDate[$visitDate] = ($paxPerDate[$visitDate] ?? 0) + $pax;
                $tendaPerDate[$visitDate] = ($tendaPerDate[$visitDate] ?? 0) + $tenda;
            }

            $kuotaByDate = [];
            foreach ($paxPerDate as $dateKey => $totalPax) {
                $kuotaByDate[$dateKey] = KuotaHarian::updateOrCreate(
                    ['tanggal_kunjungan' => $dateKey],
                    [
                        'kapasitas_bukit' => 150,
                        'kuota_tenda' => 40,
                        'pengunjung_terisi' => $totalPax,
                        'tenda_terpakai' => $tendaPerDate[$dateKey] ?? 0,
                    ]
                );
            }

            foreach ($reservations as $res) {
                $kodeReservasi = strtoupper(trim((string) ($res['booking_code'] ?? '')));
                if ($kodeReservasi === '') {
                    continue;
                }
                $activeCodes[] = $kodeReservasi;

                $visitDate = $todayStr;
                if (! empty($res['tanggal'])) {
                    try {
                        $visitDate = Carbon::parse((string) $res['tanggal'])->format('Y-m-d');
                    } catch (\Throwable) {
                    }
                }

                $isRombongan = ($res['kategori'] ?? 'individu') === 'rombongan';
                $paketModel = $isRombongan ? $paketRombongan : $paketIndividu;
                $kuotaModel = $kuotaByDate[$visitDate];
                $pax = max(1, (int) ($res['jumlah'] ?? 1));
                $isVerified = ($res['status'] ?? '') === 'Terverifikasi';
                $isCheckedIn = ($res['checkin_status'] ?? '') === 'Sudah Check-In';

                $createdTs = now();
                if (! empty($res['recorded_at'])) {
                    try {
                        $createdTs = Carbon::parse((string) $res['recorded_at']);
                    } catch (\Throwable) {
                    }
                }

                $reservasiRow = ReservasiPengunjung::updateOrCreate(
                    ['kode_reservasi' => $kodeReservasi],
                    [
                        'paket_wisata_id' => $paketModel->id,
                        'kuota_harian_id' => $kuotaModel->id,
                        'nama_pengunjung' => Str::limit((string) ($res['nama'] ?? 'Pengunjung'), 100, ''),
                        'no_hp' => Str::limit((string) ($res['telepon'] ?? '-'), 30, ''),
                        'asal_daerah' => Str::limit((string) ($res['asal'] ?? '-'), 120, ''),
                        'jumlah_pengunjung' => $pax,
                        'jumlah_sewa_tenda' => $isRombongan ? max(1, (int) ceil($pax / 4)) : 0,
                        'voucher_kode' => Str::limit((string) ($res['voucher'] ?? '-'), 50, ''),
                        'diskon_persen' => min(100, max(0, (int) ($res['diskon_persen'] ?? 0))),
                        'total_harga' => max(0, (int) ($res['total_harga'] ?? 0)),
                        'status_reservasi' => $isVerified ? 'aktif' : 'menunggu',
                    ]
                );

                // Tabel pembayarans (Relasi 1:1 dengan reservasi_pengunjungs)
                $metodeMap = ($res['metode_bayar'] ?? 'qris') === 'rekening' ? 'Transfer Rekening' : 'QRIS';
                $waktuBayar = null;
                if ($isVerified) {
                    $waktuBayar = $createdTs;
                    if (! empty($res['verified_at'])) {
                        try {
                            $waktuBayar = Carbon::parse(str_replace(' WITA', '', (string) $res['verified_at']));
                        } catch (\Throwable) {
                        }
                    }
                }

                Pembayaran::updateOrCreate(
                    ['reservasi_id' => $reservasiRow->id],
                    [
                        'metode_bayar' => $metodeMap,
                        'payment_ref' => isset($res['payment_ref']) ? Str::limit((string) $res['payment_ref'], 64, '') : null,
                        'bukti_bayar' => isset($res['bukti_bayar']) ? Str::limit((string) $res['bukti_bayar'], 250, '') : null,
                        'jumlah_bayar' => max(0, (int) ($res['total_harga'] ?? 0)),
                        'batas_waktu_1jam' => $createdTs->copy()->addHour(),
                        'status_bayar' => $isVerified ? 'lunas' : 'belum_bayar',
                        'waktu_bayar' => $waktuBayar,
                    ]
                );

                // Tabel verifikasi_tikets (Relasi 1:1 dengan reservasi_pengunjungs + 1:N dari users penjaga_id)
                $waktuScan = null;
                if ($isCheckedIn) {
                    $waktuScan = now();
                    if (! empty($res['checkin_at'])) {
                        try {
                            $waktuScan = Carbon::parse(str_replace(' WITA', '', (string) $res['checkin_at']));
                        } catch (\Throwable) {
                        }
                    }
                }

                VerifikasiTiket::updateOrCreate(
                    ['reservasi_id' => $reservasiRow->id],
                    [
                        'penjaga_id' => $isCheckedIn ? $petugasId : null,
                        'qr_code_token' => 'BUNTUPASANG|'.$kodeReservasi,
                        'status_scan' => $isCheckedIn ? 'terpakai_1x' : 'belum_scan',
                        'hasil_verifikasi' => $isCheckedIn ? 'berhasil' : null,
                        'waktu_scan' => $waktuScan,
                    ]
                );
            }

            if (count($activeCodes) > 0) {
                ReservasiPengunjung::query()->whereNotIn('kode_reservasi', $activeCodes)->delete();
            } else {
                ReservasiPengunjung::query()->delete();
            }

            // 4. Sinkronkan tabel galeri_wisatas (Relasi 1:N dari users admin_id)
            $galleryItems = is_array($data['gallery'] ?? null) ? $data['gallery'] : [];
            $activeGalleryIds = [];
            foreach (array_values($galleryItems) as $idx => $gal) {
                $extId = trim((string) ($gal['id'] ?? 'gal-'.$idx));
                $activeGalleryIds[] = $extId;

                GaleriWisata::updateOrCreate(
                    ['external_id' => Str::limit($extId, 64, '')],
                    [
                        'admin_id' => $adminId,
                        'judul_foto' => Str::limit((string) ($gal['name'] ?? 'Pengunjung Buntu Pasang'), 100, ''),
                        'foto_destinasi' => Str::limit((string) ($gal['img'] ?? ''), 250, ''),
                        'keterangan' => trim((string) ($gal['spot'] ?? 'Buntu Pasang').' — '.(string) ($gal['date'] ?? 'Kunjungan Wisata')),
                    ]
                );
            }

            if (count($activeGalleryIds) > 0) {
                GaleriWisata::query()->whereNotIn('external_id', $activeGalleryIds)->delete();
            } else {
                GaleriWisata::query()->delete();
            }

            // 5. Sinkronkan tabel pendukung riwayat_hapus_reservasis
            $deletedRows = is_array($data['deleted_reservations'] ?? null) ? $data['deleted_reservations'] : [];
            RiwayatHapusReservasi::query()->delete();
            foreach ($deletedRows as $del) {
                $delDate = null;
                if (! empty($del['tanggal'])) {
                    try {
                        $delDate = Carbon::parse((string) $del['tanggal'])->format('Y-m-d');
                    } catch (\Throwable) {
                    }
                }

                RiwayatHapusReservasi::create([
                    'admin_id' => $adminId,
                    'kode_reservasi' => Str::limit((string) ($del['booking_code'] ?? '-'), 30, ''),
                    'nama_pengunjung' => Str::limit((string) ($del['nama'] ?? 'Pengunjung'), 100, ''),
                    'no_hp' => Str::limit((string) ($del['telepon'] ?? '-'), 30, ''),
                    'tanggal_kunjungan' => $delDate,
                    'jumlah_pengunjung' => max(1, (int) ($del['jumlah'] ?? 1)),
                    'total_harga' => max(0, (int) ($del['total_harga'] ?? 0)),
                    'dihapus_oleh' => Str::limit((string) ($del['deleted_by'] ?? 'admin'), 150, ''),
                    'waktu_hapus' => Str::limit((string) ($del['deleted_at'] ?? now()->format('d M Y, H:i:s')), 60, ''),
                ]);
            }

            // 6. Sinkronkan tabel pendukung konten_situs (CMS Section 1-5, Promo Notifikasi, Voucher/QRIS & Info)
            foreach (['destinations', 'notification_promo', 'pricing', 'info'] as $group) {
                $groupItems = is_array($data[$group] ?? null) ? $data[$group] : [];
                foreach ($groupItems as $key => $value) {
                    $stringVal = is_array($value)
                        ? json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                        : (is_bool($value) ? ($value ? '1' : '0') : (string) $value);

                    KontenSitus::updateOrCreate(
                        [
                            'grup_konten' => Str::limit((string) $group, 50, ''),
                            'kunci_konten' => Str::limit((string) $key, 80, ''),
                        ],
                        [
                            'admin_id' => $adminId,
                            'isi_konten' => $stringVal,
                        ]
                    );
                }
            }

            File::put(self::syncFlagPath(), now()->toIso8601String());
        } catch (\Throwable) {
            // Jangan gagalkan UI jika layanan MySQL sedang mati sementara
        }
    }

    /**
     * Simpan file gambar yang diupload oleh Admin langsung ke folder public/uploads/{folder}
     * sehingga langsung bisa diakses dengan asset('uploads/...') tanpa perlu storage:link.
     */
    public static function storeUploadedImage(UploadedFile $file, string $folder = 'general'): string
    {
        $targetDir = public_path('uploads/'.trim($folder, '/'));
        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) ?: 'img')
            .'-'.now()->format('YmdHis').'-'.Str::lower(Str::random(4)).'.'.$ext;

        $targetPath = $targetDir.DIRECTORY_SEPARATOR.$filename;
        File::copy($file->getRealPath(), $targetPath);

        return 'uploads/'.trim($folder, '/').'/'.$filename;
    }

    /**
     * Simpan gambar berformat Base64 Data URL langsung ke folder public/uploads/{folder}.
     * Kebal terhadap kendala signed-URL upload Livewire (mis. beda localhost vs 127.0.0.1 atau limit tmp PHP).
     */
    public static function storeBase64Image(string $dataUrl, string $folder = 'general', string $originalName = 'bukti-bayar'): ?string
    {
        $trimmed = trim($dataUrl);
        if (! preg_match('/^data:image\/(jpeg|jpg|png|webp|gif);base64,(.+)$/is', $trimmed, $matches)) {
            return null;
        }

        $ext = strtolower($matches[1]);
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }

        $binary = base64_decode(preg_replace('/\s+/', '', $matches[2]) ?? '', true);
        if ($binary === false || $binary === '' || strlen($binary) > 6 * 1024 * 1024) {
            return null;
        }

        // Pastikan byte file benar-benar gambar yang sah
        if (function_exists('getimagesizefromstring') && @getimagesizefromstring($binary) === false) {
            return null;
        }

        $targetDir = public_path('uploads/'.trim($folder, '/'));
        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $baseSlug = Str::slug(pathinfo($originalName, PATHINFO_FILENAME) ?: 'bukti-bayar');
        $filename = Str::limit($baseSlug, 40, '')
            .'-'.now()->format('YmdHis').'-'.Str::lower(Str::random(4)).'.'.$ext;

        $targetPath = $targetDir.DIRECTORY_SEPARATOR.$filename;
        File::put($targetPath, $binary);

        return 'uploads/'.trim($folder, '/').'/'.$filename;
    }

    /**
     * Konversi path gambar (baik URL eksternal https:// maupun path relatif public/...) menjadi URL siap pakai.
     */
    public static function imageUrl(?string $path, string $fallback = ''): string
    {
        $target = trim((string) ($path ?: $fallback));
        if ($target === '') {
            return '';
        }

        if (Str::startsWith($target, ['http://', 'https://', 'data:'])) {
            return $target;
        }

        $relative = ltrim($target, '/');

        // Jika ditulis tanpa spasi (mis. images/1(1).jpeg) padahal file di disk bernama "images/1 (1).jpeg"
        if (! File::exists(public_path($relative))) {
            $withSpace = preg_replace('/(\d)\((\d+)\)/', '$1 ($2)', $relative);
            if ($withSpace && File::exists(public_path($withSpace))) {
                $relative = $withSpace;
            }
        }

        return asset($relative);
    }

    /**
     * Hitung harga tiket per orang setelah diskon Admin.
     */
    public static function discountedPricePerPerson(string $kategori, ?array $pricing = null): int
    {
        $pricing = $pricing ?? self::getAll()['pricing'];

        if ($kategori === 'rombongan') {
            $normal = max(0, (int) ($pricing['rombongan_normal_price'] ?? 25000));
            $disc = min(100, max(0, (int) ($pricing['rombongan_discount_percent'] ?? 35)));
        } else {
            $normal = max(0, (int) ($pricing['individu_normal_price'] ?? 25000));
            $disc = min(100, max(0, (int) ($pricing['individu_discount_percent'] ?? 20)));
        }

        return (int) round($normal * (100 - $disc) / 100);
    }

    /**
     * Tambahkan reservasi baru dari form pengunjung ke daftar reservasi Admin.
     *
     * @param  array<string, mixed>  $reservation
     */
    public static function addReservation(array $reservation): void
    {
        $all = self::getAll();
        array_unshift($all['reservations'], $reservation);
        self::saveAll($all);
    }

    /**
     * Normalisasi nomor telepon/WhatsApp agar 08xx, +628xx, dan 628xx selalu cocok saat pencarian tiket.
     */
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', trim($phone)) ?? '';
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    /**
     * Cari daftar reservasi pengunjung berdasarkan Nomor WhatsApp atau Kode Booking (Solusi Cek Tiket / Ambil Ulang QR).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function findReservationsForVisitor(string $phoneOrCode, string $visitorName = ''): array
    {
        $rawQuery = trim($phoneOrCode);
        $nameQuery = mb_strtolower(trim($visitorName));
        if ($rawQuery === '') {
            return [];
        }

        $extractedCode = self::extractBookingCode($rawQuery);
        $normalizedInputPhone = self::normalizePhone($rawQuery);
        $all = self::getAll()['reservations'] ?? [];
        $matches = [];

        foreach ($all as $res) {
            $resCode = strtoupper((string) ($res['booking_code'] ?? ''));
            $resPhone = self::normalizePhone((string) ($res['telepon'] ?? ''));
            $resRawDigits = preg_replace('/\D+/', '', (string) ($res['telepon'] ?? '')) ?? '';
            $resName = mb_strtolower(trim((string) ($res['nama'] ?? '')));

            // 1. Cocok langsung berdasarkan Kode Booking (mis. BP-7030DD atau 7030DD)
            if ($resCode !== '' && $resCode === $extractedCode) {
                if ($nameQuery === '' || str_contains($resName, $nameQuery)) {
                    $matches[] = $res;
                }

                continue;
            }

            // 2. Cocok berdasarkan Nomor WhatsApp (mendukung format 08xx / 628xx maupun angka non-standar saat pengujian)
            $inputDigits = preg_replace('/\D+/', '', $rawQuery) ?? '';
            $phoneMatches = ($normalizedInputPhone !== '' && strlen($normalizedInputPhone) >= 8 && $resPhone === $normalizedInputPhone)
                || ($inputDigits !== '' && strlen($inputDigits) >= 6 && $resRawDigits === $inputDigits)
                || (mb_strtolower($rawQuery) === mb_strtolower(trim((string) ($res['telepon'] ?? ''))));

            if ($phoneMatches) {
                if ($nameQuery === '' || str_contains($resName, $nameQuery)) {
                    $matches[] = $res;
                }
            }
        }

        return $matches;
    }

    /**
     * Buat URL WhatsApp otomatis bagi Admin untuk mengirimkan Link E-Tiket QR langsung ke HP Pengunjung.
     *
     * @param  array<string, mixed>  $res
     */
    public static function buildWhatsappTicketLink(array $res, string $baseUrl): string
    {
        $waPhone = self::normalizePhone((string) ($res['telepon'] ?? ''));
        $code = (string) ($res['booking_code'] ?? '');
        $nama = (string) ($res['nama'] ?? 'Pengunjung');
        $tanggal = (string) ($res['tanggal'] ?? '-');
        $jumlah = (int) ($res['jumlah'] ?? 1);
        $status = (string) ($res['status'] ?? 'Menunggu Verifikasi');
        $ticketUrl = rtrim($baseUrl, '/').'/tiket/'.urlencode($code);

        $text = "Halo *{$nama}*,\n"
            ."Berikut E-Tiket resmi kunjungan *Wisata Alam Buntu Pasang*:\n\n"
            ."• Kode Tiket: *{$code}*\n"
            ."• Tanggal Kunjungan: *{$tanggal}*\n"
            ."• Jumlah Pengunjung: *{$jumlah} Orang*\n"
            ."• Status Pembayaran: *{$status}*\n\n"
            ."Buka & simpan Kode QR E-Tiket Anda melalui link berikut:\n{$ticketUrl}\n\n"
            .'Tunjukkan Kode QR tersebut kepada Petugas Loket saat tiba di lokasi. Terima kasih!';

        $targetPhone = $waPhone !== '' ? $waPhone : '';

        return "https://wa.me/{$targetPhone}?text=".rawurlencode($text);
    }

    /**
     * Cari data reservasi berdasarkan kode booking (digunakan untuk pengecekan status pembayaran real-time).
     *
     * @return ?array<string, mixed>
     */
    public static function findReservationByCode(string $bookingCode): ?array
    {
        $clean = strtoupper(trim($bookingCode));
        if ($clean === '') {
            return null;
        }

        $all = self::getAll();
        foreach ($all['reservations'] as $res) {
            if (strtoupper((string) ($res['booking_code'] ?? '')) === $clean) {
                return $res;
            }
        }

        return null;
    }

    /**
     * Perbarui status pembayaran reservasi berdasarkan kode booking.
     */
    public static function markReservationVerified(string $bookingCode, string $paymentRef = ''): void
    {
        $all = self::getAll();
        foreach ($all['reservations'] as &$res) {
            if (strtoupper((string) ($res['booking_code'] ?? '')) === strtoupper(trim($bookingCode))) {
                $res['status'] = 'Terverifikasi';
                if ($paymentRef !== '') {
                    $res['payment_ref'] = $paymentRef;
                }
                $res['verified_at'] = now()->format('d M Y, H:i:s');
                break;
            }
        }
        unset($res);
        self::saveAll($all);
    }

    /**
     * Ekstrak kode booking bersih (mis. BP-7030DD) dari hasil scan QR Code atau input teks manual petugas.
     */
    public static function extractBookingCode(string $rawCode): string
    {
        $clean = strtoupper(trim($rawCode));
        if ($clean === '') {
            return '';
        }

        // Jika hasil scan berformat payload BUNTUPASANG|BP-XXXXXX|... atau mengandung pola BP-XXXXXX
        if (preg_match('/\b(BP-[A-Z0-9]{4,12})\b/', $clean, $matches)) {
            return $matches[1];
        }

        if (str_contains($clean, '|')) {
            $parts = array_map('trim', explode('|', $clean));
            foreach ($parts as $part) {
                if (str_starts_with($part, 'BP-')) {
                    return $part;
                }
            }
        }

        // Jika petugas mengetik 6 digit kodenya saja tanpa awalan "BP-" (mis. "7030DD")
        if (! str_starts_with($clean, 'BP-') && preg_match('/^[A-Z0-9]{5,10}$/', $clean)) {
            $all = self::getAll();
            $withPrefix = 'BP-'.$clean;
            foreach ($all['reservations'] as $res) {
                if (strtoupper((string) ($res['booking_code'] ?? '')) === $withPrefix) {
                    return $withPrefix;
                }
            }
        }

        return $clean;
    }

    /**
     * Cari dan muat data lengkap pengunjung berdasarkan hasil scan QR atau ketikan kode tanpa langsung mengubah status.
     *
     * @return array{found: bool, code: string, status_type: string, message: string, reservation: ?array<string, mixed>}
     */
    public static function lookupTicket(string $rawCode): array
    {
        $clean = self::extractBookingCode($rawCode);
        if ($clean === '') {
            return [
                'found' => false,
                'code' => '',
                'status_type' => 'empty',
                'message' => '',
                'reservation' => null,
            ];
        }

        $all = self::getAll();
        foreach ($all['reservations'] as $res) {
            if (strtoupper((string) ($res['booking_code'] ?? '')) === $clean) {
                $isVerified = ($res['status'] ?? '') === 'Terverifikasi';
                $isCheckedIn = ($res['checkin_status'] ?? '') === 'Sudah Check-In';

                if (! $isVerified) {
                    return [
                        'found' => true,
                        'code' => $clean,
                        'status_type' => 'unpaid',
                        'message' => "Data reservasi #{$clean} ditemukan, namun pembayaran masih berstatus Menunggu Verifikasi Admin.",
                        'reservation' => $res,
                    ];
                }

                if ($isCheckedIn) {
                    $timeInfo = ! empty($res['checkin_at']) ? ' pada '.$res['checkin_at'] : '';

                    return [
                        'found' => true,
                        'code' => $clean,
                        'status_type' => 'already_checked_in',
                        'message' => "E-Tiket #{$clean} sudah pernah divalidasi masuk (Check-In){$timeInfo}.",
                        'reservation' => $res,
                    ];
                }

                return [
                    'found' => true,
                    'code' => $clean,
                    'status_type' => 'ready',
                    'message' => "E-Tiket #{$clean} VALID & LUNAS. Silakan cek kesesuaian jumlah pengunjung lalu tekan Konfirmasi Masuk.",
                    'reservation' => $res,
                ];
            }
        }

        return [
            'found' => false,
            'code' => $clean,
            'status_type' => 'not_found',
            'message' => "Kode QR / Kode Booking '{$clean}' tidak ditemukan dalam data reservasi.",
            'reservation' => null,
        ];
    }

    /**
     * Konfirmasi validasi Check-In pengunjung di gerbang oleh Petugas Wisata.
     *
     * @return array{found: bool, success: bool, status_type: string, message: string, reservation: ?array<string, mixed>}
     */
    public static function confirmTicketCheckIn(string $rawCode): array
    {
        $clean = self::extractBookingCode($rawCode);
        $all = self::getAll();

        foreach ($all['reservations'] as &$res) {
            if (strtoupper((string) ($res['booking_code'] ?? '')) === $clean) {
                if (($res['status'] ?? '') !== 'Terverifikasi') {
                    $foundRes = $res;
                    unset($res);

                    return [
                        'found' => true,
                        'success' => false,
                        'status_type' => 'unpaid',
                        'message' => "E-Tiket #{$clean} belum dapat Check-In karena pembayaran masih Menunggu Verifikasi Admin.",
                        'reservation' => $foundRes,
                    ];
                }

                if (($res['checkin_status'] ?? '') === 'Sudah Check-In') {
                    $foundRes = $res;
                    $timeInfo = ! empty($foundRes['checkin_at']) ? ' pada '.$foundRes['checkin_at'] : '';
                    unset($res);

                    return [
                        'found' => true,
                        'success' => false,
                        'status_type' => 'already_checked_in',
                        'message' => "Perhatian: E-Tiket #{$clean} sudah pernah Check-In sebelumnya{$timeInfo}.",
                        'reservation' => $foundRes,
                    ];
                }

                $res['checkin_status'] = 'Sudah Check-In';
                $res['checkin_at'] = now()->format('d M Y, H:i:s').' WITA';
                $res['checked_in_by'] = auth()->user()->name ?? 'Petugas Loket';
                $foundRes = $res;
                unset($res);
                self::saveAll($all);

                return [
                    'found' => true,
                    'success' => true,
                    'status_type' => 'checked_in',
                    'message' => "Validasi Berhasil! Pengunjung a.n. {$foundRes['nama']} ({$foundRes['jumlah']} Orang) resmi tercatat Masuk.",
                    'reservation' => $foundRes,
                ];
            }
        }
        unset($res);

        return [
            'found' => false,
            'success' => false,
            'status_type' => 'not_found',
            'message' => "Kode QR / Kode Booking '{$clean}' tidak ditemukan di dalam sistem.",
            'reservation' => null,
        ];
    }

    /**
     * Batalkan status Check-In kembali ke Belum Check-In (jika petugas salah tekan).
     */
    public static function cancelTicketCheckIn(string $rawCode): ?array
    {
        $clean = self::extractBookingCode($rawCode);
        $all = self::getAll();

        foreach ($all['reservations'] as &$res) {
            if (strtoupper((string) ($res['booking_code'] ?? '')) === $clean) {
                $res['checkin_status'] = 'Belum Check-In';
                unset($res['checkin_at'], $res['checked_in_by']);
                $foundRes = $res;
                unset($res);
                self::saveAll($all);

                return $foundRes;
            }
        }
        unset($res);

        return null;
    }

    /**
     * Validasi scan QR E-Tiket oleh Petugas Wisata di gerbang masuk.
     *
     * @return array{found: bool, message: string, reservation: ?array<string, mixed>}
     */
    public static function scanAndCheckInTicket(string $rawCode): array
    {
        $result = self::confirmTicketCheckIn($rawCode);

        return [
            'found' => $result['found'],
            'message' => $result['message'],
            'reservation' => $result['reservation'],
        ];
    }
}
