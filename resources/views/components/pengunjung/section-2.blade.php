@php
    $dest2 = \App\Support\SiteContentManager::getAll()['destinations'];
    $sec2BgUrl = \App\Support\SiteContentManager::imageUrl($dest2['sec2_bg'] ?? '');
    $sec2CardImg = \App\Support\SiteContentManager::imageUrl($dest2['sec2_card_img'] ?? 'images/view1.jpeg', 'images/view1.jpeg');
    $sec2CardDesc = $dest2['sec2_card_desc'] ?? '';
@endphp

<!-- =============================================================== -->
<!-- SECTION 2: THE MAJESTIC BUNTU PASANG (Animasi Transisi Scroll)  -->
<!-- =============================================================== -->
<section 
    id="section-2"
    x-data="{ inView: false }"
    x-init="
        const observer = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                inView = true;
            } else if (entry.boundingClientRect.top > 0) {
                inView = false;
            }
        }, { threshold: 0.18 });
        observer.observe($el);
    "
    class="relative z-20 min-h-screen w-full overflow-hidden bg-sky-900 text-white select-none font-sans shadow-[0_-35px_70px_rgba(12,10,9,0.9)]"
>
    <!-- Jembatan Transisi Gradasi & Blur Halus di Tepi Atas Section 2 -->
    <div class="pointer-events-none absolute top-0 left-0 right-0 z-20 h-24 bg-gradient-to-b from-stone-950/75 via-stone-950/25 to-transparent backdrop-blur-[2px]"></div>
    <!-- 1. BACKGROUND SABANA GUNUNG & LAUTAN AWAN (Terintegrasi Dashboard Admin) -->
    <div class="absolute inset-0 z-0">
        <img 
            src="{{ $sec2BgUrl }}" 
            alt="Majestic Buntu Pasang Savanna"
            :class="[
                inView ? 'scale-100 opacity-100' : 'scale-110 opacity-40',
                nightMode ? 'brightness-[0.50] contrast-[1.14] saturate-[0.78] sepia-[0.08]' : 'brightness-100 contrast-100 saturate-100'
            ]"
            class="h-full w-full object-cover object-center transition-all duration-[1200ms] ease-out"
        >
        <!-- Nuansa Langit Biru & Lereng Sabana Hijau Keemasan (White Mode) -->
        <div 
            :class="nightMode ? 'opacity-0' : 'opacity-100'"
            class="absolute inset-0 bg-gradient-to-b from-sky-500/35 via-sky-900/15 to-stone-950/60 transition-opacity duration-1000"
        ></div>
        <!-- Nuansa Analog Dusk Savanna & Warm Horizon Glow (Dark Mode dengan Gambar Background yang Sama) -->
        <div 
            :class="nightMode ? 'opacity-100' : 'opacity-0'"
            class="pointer-events-none absolute inset-0 transition-opacity duration-1000"
        >
            <div class="absolute inset-0 bg-gradient-to-b from-[#0b1011]/80 via-[#151814]/35 to-[#0c0e0c]/90"></div>
            <div class="absolute top-1/3 left-1/2 -translate-x-1/2 h-64 w-[700px] rounded-full bg-[#d97742]/15 blur-[100px]"></div>
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/35 via-transparent to-slate-950/30"></div>
    </div>

    <!-- 2. CONTAINER UTAMA SECTION 2 (Skala Proporsional & Ruang Jarak Lega) -->
    <div class="relative z-10 mx-auto flex h-screen max-w-[1340px] flex-col justify-between px-6 pt-20 pb-6 sm:px-10 sm:pt-24 sm:pb-7 lg:px-14 lg:pt-24 lg:pb-8">

        <!-- Spacer Atas untuk Fixed Top Navbar -->
        <div class="h-2"></div>

        <!-- ======================================================= -->
        <!-- AREA TENGAH SECTION 2 (Simetris: Kiri 3 | Tengah 6 | Kanan 3) -->
        <!-- ======================================================= -->
        <div class="my-auto grid grid-cols-1 items-center gap-6 py-4 lg:grid-cols-12">

            <!-- KOLOM KIRI (Digeser Lebih ke Kiri): Widget Baterai 84% + Buntu from Kambo + About Journey -->
            <div 
                :class="inView ? 'opacity-100 translate-x-0 translate-y-0' : 'opacity-0 -translate-x-12 translate-y-8'"
                class="lg:col-span-3 flex flex-col justify-between space-y-8 lg:pl-8 xl:pl-10 transition-all duration-1000 delay-200 ease-[cubic-bezier(0.22,1,0.36,1)]"
            >
                
                <!-- Widget Battery 84% & Shot on Phone (Air Bergerak Mengikuti Kecepatan Scroll) -->
                <div 
                    x-data="{
                        lastY: window.scrollY,
                        velocity: 0,
                        tilt: 0,
                        phaseFront: 0,
                        phaseBack: 25,
                        init() {
                            const animateWater = () => {
                                this.phaseFront = (this.phaseFront + 0.35 + (this.velocity * 0.55)) % 50;
                                this.phaseBack = (this.phaseBack + 0.22 + (this.velocity * 0.38)) % 50;
                                this.velocity *= 0.91;
                                this.tilt *= 0.88;
                                if (this.velocity < 0.01) this.velocity = 0;
                                if (Math.abs(this.tilt) < 0.05) this.tilt = 0;
                                requestAnimationFrame(animateWater);
                            };
                            requestAnimationFrame(animateWater);
                        },
                        onScroll() {
                            const currentY = window.scrollY;
                            const dy = currentY - this.lastY;
                            this.lastY = currentY;
                            this.velocity = Math.min(this.velocity + Math.abs(dy) * 0.16, 14);
                            this.tilt = Math.max(Math.min(dy * 0.38, 14), -14);
                        }
                    }"
                    @scroll.window.passive="onScroll()"
                    class="flex items-center gap-3.5"
                >
                    <div 
                        :class="nightMode 
                            ? 'border-[#e6dec8]/45 bg-[#121513]/70 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.2),0_15px_35px_rgba(0,0,0,0.85)]' 
                            : 'border-white/80 bg-white/15 shadow-lg'"
                        class="relative flex h-24 w-14 flex-col justify-end overflow-hidden rounded-[18px] border-2 backdrop-blur-md transition-colors duration-500"
                    >
                        <!-- Gelombang Atas Cairan Baterai (Reaktif Terhadap Kecepatan Scroll & Mode Siang/Malam) -->
                        <div 
                            :class="nightMode ? 'bg-[#25231f]/95 text-[#f4efe6]' : 'bg-white/85 text-slate-700'"
                            class="relative w-full flex flex-col items-center justify-center pt-1.5 transition-[transform,background-color,color] duration-300 ease-out"
                            :style="`height: ${72 + Math.min(velocity * 0.9, 8)}%; transform: rotate(${tilt * 0.45}deg)`"
                        >
                            <!-- Layer Gelombang Belakang (Efek Kedalaman Air) -->
                            <svg 
                                :class="nightMode ? 'text-[#d97742]/40' : 'text-white/45'"
                                class="pointer-events-none absolute -top-3 left-0 h-3.5 w-[200%] origin-bottom transition-colors duration-500"
                                :style="`transform: translateX(-${phaseBack}%) scaleY(${1 + Math.min(velocity * 0.22, 1.8)})`"
                                viewBox="0 0 200 20" 
                                preserveAspectRatio="none"
                            >
                                <path fill="currentColor" d="M0,10 Q12.5,0 25,10 T50,10 T75,10 T100,10 T125,10 T150,10 T175,10 T200,10 L200,20 L0,20 Z" />
                            </svg>

                            <!-- Layer Gelombang Depan Utama -->
                            <svg 
                                :class="nightMode ? 'text-[#25231f]/95' : 'text-white/85'"
                                class="pointer-events-none absolute -top-2.5 left-0 h-3 w-[200%] origin-bottom transition-colors duration-500"
                                :style="`transform: translateX(-${phaseFront}%) scaleY(${1 + Math.min(velocity * 0.28, 2.2)})`"
                                viewBox="0 0 200 20" 
                                preserveAspectRatio="none"
                            >
                                <path fill="currentColor" d="M0,10 Q12.5,0 25,10 T50,10 T75,10 T100,10 T125,10 T150,10 T175,10 T200,10 L200,20 L0,20 Z" />
                            </svg>

                            <span :class="nightMode ? 'text-[#e2955a]' : 'text-slate-700'" class="relative z-10 text-xs font-bold transition-colors duration-500">84%</span>
                            <span :class="nightMode ? 'text-[#b8b5aa]' : 'text-slate-500'" class="relative z-10 mt-0.5 text-[6.5px] font-medium tracking-tight transition-colors duration-500">Battery level</span>
                        </div>
                    </div>

                    <div class="leading-snug text-white drop-shadow">
                        <span class="block text-xs italic font-light text-white/90">Shot on</span>
                        <span class="block text-sm font-bold tracking-wide">Phone</span>
                    </div>
                </div>

                <!-- Teks Bertumpuk (Buntu from Kambo) + Tombol About Journey -->
                <div class="space-y-3">
                    <div class="relative inline-block leading-none select-none">
                        <span class="block text-2xl sm:text-3xl font-extrabold tracking-tight text-white drop-shadow-md">
                            Buntu
                        </span>
                        <!-- Tulisan Script/Italic "from" di Tengah -->
                        <span class="pointer-events-none absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 font-serif text-xl sm:text-2xl italic font-normal text-amber-200 drop-shadow-[0_2px_6px_rgba(0,0,0,0.85)]">
                            from
                        </span>
                        <span class="block text-2xl sm:text-3xl font-extrabold tracking-tight text-white drop-shadow-md mt-1">
                            Walenrang
                        </span>
                    </div>

                    <div>
                        <button 
                            type="button"
                            wire:click="openSnkModal"
                            :class="nightMode 
                                ? 'bg-[#141715]/80 border-[#e6dec8]/35 hover:bg-[#1f2420]' 
                                : 'bg-white/25 border-white/40 hover:bg-white/35'"
                            class="inline-flex items-center gap-2.5 rounded-full border backdrop-blur-md pl-3.5 pr-1 py-1 text-[11px] font-medium text-white shadow-md transition-all duration-500 cursor-pointer"
                        >
                            <span>About journey</span>
                            <span 
                                :class="nightMode ? 'bg-[#e6dec8] text-[#121513]' : 'bg-white text-slate-800'"
                                class="flex h-4 w-4 items-center justify-center rounded-full transition-colors duration-500"
                            >
                                <svg class="h-2.5 w-2.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                                </svg>
                            </span>
                        </button>
                    </div>
                </div>

            </div>

            <!-- KOLOM TENGAH (Tepat di Tengah Canvas - 6 Kolom Simetris): Judul Menonjol "THE MAJESTIC BUNTU PASANG" -->
            <div 
                :class="inView ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-14 scale-95'"
                class="lg:col-span-6 flex flex-col items-center justify-center text-center transition-all duration-1000 delay-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
            >
                
                <!-- Tipografi Tall Condensed Wavy Serif Persis Gaya "THE MAJESTIC MOUNT MERAPI" -->
                <div class="w-full max-w-[440px] sm:max-w-[500px] drop-shadow-[0_12px_28px_rgba(0,0,0,0.5)]">
                    <svg viewBox="0 0 520 240" class="w-full overflow-visible select-none">
                        <defs>
                            <!-- Jalur Gelombang Baris 1 (THE MAJESTIC): Kiri tinggi, Tengah-Kanan melengkung turun, Ujung kanan naik -->
                            <path id="majesticWaveTop" d="M -70,64 C 110,46 315,110 590,68" />

                            <!-- Jalur Gelombang Baris 2 (BUNTU PASANG): Kiri melengkung naik di bawah THE, Tengah-Kanan melengkung turun lalu naik -->
                            <path id="majesticWaveBottom" d="M -70,152 C 115,118 320,184 590,154" />
                        </defs>

                        <!-- BARIS 1: THE MAJESTIC (Tall Condensed Serif mengikuti Gelombang Atas, Terkunci di Tengah x=260) -->
                        <g transform="translate(260, 0) scale(0.72, 1.42) translate(-260, 0)">
                            <text 
                                text-anchor="middle"
                                class="fill-white uppercase"
                                style="font-family: 'Playfair Display', 'Times New Roman', Georgia, serif; font-weight: 700; font-size: 74px; letter-spacing: 3px;"
                            >
                                <textPath href="#majesticWaveTop" startOffset="50%">
                                    <tspan dy="-3" style="font-size: 70px;">T</tspan><tspan dy="1" style="font-size: 68px;">H</tspan><tspan dy="2" style="font-size: 67px;">E</tspan><tspan dx="16" dy="2" style="font-size: 73px;">M</tspan><tspan dy="3" style="font-size: 77px;">A</tspan><tspan dy="4" style="font-size: 83px;">J</tspan><tspan dy="-2" style="font-size: 79px;">E</tspan><tspan dy="-3" style="font-size: 75px;">S</tspan><tspan dy="-2" style="font-size: 72px;">T</tspan><tspan dy="-1" style="font-size: 71px;">I</tspan><tspan dy="0" style="font-size: 73px;">C</tspan>
                                </textPath>
                            </text>
                        </g>

                        <!-- BARIS 2: BUNTU PASANG (Tall Condensed Serif mengikuti Gelombang Bawah, Terkunci di Tengah x=260) -->
                        <g transform="translate(260, -14) scale(0.70, 1.45) translate(-260, 0)">
                            <text 
                                text-anchor="middle"
                                class="fill-white uppercase"
                                style="font-family: 'Playfair Display', 'Times New Roman', Georgia, serif; font-weight: 700; font-size: 72px; letter-spacing: 2.5px;"
                            >
                                <textPath href="#majesticWaveBottom" startOffset="50%">
                                    <tspan dy="5" style="font-size: 84px;">B</tspan><tspan dy="-4" style="font-size: 76px;">U</tspan><tspan dy="-3" style="font-size: 72px;">N</tspan><tspan dy="-1" style="font-size: 70px;">T</tspan><tspan dy="2" style="font-size: 70px;">U</tspan><tspan dx="14" dy="4" style="font-size: 73px;">P</tspan><tspan dy="2" style="font-size: 75px;">A</tspan><tspan dy="0" style="font-size: 75px;">S</tspan><tspan dy="-2" style="font-size: 75px;">A</tspan><tspan dy="-2" style="font-size: 77px;">N</tspan><tspan dy="0" style="font-size: 79px;">G</tspan>
                                </textPath>
                            </text>
                        </g>
                    </svg>
                </div>

                <!-- Sub-baris: Play — with — Nature -->
                <div class="-mt-1 flex w-full max-w-[410px] sm:max-w-[460px] items-center justify-between px-4 text-xs sm:text-sm font-semibold tracking-wide text-white drop-shadow">
                    <span>Play</span>
                    <span class="inline-flex items-baseline font-serif text-sm sm:text-base tracking-normal">
                        <span class="-translate-y-0.5">with</span>
                    </span>
                    <span>Nature</span>
                </div>

                <!-- TOMBOL REGISTRASI / PENDAFTARAN KUNJUNGAN (Diperbesar Proporsional & Editorial Day/Dusk Mode) -->
                <div class="mt-7">
                    <button
                        type="button"
                        wire:click="openRegistrationModal"
                        :class="nightMode 
                            ? 'border-[#e6dec8]/45 bg-[#141715]/85 hover:bg-[#1f2420] text-[#f4efe6] shadow-[inset_0_1px_0_0_rgba(255,248,231,0.25),0_15px_40px_rgba(0,0,0,0.9)] ring-[#e6dec8]/10 hover:ring-[#d97742]/30' 
                            : 'border-white/85 bg-white/20 hover:bg-white hover:text-slate-900 text-white shadow-[0_10px_30px_rgba(0,0,0,0.45),0_0_20px_rgba(255,255,255,0.2)] ring-white/10 hover:ring-white/30'"
                        class="group relative inline-flex items-center gap-3.5 rounded-full border pl-5 pr-2 py-2 text-xs sm:text-sm font-extrabold tracking-wide backdrop-blur-xl ring-4 transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer"
                    >
                        <!-- Indikator Titik Berdenyut -->
                        <span class="relative flex h-2.5 w-2.5">
                            <span :class="nightMode ? 'bg-[#e2955a]' : 'bg-emerald-300'" class="absolute inline-flex h-full w-full animate-ping rounded-full opacity-85"></span>
                            <span :class="nightMode ? 'bg-[#d97742]' : 'bg-emerald-400 group-hover:bg-emerald-500'" class="relative inline-flex h-2.5 w-2.5 rounded-full"></span>
                        </span>

                        <span class="drop-shadow-xs">Daftar / Registrasi Kunjungan</span>

                        <span 
                            :class="nightMode 
                                ? 'bg-[#d97742] text-[#121513] group-hover:bg-[#e2955a]' 
                                : 'bg-white text-slate-900 group-hover:bg-slate-900 group-hover:text-white'"
                            class="flex h-7 w-7 items-center justify-center rounded-full shadow-sm transition-all duration-300 group-hover:rotate-12"
                        >
                            <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                        </span>
                    </button>
                </div>

            </div>

            <!-- KOLOM KANAN: Glass Card Foto & Deskripsi -->
            <div 
                :class="inView ? 'opacity-100 translate-x-0 translate-y-0' : 'opacity-0 translate-x-12 translate-y-8'"
                class="lg:col-span-3 flex justify-center lg:justify-end transition-all duration-1000 delay-400 ease-[cubic-bezier(0.22,1,0.36,1)]"
            >
                <div 
                    :class="nightMode 
                        ? 'border-[#e6dec8]/30 bg-[#141715]/80 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.2),0_25px_55px_rgba(0,0,0,0.9)]' 
                        : 'border-white/75 bg-stone-900/25 shadow-2xl'"
                    class="w-full max-w-[235px] rounded-[24px] border p-2 backdrop-blur-md transition-all duration-500"
                >
                    <div class="overflow-hidden rounded-[18px]">
                        <img 
                            src="{{ $sec2CardImg }}" 
                            alt="Pemandangan Buntu Pasang"
                            :class="nightMode ? 'brightness-90 contrast-110' : 'brightness-100'"
                            class="h-36 w-full object-cover object-center transition-all duration-700 hover:scale-105"
                        >
                    </div>
                    <div class="px-2 py-2.5">
                        <p 
                            :class="nightMode ? 'text-[#d8d3c8]' : 'text-white/95'"
                            class="text-[10.5px] leading-relaxed text-justify font-normal transition-colors duration-500"
                        >
                            {{ $sec2CardDesc }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- ======================================================= -->
        <!-- BARIS BAWAH: Buntu Pasang Panorama (Kiri) | ← Back (Tengah Canvas) | Lokasi (Kanan) -->
        <!-- ======================================================= -->
        <div 
            :class="inView ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
            class="relative flex flex-wrap items-end justify-between gap-4 lg:pl-8 xl:pl-10 transition-all duration-1000 delay-500 ease-[cubic-bezier(0.22,1,0.36,1)]"
        >
            
            <!-- Kiri Bawah: Tombol Expand + Teks (Sejajar Vertikal dengan Widget Baterai & Buntu from Kambo) -->
            <div class="flex items-center gap-2.5">
                <div 
                    :class="nightMode ? 'border-[#e6dec8]/30 bg-[#141715]/75' : 'border-white/35 bg-white/20'"
                    class="flex h-9 w-9 items-center justify-center rounded-xl border backdrop-blur-md shadow-md transition-colors duration-500"
                >
                    <svg class="h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                    </svg>
                </div>
                <div class="leading-tight text-xs text-white drop-shadow">
                    <span class="block font-bold">Buntu Pasang</span>
                    <span class="block font-medium text-white/85">Panorama</span>
                </div>
            </div>

            <!-- Tengah Bawah: Tombol ← Back (Tepat di Sumbu Tengah Canvas) -->
            <button 
                type="button"
                onclick="document.getElementById('destinations').scrollIntoView({ behavior: 'smooth' })"
                :class="nightMode 
                    ? 'border-[#e6dec8]/35 bg-[#141715]/85 hover:bg-[#1f2420] text-[#e6dec8]' 
                    : 'border-white/40 bg-sky-600/55 hover:bg-sky-500/75 text-slate-950'"
                class="lg:absolute lg:left-1/2 lg:-translate-x-1/2 inline-flex items-center gap-1.5 rounded-full border px-4 py-1 text-xs font-bold backdrop-blur-md shadow-lg transition-all duration-500 cursor-pointer"
            >
                <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Back</span>
            </button>

            <!-- Kanan Bawah: Buntu Pasang • Batu Sitanduk, Walenrang -->
            <div class="text-right leading-tight text-xs text-white drop-shadow">
                <span class="block font-bold">Buntu Pasang</span>
                <span class="block font-normal text-white/90">Batu Sitanduk • Walenrang</span>
            </div>

        </div>

    </div>
</section>
