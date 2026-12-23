# Daftar Akun & Kredensial Login Internal — Wisata Alam Buntu Pasang

Dokumen ini menyimpan informasi **Username**, **Email**, dan **Password** yang terdaftar di dalam database untuk masing-masing sesi login internal (**Administrator** dan **Petugas Loket**) pada aplikasi web **Objek Wisata Alam Buntu Pasang**.

---

## 🔐 Sistem Login Tunggal (Otomatis Deteksi Sesi via Database)
- **URL Halaman Login**: `/login` ([login.blade.php](file:///d:/Laravel/buntu_pasang01/resources/views/components/auth/login.blade.php))
- **Cara Kerja**: Hanya terdapat **1 form login tunggal** tanpa pemilih sesi manual. Saat pengguna memasukkan **Username/Email** dan **Password**, sistem akan memvalidasi format input, mencocokkan kredensial ke tabel `users` di database, mengecek kolom `role` (`admin` atau `petugas`), dan secara otomatis mengarahkan pengguna ke halaman dashboard yang sesuai dengan sesi akunnya.

---

## 1. Akun Sesi Administrator (`role: admin`)
Sistem akan otomatis mengarahkan akun ini ke **Dashboard Administrator** (`/admin/dashboard`).

| Parameter | Nilai Kredensial di Database |
| :--- | :--- |
| **Username (`name`)** | `admin` |
| **Email (`email`)** | `admin@gmail.com` |
| **Password** | `password` |
| **Role Database (`role`)** | `admin` |
| **Halaman Sesi Tujuan** | `/admin/dashboard` ([dashboard-admin.blade.php](file:///d:/Laravel/buntu_pasang01/resources/views/components/admin/dashboard-admin.blade.php)) |

---

## 2. Akun Sesi Petugas Loket (`role: petugas`)
Sistem akan otomatis mengarahkan akun ini ke **Dashboard Petugas** (`/petugas/dashboard`).

| Parameter | Nilai Kredensial di Database |
| :--- | :--- |
| **Username (`name`)** | `petugas` |
| **Email (`email`)** | `petugas@gmail.com` |
| **Password** | `password` |
| **Role Database (`role`)** | `petugas` |
| **Halaman Sesi Tujuan** | `/petugas/dashboard` ([petugas.blade.php](file:///d:/Laravel/buntu_pasang01/resources/views/components/petugas/petugas.blade.php)) |

---

## 🛡️ Keamanan & Validasi Autentikasi yang Diterapkan
1. **Validasi Input Ketat**:
   - Username/Email wajib diisi (`3–100` karakter) dan hanya mengizinkan karakter alfanumerik serta simbol standar (`a-z`, `A-Z`, `0-9`, `.`, `_`, `@`, `-`).
   - Password wajib diisi (`6–100` karakter).
2. **Proteksi *Brute-Force* (`RateLimiter`)**:
   - Membatasi maksimal **5 kali percobaan gagal per menit** berdasarkan kombinasi identitas dan alamat IP.
3. **Otorisasi Sesi Ketat per Halaman**:
   - Halaman `/admin/dashboard` hanya dapat diakses oleh sesi dengan `role === 'admin'`.
   - Halaman `/petugas/dashboard` hanya dapat diakses oleh sesi dengan `role === 'petugas'`.
