<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Login — Wisata Alam Buntu Pasang')] class extends Component
{
    public string $identity = '';

    public string $password = '';

    public bool $remember = false;

    public function mount(): void
    {
        // Jika sesi sudah login, langsung arahkan ke dashboard sesuai role akun
        if (Auth::check()) {
            $role = Auth::user()->role ?? '';

            if ($role === 'admin') {
                $this->redirect(route('admin.dashboard'));

                return;
            }

            if ($role === 'petugas') {
                $this->redirect(route('petugas.dashboard'));

                return;
            }
        }
    }

    /**
     * Pastikan akun resmi Admin & Petugas tersedia di database dan seluruh password ter-hash Bcrypt.
     */
    protected function ensureDatabaseAccountsReady(): void
    {
        // Jika ada akun di database yang password-nya diketik manual (plain-text) di phpMyAdmin,
        // otomatis konversi menjadi Bcrypt hash agar tidak memicu RuntimeException BcryptHasher.
        $allUsers = User::query()->get();
        foreach ($allUsers as $u) {
            $rawPass = (string) $u->getRawOriginal('password');
            if ($rawPass !== '' && ! Str::startsWith($rawPass, ['$2y$', '$2a$', '$2b$'])) {
                DB::table('users')->where('id', $u->id)->update([
                    'password' => Hash::make($rawPass),
                ]);
            }
        }

        if (! User::query()->where('role', 'admin')->exists()) {
            User::updateOrCreate(
                ['email' => 'admin@gmail.com'],
                [
                    'name' => 'admin',
                    'role' => 'admin',
                    'password' => Hash::make('password'),
                ]
            );
        }

        if (! User::query()->where('role', 'petugas')->exists()) {
            User::updateOrCreate(
                ['email' => 'petugas@gmail.com'],
                [
                    'name' => 'petugas',
                    'role' => 'petugas',
                    'password' => Hash::make('password'),
                ]
            );
        }
    }

    /**
     * Kunci pembatas percobaan login (Rate Limiter) berdasarkan identitas & IP.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower(trim($this->identity)).'|'.request()->ip());
    }

    public function login(): void
    {
        // 1. Validasi Ketat Input Form Login
        $this->validate([
            'identity' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[a-zA-Z0-9._@-]+$/',
            ],
            'password' => [
                'required',
                'string',
                'min:6',
                'max:100',
            ],
        ], [
            'identity.required' => 'Username atau email wajib diisi.',
            'identity.min' => 'Minimal 3 karakter.',
            'identity.max' => 'Maksimal 100 karakter.',
            'identity.regex' => 'Format karakter tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.max' => 'Maksimal 100 karakter.',
        ]);

        // 2. Proteksi Brute-Force (Maksimal 5 Percobaan Gagal per Menit)
        if (RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            $seconds = RateLimiter::availableIn($this->throttleKey());
            $this->addError(
                'identity',
                "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."
            );

            return;
        }

        $this->ensureDatabaseAccountsReady();

        $rawIdentity = trim($this->identity);
        $normalized = Str::lower($rawIdentity);

        // 3. Cek Keberadaan Akun di Database Berdasarkan Email, Username (Name), atau Role
        $userRecord = User::query()
            ->whereRaw('LOWER(email) = ?', [$normalized])
            ->orWhereRaw('LOWER(name) = ?', [$normalized])
            ->first();

        if (! $userRecord && in_array($normalized, ['admin', 'administrator'], true)) {
            $userRecord = User::query()->where('role', 'admin')->first();
        } elseif (! $userRecord && in_array($normalized, ['petugas', 'loket', 'petugas_loket'], true)) {
            $userRecord = User::query()->where('role', 'petugas')->first();
        }

        // 4. Verifikasi Kredensial ke Database (Aman terhadap Bcrypt maupun Plain-Text dari phpMyAdmin)
        $passwordMatched = false;

        if ($userRecord) {
            $storedPassword = (string) $userRecord->getRawOriginal('password');

            if (Str::startsWith($storedPassword, ['$2y$', '$2a$', '$2b$'])) {
                $passwordMatched = Hash::check($this->password, $storedPassword);
            } else {
                $passwordMatched = hash_equals($storedPassword, $this->password);
                if ($passwordMatched) {
                    DB::table('users')->where('id', $userRecord->id)->update([
                        'password' => Hash::make($this->password),
                    ]);
                }
            }
        }

        if (! $userRecord || ! $passwordMatched) {
            RateLimiter::hit($this->throttleKey(), 60);
            $this->reset('password');
            $this->addError('identity', 'Username/email atau kata sandi salah.');

            return;
        }

        // Login sesi user yang telah terverifikasi
        Auth::login($userRecord, $this->remember);
        $authenticatedUser = Auth::user();

        // 5. Validasi Role Akun di Database (Hanya 'admin' atau 'petugas' yang Diizinkan)
        if (! $authenticatedUser || ! in_array($authenticatedUser->role, ['admin', 'petugas'], true)) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();

            RateLimiter::hit($this->throttleKey(), 60);
            $this->addError('identity', 'Akun tidak memiliki akses.');

            return;
        }

        // 6. Bersihkan Rate Limiter & Regenerasi Session ID
        RateLimiter::clear($this->throttleKey());
        session()->regenerate();

        // 7. Redirect Langsung ke Dashboard Tujuan Sesuai Role Akun dari Inputan
        $targetUrl = $authenticatedUser->role === 'admin'
            ? route('admin.dashboard')
            : route('petugas.dashboard');

        $this->redirect($targetUrl);
    }
};
?>

<div
    x-data="{ showPassword: false }"
    class="login-clean-ui min-h-screen w-full bg-[#F8FAFC] text-[#111827] antialiased flex flex-col items-center justify-center p-4"
>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        .login-clean-ui {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            letter-spacing: -0.01em;
        }

        .login-clean-ui [x-cloak] {
            display: none !important;
        }
    </style>

    <div class="w-full max-w-[380px] space-y-5">
        <!-- Kartu Form Login Sederhana & Bersih -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-7 shadow-xs space-y-6">
            <!-- Header Ringkas -->
            <div class="flex flex-col items-center text-center space-y-2.5">
                <img
                    src="{{ asset('images/logo-buntu-pasang.png') }}"
                    alt="Logo Buntu Pasang"
                    class="h-12 w-12 rounded-xl object-cover border border-gray-200 bg-white"
                >
                <div>
                    <h1 class="text-lg font-semibold text-gray-900">
                        Login
                    </h1>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Wisata Alam Buntu Pasang
                    </p>
                </div>
            </div>

            <!-- Form Login -->
            <form wire:submit="login" class="space-y-4" novalidate>
                <div>
                    <label for="identity" class="block text-xs font-medium text-gray-700 mb-1.5">
                        Username / Email
                    </label>
                    <input
                        id="identity"
                        type="text"
                        wire:model="identity"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan username atau email"
                        class="block w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition {{ $errors->has('identity') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/15' : 'border-gray-300 focus:border-green-700 focus:ring-green-700/15' }}"
                    >
                    @error('identity')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-gray-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            wire:model="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="block w-full rounded-lg border bg-white pl-3.5 pr-10 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition {{ $errors->has('password') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/15' : 'border-gray-300 focus:border-green-700 focus:ring-green-700/15' }}"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            title="Tampilkan / Sembunyikan"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-700 cursor-pointer"
                        >
                            <svg x-show="!showPassword" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg x-show="showPassword" x-cloak class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input
                            id="remember"
                            type="checkbox"
                            wire:model="remember"
                            class="h-4 w-4 rounded border-gray-300 text-green-700 focus:ring-green-700/20"
                        >
                        <span class="text-xs text-gray-600">Ingat saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full rounded-lg bg-green-700 hover:bg-green-800 disabled:opacity-60 py-2.5 px-4 text-sm font-medium text-white transition cursor-pointer"
                >
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span wire:loading wire:target="login">Memproses...</span>
                </button>
            </form>
        </div>

        <!-- Tautan Kembali -->
        <div class="text-center">
            <a
                href="{{ route('pengunjung.dashboard') }}"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-500 hover:text-gray-800 transition"
            >
                <span>← Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</div>
