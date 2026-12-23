<!-- =================================================================== -->
<!-- TOP NAVBAR PENGUNJUNG (EDITORIAL DAY / NIGHT CAMP MODE)             -->
<!-- Dilengkapi Fitur Pencarian Interaktif ke Seluruh Section (1 s/d 5)  -->
<!-- =================================================================== -->
<header 
    :class="pageLoaded ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-8'"
    class="fixed top-0 left-0 right-0 z-50 mx-auto max-w-[1400px] px-6 pt-6 sm:px-8 sm:pt-8 lg:px-10 lg:pt-8 transition-all duration-1000 delay-100 ease-[cubic-bezier(0.22,1,0.36,1)] pointer-events-none"
>
    <div class="flex flex-wrap items-center justify-between gap-4 pointer-events-auto">
        
        <!-- Tombol Kiri Atas: Capture the view -->
        <button 
            type="button"
            onclick="document.getElementById('section-4')?.scrollIntoView({ behavior: 'smooth' })"
            :class="nightMode 
                ? 'border-[#e6dec8]/25 bg-[#121513]/75 text-[#f4efe6] hover:bg-[#1a1f1b]/90 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_12px_30px_rgba(0,0,0,0.75)]' 
                : 'border-white/80 bg-white/15 text-white hover:bg-white/25 shadow-sm'"
            class="rounded-full border px-6 py-2.5 text-xs sm:text-sm font-medium backdrop-blur-md transition-all duration-500 cursor-pointer"
        >
            Capture the view
        </button>

        <!-- Grup Tengah & Kanan Atas -->
        <div class="flex flex-wrap items-center gap-4 sm:gap-6 lg:gap-8">
            
            <!-- =============================================================== -->
            <!-- TOGGLE SWITCH EDITORIAL (DAYLIGHT <-> DUSK CAMP)                -->
            <!-- Menggunakan Gambar Background yang Sama + Smoked Glass Rim      -->
            <!-- =============================================================== -->
            <button 
                type="button"
                @click="nightMode = !nightMode"
                :aria-pressed="nightMode.toString()"
                :title="nightMode ? 'Mode Malam (Dusk Camp) Aktif — Klik untuk Mode Siang' : 'Mode Siang (Daylight) Aktif — Klik untuk Mode Malam'"
                :class="nightMode 
                    ? 'border-[#e6dec8]/35 shadow-[inset_0_1px_1px_rgba(255,248,231,0.22),0_10px_28px_rgba(0,0,0,0.85)]' 
                    : 'border-white/85 shadow-[0_8px_24px_rgba(0,0,0,0.25)]'"
                class="group relative flex h-10 w-24 items-center overflow-hidden rounded-full border p-1 backdrop-blur-md transition-all duration-500 cursor-pointer select-none"
            >
                <!-- Gambar Background di Dalam Kapsul Toggle (Sama Persis dengan Background Utama) -->
                <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden rounded-full">
                    <img 
                        src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=400&q=80"
                        alt="Toggle Background"
                        :class="nightMode 
                            ? 'brightness-[0.45] contrast-[1.15] saturate-[0.78] sepia-[0.12] scale-105' 
                            : 'brightness-105 contrast-100 saturate-105 scale-100'"
                        class="h-full w-full object-cover object-center transition-all duration-700 ease-out"
                    >
                    <!-- Gradasi Smoked Obsidian & Warm Campfire Ember di Dalam Track -->
                    <div 
                        :class="nightMode 
                            ? 'bg-gradient-to-r from-[#0e1210]/85 via-[#181512]/60 to-[#c86d3b]/35' 
                            : 'bg-gradient-to-r from-sky-500/25 via-transparent to-white/20'"
                        class="absolute inset-0 transition-all duration-700"
                    ></div>
                </div>

                <!-- Label Editorial Micro-Typography di Dalam Track -->
                <span 
                    :class="nightMode ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-2'"
                    class="pointer-events-none absolute right-2.5 z-10 flex items-center gap-1 font-mono text-[8.5px] font-bold uppercase tracking-[0.18em] text-[#f0dcc2] drop-shadow transition-all duration-500"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-[#e07a47] shadow-[0_0_8px_#e07a47]"></span>
                    <span>DUSK</span>
                </span>

                <span 
                    :class="nightMode ? 'opacity-0 -translate-x-2' : 'opacity-100 translate-x-0'"
                    class="pointer-events-none absolute left-3 z-10 font-mono text-[8.5px] font-bold uppercase tracking-[0.18em] text-white drop-shadow transition-all duration-500"
                >
                    DAY
                </span>

                <!-- Lingkaran Knob Penggeser (Tactile Analog Dial Thumb) -->
                <span 
                    :class="nightMode 
                        ? 'translate-x-0 bg-[#181b18] text-[#f3d5b5] border border-[#e6dec8]/45 shadow-[inset_0_1px_0_rgba(255,255,255,0.25),0_4px_12px_rgba(0,0,0,0.9)]' 
                        : 'translate-x-14 bg-white text-slate-800 border border-white shadow-md'"
                    class="relative z-20 flex h-7 w-7 items-center justify-center rounded-full transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105"
                >
                    <svg 
                        :class="nightMode ? 'rotate-180 text-[#e2955a]' : 'rotate-0 text-slate-800'"
                        class="h-3.5 w-3.5 transition-transform duration-500" 
                        xmlns="http://www.w3.org/2000/svg" 
                        fill="none" 
                        viewBox="0 0 24 24" 
                        stroke-width="2.5" 
                        stroke="currentColor"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            </button>

            <!-- =============================================================== -->
            <!-- SEARCH BAR INTERAKTIF KE SELURUH SECTION (SECTION 1 S/D 5)      -->
            <!-- =============================================================== -->
            <div 
                x-data="{
                    searchOpen: false,
                    highlightedIndex: 0,
                    isListening: false,
                    catalog: [
                        {
                            id: 'sec1-hero',
                            sectionId: 'destinations',
                            badge: 'Section 1 • Beranda',
                            title: 'Objek Wisata Buntu Pasang & Video Sinematik',
                            desc: 'Panorama pegunungan Buntu Pasang, Batu Sitanduk, Kec. Walenrang, Kabupaten Luwu, Sulawesi Selatan, video sinematik & The Journey.',
                            keywords: 'beranda home awal utama objek wisata buntu pasang batu sitanduk walenrang luwu sulawesi selatan video sinematik the journey explore now story'
                        },
                        {
                            id: 'sec2-majestic',
                            sectionId: 'section-2',
                            badge: 'Section 2 • Panorama',
                            title: 'The Majestic Buntu Pasang & Sabana Lautan Awan',
                            desc: 'Hamparan sabana perbukitan, lautan awan pegunungan Walenrang, Buntu from Walenrang, Play with Nature.',
                            keywords: 'section 2 the majestic buntu pasang panorama sabana lautan awan batu sitanduk walenrang luwu play with nature baterai battery 84 shot on phone view'
                        },
                        {
                            id: 'sec2-registrasi',
                            sectionId: 'section-2',
                            action: 'registration',
                            badge: 'Section 2 • Tiket & Pembayaran',
                            title: 'Daftar / Registrasi Kunjungan (QRIS & Transfer Bank)',
                            desc: 'Pendaftaran tiket pengunjung individu (Rp 20.000) & rombongan (Rp 16.250) via QRIS atau Rekening BRI, BNI, Mandiri, Sulselbar.',
                            keywords: 'daftar registrasi reservasi tiket kunjungan bayar pembayaran harga biaya qris transfer rekening bank bri bni mandiri sulselbar individu rombongan booking'
                        },
                        {
                            id: 'sec2-promo',
                            sectionId: 'section-2',
                            action: 'snk',
                            badge: 'Section 2 • Promo & S&K',
                            title: 'Promo Diskon Tiket & Syarat Ketentuan (About Journey)',
                            desc: 'Informasi diskon tiket Single 20%, Group/Rombongan 35%, beserta syarat & ketentuan klaim.',
                            keywords: 'promo diskon potongan harga syarat ketentuan snk about journey voucher single group keluarga'
                        },
                        {
                            id: 'sec3-sekilas',
                            sectionId: 'section-3',
                            badge: 'Section 3 • Info Wisata',
                            title: 'Sekilas Buntu Pasang & Camping Ground Pegunungan',
                            desc: 'Penjelasan singkat pesona wisata alam Buntu Pasang, flora hutan berkabut & area berkemah yang sejuk di Batu Sitanduk, Walenrang.',
                            keywords: 'section 3 sekilas info penjelasan tentang buntu pasang batu sitanduk walenrang camping ground kemah tenda hutan flora kabut pagi sejarah'
                        },
                        {
                            id: 'sec3-berita',
                            sectionId: 'section-3',
                            badge: 'Section 3 • Artikel Berita',
                            title: 'Berita & Artikel Portal Tribunnews Buntu Pasang',
                            desc: 'Liputan media tentang Buntu Pasang Palopo sebagai destinasi wisata baru dengan panorama kota dari ketinggian.',
                            keywords: 'berita artikel media tribunnews viral koran liputan informasi terbaru portal'
                        },
                        {
                            id: 'sec4-galeri',
                            sectionId: 'section-4',
                            badge: 'Section 4 • Galeri 3D',
                            title: 'Galeri Perjalanan Pengunjung (3D Carousel Foto)',
                            desc: 'Koleksi foto kenangan pengunjung: Rombongan Sahabat Palopo, Trekking Luwu Raya, Camping Keluarga & Sunrise Hunting.',
                            keywords: 'section 4 galeri foto gambar dokumentasi perjalanan singkat pengunjung pendaki komunitas trekking sunrise golden hour night camp semua foto'
                        },
                        {
                            id: 'sec4-upload',
                            sectionId: 'section-4',
                            badge: 'Section 4 • Kirim Foto',
                            title: 'Ingin Foto Anda Terpajang? Hubungi Admin Galeri',
                            desc: 'Kirimkan foto kunjungan terbaik Anda ke WhatsApp Admin agar ditampilkan di galeri resmi website Buntu Pasang.',
                            keywords: 'upload unggah kirim foto pajang terpajang galeri hubungi wa whatsapp admin'
                        },
                        {
                            id: 'sec5-map',
                            sectionId: 'section-5',
                            badge: 'Section 5 • Peta Lokasi',
                            title: 'Lokasi Map & Petunjuk Arah Google Maps Buntu Pasang',
                            desc: 'Peta interaktif Buntu Pasang, Batu Sitanduk, Kec. Walenrang, Kabupaten Luwu, Sulawesi Selatan beserta rute perjalanan.',
                            keywords: 'section 5 lokasi map peta alamat arah rute jalan google maps buntu pasang batu sitanduk batusitanduk kecamatan walenrang kabupaten luwu sulawesi selatan mt mountain'
                        },
                        {
                            id: 'sec5-cuaca',
                            sectionId: 'section-5',
                            badge: 'Section 5 • Cuaca & Ulasan',
                            title: 'Informasi Cuaca (21° / 17°) & Rating Ulasan 4,8 ★',
                            desc: 'Kondisi cuaca sejuk berkabut / malam kemah di Buntu Pasang, Batu Sitanduk, Walenrang serta ulasan destinasi favorit.',
                            keywords: 'cuaca suhu derajat dingin sejuk kabut bintang ulasan review rating bintang 4,8 testimoni'
                        },
                        {
                            id: 'sec5-kontak',
                            sectionId: 'section-5',
                            badge: 'Section 5 • Kontak & Sosmed',
                            title: 'Kontak WhatsApp Admin (0823-4306-8067) & Sosial Media',
                            desc: 'Hubungi WA Admin resmi atau kunjungi Instagram, TikTok (@buntupasangpalopo.official.ks), dan Facebook.',
                            keywords: 'kontak nomor telepon hp wa whatsapp admin 082343068067 0823-4306-8067 sosial media sosmed instagram ig tiktok facebook fb chat'
                        },
                        {
                            id: 'sec5-fasilitas',
                            sectionId: 'section-5',
                            badge: 'Section 5 • Footer & Fasilitas',
                            title: 'Fasilitas Umum & Jam Operasional Buntu Pasang',
                            desc: 'Jam kunjungan 07.00–18.00 WITA, Camping 24 Jam, Cafe & Gazebo, Musholla, Toilet Bersih, Parkir Mobil & Motor.',
                            keywords: 'footer fasilitas umum jam buka tutup operasional cafe kopi gazebo musholla masjid toilet wc parkir mobil motor tenda sewa'
                        }
                    ],
                    get filteredResults() {
                        const raw = (this.searchQuery || '').trim().toLowerCase();
                        if (!raw || raw === 'search...') {
                            return this.catalog;
                        }
                        const tokens = raw.split(/\s+/).filter(Boolean);
                        const matched = this.catalog.filter(item => {
                            const haystack = (item.title + ' ' + item.desc + ' ' + item.keywords + ' ' + item.badge).toLowerCase();
                            return tokens.every(t => haystack.includes(t));
                        });

                        if (matched.length > 0) {
                            return matched;
                        }

                        const domSections = [
                            { id: 'destinations', badge: 'Section 1 • Beranda', name: 'Section 1: Beranda Utama Buntu Pasang' },
                            { id: 'section-2', badge: 'Section 2 • Panorama', name: 'Section 2: The Majestic Buntu Pasang' },
                            { id: 'section-3', badge: 'Section 3 • Sekilas & Berita', name: 'Section 3: Sekilas Buntu Pasang & Berita' },
                            { id: 'section-4', badge: 'Section 4 • Galeri Pengunjung', name: 'Section 4: Galeri Foto Perjalanan Pengunjung' },
                            { id: 'section-5', badge: 'Section 5 • Lokasi & Kontak', name: 'Section 5: Lokasi Map, Kontak & Footer' },
                        ];

                        const domMatches = [];
                        for (const sec of domSections) {
                            const el = document.getElementById(sec.id);
                            if (el && el.innerText && el.innerText.toLowerCase().includes(raw)) {
                                const text = el.innerText.replace(/\s+/g, ' ').trim();
                                const idx = text.toLowerCase().indexOf(raw);
                                const start = Math.max(0, idx - 35);
                                const snippet = (start > 0 ? '...' : '') + text.substring(start, idx + raw.length + 55) + '...';
                                domMatches.push({
                                    id: 'dom-' + sec.id,
                                    sectionId: sec.id,
                                    badge: sec.badge,
                                    title: sec.name,
                                    desc: 'Ditemukan teks: &quot;' + snippet + '&quot;'
                                });
                            }
                        }
                        return domMatches;
                    },
                    selectResult(item) {
                        if (!item) return;
                        this.searchOpen = false;
                        const target = document.getElementById(item.sectionId);
                        if (target) {
                            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                        if (item.action === 'registration' && typeof $wire !== 'undefined') {
                            setTimeout(() => $wire.openRegistrationModal(), 450);
                        } else if (item.action === 'snk' && typeof $wire !== 'undefined') {
                            setTimeout(() => $wire.openSnkModal(), 450);
                        }
                    },
                    submitSearch() {
                        const results = this.filteredResults;
                        if (results.length > 0) {
                            const index = Math.min(this.highlightedIndex, results.length - 1);
                            this.selectResult(results[Math.max(0, index)]);
                        }
                    },
                    moveHighlight(step) {
                        const len = this.filteredResults.length;
                        if (len === 0) return;
                        this.searchOpen = true;
                        this.highlightedIndex = (this.highlightedIndex + step + len) % len;
                    },
                    startVoiceSearch() {
                        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                        if (!SpeechRecognition) {
                            this.$refs.searchInput.focus();
                            this.searchOpen = true;
                            return;
                        }
                        const recognition = new SpeechRecognition();
                        recognition.lang = 'id-ID';
                        this.isListening = true;
                        recognition.onresult = (event) => {
                            const transcript = event.results[0][0].transcript;
                            this.searchQuery = transcript;
                            this.highlightedIndex = 0;
                            this.searchOpen = true;
                            this.isListening = false;
                        };
                        recognition.onerror = () => { this.isListening = false; };
                        recognition.onend = () => { this.isListening = false; };
                        recognition.start();
                    }
                }"
                @click.outside="searchOpen = false"
                @keydown.escape.window="searchOpen = false"
                class="relative w-64 sm:w-80 lg:w-96"
            >
                <!-- Kapsul Input Search -->
                <div 
                    :class="[
                        nightMode 
                            ? 'border-[#e6dec8]/25 bg-[#121513]/75 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_12px_30px_rgba(0,0,0,0.75)]' 
                            : 'border-white/80 bg-white/15 shadow-sm',
                        searchOpen ? (nightMode ? 'ring-1 ring-[#e2955a]/60' : 'ring-2 ring-white/50') : ''
                    ]"
                    class="flex w-full items-center justify-between rounded-full border px-4 py-2 backdrop-blur-md transition-all duration-300"
                >
                    <div class="flex items-center gap-2.5 w-full">
                        <!-- Tombol Klik Ikon Search -->
                        <button 
                            type="button"
                            @click="submitSearch()"
                            title="Cari di seluruh section"
                            :class="nightMode ? 'text-[#e2955a] hover:text-[#f4efe6]' : 'text-white hover:text-amber-200'"
                            class="transition cursor-pointer shrink-0"
                        >
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </button>

                        <input 
                            x-ref="searchInput"
                            type="text" 
                            x-model="searchQuery"
                            @focus="searchOpen = true; highlightedIndex = 0"
                            @input="searchOpen = true; highlightedIndex = 0"
                            @keydown.down.prevent="moveHighlight(1)"
                            @keydown.up.prevent="moveHighlight(-1)"
                            @keydown.enter.prevent="submitSearch()"
                            placeholder="Cari section, lokasi, foto, tiket..."
                            :class="nightMode ? 'text-[#f4efe6] placeholder-[#b8b2a6]/75' : 'text-white placeholder-white/75'"
                            class="w-full bg-transparent text-xs sm:text-sm font-medium focus:outline-none"
                        >
                    </div>

                    <div class="flex items-center gap-1.5 pl-2">
                        <!-- Tombol Hapus (Reset) Kata Kunci -->
                        <button 
                            type="button"
                            x-show="searchQuery && searchQuery.length > 0"
                            style="display: none;"
                            @click="searchQuery = ''; $refs.searchInput.focus(); searchOpen = true"
                            title="Bersihkan pencarian"
                            class="flex h-5 w-5 items-center justify-center rounded-full bg-white/15 hover:bg-rose-500 text-white transition cursor-pointer"
                        >
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <!-- Ikon Mikrofon (Voice Search Bahasa Indonesia) -->
                        <button 
                            type="button" 
                            @click="startVoiceSearch()"
                            :title="isListening ? 'Mendengarkan suara...' : 'Cari dengan suara'"
                            :class="isListening ? 'text-rose-400 animate-pulse scale-110' : (nightMode ? 'text-[#d6cbb9] hover:text-[#e2955a]' : 'text-white/90 hover:text-white')"
                            class="cursor-pointer transition"
                        >
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M8.25 4.5a3.75 3.75 0 1 1 7.5 0v8.25a3.75 3.75 0 1 1-7.5 0V4.5Z" />
                                <path d="M6 10.5a.75.75 0 0 1 .75.75v1.5a5.25 5.25 0 1 0 10.5 0v-1.5a.75.75 0 0 1 1.5 0v1.5a6.751 6.751 0 0 1-6 6.709v2.291h3a.75.75 0 0 1 0 1.5h-7.5a.75.75 0 0 1 0-1.5h3v-2.291a6.751 6.751 0 0 1-6-6.709v-1.5A.75.75 0 0 1 6 10.5Z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Dropdown Hasil Pencarian Seluruh Section -->
                <div 
                    x-show="searchOpen"
                    style="display: none;"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
                    :class="nightMode 
                        ? 'border-[#e6dec8]/25 bg-[#121513]/95 text-[#f4efe6] shadow-[inset_0_1px_0_0_rgba(255,248,231,0.15),0_25px_60px_rgba(0,0,0,0.95)]' 
                        : 'border-white/40 bg-stone-900/90 text-white shadow-[0_20px_50px_rgba(0,0,0,0.75)]'"
                    class="absolute left-0 right-0 top-12 z-50 overflow-hidden rounded-2xl border backdrop-blur-2xl"
                >
                    <!-- Header Dropdown Pencarian -->
                    <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-[#e2955a]">
                        <span x-text="searchQuery.trim() ? `Hasil Pencarian (${filteredResults.length})` : 'Jelajahi Seluruh Section (1 – 5)'"></span>
                        <span class="text-white/50 font-normal">Enter ↵</span>
                    </div>

                    <!-- Daftar Hasil Pencarian -->
                    <div class="max-h-72 overflow-y-auto divide-y divide-white/10">
                        <template x-for="(item, idx) in filteredResults" :key="item.id">
                            <button
                                type="button"
                                @click="selectResult(item)"
                                @mouseenter="highlightedIndex = idx"
                                :class="highlightedIndex === idx 
                                    ? (nightMode ? 'bg-[#222723]' : 'bg-white/20') 
                                    : 'hover:bg-white/10'"
                                class="flex w-full items-start justify-between gap-3 px-4 py-2.5 text-left transition cursor-pointer"
                            >
                                <div class="space-y-0.5 pr-2">
                                    <span 
                                        :class="nightMode ? 'bg-[#c86d3b]/20 text-[#e9a974] border-[#e2955a]/35' : 'bg-amber-400/20 text-amber-300 border-amber-300/30'"
                                        class="inline-block rounded-full border px-2 py-0.2 text-[9px] font-extrabold uppercase tracking-wider"
                                        x-text="item.badge"
                                    ></span>
                                    <p class="text-xs sm:text-sm font-bold text-white leading-snug" x-text="item.title"></p>
                                    <p class="text-[11px] text-white/70 line-clamp-2 leading-relaxed" x-html="item.desc"></p>
                                </div>

                                <span class="mt-2 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10 text-white">
                                    <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </span>
                            </button>
                        </template>

                        <!-- Pesan Jika Kata Kunci Tidak Ditemukan -->
                        <div 
                            x-show="filteredResults.length === 0"
                            class="px-4 py-6 text-center space-y-1.5"
                        >
                            <p class="text-xs font-bold text-white">
                                Tidak ditemukan bagian untuk &ldquo;<span class="text-[#e2955a]" x-text="searchQuery"></span>&rdquo;
                            </p>
                            <p class="text-[11px] text-white/65">
                                Coba kata kunci seperti: <em>sabana, tiket, qris, berita, galeri, peta, cuaca, wa, camping</em>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Cek E-Tiket / Ambil Ulang QR Saya -->
            <button 
                type="button"
                wire:click="openTicketLookupModal"
                :class="nightMode 
                    ? 'border-[#e6dec8]/35 bg-[#121513]/85 text-[#f4efe6] hover:bg-[#1d221e]' 
                    : 'border-white/80 bg-black/35 text-white hover:bg-black/50'"
                class="flex items-center gap-2 rounded-full border px-4 py-2 text-xs sm:text-sm font-semibold backdrop-blur-md transition-all duration-500 hover:scale-105 cursor-pointer"
            >
                <svg class="h-4 w-4 text-emerald-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                </svg>
                <span>Cek E-Tiket / QR</span>
            </button>

            <!-- Tombol Kanan Atas: Mulai Reservasi Kunjungan -->
            <button 
                type="button"
                wire:click="openRegistrationModal"
                :class="nightMode 
                    ? 'bg-[#171b18]/90 text-[#f4efe6] border border-[#e6dec8]/35 shadow-[inset_0_1px_0_0_rgba(255,248,231,0.22),0_12px_30px_rgba(0,0,0,0.85)] hover:bg-[#222823]' 
                    : 'bg-white text-slate-900 border border-transparent shadow-lg'"
                class="flex items-center gap-3 rounded-full pl-2 pr-5 py-1.5 text-xs sm:text-sm font-bold transition-all duration-500 hover:scale-105 cursor-pointer"
            >
                <span 
                    :class="nightMode 
                        ? 'bg-[#d97742] text-[#111311] shadow-[0_0_14px_rgba(217,119,66,0.45)]' 
                        : 'bg-slate-950 text-white'"
                    class="flex h-7 w-7 items-center justify-center rounded-full transition-colors duration-500"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </span>
                <span>Mulai Reservasi Kunjungan</span>
            </button>
        </div>
    </div>
</header>
