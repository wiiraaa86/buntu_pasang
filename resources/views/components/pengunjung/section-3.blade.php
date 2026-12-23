@php
    $cms3 = \App\Support\SiteContentManager::getAll();
    $dest3 = $cms3['destinations'];
    $info3 = $cms3['info'];
    $sec3BgUrl = \App\Support\SiteContentManager::imageUrl($dest3['sec3_bg'] ?? 'images/1(1).jpeg', 'images/1(1).jpeg');
    $sec3CenterImg = \App\Support\SiteContentManager::imageUrl($dest3['sec3_center_img'] ?? 'images/1(2).jpeg', 'images/1(2).jpeg');
    $sec3Thumbs = array_map(fn ($u) => \App\Support\SiteContentManager::imageUrl($u), $dest3['sec3_thumbs'] ?? []);
    $newsImgUrl = \App\Support\SiteContentManager::imageUrl($info3['news_image'] ?? 'images/berita.png', 'images/berita.png');
    $newsTargetUrl = $info3['news_url'] ?? '#';
    $newsBadgeLabel = $info3['news_label'] ?? 'Lihat Foto';

    $miniGallery = array_map(fn ($item) => [
        'img' => \App\Support\SiteContentManager::imageUrl($item['img'] ?? ''),
        'caption' => $item['name'] ?? 'Pengunjung Buntu Pasang',
        'elev' => strtoupper($item['spot'] ?? 'BUNTU PASANG • BATU SITANDUK'),
    ], array_slice($cms3['gallery'] ?? [], 0, 5));
@endphp

<!-- =============================================================== -->
<!-- SECTION 3: SEKILAS BUNTU PASANG, BERITA & GALERI PENGUNJUNG     -->
<!-- Terintegrasi Langsung dengan Dashboard Admin                    -->
<!-- =============================================================== -->
<section 
    id="section-3"
    x-data="{ 
        inView3: false,
        activeTab: 'news',
        activeCenterImage: @js($sec3CenterImg),
        activeGalleryIndex: 0,
        visitorGallery: @js($miniGallery)
    }"
    x-init="
        const observer3 = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                inView3 = true;
            } else if (entry.boundingClientRect.top > 0) {
                inView3 = false;
            }
        }, { threshold: 0.16 });
        observer3.observe($el);
    "
    class="relative z-30 min-h-screen w-full overflow-hidden bg-stone-950 text-white select-none font-sans shadow-[0_-35px_70px_rgba(12,10,9,0.95)]"
>
    <!-- Jembatan Transisi Gradasi Halus di Tepi Atas Section 3 -->
    <div class="pointer-events-none absolute top-0 left-0 right-0 z-20 h-20 bg-gradient-to-b from-stone-950/80 via-stone-950/30 to-transparent"></div>

    <!-- 1. BACKGROUND BLURRED FOREST / GOLDEN OLIVE AESTHETIC (Terintegrasi Dashboard Admin) -->
    <div class="absolute inset-0 z-0">
        <img 
            src="{{ $sec3BgUrl }}"
            alt="Forest Background Blur"
            :class="[
                inView3 ? 'scale-105 opacity-90' : 'scale-115 opacity-40',
                nightMode ? 'brightness-[0.48] contrast-[1.15] saturate-[0.75]' : 'brightness-100'
            ]"
            class="h-full w-full object-cover object-center blur-xl transition-all duration-[1200ms] ease-out"
        >
        <!-- Nuansa Olive-Amber-Forest Hangat (Day) vs Deep Pine Charcoal & Campfire Ember (Dusk Mode) -->
        <div 
            :class="nightMode 
                ? 'from-[#0d110e]/90 via-[#151814]/80 to-[#1a1410]/90' 
                : 'from-amber-900/55 via-stone-900/65 to-emerald-950/75'"
            class="absolute inset-0 bg-gradient-to-br transition-colors duration-1000"
        ></div>
        <div class="absolute inset-0 bg-black/25"></div>
    </div>

    <!-- 2. CONTAINER UTAMA SECTION 3 -->
    <div class="relative z-10 mx-auto flex min-h-screen max-w-[1380px] flex-col justify-between px-6 pt-20 pb-5 sm:px-10 sm:pt-24 sm:pb-6 lg:pr-12 lg:pl-24">

        <!-- ======================================================= -->
        <!-- BINGKAI KACA UTAMA (3 Kolom: Kiri | Tengah | Kanan)     -->
        <!-- ======================================================= -->
        <div 
            :class="[
                inView3 ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-12 scale-[0.98]',
                nightMode 
                    ? 'border-[#e6dec8]/25 bg-[#121513]/75 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_25px_75px_rgba(0,0,0,0.92)]' 
                    : 'border-white/65 bg-stone-900/30 shadow-[0_25px_70px_rgba(0,0,0,0.65)]'
            ]"
            class="my-auto w-full rounded-[28px] border p-4 sm:p-6 backdrop-blur-xl transition-all duration-1000 delay-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
        >
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 lg:items-stretch">

                <!-- =============================================== -->
                <!-- 1. SISI KIRI (4 Kolom): Penjelasan Singkat Buntu Pasang -->
                <!-- =============================================== -->
                <div 
                    :class="inView3 ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-10'"
                    class="lg:col-span-4 flex flex-col justify-between space-y-5 px-2 py-1 transition-all duration-1000 delay-200 ease-[cubic-bezier(0.22,1,0.36,1)]"
                >
                    <!-- Judul Glowing "Sekilas Buntu Pasang" (Persis Gaya "Sekilas Lawu") -->
                    <div class="pt-1 pl-2">
                        <span class="block font-serif text-3xl sm:text-4xl italic font-normal text-white drop-shadow-[0_0_16px_rgba(255,255,255,0.75)] leading-none">
                            Sekilas
                        </span>
                        <h2 class="mt-0.5 font-serif text-4xl sm:text-[44px] font-bold tracking-tight text-white drop-shadow-[0_0_20px_rgba(255,255,255,0.65)] leading-tight">
                            Buntu Pasang
                        </h2>
                    </div>

                    <!-- Penjelasan Singkat Tentang Objek Wisata Buntu Pasang (Terintegrasi Admin) -->
                    <div class="px-2 text-center space-y-2.5">
                        <h3 class="text-sm sm:text-base font-bold leading-snug text-white drop-shadow">
                            {{ $dest3['sec3_title'] ?? 'Pesona Wisata Alam Buntu Pasang & Camping Ground Pegunungan' }}
                        </h3>
                        <p class="text-[11px] sm:text-xs leading-relaxed text-white/90 font-normal">
                            {{ $dest3['sec3_desc'] ?? '' }}
                            <span class="block mt-1 font-bold italic text-amber-200">Bagaimana keindahannya?</span>
                        </p>
                    </div>

                    <!-- 4 Thumbnail Foto Vertikal Kecil di Kiri Bawah (Terintegrasi Dashboard Admin) -->
                    <div class="grid grid-cols-4 gap-2 pt-1">
                        @foreach ($sec3Thumbs as $idx => $thumbUrl)
                            <button 
                                type="button"
                                @click="activeCenterImage = @js($thumbUrl)"
                                class="group relative h-24 sm:h-28 overflow-hidden rounded-xl border border-white/30 shadow-md cursor-pointer"
                            >
                                <img 
                                    src="{{ $thumbUrl }}" 
                                    alt="Koleksi Buntu Pasang {{ $idx + 1 }}" 
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                                >
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- =============================================== -->
                <!-- 2. BAGIAN TENGAH (4 Kolom): Gambar Vertikal Utama -->
                <!-- =============================================== -->
                <div 
                    :class="inView3 ? 'opacity-100 scale-100' : 'opacity-0 scale-95'"
                    class="lg:col-span-4 flex items-stretch transition-all duration-1000 delay-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                >
                    <div class="group relative w-full min-h-[340px] sm:min-h-[410px] overflow-hidden rounded-2xl border border-white/25 shadow-2xl">
                        <img 
                            src="{{ $sec3CenterImg }}"
                            alt=""
                            class="h-full w-full object-cover object-center transition-all duration-700 group-hover:scale-105"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/15"></div>
                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-[11px] text-white/90">
                            <span class="rounded-full bg-black/45 px-3 py-1 backdrop-blur-md border border-white/20 font-medium">
                                🌿 Flora &amp; Alam Buntu Pasang
                            </span>
                        </div>
                    </div>
                </div>

                <!-- =============================================== -->
                <!-- 3. SISI KANAN (4 Kolom): Atas Berita/Artikel | Bawah Galeri Pengunjung -->
                <!-- =============================================== -->
                <div 
                    :class="inView3 ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-10'"
                    class="lg:col-span-4 flex flex-col justify-between gap-4 transition-all duration-1000 delay-400 ease-[cubic-bezier(0.22,1,0.36,1)]"
                >
                    <!-- ELEMEN ATAS KANAN: Card Artikel / Berita (Terintegrasi Dashboard Admin) -->
                    <a 
                        href="{{ $newsTargetUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        title="Klik untuk membaca berita selengkapnya di Portal Berita"
                        :class="nightMode 
                            ? 'bg-[#181c18]/95 text-[#f4efe6] border border-[#e6dec8]/25 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_15px_35px_rgba(0,0,0,0.9)]' 
                            : 'bg-white text-slate-900 border border-transparent shadow-xl'"
                        class="group block rounded-2xl p-3.5 sm:p-4 transition-all duration-500 hover:-translate-y-1 hover:shadow-2xl cursor-pointer"
                    >
                    
                        <!-- Gambar Thumbnail Berita di Dalam Card -->
                        <div class="relative h-54 sm:h-58 w-full overflow-hidden rounded-xl bg-slate-200">
                            <img 
                                src="{{ $newsImgUrl }}"
                                alt="Berita Wisata Buntu Pasang"
                                :class="nightMode ? 'brightness-90 contrast-105' : 'brightness-100'"
                                class="h-full w-full object-cover transition-all duration-500 group-hover:scale-105"
                            >
                            <span 
                                :class="nightMode ? 'bg-[#121513]/85 text-[#e6dec8] border border-[#e6dec8]/30' : 'bg-black/60 text-white'"
                                class="absolute top-2 right-2 rounded-md px-2 py-0.5 text-[9px] font-medium backdrop-blur-xs transition-colors duration-500"
                            >
                                {{ $newsBadgeLabel }}
                            </span>
                        </div>
                    </a>

                    <!-- ELEMEN BAWAH KANAN: Galeri Pengunjung yang Sudah Berkunjung -->
                    <!-- (Ganti URL foto di array visitorGallery pada x-data section-3 sesuai foto pengunjung Anda) -->
                    <div class="group relative h-44 sm:h-48 w-full overflow-hidden rounded-2xl border border-white/30 bg-stone-900 shadow-xl">
                        <img 
                            :src="visitorGallery[activeGalleryIndex].img" 
                            :alt="visitorGallery[activeGalleryIndex].caption"
                            class="h-full w-full object-cover object-center transition-all duration-700 group-hover:scale-105"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-transparent"></div>

                        <!-- Badge Atas: Galeri Pengunjung -->
                        <div class="absolute top-2.5 left-3 right-3 flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-black/50 border border-white/25 px-2.5 py-0.5 text-[10px] font-semibold text-white backdrop-blur-md">
                                <span>📸 Galeri Pengunjung</span>
                            </span>

                            <!-- Tombol Geser Foto Galeri Pengunjung (Prev / Next) -->
                            <div class="flex items-center gap-1">
                                <button 
                                    type="button"
                                    @click="activeGalleryIndex = (activeGalleryIndex - 1 + visitorGallery.length) % visitorGallery.length"
                                    class="flex h-6 w-6 items-center justify-center rounded-full bg-black/50 hover:bg-white hover:text-slate-900 text-white border border-white/30 backdrop-blur-md transition cursor-pointer"
                                    title="Foto Sebelumnya"
                                >
                                    <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </button>
                                <button 
                                    type="button"
                                    @click="activeGalleryIndex = (activeGalleryIndex + 1) % visitorGallery.length"
                                    class="flex h-6 w-6 items-center justify-center rounded-full bg-black/50 hover:bg-white hover:text-slate-900 text-white border border-white/30 backdrop-blur-md transition cursor-pointer"
                                    title="Foto Berikutnya"
                                >
                                    <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Label Plakat Bawah (Seperti Plakat Puncak di Gambar Referensi) -->
                        <div class="absolute bottom-2.5 left-3 right-3 flex items-end justify-between">
                            <div>
                                <span class="inline-block rounded bg-amber-400/90 px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-stone-950 shadow">
                                    <span x-text="visitorGallery[activeGalleryIndex].elev"></span>
                                </span>
                                <p class="mt-1 text-xs font-bold text-white drop-shadow" x-text="visitorGallery[activeGalleryIndex].caption"></p>
                            </div>

                            <!-- Indikator Titik Galeri -->
                            <div class="flex items-center gap-1 pb-1">
                                <template x-for="(item, idx) in visitorGallery" :key="idx">
                                    <button 
                                        type="button"
                                        @click="activeGalleryIndex = idx"
                                        class="h-1.5 rounded-full transition-all cursor-pointer"
                                        :class="activeGalleryIndex === idx ? 'w-4 bg-amber-400' : 'w-1.5 bg-white/50'"
                                    ></button>
                                </template>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- ======================================================= -->
        <!-- BARIS BAWAH SECTION 3: Archive Badge & Tombol Next >    -->
        <!-- ======================================================= -->
        <div 
            :class="inView3 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
            class="mt-3 flex flex-wrap items-center justify-center gap-4 transition-all duration-1000 delay-500 ease-[cubic-bezier(0.22,1,0.36,1)]"
        >
            <!-- Kapsul Archive Kiri -->
            <div 
                :class="nightMode ? 'bg-[#141715]/80 border-[#e6dec8]/25' : 'bg-stone-900/50 border-white/20'"
                class="flex items-center gap-3 rounded-full border pr-4 pl-1.5 py-1 backdrop-blur-md shadow-md transition-colors duration-500"
            >
                <img 
                    src="{{ asset('images/logo-buntu-pasang.png') }}" 
                    alt="Archive Buntu Pasang"
                    class="h-8 w-8 rounded-full object-cover border border-amber-300/60"
                >
                <div class="leading-tight text-[10px] sm:text-[11px] text-white/90">
                    <span class="block font-semibold">Archive by Official Portal</span>
                    <span class="block text-white/70">Wisata Buntu Pasang</span>
                </div>
            </div>

            <!-- Tombol Kapsul Next > -->
            <button 
                type="button"
                onclick="document.getElementById('section-4').scrollIntoView({ behavior: 'smooth' })"
                :class="nightMode 
                    ? 'border-[#e6dec8]/35 bg-[#181c18]/85 hover:bg-[#222823] shadow-[inset_0_1px_0_0_rgba(255,248,231,0.2),0_12px_30px_rgba(0,0,0,0.85)]' 
                    : 'border-white/80 bg-amber-700/40 hover:bg-amber-600/60 shadow-lg'"
                class="group flex items-center gap-3 rounded-full border pl-5 pr-1 py-1 text-xs sm:text-sm font-bold text-white backdrop-blur-md transition-all duration-500 hover:scale-105 cursor-pointer"
            >
                <span>MULAI RESERVASI</span>
                <span 
                    :class="nightMode ? 'bg-[#d97742] text-[#121513]' : 'bg-white text-stone-900'"
                    class="flex h-7 w-7 items-center justify-center rounded-full transition-colors duration-500"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            </button>
        </div>

    </div>
</section>
