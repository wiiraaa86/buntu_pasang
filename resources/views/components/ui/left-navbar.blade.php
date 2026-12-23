@php
    $notifPromo = \App\Support\SiteContentManager::getAll()['notification_promo'];
    $promoPosterUrl = \App\Support\SiteContentManager::imageUrl($notifPromo['poster_image'] ?? 'images/promo.jpeg', 'images/promo.jpeg');
    $promoBadgeText = $notifPromo['badge_text'] ?? '🔥 Promo Spesial Buntu Pasang!';
    $promoCtaText = $notifPromo['cta_text'] ?? 'Ambil Promo & Reservasi Sekarang';
    $promoIsActive = (bool) ($notifPromo['is_active'] ?? true);
@endphp

<div 
    x-data="{ 
        loaded: false,
        activeIndex: 0,
        showPromoPopup: false,
        hasUnreadPromo: true,
        scrollToSection(index, sectionId) {
            this.activeIndex = index;
            const el = document.getElementById(sectionId);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        },
        openPromo() {
            this.showPromoPopup = true;
            this.hasUnreadPromo = false;
        }
    }"
    x-init="setTimeout(() => loaded = true, 80)"
    @keydown.escape.window="showPromoPopup = false"
    @scroll.window="
        const sec2 = document.getElementById('section-2');
        const sec3 = document.getElementById('section-3');
        const sec4 = document.getElementById('section-4');
        const sec5 = document.getElementById('section-5');
        const offset = window.innerHeight * 0.45;
        if (sec5 && window.scrollY >= (sec5.offsetTop - offset)) {
            activeIndex = 5;
        } else if (sec4 && window.scrollY >= (sec4.offsetTop - offset)) {
            activeIndex = 3;
        } else if (sec3 && window.scrollY >= (sec3.offsetTop - offset)) {
            activeIndex = 2;
        } else if (sec2 && window.scrollY >= (sec2.offsetTop - offset)) {
            activeIndex = 1;
        } else {
            activeIndex = 0;
        }
    "
>
    <!-- =================================================================== -->
    <!-- LEFT SIDEBAR (2 KAPSUL GLASSMORPHISM TERPISAH - SELALU TAMPIL z-50) -->
    <!-- Urutan Navigasi: 1 -> Sec 1 | 2 -> Sec 2 | 3 -> Sec 3 | 4 -> Sec 4  -->
    <!--                  5 -> Notifikasi Promo | 6 -> Sec 5 & Footer        -->
    <!-- =================================================================== -->
    <aside 
        :class="loaded ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-10'"
        class="fixed left-4 xl:left-8 top-[53%] -translate-y-1/2 z-50 hidden lg:flex h-[80vh] flex-col items-center justify-between py-2 select-none transition-all duration-1000 ease-[cubic-bezier(0.22,1,0.36,1)]"
    >
        <!-- KAPSUL 1 (ATAS): Ikon 1, 2, 3, 4 (Berurutan Section 1 s/d Section 4) -->
        <div 
            :class="nightMode 
                ? 'bg-[#121513]/75 border-[#e6dec8]/25 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_15px_40px_rgba(0,0,0,0.85)]' 
                : 'bg-white/15 border-white/25 shadow-[0_8px_32px_rgba(0,0,0,0.25)]'"
            class="relative flex w-[56px] flex-col items-center gap-3.5 rounded-full border p-1.5 backdrop-blur-xl transition-colors duration-500"
        >
            
            <!-- Bulatan Indikator Aktif untuk Ikon 1, 2, 3, 4 (44px button + 14px gap = 58px) -->
            <span 
                class="pointer-events-none absolute top-1.5 left-1.5 h-11 w-11 rounded-full backdrop-blur-2xl border transition-all duration-500 ease-[cubic-bezier(0.34,1.56,0.64,1)]"
                :class="[
                    activeIndex <= 3 ? 'opacity-100 scale-100' : 'opacity-0 scale-75',
                    nightMode 
                        ? 'bg-[#d97742]/25 border-[#e6dec8]/60 shadow-[0_4px_18px_rgba(217,119,66,0.3),inset_0_1px_2px_rgba(255,248,231,0.5)]' 
                        : 'bg-white/30 border-white/65 shadow-[0_4px_20px_rgba(255,255,255,0.35),inset_0_1px_2px_rgba(255,255,255,0.8)]'
                ]"
                :style="`transform: translateY(${Math.min(activeIndex, 3) * 58}px)`"
            >
                <span class="absolute inset-1 rounded-full bg-gradient-to-br from-white/40 via-transparent to-transparent"></span>
            </span>

            <!-- 1. Urutan 1 -> Section 1 (Beranda Utama) -->
            <button 
                type="button" 
                @click="scrollToSection(0, 'destinations')"
                title="Section 1: Beranda Utama"
                class="group relative z-10 flex h-11 w-11 items-center justify-center rounded-full transition-all duration-300 cursor-pointer"
                :class="activeIndex === 0 ? 'text-white scale-105 drop-shadow-[0_2px_8px_rgba(255,255,255,0.6)]' : 'text-white/65 hover:text-white hover:scale-105'"
            >
                <svg class="h-5 w-5 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                    <path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
                </svg>
            </button>

            <!-- 2. Urutan 2 -> Section 2 (The Majestic Buntu Pasang) -->
            <button 
                type="button" 
                @click="scrollToSection(1, 'section-2')"
                title="Section 2: The Majestic Buntu Pasang"
                class="group relative z-10 flex h-11 w-11 items-center justify-center rounded-full transition-all duration-300 cursor-pointer"
                :class="activeIndex === 1 ? 'text-white scale-105 drop-shadow-[0_2px_8px_rgba(255,255,255,0.6)]' : 'text-white/65 hover:text-white hover:scale-105'"
            >
                <svg class="h-5 w-5 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
            </button>

            <!-- 3. Urutan 3 -> Section 3 (Sekilas Buntu Pasang & Berita) -->
            <button 
                type="button" 
                @click="scrollToSection(2, 'section-3')"
                title="Section 3: Sekilas Info & Berita Buntu Pasang"
                class="group relative z-10 flex h-11 w-11 items-center justify-center rounded-full transition-all duration-300 cursor-pointer"
                :class="activeIndex === 2 ? 'text-white scale-105 drop-shadow-[0_2px_8px_rgba(255,255,255,0.6)]' : 'text-white/65 hover:text-white hover:scale-105'"
            >
                <svg class="h-5 w-5 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0 1 11.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 0 1-1.085.67L12 18.089l-7.165 3.583A.75.75 0 0 1 3.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93Z" clip-rule="evenodd" />
                </svg>
            </button>

            <!-- 4. Urutan 4 -> Section 4 (Galeri Perjalanan Pengunjung) -->
            <button 
                type="button" 
                @click="scrollToSection(3, 'section-4')"
                title="Section 4: Galeri Perjalanan Pengunjung"
                class="group relative z-10 flex h-11 w-11 items-center justify-center rounded-full transition-all duration-300 cursor-pointer"
                :class="activeIndex === 3 ? 'text-white scale-105 drop-shadow-[0_2px_8px_rgba(255,255,255,0.6)]' : 'text-white/65 hover:text-white hover:scale-105'"
            >
                <svg class="h-5 w-5 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
            </button>
        </div>

        <!-- KAPSUL 2 (BAWAH - TERPISAH): Urutan 5 (Notifikasi Promo) & Urutan 6 (Section 5: Lokasi Map & Kontak) -->
        <div 
            :class="nightMode 
                ? 'bg-[#121513]/75 border-[#e6dec8]/25 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_15px_40px_rgba(0,0,0,0.85)]' 
                : 'bg-white/15 border-white/25 shadow-[0_8px_32px_rgba(0,0,0,0.25)]'"
            class="relative flex w-[56px] flex-col items-center justify-end gap-4 rounded-full border pt-10 pb-1.5 px-1.5 backdrop-blur-xl transition-colors duration-500"
        >
            
            <!-- 5. Urutan 5 (Khusus Notifikasi Promo Tempat Wisata) -->
            <button 
                type="button" 
                @click="openPromo()"
                title="Lihat Promo Spesial Buntu Pasang!"
                class="group relative z-10 flex h-10 w-10 items-center justify-center rounded-full text-white hover:bg-white/15 hover:scale-110 active:scale-95 transition-all duration-300 cursor-pointer"
            >
                <svg class="h-5 w-5 transition-transform duration-300 group-hover:rotate-12" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.25 9a6.75 6.75 0 0 1 13.5 0v.75c0 2.123.8 4.057 2.118 5.52a.75.75 0 0 1-.297 1.206c-1.544.57-3.16.99-4.831 1.243a3.75 3.75 0 1 1-7.48 0 24.585 24.585 0 0 1-4.831-1.244.75.75 0 0 1-.298-1.205A8.217 8.217 0 0 0 5.25 9.75V9Zm4.502 8.9a2.25 2.25 0 1 0 4.496 0 25.057 25.057 0 0 1-4.496 0Z" clip-rule="evenodd" />
                </svg>
                <!-- Titik Merah Berdenyut Penarik Perhatian (Dikontrol dari Dashboard Admin) -->
                @if ($promoIsActive)
                    <span class="absolute top-1.5 right-1.5 flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-80"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-500 ring-1 ring-white"></span>
                    </span>
                @endif
            </button>

            <!-- 6. Urutan 6 -> Section 5 (Lokasi Map, Kontak WA, Sosmed & Footer) -->
            <button 
                type="button"
                @click="scrollToSection(5, 'section-5')"
                title="Section 5: Lokasi Map, Kontak & Sosial Media"
                class="group relative z-10 flex h-11 w-11 items-center justify-center rounded-full transition-all duration-500 cursor-pointer"
            >
                <!-- Bulatan Indikator Glassmorphism Aktif saat berada di Section 5 -->
                <span 
                    class="pointer-events-none absolute -inset-0.5 rounded-full bg-white/35 backdrop-blur-2xl border-2 border-white shadow-[0_0_22px_rgba(255,255,255,0.65),inset_0_1px_2px_rgba(255,255,255,0.9)] transition-all duration-500 ease-[cubic-bezier(0.34,1.56,0.64,1)]"
                    :class="activeIndex === 5 ? 'opacity-100 scale-105' : 'opacity-0 scale-75'"
                ></span>

                <img 
                    src="{{ asset('images/logo-buntu-pasang.png') }}"
                    alt="Section 5 - Info & Lokasi Buntu Pasang" 
                    class="relative z-10 h-10 w-10 rounded-full object-cover border transition-transform duration-300 group-hover:scale-105 shadow-sm"
                    :class="activeIndex === 5 ? 'border-white scale-105' : 'border-white/60'"
                >
            </button>
        </div>
    </aside>

    <!-- =================================================================== -->
    <!-- POP-UP POSTER PROMO INTERAKTIF (Muncul Saat Ikon Lonceng Diklik)    -->
    <!-- Gambar: public/images/promo.jpeg                                    -->
    <!-- =================================================================== -->
    <div 
        x-show="showPromoPopup"
        style="display: none;"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 backdrop-blur-none"
        x-transition:enter-end="opacity-100 backdrop-blur-md"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 backdrop-blur-md"
        x-transition:leave-end="opacity-0 backdrop-blur-none"
        @click.self="showPromoPopup = false"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-black/75 backdrop-blur-md p-4 select-none"
    >
        <!-- Card Pop-Up dengan Animasi Spring 3D & Efek Cahaya -->
        <div 
            x-show="showPromoPopup"
            x-transition:enter="transition ease-[cubic-bezier(0.34,1.56,0.64,1)] duration-500"
            x-transition:enter-start="opacity-0 scale-50 translate-y-16 -rotate-6"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0 rotate-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0 rotate-0"
            x-transition:leave-end="opacity-0 scale-75 translate-y-10 rotate-3"
            class="relative flex flex-col items-center max-w-md w-full"
        >
            <!-- Efek Aura Cahaya Berdenyut di Belakang Gambar agar Menarik Perhatian -->
            <div class="pointer-events-none absolute -inset-3 rounded-[36px] bg-gradient-to-tr from-amber-400/45 via-emerald-400/35 to-rose-500/45 blur-2xl animate-pulse"></div>

            <!-- Badge Header Melayang di Atas Poster (Terintegrasi Dashboard Admin) -->
            <div class="relative z-10 -mb-3.5 inline-flex items-center gap-2 rounded-full border border-amber-300/80 bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 px-4 py-1 text-xs font-extrabold uppercase tracking-wider text-white shadow-[0_6px_20px_rgba(245,158,11,0.5)]">
                <span class="h-2 w-2 rounded-full bg-white animate-ping"></span>
                <span>{{ $promoBadgeText }}</span>
            </div>

            <!-- Bingkai Glassmorphism Gambar Promo -->
            <div class="group relative w-full overflow-hidden rounded-[28px] border-2 border-white/40 bg-stone-900/80 p-2.5 backdrop-blur-xl shadow-[0_25px_60px_rgba(0,0,0,0.85)]">
                
                <!-- Tombol Close (X) di Pojok Kanan Atas -->
                <button 
                    type="button"
                    @click="showPromoPopup = false"
                    title="Tutup Promo"
                    class="absolute top-4 right-4 z-20 flex h-8 w-8 items-center justify-center rounded-full bg-black/60 border border-white/40 text-white hover:bg-rose-600 hover:border-rose-400 hover:scale-110 transition-all duration-200 cursor-pointer shadow-lg"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Gambar Poster Promo (Dapat Diubah dari Dashboard Admin) -->
                <div class="relative overflow-hidden rounded-[20px]">
                    <img 
                        src="{{ $promoPosterUrl }}" 
                        alt="Promo Spesial Wisata Buntu Pasang"
                        class="max-h-[72vh] w-full object-contain rounded-[20px] transition-transform duration-700 ease-out group-hover:scale-[1.02]"
                    >
                </div>

                <!-- Baris Tombol Aksi di Bawah Gambar -->
                <div class="mt-2.5 flex items-center justify-between gap-2.5 px-1 pt-1">
                    <button 
                        type="button"
                        @click="showPromoPopup = false; $wire.openRegistrationModal()"
                        class="flex-1 inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-amber-400 via-amber-500 to-orange-500 hover:from-amber-300 hover:to-orange-400 py-2.5 px-4 text-xs sm:text-sm font-extrabold text-slate-950 shadow-[0_6px_20px_rgba(245,158,11,0.4)] hover:scale-[1.02] active:scale-95 transition-all cursor-pointer"
                    >
                        <span>{{ $promoCtaText }}</span>
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </button>

                    <button 
                        type="button"
                        @click="showPromoPopup = false"
                        class="rounded-2xl border border-white/25 bg-white/10 hover:bg-white/20 px-4 py-2.5 text-xs font-semibold text-white transition cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
