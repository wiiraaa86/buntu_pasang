@php
    $dest1 = \App\Support\SiteContentManager::getAll()['destinations'];
    $sec1BgUrl = \App\Support\SiteContentManager::imageUrl($dest1['sec1_bg'] ?? '');
    $sec1Location = $dest1['sec1_location'] ?? 'Batu Sitanduk, Kec. Walenrang, Kabupaten Luwu, Sulawesi Selatan';
    $sec1JourneyImg = \App\Support\SiteContentManager::imageUrl($dest1['sec1_journey_img'] ?? '');
    $sec1JourneyTitle = $dest1['sec1_journey_title'] ?? 'The Journey';
    $sec1JourneyDesc = $dest1['sec1_journey_desc'] ?? 'Every step feels lighter when shared with friends on the trail.';
@endphp

<!-- =============================================================== -->
<!-- SECTION 1: EKSPLORASI SINEMATIK 1 (Efek Blur Saat Di-Scroll)    -->
<!-- Editorial Day & Dusk Camp Mode dengan Gambar Background Sama    -->
<!-- =============================================================== -->
<section 
    id="destinations"
    :style="`filter: blur(${(scrollProgress * 16).toFixed(1)}px); transform: scale(${1 - (scrollProgress * 0.03)});`"
    class="relative min-h-screen w-full overflow-hidden bg-[#0c0f0d] text-white select-none font-sans transition-[filter,transform] duration-150 ease-out will-change-[filter,transform]"
>
    <!-- 1. GAMBAR BACKGROUND UTAMA (Terintegrasi dengan Dashboard Admin) -->
    <div class="absolute inset-0 z-0">
        <img 
            src="{{ $sec1BgUrl }}"
            alt="Mountain Panorama"
            :class="[
                pageLoaded ? 'scale-100 opacity-100' : 'scale-110 opacity-0',
                nightMode ? 'brightness-[0.52] contrast-[1.14] saturate-[0.78] sepia-[0.10]' : 'brightness-100 contrast-100 saturate-100'
            ]"
            class="h-full w-full object-cover object-center transition-all duration-[1200ms] ease-out"
        >
        <!-- Overlay Gradasi White Mode (Daylight) -->
        <div 
            :class="nightMode ? 'opacity-0' : 'opacity-100'"
            class="absolute inset-0 bg-gradient-to-b from-sky-600/30 via-transparent to-black/65 transition-opacity duration-1000"
        ></div>

        <!-- Overlay Atmosfer Dusk Camp (35mm Analog Night Exposure + Warm Basecamp Lantern Glow di Lereng Gunung) -->
        <div 
            :class="nightMode ? 'opacity-100' : 'opacity-0'"
            class="pointer-events-none absolute inset-0 transition-opacity duration-1000"
        >
            <!-- Gradasi Langit Senja Gelap Obsidian Pine -->
            <div class="absolute inset-0 bg-gradient-to-b from-[#0b1011]/80 via-[#121715]/30 to-[#0d0f0d]/90"></div>
            <!-- Pendaran Hangat Api Unggun / Tenda Basecamp dari Lembah Pegunungan -->
            <div class="absolute bottom-12 left-1/2 -translate-x-1/2 h-72 w-[780px] rounded-full bg-[#d97742]/20 blur-[110px]"></div>
            <!-- Kabut tipis melayang di punggung bukit -->
            <div class="absolute top-1/3 left-0 right-0 h-48 bg-gradient-to-r from-transparent via-[#e6dec8]/10 to-transparent blur-3xl"></div>
        </div>

        <div class="absolute inset-0 bg-gradient-to-r from-black/25 via-transparent to-black/20"></div>
        <!-- Layer Transisi Redup Saat Scroll Memasuki Section 2 -->
        <div 
            class="pointer-events-none absolute inset-0 bg-stone-950 transition-opacity duration-150"
            :style="`opacity: ${(scrollProgress * 0.55).toFixed(2)}`"
        ></div>
    </div>

    <!-- 2. CONTAINER UTAMA (Posisi Persis Seperti Gambar Referensi + Efek Parallax & Fade Saat Scroll) -->
    <div 
        :style="`opacity: ${(1 - (scrollProgress * 0.65)).toFixed(2)}; transform: translateY(${(scrollProgress * 36).toFixed(1)}px);`"
        class="relative z-10 mx-auto flex min-h-screen max-w-[1400px] flex-col justify-between p-6 sm:p-8 lg:p-10 transition-[opacity,transform] duration-150 ease-out"
    >

        <!-- Spacer Baris Atas agar Posisi Flex-Col Justify-Between Sama Persis dengan Gambar -->
        <div class="h-10 w-full"></div>

        <!-- AREA TENGAH & BAWAH: Spacer Left Navbar | Judul & Preview | Card Kanan -->
        <div class="relative mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-end flex-1">

            <!-- 1. Kolom Spacer untuk Fixed Left-Navbar agar posisi celah tetap konsisten -->
            <div class="hidden lg:block lg:col-span-1"></div>

            <!-- 2. KOLOM KIRI-TENGAH: Tipografi Melengkung "BUNTU PASANG" & Card Video -->
            <div class="lg:col-span-6 flex flex-col justify-between space-y-6 pb-2">
                
                <!-- Bagian Teks Judul (Bergulir Naik Halus - Delay 200ms) -->
                <div 
                    :class="pageLoaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                    class="space-y-1 pl-2 transition-all duration-1000 delay-200 ease-[cubic-bezier(0.22,1,0.36,1)]"
                >
                    <p 
                        :class="nightMode ? 'text-[#f4efe6]' : 'text-white'"
                        class="text-2xl sm:text-3xl font-normal tracking-wide drop-shadow-[0_2px_10px_rgba(255,255,255,0.35)] leading-snug transition-colors duration-500"
                    >
                        objek wisata <br>
                        buntu pasang
                    </p>

                    <!-- Efek Tipografi Melengkung "BUNTU" + "PASANG" menggunakan SVG Presisi -->
                    <div class="relative -ml-3 w-full max-w-[360px] sm:max-w-[420px]">
                        <svg viewBox="0 0 400 195" class="w-full overflow-visible drop-shadow-[0_6px_16px_rgba(0,0,0,0.45)]">
                            <defs>
                                <path id="mountArch" d="M 35,95 Q 195,25 355,95" />
                            </defs>

                            <text :class="nightMode ? 'fill-[#f4efe6]' : 'fill-white'" class="font-serif font-bold uppercase transition-colors duration-500" style="font-size: 54px; letter-spacing: 6px;">
                                <textPath href="#mountArch" startOffset="50%" text-anchor="middle">
                                    BUNTU
                                </textPath>
                            </text>

                            <text x="195" y="172" text-anchor="middle" :class="nightMode ? 'fill-[#f4efe6]' : 'fill-white'" class="font-serif font-extrabold uppercase transition-colors duration-500" style="font-size: 98px; letter-spacing: 3px;">
                                PASANG
                            </text>
                        </svg>
                    </div>

                    <p class="flex items-center gap-1.5 text-xs sm:text-sm italic text-white/90 tracking-wide pl-1 drop-shadow">
                        <a href="{{ \App\Support\SiteContentManager::getAll()['info']['gmaps_url'] ?? 'https://maps.app.goo.gl/cUBNJFdM8SjN6hG79' }}" target="_blank" rel="noopener noreferrer" title="Buka Lokasi Buntu Pasang di Google Maps" class="flex items-center gap-1.5 hover:text-amber-300 transition cursor-pointer">
                            <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <span>{{ $sec1Location }}</span>
                        </a>
                    </p>
                </div>

                <!-- Card Video Sinematik di Kiri Bawah -->
                <div 
                    :class="[
                        pageLoaded ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-12 scale-95',
                        nightMode ? 'border-[#e6dec8]/25 shadow-[0_25px_55px_-12px_rgba(0,0,0,0.95)]' : 'border-white/10 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.85)]'
                    ]"
                    class="relative h-48 sm:h-56 w-full max-w-[430px] overflow-hidden rounded-sm group cursor-pointer border bg-black transition-all duration-1000 delay-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                >
                    <!-- Video Sinematik Buntu Pasang (public/videos/cinematic-buntu-pasang1.mp4) -->
                    <video
                        autoplay
                        muted
                        loop
                        playsinline
                        class="h-full w-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                    >
                        <source src="{{ asset('videos/cinematic-buntu-pasang1.mp4') }}" type="video/mp4">
                        Browser kamu tidak mendukung video.
                    </video>

                    <!-- Overlay Gradasi Halus -->
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>

                    <!-- Ikon Kompas/Target Kecil di Pojok Kanan Bawah Video -->
                    <div class="absolute bottom-3 right-3 z-10 flex h-6 w-6 items-center justify-center rounded-full border border-white/60 bg-black/40 text-white backdrop-blur-xs">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                        </svg>
                    </div>
                </div>

            </div>

            <!-- 3. KOLOM KANAN: Floating Card "The Journey" & Tombol Aksi -->
            <div class="lg:col-span-5 flex flex-col items-end justify-between self-stretch py-4 space-y-10">
                
                <div 
                    :class="pageLoaded ? 'opacity-100 translate-x-0 translate-y-0' : 'opacity-0 translate-x-12 translate-y-8'"
                    class="flex flex-col items-end space-y-6 w-full transition-all duration-1000 delay-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                >
                    
                    <!-- Card: The Journey (Smoked Obsidian Glass dengan Warm Champagne Edge di Dark Mode) -->
                    <div 
                        :class="nightMode 
                            ? 'bg-[#141715]/85 text-[#f4efe6] border border-[#e6dec8]/25 backdrop-blur-2xl shadow-[inset_0_1px_0_0_rgba(255,248,231,0.22),0_25px_55px_rgba(0,0,0,0.85)]' 
                            : 'bg-white text-slate-900 border border-transparent shadow-2xl'"
                        class="w-full max-w-[270px] rounded-[32px] p-5 transition-all duration-500"
                    >
                        <div class="w-full overflow-hidden">
                            <svg viewBox="0 0 240 80" class="w-full h-20">
                                <defs>
                                    <clipPath id="connectedCircles">
                                        <circle cx="42" cy="40" r="38" />
                                        <circle cx="120" cy="40" r="38" />
                                        <circle cx="198" cy="40" r="38" />
                                    </clipPath>
                                </defs>
                                <image 
                                    clip-path="url(#connectedCircles)"
                                    href="{{ $sec1JourneyImg }}" 
                                    width="240" 
                                    height="80" 
                                    preserveAspectRatio="xMidYMid slice"
                                />
                            </svg>
                        </div>

                        <div class="mt-3 flex items-center justify-end gap-2">
                            <span 
                                :class="nightMode ? 'border-[#d97742]/70 text-[#e2955a]' : 'border-slate-400 text-slate-700'"
                                class="flex h-5 w-5 items-center justify-center rounded-full border text-[10px] transition-colors duration-500"
                            >
                                ❂
                            </span>
                            <h3 
                                :class="nightMode ? 'text-[#f4efe6]' : 'text-slate-900'"
                                class="text-lg font-extrabold tracking-tight transition-colors duration-500"
                            >
                                {{ $sec1JourneyTitle }}
                            </h3>
                        </div>

                        <p 
                            :class="nightMode ? 'text-[#b8b5aa]' : 'text-slate-600'"
                            class="mt-2 text-right text-xs leading-relaxed pl-4 transition-colors duration-500"
                        >
                            {{ $sec1JourneyDesc }}
                        </p>
                    </div>

                    <!-- Tombol Kapsul Kaca: The Story ↗ -->
                    <button 
                        type="button"
                        onclick="document.getElementById('section-2').scrollIntoView({ behavior: 'smooth' })"
                        :class="nightMode 
                            ? 'border-[#e6dec8]/30 bg-[#141715]/75 text-[#f4efe6] hover:bg-[#1d221e]/90 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_10px_25px_rgba(0,0,0,0.7)]' 
                            : 'border-white/80 bg-white/15 text-white hover:bg-white/25 shadow-md'"
                        class="flex items-center gap-6 rounded-full border pl-6 pr-1.5 py-1.5 text-xs sm:text-sm font-medium backdrop-blur-md transition-all duration-500 cursor-pointer"
                    >
                        <span>The Story</span>
                        <span 
                            :class="nightMode ? 'bg-[#e6dec8] text-[#121513]' : 'bg-white text-slate-900'"
                            class="flex h-7 w-7 items-center justify-center rounded-full transition-colors duration-500"
                        >
                            <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                        </span>
                    </button>
                </div>

                <!-- Bagian Bawah Kanan: Explore now & The journey (Delay 500ms) -->
                <div 
                    :class="pageLoaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                    class="flex flex-col items-end gap-3 w-full transition-all duration-1000 delay-500 ease-[cubic-bezier(0.22,1,0.36,1)]"
                >
                    <button 
                        type="button"
                        onclick="document.getElementById('section-2').scrollIntoView({ behavior: 'smooth' })"
                        :class="nightMode 
                            ? 'bg-[#e6dec8] text-[#121513] border border-[#f4efe6]/40 shadow-[0_12px_30px_rgba(0,0,0,0.85)]' 
                            : 'bg-white text-slate-900 border border-transparent shadow-xl'"
                        class="flex w-44 items-center justify-between rounded-full pl-5 pr-1.5 py-1.5 text-xs sm:text-sm font-bold transition-all duration-500 hover:scale-105 cursor-pointer"
                    >
                        <span>Explore now</span>
                        <span 
                            :class="nightMode ? 'bg-[#141715] text-[#e2955a]' : 'bg-slate-950 text-white'"
                            class="flex h-7 w-7 items-center justify-center rounded-full transition-colors duration-500"
                        >
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    </button>

                    <button 
                        type="button"
                        onclick="document.getElementById('section-2').scrollIntoView({ behavior: 'smooth' })"
                        :class="nightMode 
                            ? 'border-[#e6dec8]/30 bg-[#141715]/75 text-[#f4efe6] hover:bg-[#1d221e]/90' 
                            : 'border-white/80 bg-white/15 text-white hover:bg-white/25'"
                        class="w-44 rounded-full border py-2 text-center text-xs sm:text-sm font-medium backdrop-blur-md transition-all duration-500 cursor-pointer shadow-md"
                    >
                        The journey
                    </button>
                </div>

            </div>

        </div>
    </div>
</section>
