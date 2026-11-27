<section id="cerita" class="bg-[#F7F5F0] text-[#181411] pt-20 sm:pt-28 pb-16 sm:pb-24 border-b border-[#181411]/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <!-- Asymmetric 2-Column Brand Story Split (40% / 60%) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start mb-16 sm:mb-20">
            <div class="lg:col-span-5 space-y-6">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-[1px] bg-[#181411]"></span>
                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#181411]/75">
                        01 / TENTANG ARAHPULANG
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-2 border-t border-[#181411]/15 max-w-sm">
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.12em] text-[#181411]/60 mb-1">Asal Biji</p>
                        <p class="text-sm font-semibold">Gayo, Flores &amp; Toraja</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.12em] text-[#181411]/60 mb-1">Ruang Singgah</p>
                        <p class="text-sm font-semibold">Slow Bar &amp; Teras Teduh</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <h2 class="font-display text-4xl sm:text-6xl lg:text-[4.25rem] uppercase leading-[0.96] tracking-tight mb-6">
                    TEMPAT MENEPI SEJENAK DARI RIUH KOTA
                </h2>

                <div class="space-y-4 text-sm sm:text-base text-[#181411]/80 leading-relaxed max-w-2xl mb-8">
                    <p>
                        Kami menamai ruang ini <strong class="font-semibold text-[#181411]">Arahpulang</strong> karena setiap hari selalu butuh satu titik singgah—tempat di mana langkah melambat, suara musik mengalun pelan, dan secangkir kopi diseduh tanpa tergesa-gesa.
                    </p>
                    <p>
                        Bekerja sama langsung dengan penyangrai mikro dan petani lokal dari dataran tinggi Nusantara, kami menghadirkan cangkir yang jujur pada karakternya, ditemani roti hangat dari dapur sendiri.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <button
                        type="button"
                        @click="storyModalOpen = true"
                        class="inline-flex items-center gap-2 border border-[#181411] hover:bg-[#181411] hover:text-[#FAF8F5] px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] transition-colors cursor-pointer"
                    >
                        Tentang Arahpulang
                    </button>
                    <a
                        href="#lokasi"
                        class="text-xs font-semibold uppercase tracking-[0.12em] underline underline-offset-4 hover:text-[#181411]/70"
                    >
                        Lihat Suasana &amp; Lokasi &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Horizontal Photo Strip (5 Portrait Editorial Photos, Tight 8px Gap) -->
        <div class="flex lg:grid lg:grid-cols-5 gap-2 overflow-x-auto no-scrollbar pb-2 lg:pb-0 snap-x snap-mandatory">
            @foreach ($galleryPhotos as $photo)
                <figure class="group relative shrink-0 w-[68vw] sm:w-[42vw] lg:w-auto aspect-[4/5] overflow-hidden bg-[#221C17] snap-start">
                    <img
                        src="{{ $photo['src'] }}"
                        alt="{{ $photo['caption'] }}"
                        loading="lazy"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
                    >
                    <figcaption class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-[#16120E]/85 via-[#16120E]/35 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <p class="text-[11px] leading-snug text-[#FAF8F5]">{{ $photo['caption'] }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>

    <!-- Story Philosophy Modal -->
    <div
        x-show="storyModalOpen"
        x-transition.opacity
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#16120E]/75 backdrop-blur-sm"
        @click.self="storyModalOpen = false"
    >
        <div class="bg-[#F7F5F0] text-[#181411] max-w-xl w-full p-7 sm:p-10 border border-[#181411]/15 shadow-2xl relative">
            <button
                type="button"
                @click="storyModalOpen = false"
                class="absolute top-5 right-5 w-9 h-9 border border-[#181411]/20 flex items-center justify-center hover:bg-[#181411] hover:text-[#FAF8F5] transition-colors cursor-pointer"
                aria-label="Tutup cerita"
            >
                &times;
            </button>
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#181411]/60 mb-3">FILOSOFI KAMI</p>
            <h3 class="font-display text-3xl sm:text-4xl uppercase mb-4">KISAH DI BALIK SETIAP CANGKIR ARAHPULANG</h3>
            <div class="space-y-3 text-sm text-[#181411]/80 leading-relaxed mb-6">
                <p>
                    Berawal dari meja kayu kecil dan satu mesin espresso dua grup di Kemang Timur, Arahpulang lahir sebagai ruang temu bagi pekerja lepas, penikmat seduhan manual, dan siapa pun yang ingin menata napas di penghujung hari.
                </p>
                <p>
                    Setiap minggu kami merotasi biji single origin musiman di Slow Bar Counter—memungkinkan Anda berdiskusi langsung dengan barista mengenai profil sangrai, rasio seduhan, hingga catatan rasa buah dan bunga khas tanah air.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a
                    href="#reservasi"
                    @click="storyModalOpen = false"
                    class="bg-[#F5C736] text-[#181411] px-5 py-3 text-xs font-bold uppercase tracking-[0.12em]"
                >
                    Pesan Meja Sekarang
                </a>
                <button
                    type="button"
                    @click="storyModalOpen = false"
                    class="border border-[#181411] px-5 py-3 text-xs font-bold uppercase tracking-[0.12em] cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</section>
