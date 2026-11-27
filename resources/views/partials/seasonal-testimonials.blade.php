<!-- Section 4: Split Editorial — Seasonal & Community Events -->
<section class="grid grid-cols-1 lg:grid-cols-2 min-h-[620px]">
    <!-- Left 50%: Dusk Pastel Gradient Seasonal Highlight -->
    <div class="bg-dusk-pastel text-[#181411] px-6 sm:px-12 lg:px-16 py-16 sm:py-20 flex flex-col items-center justify-between text-center">
        <div class="space-y-3 max-w-md">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#181411]/70">
                03 / EDISI MUSIMAN ARAHPULANG
            </p>
            <h2 class="font-display text-4xl sm:text-5xl lg:text-[3.75rem] uppercase leading-[0.95]">
                {{ $seasonalMenu ? $seasonalMenu->name : 'COLD BREW JERUK LIMAU' }}
            </h2>
        </div>

        <div class="my-8 w-56 sm:w-64 aspect-[3/4] overflow-hidden border border-[#181411]/15 shadow-xl bg-[#221C17] group">
            <img
                src="{{ $seasonalMenu?->image ?? '/images/menu-cold-brew.jpg' }}"
                alt="{{ $seasonalMenu?->name ?? 'Menu Musiman Arahpulang' }}"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
            >
        </div>

        <div class="max-w-md space-y-5">
            <p class="text-sm sm:text-base text-[#181411]/80 leading-relaxed">
                {{ $seasonalMenu?->description ?? 'Cold brew 18 jam dari biji Flores Manggarai dengan soda tonik dingin dan aroma jeruk mandarin yang menyegarkan sore.' }}
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                @if ($seasonalMenu)
                    <button
                        type="button"
                        @click="addToCart({{ $seasonalMenu->id }})"
                        class="bg-[#181411] hover:bg-[#221C17] text-[#FAF8F5] px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] transition-colors cursor-pointer"
                    >
                        + Tambah ({{ $seasonalMenu->formatted_price }})
                    </button>
                @endif
                <a
                    href="#katalog"
                    class="border border-[#181411] hover:bg-[#181411] hover:text-[#FAF8F5] px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] transition-colors"
                >
                    Lihat Semua Menu
                </a>
            </div>
        </div>
    </div>

    <!-- Right 50%: Full-Height Acoustic & Slow Bar Session Photo -->
    <div class="relative min-h-[480px] lg:min-h-full overflow-hidden bg-[#16120E] flex items-end">
        <img
            src="/images/seasonal-event.jpg"
            alt="Friday Night Acoustic dan Slow Bar Session di Arahpulang"
            loading="lazy"
            class="absolute inset-0 w-full h-full object-cover"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-[#16120E] via-[#16120E]/35 to-transparent"></div>

        <div class="relative z-10 p-8 sm:p-12 lg:p-14 text-[#FAF8F5] max-w-xl">
            <span class="inline-block bg-[#E8F59C] text-[#181411] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] mb-4">
                SETIAP JUMAT &middot; 19:00 – 21:30 WIB
            </span>
            <h3 class="font-display text-4xl sm:text-5xl uppercase leading-[0.95] mb-3">
                SENJA AKUSTIK &amp; SESI SLOW BAR
            </h3>
            <p class="text-sm sm:text-base text-[#FAF8F5]/85 leading-relaxed mb-6">
                Nikmati kurasi tiga profil seduhan manual bersama gitar akustik hangat di ruang utama kami. Terbatas untuk 14 kursi slow bar.
            </p>
            <button
                type="button"
                @click="reserveWithArea('Slow Bar Counter')"
                class="inline-flex items-center gap-2 bg-[#F5C736] hover:bg-[#eab81f] text-[#181411] px-6 py-3.5 text-xs font-bold uppercase tracking-[0.14em] transition-colors cursor-pointer"
            >
                Ikut Sesi Ini &rarr;
            </button>
        </div>
    </div>
</section>

<!-- Section 5: Asymmetric Catalog Highlight (2x2 Pastry & Non-Coffee Grid) -->
<section class="bg-[#F7F5F0] text-[#181411] py-20 sm:py-28 border-b border-[#181411]/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Left Sticky Heading Column -->
            <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-6">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#181411]/65">
                    04 / PAIRING HANGAT
                </p>
                <h2 class="font-display text-4xl sm:text-6xl uppercase leading-[0.95]">
                    TEMAN SETIA DI SETIAP WAKTU
                </h2>
                <p class="text-sm sm:text-base text-[#181411]/75 leading-relaxed max-w-md">
                    Dari croissant mentega yang keluar dari oven tiap pagi hingga racikan teh matcha dan cokelat rempah hangat—setiap sajian dirancang untuk melengkapi waktu singgah Anda.
                </p>
                <div class="pt-2">
                    <a
                        href="#katalog"
                        class="inline-flex items-center gap-2 border border-[#181411] hover:bg-[#181411] hover:text-[#FAF8F5] px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] transition-colors"
                    >
                        Semua Menu &rarr;
                    </a>
                </div>
            </div>

            <!-- Right 2x2 Editorial Grid -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-10">
                @foreach ($highlightMenus as $item)
                    <article class="group">
                        <div class="relative aspect-square overflow-hidden bg-[#221C17] mb-4">
                            <img
                                src="{{ $item->image }}"
                                alt="{{ $item->name }}"
                                loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
                            >
                            <button
                                type="button"
                                @click="addToCart({{ $item->id }})"
                                class="absolute bottom-3 right-3 bg-[#F5C736] hover:bg-[#FAF8F5] text-[#181411] px-3.5 py-2 text-[11px] font-bold uppercase tracking-[0.1em] shadow-lg transition-colors cursor-pointer"
                            >
                                + Pesan
                            </button>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-display text-2xl uppercase leading-tight mb-1">
                                    <button type="button" @click="openMenuDetail('{{ $item->slug }}')" class="text-left hover:underline cursor-pointer">
                                        {{ $item->name }}
                                    </button>
                                </h3>
                                <p class="text-xs text-[#181411]/70">{{ $item->tasting_notes }}</p>
                            </div>
                            <span class="text-sm font-bold shrink-0">{{ $item->formatted_price }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Section 6: Atmosphere & Floating Review Cards -->
<section id="ulasan" class="relative bg-[#16120E] text-[#FAF8F5] py-24 sm:py-32 overflow-hidden">
    <img
        src="/images/atmosphere-wide.jpg"
        alt="Suasana meja kayu hangat Arahpulang Coffee di waktu senja"
        loading="lazy"
        class="absolute inset-0 w-full h-full object-cover opacity-55"
    >
    <div class="absolute inset-0 bg-gradient-to-b from-[#16120E]/85 via-[#16120E]/55 to-[#16120E]/90"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14 sm:mb-20">
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#F5C736] mb-3">
                05 / CATATAN TAMU
            </p>
            <h2 class="font-display text-4xl sm:text-6xl uppercase leading-[0.95]">
                KATA MEREKA YANG PERNAH SINGGAH
            </h2>
        </div>

        <!-- 3 Floating Editorial Cards with White, Dusk Pink, and Lime Note Accents -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach ($testimonials as $index => $review)
                @php
                    $cardClass = match ($review->accent_theme) {
                        'pink' => 'bg-[#F7D9E6] text-[#181411] md:-translate-y-5',
                        'lime' => 'bg-[#E8F59C] text-[#181411] md:translate-y-3',
                        default => 'bg-[#FAF8F5] text-[#181411]',
                    };
                @endphp
                <article class="{{ $cardClass }} p-7 sm:p-8 flex flex-col justify-between shadow-2xl border border-[#181411]/10 transition-transform duration-300 hover:-translate-y-1">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-6">
                            <div class="flex items-center gap-0.5 text-[#181411]" aria-label="Rating {{ $review->rating }} dari 5">
                                @for ($s = 0; $s < $review->rating; $s++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.51L10 14.11l-4.94 2.61.94-5.51-4-3.9 5.53-.8L10 1.5z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.14em] opacity-60">0{{ $index + 1 }}</span>
                        </div>

                        <blockquote class="text-sm sm:text-base leading-relaxed font-medium mb-8">
                            &ldquo;{{ $review->quote }}&rdquo;
                        </blockquote>
                    </div>

                    <div class="pt-5 border-t border-[#181411]/15 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-bold text-sm uppercase tracking-wide">{{ $review->author_name }}</p>
                            <p class="text-[11px] opacity-70">{{ $review->author_role }}</p>
                        </div>
                        @if ($review->photo)
                            <img
                                src="{{ $review->photo }}"
                                alt="Suasana pilihan {{ $review->author_name }}"
                                class="w-10 h-10 object-cover border border-[#181411]/15"
                            >
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
