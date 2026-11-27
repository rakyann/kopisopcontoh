<header
    class="fixed top-0 inset-x-0 z-40 transition-all duration-300"
    :class="scrolled ? 'bg-[#16120E]/92 backdrop-blur-md border-b border-[#FAF8F5]/10 py-3' : 'bg-gradient-to-b from-[#16120E]/80 to-transparent py-5'"
>
    <div class="max-w-7xl mx-auto px-5 sm:px-8 flex items-center justify-between gap-4">
        <!-- Brand Logo -->
        <a href="#top" class="flex items-center gap-2.5 group">
            <span class="w-2.5 h-2.5 bg-[#F5C736] transition-transform duration-300 group-hover:scale-125"></span>
            <span class="font-display text-2xl sm:text-3xl tracking-tight text-[#FAF8F5] uppercase">ARAHPULANG</span>
        </a>

        <!-- Center Navigation Links (Desktop) -->
        <nav class="hidden md:flex items-center gap-8 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#FAF8F5]/85">
            <a href="#cerita" class="hover:text-[#F5C736] transition-colors">Cerita</a>
            <a href="#menu" class="hover:text-[#F5C736] transition-colors">Menu</a>
            <a href="#ulasan" class="hover:text-[#F5C736] transition-colors">Ulasan</a>
            <a href="#lokasi" class="hover:text-[#F5C736] transition-colors">Ruang &amp; Lokasi</a>
        </nav>

        <!-- Right Actions: Cart Badge + Primary CTA -->
        <div class="flex items-center gap-3">
            <button
                type="button"
                @click="orderDrawerOpen = true"
                class="relative inline-flex items-center gap-2 px-3.5 py-2.5 border border-[#FAF8F5]/25 text-[#FAF8F5] hover:border-[#F5C736] hover:text-[#F5C736] transition-colors text-xs uppercase tracking-[0.1em] font-semibold cursor-pointer"
                aria-label="Buka daftar pesanan"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="square" stroke-linejoin="miter" d="M6 7h12l-1 13H7L6 7Zm3 0V5a3 3 0 0 1 6 0v2"/>
                </svg>
                <span class="hidden sm:inline">Pesanan</span>
                <span
                    x-text="cart.count"
                    class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[11px] font-bold bg-[#F5C736] text-[#181411]"
                ></span>
            </button>

            <a
                href="#katalog"
                class="hidden sm:inline-flex items-center gap-2 bg-[#F5C736] hover:bg-[#eab81f] text-[#181411] px-5 py-2.5 text-xs font-bold uppercase tracking-[0.12em] transition-colors"
            >
                <span>Lihat Menu</span>
                <span aria-hidden="true">&rarr;</span>
            </a>

            <!-- Mobile Drawer Toggle -->
            <button
                type="button"
                @click="mobileNavOpen = !mobileNavOpen"
                class="md:hidden inline-flex items-center justify-center w-10 h-10 border border-[#FAF8F5]/25 text-[#FAF8F5]"
                aria-label="Menu navigasi"
            >
                <svg x-show="!mobileNavOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="square" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
                <svg x-show="mobileNavOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="square" d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Panel -->
    <div
        x-show="mobileNavOpen"
        x-transition
        x-cloak
        class="md:hidden bg-[#16120E] border-t border-[#FAF8F5]/10 px-5 py-5 space-y-4"
    >
        <div class="flex flex-col gap-3 text-xs font-semibold uppercase tracking-[0.14em] text-[#FAF8F5]">
            <a @click="mobileNavOpen = false" href="#cerita" class="py-1.5 hover:text-[#F5C736]">Cerita</a>
            <a @click="mobileNavOpen = false" href="#menu" class="py-1.5 hover:text-[#F5C736]">Menu Signature</a>
            <a @click="mobileNavOpen = false" href="#katalog" class="py-1.5 hover:text-[#F5C736]">Katalog Lengkap</a>
            <a @click="mobileNavOpen = false" href="#ulasan" class="py-1.5 hover:text-[#F5C736]">Ulasan</a>
            <a @click="mobileNavOpen = false" href="#lokasi" class="py-1.5 hover:text-[#F5C736]">Ruang &amp; Lokasi</a>
        </div>
        <a
            @click="mobileNavOpen = false"
            href="#katalog"
            class="block text-center bg-[#F5C736] text-[#181411] py-3 text-xs font-bold uppercase tracking-[0.12em]"
        >
            Lihat Menu &rarr;
        </a>
    </div>
</header>
