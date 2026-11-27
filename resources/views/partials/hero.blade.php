<section id="top" class="relative min-h-[92vh] flex items-end sm:items-center justify-center bg-[#16120E] overflow-hidden pt-24 pb-16 sm:py-28">
    <!-- Full-Bleed Editorial Photo -->
    <img
        src="/images/hero-espresso.jpg"
        alt="Ekstraksi espresso hangat di bar kopi Arahpulang"
        class="absolute inset-0 w-full h-full object-cover object-center scale-[1.02]"
    >

    <!-- Deep Espresso Scrim -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#16120E]/65 via-[#16120E]/50 to-[#16120E]"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-5 sm:px-8 text-center">
        <!-- Micro-label + Live Open Status -->
        <div class="inline-flex flex-wrap items-center justify-center gap-3 mb-6">
            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#FAF8F5]/85">
                SELAMAT DATANG DI ARAHPULANG &middot; KEMANG
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] {{ $storeInfo['is_open'] ? 'bg-[#E8F59C] text-[#181411]' : 'bg-[#221C17] text-[#FAF8F5] border border-[#FAF8F5]/20' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $storeInfo['is_open'] ? 'bg-[#181411]' : 'bg-[#F5C736]' }}"></span>
                {{ $storeInfo['is_open'] ? 'Buka Sekarang · '.$storeInfo['today_hours'] : 'Tutup · Buka Pukul 08:00 WIB' }}
            </span>
        </div>

        <!-- Condensed Uppercase Headline -->
        <h1 class="font-display text-[3.4rem] sm:text-7xl md:text-[6.2rem] lg:text-[7.5rem] text-[#FAF8F5] uppercase tracking-[-0.015em] leading-[0.94] mb-6">
            AROMA YANG<br>MENGAJAK PULANG
        </h1>

        <p class="max-w-xl mx-auto text-sm sm:text-base md:text-lg text-[#FAF8F5]/85 leading-relaxed mb-9 font-normal">
            Seduhan Arabika Nusantara, ruang kayu berlapis cahaya senja, dan jeda yang hangat sebelum Anda kembali melangkah pulang.
        </p>

        <!-- Primary & Secondary CTA -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5">
            <a
                href="#reservasi"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#FAF8F5] hover:bg-[#F5C736] text-[#181411] px-7 py-3.5 text-xs font-bold uppercase tracking-[0.14em] transition-colors"
            >
                Reservasi Meja
            </a>
            <a
                href="#menu"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border border-[#FAF8F5]/40 hover:border-[#FAF8F5] hover:bg-[#FAF8F5]/10 text-[#FAF8F5] px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.14em] transition-colors"
            >
                Jelajahi Racikan &rarr;
            </a>
        </div>
    </div>
</section>
