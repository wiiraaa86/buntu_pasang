<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Skema Database Final Wisata Buntu Pasang — Selaras 100% dengan ERD Laporan Pra-UAS Tahap 2
     * (7 Tabel Inti: users, paket_wisatas, kuota_harians, galeri_wisatas, reservasi_pengunjungs,
     * pembayarans, verifikasi_tikets + 2 Tabel Pendukung Tahap 3: riwayat_hapus_reservasis, konten_situs).
     */
    public function up(): void
    {
        // Bersihkan tabel sementara versi sebelumnya jika sempat terbuat
        Schema::dropIfExists('site_contents');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('deleted_reservation_histories');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('vouchers');

        // Relasi sessions.user_id -> users.id
        if (Schema::hasTable('sessions') && Schema::hasTable('users')) {
            try {
                DB::statement('UPDATE sessions SET user_id = NULL WHERE user_id IS NOT NULL AND user_id NOT IN (SELECT id FROM users)');
                Schema::table('sessions', function (Blueprint $table) {
                    $table->foreign('user_id', 'sessions_user_id_foreign')
                        ->references('id')
                        ->on('users')
                        ->nullOnDelete();
                });
            } catch (\Throwable) {
            }
        }

        // 1. Tabel paket_wisatas (Selaras ERD Tahap 2)
        if (! Schema::hasTable('paket_wisatas')) {
            Schema::create('paket_wisatas', function (Blueprint $table) {
                $table->id();
                $table->string('kode_paket', 30)->unique();
                $table->string('nama_paket', 100);
                $table->enum('jenis_kunjungan', ['tiket_masuk', 'menginap_bukit'])->default('tiket_masuk');
                $table->decimal('harga_tiket', 12, 2)->default(25000);
                $table->unsignedTinyInteger('diskon_persen')->default(0);
                $table->decimal('harga_sewa_tenda', 12, 2)->default(0);
                $table->text('deskripsi')->nullable();
                $table->timestamps();
            });
        }

        // 2. Tabel kuota_harians (Selaras ERD Tahap 2)
        if (! Schema::hasTable('kuota_harians')) {
            Schema::create('kuota_harians', function (Blueprint $table) {
                $table->id();
                $table->date('tanggal_kunjungan')->unique();
                $table->integer('kapasitas_bukit')->default(150);
                $table->integer('kuota_tenda')->default(40);
                $table->integer('pengunjung_terisi')->default(0);
                $table->integer('tenda_terpakai')->default(0);
                $table->timestamps();
            });
        }

        // 3. Tabel galeri_wisatas (Selaras ERD Tahap 2: Relasi 1:N dari users.id -> admin_id)
        if (! Schema::hasTable('galeri_wisatas')) {
            Schema::create('galeri_wisatas', function (Blueprint $table) {
                $table->id();
                $table->string('external_id', 64)->nullable()->unique();
                $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('judul_foto', 100);
                $table->string('foto_destinasi', 255);
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }

        // 4. Tabel reservasi_pengunjungs (Selaras ERD Tahap 2: Relasi 1:N dari paket_wisatas & kuota_harians)
        if (! Schema::hasTable('reservasi_pengunjungs')) {
            Schema::create('reservasi_pengunjungs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('paket_wisata_id')->constrained('paket_wisatas')->restrictOnDelete();
                $table->foreignId('kuota_harian_id')->constrained('kuota_harians')->restrictOnDelete();
                $table->string('kode_reservasi', 30)->unique();
                $table->string('nama_pengunjung', 100);
                $table->string('no_hp', 30);
                $table->string('asal_daerah', 120)->nullable();
                $table->integer('jumlah_pengunjung')->default(1);
                $table->integer('jumlah_sewa_tenda')->default(0);
                $table->string('voucher_kode', 50)->nullable();
                $table->unsignedTinyInteger('diskon_persen')->default(0);
                $table->decimal('total_harga', 12, 2)->default(0);
                $table->enum('status_reservasi', ['menunggu', 'aktif', 'batal_otomatis'])->default('menunggu');
                $table->timestamps();
            });
        }

        // 5. Tabel pembayarans (Selaras ERD Tahap 2: Relasi 1:1 ke reservasi_pengunjungs)
        if (! Schema::hasTable('pembayarans')) {
            Schema::create('pembayarans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('reservasi_id')->unique()->constrained('reservasi_pengunjungs')->cascadeOnDelete();
                $table->enum('metode_bayar', ['QRIS', 'DANA', 'GoPay', 'OVO', 'Transfer Rekening'])->default('QRIS');
                $table->string('payment_ref', 64)->nullable();
                $table->string('bukti_bayar', 255)->nullable();
                $table->decimal('jumlah_bayar', 12, 2)->default(0);
                $table->timestamp('batas_waktu_1jam')->nullable();
                $table->enum('status_bayar', ['belum_bayar', 'lunas', 'kedaluwarsa'])->default('belum_bayar');
                $table->timestamp('waktu_bayar')->nullable();
                $table->timestamps();
            });
        }

        // 6. Tabel verifikasi_tikets (Selaras ERD Tahap 2: Relasi 1:1 ke reservasi_pengunjungs & 1:N dari users penjaga_id)
        if (! Schema::hasTable('verifikasi_tikets')) {
            Schema::create('verifikasi_tikets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('reservasi_id')->unique()->constrained('reservasi_pengunjungs')->cascadeOnDelete();
                $table->foreignId('penjaga_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('qr_code_token', 64)->unique();
                $table->enum('status_scan', ['belum_scan', 'terpakai_1x'])->default('belum_scan');
                $table->enum('hasil_verifikasi', ['berhasil', 'tidak_ditemukan'])->nullable();
                $table->timestamp('waktu_scan')->nullable();
                $table->timestamps();
            });
        }

        // 7. Tabel Pendukung Tahap 3: riwayat_hapus_reservasis (Audit Trail Penghapusan Admin + Restore)
        if (! Schema::hasTable('riwayat_hapus_reservasis')) {
            Schema::create('riwayat_hapus_reservasis', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('kode_reservasi', 30)->index();
                $table->string('nama_pengunjung', 100);
                $table->string('no_hp', 30)->nullable();
                $table->date('tanggal_kunjungan')->nullable();
                $table->integer('jumlah_pengunjung')->default(1);
                $table->decimal('total_harga', 12, 2)->default(0);
                $table->string('dihapus_oleh', 150)->nullable();
                $table->string('waktu_hapus', 60)->nullable();
                $table->timestamps();
            });
        }

        // 8. Tabel Pendukung Tahap 3: konten_situs (CMS Dinamis Beranda Section 1-5, Promo & Voucher)
        if (! Schema::hasTable('konten_situs')) {
            Schema::create('konten_situs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('grup_konten', 50);
                $table->string('kunci_konten', 80);
                $table->text('isi_konten')->nullable();
                $table->timestamps();

                $table->unique(['grup_konten', 'kunci_konten']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('sessions')) {
            try {
                Schema::table('sessions', function (Blueprint $table) {
                    $table->dropForeign('sessions_user_id_foreign');
                });
            } catch (\Throwable) {
            }
        }

        Schema::dropIfExists('konten_situs');
        Schema::dropIfExists('riwayat_hapus_reservasis');
        Schema::dropIfExists('verifikasi_tikets');
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('reservasi_pengunjungs');
        Schema::dropIfExists('galeri_wisatas');
        Schema::dropIfExists('kuota_harians');
        Schema::dropIfExists('paket_wisatas');
    }
};
