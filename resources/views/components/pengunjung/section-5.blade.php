@php
    $cms5 = \App\Support\SiteContentManager::getAll();
    $dest5 = $cms5['destinations'];
    $info5 = $cms5['info'];
    $sec5BgUrl = \App\Support\SiteContentManager::imageUrl($dest5['sec5_bg'] ?? '');
    $sec5CardBgUrl = \App\Support\SiteContentManager::imageUrl($dest5['sec5_card_bg'] ?? '');
    $waNumber5 = $info5['wa_number'] ?? '6282343068067';
    $waDisplay5 = $info5['wa_display'] ?? '0823-4306-8067';
    $igUrl5 = $info5['instagram_url'] ?? 'https://www.instagram.com/buntupasangpalopo.official.ks';
    $igUser5 = $info5['instagram_username'] ?? '@buntupasangpalopo.official.ks';
    $ttUrl5 = $info5['tiktok_url'] ?? 'https://www.tiktok.com/@buntupasangpalopo.official.ks';
    $ttUser5 = $info5['tiktok_username'] ?? '@buntupasangpalopo.official.ks';
    $fbUrl5 = $info5['facebook_url'] ?? 'https://www.facebook.com/search/top?q=buntu%20pasang%20palopo';
    $fbName5 = $info5['facebook_name'] ?? 'Wisata Buntu Pasang Palopo';
    $gmapsUrl5 = $info5['gmaps_url'] ?? 'https://maps.app.goo.gl/cUBNJFdM8SjN6hG79';
    $addressShort5 = $info5['address_short'] ?? 'Batu Sitanduk, Kec. Walenrang, Kab. Luwu';
@endphp

<!-- =============================================================== -->
<!-- SECTION 5 (TERAKHIR): LOKASI MAP, KONTAK WA, SOSMED & FOOTER    -->
<!-- Terintegrasi Langsung dengan Dashboard Admin                    -->
<!-- =============================================================== -->
<section 
    id="section-5"
    x-data="{
        inView5: false,
        waAdminContact: 'https://wa.me/{{ $waNumber5 }}?text=' + encodeURIComponent('Halo Admin Wisata Buntu Pasang, saya ingin bertanya informasi seputar kunjungan dan reservasi di Objek Wisata Buntu Pasang.'),
        gmapsUrl: @js($gmapsUrl5),
        init() {
            const observer5 = new IntersectionObserver(([entry]) => {
                if (entry.isIntersecting) {
                    this.inView5 = true;
                } else if (entry.boundingClientRect.top > 0) {
                    this.inView5 = false;
                }
            }, { threshold: 0.14 });
            observer5.observe(this.$el);
        }
    }"
    class="relative z-30 min-h-screen w-full overflow-hidden bg-stone-950 text-white select-none font-sans shadow-[0_-35px_70px_rgba(12,10,9,0.95)]"
>
    <!-- Jembatan Transisi Gradasi & Blur Halus di Tepi Atas Section 5 -->
    <div class="pointer-events-none absolute top-0 left-0 right-0 z-20 h-24 bg-gradient-to-b from-stone-950/75 via-stone-950/25 to-transparent backdrop-blur-[2px]"></div>

    <!-- 1. BACKGROUND SABANA & LANGIT BIRU TEAL (Terintegrasi Dashboard Admin) -->
    <div class="absolute inset-0 z-0">
        <img 
            src="{{ $sec5BgUrl }}" 
            alt="Savanna Trail Background"
            :class="[
                inView5 ? 'scale-100 opacity-85' : 'scale-110 opacity-40',
                nightMode ? 'brightness-[0.48] contrast-[1.15] saturate-[0.75] sepia-[0.08]' : 'brightness-100'
            ]"
            class="h-full w-full object-cover object-center transition-all duration-[1200ms] ease-out"
        >
        <div 
            :class="nightMode 
                ? 'from-[#0b0f0e]/90 via-[#151814]/75 to-[#0c0e0c]/95' 
                : 'from-sky-900/80 via-stone-800/60 to-stone-950/95'"
            class="absolute inset-0 bg-gradient-to-b transition-colors duration-1000"
        ></div>
    </div>

    <!-- 2. CONTAINER UTAMA SECTION 5 -->
    <div class="relative z-10 mx-auto flex max-w-[1380px] flex-col justify-between gap-6 px-6 pt-20 pb-10 sm:px-10 sm:pt-24 lg:pr-12 lg:pl-24">

        <!-- ======================================================= -->
        <!-- CARD ATAS: Mt. Buntu Pasang (Kiri) + Lokasi Map (Kanan) -->
        <!-- ======================================================= -->
        <div 
            :class="[
                inView5 ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-12 scale-[0.98]',
                nightMode 
                    ? 'border-[#e6dec8]/35 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.2),0_25px_75px_rgba(0,0,0,0.95)]' 
                    : 'border-white/80 shadow-[0_25px_70px_rgba(0,0,0,0.75)]'
            ]"
            class="relative w-full overflow-hidden rounded-[26px] border-2 transition-all duration-1000 delay-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
        >
            <!-- Foto Background Jalur Sabana di Dalam Card Atas (Terintegrasi Dashboard Admin) -->
            <div class="absolute inset-0 z-0">
                <img 
                    src="{{ $sec5CardBgUrl }}" 
                    alt="Jalur Wisata Buntu Pasang"
                    :class="nightMode 
                        ? 'brightness-[0.50] contrast-[1.15] saturate-[0.76] sepia-[0.10]' 
                        : 'brightness-100 contrast-100 saturate-100'"
                    class="h-full w-full object-cover object-center transition-all duration-1000"
                >
                <div 
                    :class="nightMode 
                        ? 'from-[#0d110e]/80 via-[#181512]/50 to-[#111412]/85' 
                        : 'from-black/50 via-black/30 to-black/65'"
                    class="absolute inset-0 bg-gradient-to-r transition-colors duration-1000"
                ></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-black/20"></div>
            </div>

            <!-- Isi Grid Card Atas -->
            <div class="relative z-10 grid grid-cols-1 gap-6 p-6 sm:p-8 lg:grid-cols-12 lg:items-center">

                <!-- KOLOM KIRI (5 Kolom): Tipografi Glowing "Mt. Buntu Pasang" + Quote -->
                <div class="lg:col-span-5 flex flex-col justify-between self-stretch space-y-8">
                    
                    <!-- Judul Glowing (Gaya "Mt. Lawu / 3265 mdpl" di Gambar Referensi) -->
                    <div class="pt-4 sm:pt-8 pl-2 sm:pl-4">
                        <div class="flex items-baseline gap-2 flex-wrap">
                            <span class="font-serif text-5xl sm:text-6xl italic font-normal text-white drop-shadow-[0_0_22px_rgba(255,255,255,0.85)]">
                                Mt.
                            </span>
                            <h2 class="font-serif text-4xl sm:text-5xl font-bold tracking-tight text-white drop-shadow-[0_0_20px_rgba(255,255,255,0.75)]">
                                Buntu Pasang
                            </h2>
                        </div>
                        <p class="mt-1 pl-16 sm:pl-24 font-serif text-lg sm:text-xl italic font-semibold text-white/95 drop-shadow-[0_0_12px_rgba(255,255,255,0.7)]">
                            Batu Sitanduk • Kec. Walenrang, Kab. Luwu
                        </p>
                    </div>

                    <!-- Baris Bawah Kiri: Logo Gunung + Quote -->
                    <div class="flex flex-wrap items-end justify-between gap-4 pt-4">
                        <div class="flex flex-col items-start">
                            <svg class="h-8 w-20 text-white drop-shadow -mb-1" viewBox="0 0 120 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 40L38 12L58 30L78 8L112 40H8Z" fill="black" fill-opacity="0.45"/>
                                <path d="M8 40L38 12L48 22L36 28L26 24L8 40Z" fill="white"/>
                                <path d="M52 34L78 8L112 40L88 26L76 29L68 20L52 34Z" fill="white"/>
                            </svg>
                            <span class="text-xs sm:text-sm font-bold text-white drop-shadow">
                                Buntu Pasang Mountain
                            </span>
                        </div>

                        <p class="max-w-[240px] text-center text-[11px] sm:text-xs font-medium text-white/90 leading-relaxed drop-shadow">
                            In every step, there's strength; in every pause, there's peace
                        </p>
                    </div>
                </div>

                <!-- KOLOM TENGAH (2 Kolom): "Location Map." + Ikon Sosial Media (FB, IG, WA, TikTok) -->
                <div class="lg:col-span-2 flex flex-col justify-between self-stretch py-2">
                    <div class="pt-2 sm:pt-8">
                        <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-tight drop-shadow-md">
                            Location <br>
                            Map.
                        </h3>
                        <p class="mt-1 text-[11px] font-medium text-white/80 drop-shadow">
                            Batu Sitanduk, Kec. Walenrang
                        </p>
                    </div>

                    <!-- 4 Ikon Sosial Media (Menggantikan Ikon Musik di Gambar Referensi) -->
                    <div class="pt-6">
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-white/75 mb-2">
                            Official Socials
                        </span>
                        <div class="flex items-center gap-2">
                            <!-- WhatsApp -->
                            <a 
                                :href="waAdminContact" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                title="Chat WhatsApp Admin"
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-white shadow-md hover:scale-110 transition"
                            >
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/>
                                </svg>
                            </a>

                            <!-- Instagram -->
                            <a 
                                href="https://www.instagram.com/buntupasangpalopo.official.ks" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                title="Instagram Official Buntu Pasang"
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-tr from-amber-500 via-rose-500 to-purple-600 text-white shadow-md hover:scale-110 transition"
                            >
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>

                            <!-- TikTok -->
                            <a 
                                href="https://www.tiktok.com/@buntupasangpalopo.official.ks" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                title="TikTok Official Buntu Pasang"
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-stone-950 border border-white/30 text-white shadow-md hover:scale-110 transition"
                            >
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                                </svg>
                            </a>

                            <!-- Facebook -->
                            <a 
                                href="https://www.facebook.com/search/top?q=buntu%20pasang%20palopo" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                title="Facebook Buntu Pasang"
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-600 text-white shadow-md hover:scale-110 transition"
                            >
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN (5 Kolom): Card Lokasi Map Interaktif (Menggantikan Card Musik di Gambar Referensi) -->
                <div class="lg:col-span-5 flex justify-end">
                    <div 
                        :class="nightMode 
                            ? 'border-[#e6dec8]/25 bg-[#121513]/85 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_25px_55px_rgba(0,0,0,0.95)]' 
                            : 'border-white/25 bg-stone-900/80 shadow-2xl'"
                        class="w-full max-w-[390px] rounded-[24px] border p-3.5 backdrop-blur-xl transition-all duration-500"
                    >
                        
                        <!-- Header Card Map (Gaya Header Album Musik di Gambar Referensi) -->
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3">
                                <img 
                                    src="{{ asset('images/logo-buntu-pasang.png') }}" 
                                    alt="Pin Lokasi Buntu Pasang"
                                    class="h-11 w-11 rounded-xl object-cover border border-white/40 shadow-sm"
                                >
                                <div>
                                    <h4 class="text-xs sm:text-sm font-bold text-white leading-tight">
                                        Wisata Alam Buntu Pasang
                                    </h4>
                                    <p class="text-[11px] text-white/70">
                                        {{ $addressShort5 }}
                                    </p>
                                </div>
                            </div>

                            <a 
                                :href="gmapsUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="Buka di Google Maps"
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15 hover:bg-white hover:text-stone-900 text-white transition"
                            >
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                            </a>
                        </div>

                        <!-- Embed Peta Lokasi Google Maps Buntu Pasang (Koordinat Resmi -2.8641667, 120.105) -->
                        <div class="relative h-52 sm:h-56 w-full overflow-hidden rounded-2xl border border-white/20 bg-stone-800 shadow-inner">
                            <iframe 
                                src="https://maps.google.com/maps?q=-2.8641667,120.105+(Buntu+Pasang)&amp;hl=id&amp;z=14&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                                class="h-full w-full border-0"
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Peta Lokasi Wisata Buntu Pasang — Batu Sitanduk, Kec. Walenrang, Kab. Luwu"
                            ></iframe>
                        </div>

                        <!-- Tombol Arah Rute Bawah Map -->
                        <div class="mt-3 flex items-center justify-between gap-2">
                            <span class="text-[10.5px] text-white/75 truncate">
                                📍 Batu Sitanduk, Kec. Walenrang, Kab. Luwu
                            </span>
                            <a 
                                :href="gmapsUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-full bg-amber-400 hover:bg-amber-300 px-3.5 py-1 text-[11px] font-extrabold text-stone-950 shadow transition"
                            >
                                <span>Petunjuk Arah</span>
                                <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                                </svg>
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- ======================================================= -->
        <!-- CARD BAWAH: Cuaca & Ulasan | Kontak WA & Sosmed | Info  -->
        <!-- ======================================================= -->
        <div 
            :class="[
                inView5 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12',
                nightMode 
                    ? 'border-[#e6dec8]/30 bg-[#121513]/80 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_25px_75px_rgba(0,0,0,0.95)]' 
                    : 'border-white/80 bg-stone-900/45 shadow-[0_25px_70px_rgba(0,0,0,0.75)]'
            ]"
            class="w-full rounded-[26px] border-2 p-5 sm:p-6 backdrop-blur-xl transition-all duration-1000 delay-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
        >
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 lg:items-stretch">

                <!-- 1. KOLOM KIRI (2 Kolom): Kotak Cuaca & Kotak Ulasan (Persis Gambar Referensi) -->
                <div class="lg:col-span-2 grid grid-cols-2 lg:grid-cols-1 gap-3.5">
                    <!-- Kotak Cuaca (Terintegrasi Dashboard Admin) -->
                    <div 
                        :class="nightMode ? 'border-[#e6dec8]/25 bg-[#1a1e1a]/75' : 'border-white/40 bg-white/10'"
                        class="rounded-2xl border p-3.5 backdrop-blur-md shadow-md flex flex-col justify-between transition-colors duration-500"
                    >
                        <div>
                            <h4 class="text-sm font-extrabold text-white">Cuaca</h4>
                            <p class="text-[10px] text-white/80">Batu Sitanduk, Walenrang</p>
                        </div>
                        <div class="mt-2">
                            <span class="text-2xl font-extrabold text-white" x-text="nightMode ? @js($info5['weather_night_temp'] ?? '17°') : @js($info5['weather_day_temp'] ?? '21°')">{{ $info5['weather_day_temp'] ?? '21°' }}</span>
                            <div class="mt-1 flex items-center gap-1 text-[10px] text-[#e2955a]">
                                <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 0 0 4.5 4.5H18a3.75 3.75 0 0 0 1.332-7.257 3 3 0 0 0-3.758-3.848 5.25 5.25 0 0 0-10.233 2.33A4.502 4.502 0 0 0 2.25 15Z" />
                                </svg>
                                <span x-text="nightMode ? @js($info5['weather_night_label'] ?? 'Malam Kemah Sejuk') : @js($info5['weather_day_label'] ?? 'Sejuk Berkabut')">{{ $info5['weather_day_label'] ?? 'Sejuk Berkabut' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kotak Ulasan (Terintegrasi Dashboard Admin) -->
                    <div 
                        :class="nightMode ? 'border-[#e6dec8]/25 bg-[#1a1e1a]/75' : 'border-white/40 bg-white/10'"
                        class="rounded-2xl border p-3.5 backdrop-blur-md shadow-md flex flex-col justify-between transition-colors duration-500"
                    >
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-extrabold text-white">Ulasan</h4>
                            <svg class="h-3.5 w-3.5 text-white/80" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </div>
                        <div class="mt-2">
                            <div class="flex items-center gap-1.5">
                                <span class="text-lg font-extrabold text-white">{{ $info5['review_score'] ?? '4,8' }}</span>
                                <span class="text-xs text-[#e2955a] tracking-tighter">★★★★★</span>
                            </div>
                            <p class="mt-0.5 text-[10px] text-white/80">{{ $info5['review_label'] ?? 'Destinasi Favorit' }}</p>
                        </div>
                    </div>
                </div>

                <!-- 2. KOLOM TENGAH (4 Kolom): 4 Kapsul Kontak WA Admin & Sosial Media (Terintegrasi Dashboard Admin) -->
                <div 
                    :class="nightMode ? 'border-[#e6dec8]/25 bg-[#1a1e1a]/75' : 'border-white/40 bg-white/10'"
                    class="lg:col-span-4 rounded-2xl border p-4 backdrop-blur-md shadow-md flex flex-col justify-center space-y-2.5 transition-colors duration-500"
                >
                    
                    <!-- Kapsul 1: WhatsApp Admin Web -->
                    <a 
                        :href="waAdminContact"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-center justify-between rounded-full border border-white/35 bg-white/20 hover:bg-emerald-500/80 px-4 py-2 transition-all duration-300 shadow-xs cursor-pointer"
                    >
                        <div class="leading-tight">
                            <span class="block text-[9px] font-medium text-white/80 group-hover:text-white">Contact WhatsApp Admin</span>
                            <span class="block text-xs font-extrabold text-white">{{ $waDisplay5 }} (Chat Admin)</span>
                        </div>
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-white/60 text-white group-hover:bg-white group-hover:text-emerald-700 transition">
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    </a>

                    <!-- Kapsul 2: Instagram Official -->
                    <a 
                        href="{{ $igUrl5 }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-center justify-between rounded-full border border-white/35 bg-white/20 hover:bg-rose-500/80 px-4 py-2 transition-all duration-300 shadow-xs cursor-pointer"
                    >
                        <div class="leading-tight truncate pr-2">
                            <span class="block text-[9px] font-medium text-white/80 group-hover:text-white">Instagram Official</span>
                            <span class="block text-xs font-extrabold text-white truncate">{{ $igUser5 }}</span>
                        </div>
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-white/60 text-white group-hover:bg-white group-hover:text-rose-600 transition">
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    </a>

                    <!-- Kapsul 3: TikTok Official -->
                    <a 
                        href="{{ $ttUrl5 }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-center justify-between rounded-full border border-white/35 bg-white/20 hover:bg-stone-900/90 px-4 py-2 transition-all duration-300 shadow-xs cursor-pointer"
                    >
                        <div class="leading-tight truncate pr-2">
                            <span class="block text-[9px] font-medium text-white/80 group-hover:text-white">TikTok Official</span>
                            <span class="block text-xs font-extrabold text-white truncate">{{ $ttUser5 }}</span>
                        </div>
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-white/60 text-white group-hover:bg-white group-hover:text-stone-900 transition">
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    </a>

                    <!-- Kapsul 4: Facebook Official -->
                    <a 
                        href="{{ $fbUrl5 }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-center justify-between rounded-full border border-white/35 bg-white/20 hover:bg-blue-600/80 px-4 py-2 transition-all duration-300 shadow-xs cursor-pointer"
                    >
                        <div class="leading-tight truncate pr-2">
                            <span class="block text-[9px] font-medium text-white/80 group-hover:text-white">Facebook Page</span>
                            <span class="block text-xs font-extrabold text-white truncate">{{ $fbName5 }}</span>
                        </div>
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-white/60 text-white group-hover:bg-white group-hover:text-blue-600 transition">
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    </a>

                </div>

                <!-- 3. KOLOM KANAN (6 Kolom): Deskripsi "Buntu Pasang Via Bukit Kambo" (Terintegrasi Dashboard Admin) -->
                <div 
                    :class="nightMode ? 'border-[#e6dec8]/25 bg-[#1a1e1a]/75' : 'border-white/40 bg-white/10'"
                    class="lg:col-span-6 rounded-2xl border p-5 backdrop-blur-md shadow-md flex flex-col justify-center transition-colors duration-500"
                >
                    <h3 class="text-lg sm:text-xl font-extrabold italic tracking-wide text-white drop-shadow">
                        {{ $dest5['sec5_desc_title'] ?? 'Buntu Pasang • Batu Sitanduk, Walenrang' }}
                    </h3>
                    <p 
                        :class="nightMode ? 'text-[#d8d3c8]' : 'text-white/90'"
                        class="mt-2.5 text-xs sm:text-sm leading-relaxed font-normal transition-colors duration-500"
                    >
                        {{ $dest5['sec5_desc_body'] ?? '' }}
                    </p>
                </div>

            </div>
        </div>

    </div>

    <!-- =========================================================== -->
    <!-- FOOTER BERTEMA WISATA ALAM & PEGUNUNGAN BUNTU PASANG        -->
    <!-- =========================================================== -->
    <footer 
        :class="nightMode 
            ? 'border-[#e6dec8]/20 bg-[#0d100e]/95' 
            : 'border-white/15 bg-stone-950/90'"
        class="relative z-10 mt-4 border-t backdrop-blur-2xl transition-colors duration-500"
    >
        <div class="mx-auto max-w-[1380px] px-6 py-10 sm:px-10 lg:pr-12 lg:pl-24">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-12">

                <!-- Identitas Wisata Buntu Pasang (4 Kolom) -->
                <div class="lg:col-span-4 space-y-3">
                    <div class="flex items-center gap-3">
                        <img 
                            src="{{ asset('images/logo-buntu-pasang.png') }}" 
                            alt="Logo Buntu Pasang"
                            class="h-11 w-11 rounded-full object-cover border border-amber-400/60 shadow-md"
                        >
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-amber-400">Official Tourism Portal</span>
                            <h4 class="font-serif text-lg font-extrabold text-white">Wisata Alam Buntu Pasang</h4>
                        </div>
                    </div>
                    <p class="text-xs leading-relaxed text-white/70">
                        Destinasi wisata alam, panorama lautan awan, cafe pegunungan, dan area camping ground terbaik di Buntu Pasang, Batu Sitanduk, Kecamatan Walenrang, Kabupaten Luwu, Sulawesi Selatan.
                    </p>
                </div>

                <!-- Navigasi Cepat Section (3 Kolom) -->
                <div class="lg:col-span-3 space-y-2.5">
                    <h5 class="text-xs font-extrabold uppercase tracking-wider text-amber-300">
                        Eksplorasi Halaman
                    </h5>
                    <ul class="space-y-1.5 text-xs text-white/75">
                        <li>
                            <button type="button" onclick="document.getElementById('destinations').scrollIntoView({ behavior: 'smooth' })" class="hover:text-white transition cursor-pointer">
                                • Beranda Utama Buntu Pasang
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="document.getElementById('section-2').scrollIntoView({ behavior: 'smooth' })" class="hover:text-white transition cursor-pointer">
                                • The Majestic Buntu Pasang
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="document.getElementById('section-3').scrollIntoView({ behavior: 'smooth' })" class="hover:text-white transition cursor-pointer">
                                • Sekilas Info &amp; Berita Terkini
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="document.getElementById('section-4').scrollIntoView({ behavior: 'smooth' })" class="hover:text-white transition cursor-pointer">
                                • Galeri Kenangan Pengunjung
                            </button>
                        </li>
                        <li>
                            <button type="button" wire:click="openRegistrationModal" class="font-semibold text-amber-300 hover:text-amber-200 transition cursor-pointer">
                                • Registrasi &amp; Reservasi Kunjungan
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Fasilitas & Jam Operasional (2 Kolom) -->
                <div class="lg:col-span-2 space-y-2.5">
                    <h5 class="text-xs font-extrabold uppercase tracking-wider text-amber-300">
                        Fasilitas &amp; Jam Buka
                    </h5>
                    <ul class="space-y-1.5 text-xs text-white/75">
                        <li>🕒 Kunjungan: 07.00 – 18.00 WITA</li>
                        <li>⛺ Camping Ground: 24 Jam</li>
                        <li>☕ Cafe &amp; Gazebo Panorama</li>
                        <li>🕌 Musholla &amp; Toilet Bersih</li>
                        <li>🚗 Area Parkir Mobil &amp; Motor</li>
                    </ul>
                </div>

                <!-- Hubungi Admin & Sosial Media Resmi (3 Kolom) -->
                <div class="lg:col-span-3 space-y-3">
                    <h5 class="text-xs font-extrabold uppercase tracking-wider text-amber-300">
                        Hubungi Admin &amp; Sosial Media
                    </h5>
                    <p class="text-xs text-white/75">
                        <a :href="gmapsUrl" target="_blank" rel="noopener noreferrer" class="hover:text-amber-300 transition">
                            Buntu Pasang, Batu Sitanduk, Kec. Walenrang, Kabupaten Luwu, Sulawesi Selatan.
                        </a>
                    </p>

                    <!-- Tombol Langsung Chat WhatsApp Admin -->
                    <a 
                        :href="waAdminContact"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-full bg-emerald-500 hover:bg-emerald-400 px-4 py-2 text-xs font-extrabold text-stone-950 shadow-lg shadow-emerald-500/20 transition hover:scale-105"
                    >
                        <span>💬 Chat WA Admin: 0823-4306-8067</span>
                    </a>

                    <!-- Baris Ikon Sosial Media Footer (Facebook, Instagram, WhatsApp, TikTok) -->
                    <div class="flex items-center gap-2.5 pt-1">
                        <a href="https://www.facebook.com/search/top?q=buntu%20pasang%20palopo" target="_blank" rel="noopener noreferrer" title="Facebook" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 hover:bg-blue-600 text-white transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                        </a>
                        <a href="https://www.instagram.com/buntupasangpalopo.official.ks" target="_blank" rel="noopener noreferrer" title="Instagram" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 hover:bg-rose-600 text-white transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a :href="waAdminContact" target="_blank" rel="noopener noreferrer" title="WhatsApp" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 hover:bg-emerald-500 text-white transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771z"/></svg>
                        </a>
                        <a href="https://www.tiktok.com/@buntupasangpalopo.official.ks" target="_blank" rel="noopener noreferrer" title="TikTok" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 hover:bg-stone-700 text-white transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Copyright Bottom Bar -->
            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-5 text-[11px] text-white/55">
                <p>© {{ date('Y') }} Objek Wisata Alam Buntu Pasang — Batu Sitanduk, Kec. Walenrang, Kab. Luwu, Sulawesi Selatan. All rights reserved.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" wire:navigate class="hover:text-amber-300 transition">Portal Login Admin &amp; Petugas</a>
                </div>
            </div>
        </div>
    </footer>

</section>
