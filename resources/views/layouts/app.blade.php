<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name') }}</title>

        @php
            // Pastikan saat diakses dari HP lain (IP WiFi 192.168.x.x atau Tunnel HTTPS seperti hosting),
            // aset CSS/JS selalu dimuat dari hasil build produksi (/build/assets/...) dan tidak pernah gagal ke localhost:5173
            if (! in_array(request()->getHost(), ['localhost', '127.0.0.1', '::1'], true)) {
                \Illuminate\Support\Facades\Vite::useHotFile(storage_path('app/disable-vite-hot'));
            }
        @endphp

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body>
        {{ $slot }}

        @livewireScripts
    </body>
</html>
