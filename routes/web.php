<?php

use App\Support\SiteContentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

// Halaman Pengunjung (Publik - Tidak Perlu Login)
Route::livewire('/', 'pengunjung.dashboard-pengunjung')->name('pengunjung.dashboard');
Route::livewire('/pengunjung', 'pengunjung.dashboard-pengunjung')->name('pengunjung.index');
Route::livewire('/tiket/{code}', 'pengunjung.tiket-pass')->name('pengunjung.ticket-pass');

// Endpoint Upload Bukti Pembayaran Sistem Chunk Kecil (< 8 KB per request)
// Menghindari error Windows "PHP Request Startup: Unable to create temporary file" saat POST > 16 KB
Route::post('/upload-bukti-chunk', function (Request $request) {
    $uploadId = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $request->input('id', ''));
    $chunkIndex = (int) $request->input('idx', 0);
    $totalChunks = max(1, (int) $request->input('total', 1));
    $chunkData = (string) $request->input('chunk', '');
    $originalName = (string) $request->input('name', 'bukti-bayar.jpg');
    $folder = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $request->input('folder', 'payments')) ?: 'payments';

    if ($uploadId === '' || $chunkData === '') {
        return response()->json(['ok' => false, 'message' => 'Data chunk tidak lengkap.'], 422);
    }

    $chunkDir = storage_path('app/upload_chunks');
    if (! File::isDirectory($chunkDir)) {
        File::makeDirectory($chunkDir, 0755, true);
    }

    $partFile = $chunkDir.DIRECTORY_SEPARATOR.$uploadId.'.part';
    if ($chunkIndex === 0) {
        File::put($partFile, $chunkData);
    } else {
        File::append($partFile, $chunkData);
    }

    if ($chunkIndex + 1 < $totalChunks) {
        return response()->json([
            'ok' => true,
            'done' => false,
            'idx' => $chunkIndex,
        ]);
    }

    $fullDataUrl = File::exists($partFile) ? (string) File::get($partFile) : '';
    if (File::exists($partFile)) {
        @File::delete($partFile);
    }

    $savedPath = SiteContentManager::storeBase64Image($fullDataUrl, $folder, $originalName);
    if ($savedPath === null) {
        return response()->json([
            'ok' => false,
            'message' => 'Format gambar bukti pembayaran tidak valid.',
        ], 422);
    }

    return response()->json([
        'ok' => true,
        'done' => true,
        'path' => $savedPath,
        'url' => SiteContentManager::imageUrl($savedPath),
    ]);
})->name('pengunjung.upload-chunk');

// Halaman Login Tunggal (Otomatis Mengarahkan ke Dashboard Admin / Petugas)
Route::livewire('/login', 'auth.login')->name('login');

// Halaman Internal (Wajib Login - Admin & Petugas)
Route::middleware('auth')->group(function () {
    Route::livewire('/admin/dashboard', 'admin.dashboard-admin')->name('admin.dashboard');
    Route::livewire('/petugas/dashboard', 'petugas.petugas')->name('petugas.dashboard');

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
