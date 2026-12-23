@php
    $cms4 = \App\Support\SiteContentManager::getAll();
    $dest4 = $cms4['destinations'];
    $info4 = $cms4['info'];
    $sec4BgUrl = \App\Support\SiteContentManager::imageUrl($dest4['sec4_bg'] ?? '');
    $sec4Heading = $dest4['sec4_heading'] ?? 'Perjalanan Singkat Kunjungan Wisata Buntu Pasang';
    $waNumber4 = $info4['wa_number'] ?? '6282343068067';

    $galleryList4 = array_values(array_map(fn ($item) => [
        'img' => \App\Support\SiteContentManager::imageUrl($item['img'] ?? ''),
        'name' => $item['name'] ?? 'Pengunjung Buntu Pasang',
        'spot' => $item['spot'] ?? 'Puncak Buntu Pasang',
        'date' => $item['date'] ?? 'Kunjungan Wisata',
    ], $cms4['gallery'] ?? []));
@endphp

<!-- =============================================================== -->
<!-- SECTION 4: GALERI PERJALANAN PENGUNJUNG (5-Card 3D Carousel)    -->
<!-- Otomatis menampilkan foto yang di-upload dari Dashboard Admin   -->
<!-- =============================================================== -->
<section 
    id="section-4"
    x-data="{
        inView4: false,
        scrollBlur4: 0,
        currentSlide: 0,
        autoTimer: null,
        touchStartX: 0,
        showAllGalleryModal: false,
        selectedLightboxPhoto: null,
        waAdminUrl: 'https://wa.me/{{ $waNumber4 }}?text=' + encodeURIComponent('Halo Admin Wisata Buntu Pasang, saya ingin mengirimkan foto kunjungan saya agar diunggah dan terpajang di Galeri Pengunjung website Buntu Pasang.'),
        galleryPhotos: @js($galleryList4),
        init() {
            this.startAutoPlay();
            this.updateScrollBlur4();
            const observer4 = new IntersectionObserver(([entry]) => {
                if (entry.isIntersecting) {
                    this.inView4 = true;
                } else if (entry.boundingClientRect.top > 0) {
                    this.inView4 = false;
                }
            }, { threshold: 0.16 });
            observer4.observe(this.$el);
        },
        updateScrollBlur4() {
            const rect = this.$el.getBoundingClientRect();
            const vh = window.innerHeight || 1;
            if (rect.top < 0) {
                this.scrollBlur4 = Math.min(Math.max(Math.abs(rect.top) / (vh * 0.75), 0), 1);
            } else {
                this.scrollBlur4 = 0;
            }
        },
        startAutoPlay() {
            this.stopAutoPlay();
            // Otomatis berpindah dari kiri ke kanan setiap 3.8 detik dan berulang kembali ke awal
            this.autoTimer = setInterval(() => {
                if (!this.showAllGalleryModal) {
                    this.prevSlide(false);
                }
            }, 3800);
        },
        stopAutoPlay() {
            if (this.autoTimer) {
                clearInterval(this.autoTimer);
                this.autoTimer = null;
            }
        },
        nextSlide(resetTimer = true) {
            this.currentSlide = (this.currentSlide + 1) % this.galleryPhotos.length;
            if (resetTimer) this.startAutoPlay();
        },
        prevSlide(resetTimer = true) {
            this.currentSlide = (this.currentSlide - 1 + this.galleryPhotos.length) % this.galleryPhotos.length;
            if (resetTimer) this.startAutoPlay();
        },
        goToSlide(idx) {
            this.currentSlide = idx;
            this.startAutoPlay();
        },
        getOffset(idx) {
            const len = this.galleryPhotos.length;
            let diff = (idx - this.currentSlide) % len;
            if (diff < 0) diff += len;
            if (diff > Math.floor(len / 2)) diff -= len;
            return diff;
        },
        getCardStyle(idx) {
            const rel = this.getOffset(idx);
            if (rel === 0) {
                return 'transform: translateX(0%) scale(1); z-index: 30; opacity: 1; filter: brightness(1);';
            } else if (rel === -1) {
                return 'transform: translateX(-56%) scale(0.85); z-index: 20; opacity: 0.96; filter: brightness(0.88);';
            } else if (rel === 1) {
                return 'transform: translateX(56%) scale(0.85); z-index: 20; opacity: 0.96; filter: brightness(0.88);';
            } else if (rel === -2) {
                return 'transform: translateX(-98%) scale(0.71); z-index: 10; opacity: 0.88; filter: brightness(0.75);';
            } else if (rel === 2) {
                return 'transform: translateX(98%) scale(0.71); z-index: 10; opacity: 0.88; filter: brightness(0.75);';
            } else {
                return 'transform: translateX(0%) scale(0.5); z-index: 0; opacity: 0; pointer-events: none;';
            }
        }
    }"
    @scroll.window.passive="updateScrollBlur4()"
    @keydown.escape.window="showAllGalleryModal = false; selectedLightboxPhoto = null"
    class="relative z-30 min-h-screen w-full overflow-hidden bg-slate-950 text-white select-none font-sans shadow-[0_-35px_70px_rgba(12,10,9,0.95)]"
>
    <!-- Wrapper Visual Section 4 (Terkena Efek Blur Progresif Saat Scroll Memasuki Section 5) -->
    <div 
        :style="`filter: blur(${(scrollBlur4 * 16).toFixed(1)}px); transform: scale(${1 - (scrollBlur4 * 0.03)});`"
        class="relative min-h-screen w-full transition-[filter,transform] duration-150 ease-out will-change-[filter,transform]"
    >
        <!-- 1. BACKGROUND LANGIT SENJA / SUNRISE DI ATAS AWAN (Terintegrasi Dashboard Admin) -->
        <div class="absolute inset-0 z-0">
            <img 
                src="{{ $sec4BgUrl }}" 
                alt="Twilight Horizon Background"
                :class="[
                    inView4 ? 'scale-105 opacity-85' : 'scale-115 opacity-40',
                    nightMode ? 'brightness-[0.48] contrast-[1.15] saturate-[0.78] sepia-[0.08]' : 'brightness-100'
                ]"
                class="h-full w-full object-cover object-center blur-xl transition-all duration-[1200ms] ease-out"
            >
            <!-- Gradasi Langit Senja vs Deep Obsidian Pine & Campfire Horizon -->
            <div 
                :class="nightMode 
                    ? 'from-[#0b0f0e]/90 via-[#151814]/75 to-[#0c0e0c]/95' 
                    : 'from-slate-800/75 via-sky-900/55 to-stone-950/90'"
                class="absolute inset-0 bg-gradient-to-b transition-colors duration-1000"
            ></div>
            <div class="pointer-events-none absolute -top-20 left-10 h-80 w-[500px] rounded-full bg-rose-400/20 blur-3xl"></div>
            <div 
                :class="nightMode ? 'bg-[#d97742]/30' : 'bg-amber-400/45'"
                class="pointer-events-none absolute top-1/2 -right-16 -translate-y-1/2 h-72 w-96 rounded-full blur-3xl transition-colors duration-1000"
            ></div>
            <div class="pointer-events-none absolute bottom-0 left-0 right-0 h-44 bg-gradient-to-t from-stone-950 via-stone-950/75 to-transparent"></div>
            <!-- Layer Transisi Redup Saat Scroll Memasuki Section 5 -->
            <div 
                class="pointer-events-none absolute inset-0 bg-stone-950 transition-opacity duration-150"
                :style="`opacity: ${(scrollBlur4 * 0.55).toFixed(2)}`"
            ></div>
        </div>

        <!-- 2. CONTAINER UTAMA SECTION 4 (Efek Parallax & Fade Saat Scroll ke Section 5) -->
        <div 
            :style="`opacity: ${(1 - (scrollBlur4 * 0.65)).toFixed(2)}; transform: translateY(${(scrollBlur4 * 36).toFixed(1)}px);`"
            class="relative z-10 mx-auto flex min-h-screen max-w-[1380px] flex-col justify-between px-6 pt-20 pb-6 sm:px-10 sm:pt-24 sm:pb-8 lg:pl-20 transition-[opacity,transform] duration-150 ease-out"
        >

        <!-- ======================================================= -->
        <!-- HEADER ATAS: Pill (About | Story | Journey) & Judul     -->
        <!-- ======================================================= -->
        <div 
            :class="inView4 ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-8'"
            class="flex flex-col items-center text-center space-y-3 transition-all duration-1000 delay-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
        >

            <!-- Judul Utama Section 4 -->
            <h2 class="text-xl sm:text-2xl lg:text-[28px] font-extrabold tracking-wide text-white drop-shadow-[0_4px_14px_rgba(0,0,0,0.45)]">
                {{ $sec4Heading }}
            </h2>
        </div>

        <!-- ======================================================= -->
        <!-- AREA TENGAH: 5-CARD LAYERED 3D CAROUSEL + TOMBOL << >>  -->
        <!-- ======================================================= -->
        <div 
            :class="inView4 ? 'opacity-100 scale-100' : 'opacity-0 scale-95'"
            class="relative my-auto flex w-full items-center justify-center py-4 transition-all duration-1000 delay-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
            @mouseenter="stopAutoPlay()"
            @mouseleave="startAutoPlay()"
            @touchstart.passive="touchStartX = $event.changedTouches[0].screenX"
            @touchend.passive="
                const diff = $event.changedTouches[0].screenX - touchStartX;
                if (Math.abs(diff) > 40) {
                    diff > 0 ? prevSlide() : nextSlide();
                }
            "
        >
            <!-- Tombol Geser Manual Kiri: Double Outline Chevron (<<) Persis Gambar Referensi -->
            <button 
                type="button"
                @click="prevSlide()"
                title="Geser ke Kiri"
                class="absolute left-0 sm:left-4 lg:left-6 z-40 flex h-12 w-12 items-center justify-center rounded-full text-white/80 hover:text-white hover:scale-110 active:scale-95 transition cursor-pointer"
            >
                <svg class="h-10 w-10 drop-shadow-[0_4px_12px_rgba(0,0,0,0.6)]" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 8L7 18L17 28" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M27 8L17 18L27 28" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <!-- Panggung 5 Kartu Bertumpuk (Stacked 5-Card Coverflow) -->
            <div class="relative flex h-[320px] sm:h-[395px] w-full max-w-[820px] items-center justify-center">
                <template x-for="(photo, idx) in galleryPhotos" :key="idx">
                    <div 
                        @click="getOffset(idx) === 0 ? (selectedLightboxPhoto = photo, showAllGalleryModal = true) : goToSlide(idx)"
                        :style="getCardStyle(idx)"
                        :class="nightMode 
                            ? 'border-[#e6dec8]/35 bg-[#141715] shadow-[inset_0_1px_0_0_rgba(255,248,231,0.22),0_25px_60px_rgba(0,0,0,0.95)]' 
                            : 'border-white/65 bg-stone-900 shadow-[0_25px_55px_rgba(0,0,0,0.8)]'"
                        class="group absolute h-[310px] w-[220px] sm:h-[390px] sm:w-[290px] overflow-hidden rounded-[28px] border transition-all duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer"
                    >
                        <img 
                            :src="photo.img" 
                            :alt="photo.name"
                            :class="nightMode ? 'brightness-90 contrast-110' : 'brightness-100'"
                            class="h-full w-full object-cover object-center transition-all duration-700 group-hover:scale-105"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-black/10"></div>

                        <!-- Plakat Info Pengunjung pada Kartu Utama di Tengah -->
                        <div 
                            x-show="getOffset(idx) === 0"
                            x-transition:enter="transition ease-out duration-300 delay-150"
                            x-transition:enter-start="opacity-0 translate-y-3"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute bottom-3.5 left-4 right-4 text-center"
                        >
                            <span 
                                :class="nightMode ? 'bg-[#1a1e1a]/90 border-[#e6dec8]/45 text-[#e2955a]' : 'bg-rose-600/90 border-white/40 text-white'"
                                class="inline-block rounded-md border px-2.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider shadow-md transition-colors duration-500" 
                                x-text="photo.spot"
                            ></span>
                            <p class="mt-1 text-xs sm:text-sm font-bold text-white drop-shadow" x-text="photo.name"></p>
                            <p class="text-[10px] text-white/75" x-text="photo.date"></p>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Tombol Geser Manual Kanan: Double Outline Chevron (>>) Persis Gambar Referensi -->
            <button 
                type="button"
                @click="nextSlide()"
                title="Geser ke Kanan"
                class="absolute right-0 sm:right-4 lg:right-6 z-40 flex h-12 w-12 items-center justify-center rounded-full text-white/80 hover:text-white hover:scale-110 active:scale-95 transition cursor-pointer"
            >
                <svg class="h-10 w-10 drop-shadow-[0_4px_12px_rgba(0,0,0,0.6)]" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 8L19 18L9 28" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M19 8L29 18L19 28" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <!-- ======================================================= -->
        <!-- BARIS BAWAH: Logo Gunung Kiri | Lihat Semua Foto & WA Admin -->
        <!-- ======================================================= -->
        <div 
            :class="inView4 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
            class="relative flex flex-col sm:flex-row items-center sm:items-end justify-between gap-4 pt-2 transition-all duration-1000 delay-500 ease-[cubic-bezier(0.22,1,0.36,1)]"
        >
            <!-- Kiri Bawah: Ikon Siluet Puncak Gunung + Teks (Persis "Sindoro Via Kledung" di Gambar Referensi) -->
            <div class="flex flex-col items-start">
                <!-- Vector Siluet Gunung -->
                <svg class="h-10 w-24 text-white drop-shadow-md -mb-1" viewBox="0 0 120 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 40L38 12L58 30L78 8L112 40H8Z" fill="black" fill-opacity="0.45"/>
                    <path d="M8 40L38 12L48 22L36 28L26 24L8 40Z" fill="white"/>
                    <path d="M52 34L78 8L112 40L88 26L76 29L68 20L52 34Z" fill="white"/>
                </svg>
                <span class="text-lg sm:text-xl font-extrabold tracking-tight text-white leading-tight drop-shadow">
                    Buntu Pasang
                </span>
                <span class="text-sm sm:text-base font-bold text-white/90 leading-tight drop-shadow">
                    Batu Sitanduk, Walenrang
                </span>
            </div>

            <!-- Tengah Bawah: Kapsul "Lihat Semua Foto Pengunjung" + Tombol WA Admin -->
            <div class="flex flex-col items-center gap-2.5 sm:absolute sm:left-1/2 sm:-translate-x-1/2">
                
                <!-- Tombol Kapsul Kaca: Lihat Semua Foto Pengunjung (Menyesuaikan Editorial Day & Dusk Mode) -->
                <button 
                    type="button"
                    @click="selectedLightboxPhoto = null; showAllGalleryModal = true"
                    :class="nightMode 
                        ? 'border-[#e6dec8]/35 bg-[#141715]/85 hover:bg-[#1f2420] text-[#f4efe6] shadow-[inset_0_1px_0_0_rgba(255,248,231,0.2),0_10px_30px_rgba(0,0,0,0.9)]' 
                        : 'border-white/75 bg-stone-900/55 hover:bg-white hover:text-slate-900 text-white shadow-[0_8px_25px_rgba(0,0,0,0.5)]'"
                    class="group flex items-center justify-between gap-4 rounded-full border px-5 py-2 text-xs sm:text-sm font-semibold backdrop-blur-md transition-all duration-300 hover:scale-105 cursor-pointer"
                >
                    <span>Lihat Semua Foto Pengunjung</span>
                    <svg 
                        :class="nightMode ? 'text-[#e2955a]' : 'text-white group-hover:text-slate-900'"
                        class="h-4 w-4 transition-colors" 
                        xmlns="http://www.w3.org/2000/svg" 
                        fill="none" 
                        viewBox="0 0 24 24" 
                        stroke-width="2.5" 
                        stroke="currentColor"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </button>

                <!-- Tombol Langsung ke WhatsApp Admin: "Ingin foto Anda terpajang? Hubungi Admin" -->
                <a 
                    :href="waAdminUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group inline-flex items-center gap-2 rounded-full border border-emerald-400/60 bg-emerald-600/30 hover:bg-emerald-500 px-4 py-1 text-[11px] sm:text-xs font-semibold text-emerald-200 hover:text-slate-950 backdrop-blur-md shadow-md transition-all duration-300 hover:scale-105 cursor-pointer"
                >
                    <span class="h-2 w-2 rounded-full bg-emerald-400 group-hover:bg-slate-950 animate-ping"></span>
                    <span>Ingin foto Anda terpajang? <strong>Hubungi Admin (WA)</strong></span>
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                    </svg>
                </a>
            </div>

            <!-- Kanan Bawah: Indikator Nomor Foto Aktif -->
            <div class="hidden sm:flex items-center gap-2 text-xs text-white/80">
                <span class="font-bold text-white" x-text="`0${currentSlide + 1}`"></span>
                <span class="h-px w-6 bg-white/40"></span>
                <span x-text="`0${galleryPhotos.length}`"></span>
            </div>
        </div>

        </div>
    </div>

    <!-- =========================================================== -->
    <!-- MODAL POP-UP: SELURUH FOTO GALERI PENGUNJUNG                -->
    <!-- =========================================================== -->
    <div 
        x-show="showAllGalleryModal"
        style="display: none;"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click.self="showAllGalleryModal = false"
        class="fixed inset-0 z-[70] flex items-center justify-center bg-black/85 backdrop-blur-xl p-4 sm:p-6 overflow-y-auto"
    >
        <div 
            x-show="showAllGalleryModal"
            x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-400"
            x-transition:enter-start="opacity-0 scale-90 translate-y-8"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative my-auto w-full max-w-5xl rounded-3xl border border-white/25 bg-stone-900/95 p-5 sm:p-7 text-white shadow-2xl"
        >
            <!-- Header Modal Galeri Pengunjung -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/15 pb-4">
                <div>
                    <span class="inline-block rounded-full bg-amber-500/20 border border-amber-400/40 px-3 py-0.5 text-[11px] font-bold text-amber-300 uppercase tracking-wider">
                        📸 Official Visitor Gallery
                    </span>
                    <h3 class="mt-1 text-lg sm:text-xl font-extrabold text-white">
                        Seluruh Foto Kenangan Pengunjung Buntu Pasang
                    </h3>
                    <p class="text-xs text-white/70">
                        Koleksi momen terbaik para pengunjung yang diunggah oleh Admin Wisata Buntu Pasang
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Tombol WA Admin di Dalam Modal Galeri -->
                    <a 
                        :href="waAdminUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-full bg-emerald-500 hover:bg-emerald-400 px-4 py-2 text-xs font-extrabold text-slate-950 shadow-lg shadow-emerald-500/25 transition hover:scale-105 cursor-pointer"
                    >
                        <span>💬 Ingin Foto Anda Terpajang? Hubungi Admin</span>
                    </a>

                    <button 
                        type="button"
                        @click="showAllGalleryModal = false"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 hover:bg-rose-600 text-white transition cursor-pointer"
                    >
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Grid Seluruh Foto Pengunjung -->
            <div class="mt-5 max-h-[65vh] overflow-y-auto pr-1 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                <template x-for="(item, index) in galleryPhotos" :key="index">
                    <div class="group relative h-60 overflow-hidden rounded-2xl border border-white/20 bg-stone-950 shadow-lg">
                        <img 
                            :src="item.img" 
                            :alt="item.name"
                            class="h-full w-full object-cover object-center transition-transform duration-700 group-hover:scale-110"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-3 left-3.5 right-3.5">
                            <span class="inline-block rounded bg-amber-400/90 px-2 py-0.5 text-[9px] font-extrabold uppercase text-stone-950" x-text="item.spot"></span>
                            <h4 class="mt-1 text-sm font-bold text-white" x-text="item.name"></h4>
                            <p class="text-[11px] text-white/75" x-text="item.date"></p>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Footer Modal: Banner Ajakan Kirim Foto ke WA Admin -->
            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-500/30 bg-emerald-950/40 px-4 py-3">
                <div class="text-xs text-emerald-100">
                    <strong>Baru saja berkunjung ke Buntu Pasang?</strong> Kirimkan foto terbaik Anda ke WhatsApp Admin agar ditampilkan di galeri website ini!
                </div>
                <a 
                    :href="waAdminUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 px-4 py-2 text-xs font-extrabold text-slate-950 shadow transition cursor-pointer"
                >
                    <span>Chat WhatsApp Admin Sekarang</span>
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

</section>
