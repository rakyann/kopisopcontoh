<section id="menu" class="bg-[#16120E] text-[#FAF8F5] py-20 sm:py-28">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <!-- Centered Header (Signature Showcase) -->
        <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-16">
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#F5C736] mb-3">
                02 / PILIHAN BARISTA
            </p>
            <h2 class="font-display text-4xl sm:text-6xl lg:text-[4.5rem] uppercase leading-[0.95] mb-5">
                RACIKAN YANG MEMBUAT RINDU
            </h2>
            <p class="text-sm sm:text-base text-[#FAF8F5]/75 leading-relaxed">
                Empat sajian andalan yang paling sering menemani obrolan senja di Arahpulang—diracik dari biji pilihan dan gula aren organik.
            </p>
        </div>

        <!-- 4-Column Signature Editorial Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-24">
            @foreach ($signatureMenus as $item)
                <article class="group relative bg-[#221C17] border border-[#FAF8F5]/10 overflow-hidden flex flex-col justify-between">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img
                            src="{{ $item->image }}"
                            alt="{{ $item->name }}"
                            loading="lazy"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#16120E] via-[#16120E]/20 to-[#16120E]/75"></div>

                        <!-- Top-Left Name & Tag -->
                        <div class="absolute top-4 left-4 right-4 flex items-start justify-between gap-2">
                            <div>
                                <span class="inline-block text-[10px] font-bold uppercase tracking-[0.14em] text-[#F5C736] mb-1">
                                    {{ $item->category?->name ?? 'Signature' }}
                                </span>
                                <h3 class="font-display text-2xl sm:text-[1.7rem] uppercase leading-[1.0] text-[#FAF8F5]">
                                    {{ $item->name }}
                                </h3>
                            </div>
                        </div>

                        <!-- Bottom-Left Price & Notes + Bottom-Right Action -->
                        <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[11px] text-[#FAF8F5]/75 line-clamp-2 mb-1.5">
                                    {{ $item->tasting_notes }}
                                </p>
                                <p class="text-base font-bold text-[#FAF8F5] tracking-tight">
                                    {{ $item->formatted_price }}
                                </p>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button
                                    type="button"
                                    @click="openMenuDetail('{{ $item->slug }}')"
                                    class="w-9 h-9 border border-[#FAF8F5]/30 bg-[#16120E]/70 hover:bg-[#FAF8F5] hover:text-[#181411] text-[#FAF8F5] flex items-center justify-center transition-colors cursor-pointer"
                                    title="Lihat catatan rasa"
                                    aria-label="Detail {{ $item->name }}"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="square" d="M7 17L17 7M9 7h8v8"/>
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    @click="addToCart({{ $item->id }})"
                                    class="h-9 px-3 bg-[#F5C736] hover:bg-[#eab81f] text-[#181411] text-xs font-bold uppercase tracking-[0.1em] transition-colors cursor-pointer"
                                >
                                    + Pesan
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Interactive Full Menu Catalog & Category Filter -->
        <div id="katalog" class="pt-16 border-t border-[#FAF8F5]/15">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#F5C736] mb-2">
                        KATALOG LENGKAP &amp; CATATAN RASA
                    </p>
                    <h3 class="font-display text-3xl sm:text-5xl uppercase leading-[0.96]">
                        PILIH SEDUHAN SESUAI SUASANA HATI
                    </h3>
                </div>

                <!-- Search Input -->
                <div class="w-full lg:w-80">
                    <label for="menu-search" class="sr-only">Cari menu atau catatan rasa</label>
                    <div class="relative">
                        <input
                            id="menu-search"
                            type="search"
                            x-model="searchQuery"
                            placeholder="Cari menu, gula aren, matcha..."
                            class="w-full bg-[#221C17] border border-[#FAF8F5]/20 focus:border-[#F5C736] focus:outline-none text-sm text-[#FAF8F5] placeholder-[#FAF8F5]/45 px-4 py-3 pr-10"
                        >
                        <svg class="w-4 h-4 text-[#FAF8F5]/50 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Category Filter Pills -->
            <div class="flex flex-wrap items-center gap-2 mb-10" role="tablist" aria-label="Filter kategori menu">
                <button
                    type="button"
                    @click="filterByCategory('semua')"
                    :class="activeCategory === 'semua' ? 'bg-[#F5C736] text-[#181411] border-[#F5C736]' : 'bg-transparent text-[#FAF8F5]/80 border-[#FAF8F5]/25 hover:border-[#FAF8F5]'"
                    class="px-4 py-2.5 border text-xs font-bold uppercase tracking-[0.12em] transition-colors cursor-pointer"
                >
                    Semua
                </button>
                @foreach ($categories as $category)
                    <button
                        type="button"
                        @click="filterByCategory('{{ $category->slug }}')"
                        :class="activeCategory === '{{ $category->slug }}' ? 'bg-[#F5C736] text-[#181411] border-[#F5C736]' : 'bg-transparent text-[#FAF8F5]/80 border-[#FAF8F5]/25 hover:border-[#FAF8F5]'"
                        class="px-4 py-2.5 border text-xs font-bold uppercase tracking-[0.12em] transition-colors cursor-pointer"
                    >
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <!-- Dynamic Menu Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <template x-for="item in filteredMenus" :key="item.id">
                    <div class="group bg-[#221C17] border border-[#FAF8F5]/10 hover:border-[#F5C736]/50 transition-colors p-4 flex gap-4 items-stretch">
                        <button
                            type="button"
                            @click="openMenuDetail(item)"
                            class="w-24 sm:w-28 aspect-[3/4] shrink-0 overflow-hidden bg-[#16120E] cursor-pointer"
                        >
                            <img
                                :src="item.image"
                                :alt="item.name"
                                loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.05]"
                            >
                        </button>

                        <div class="flex-1 min-w-0 flex flex-col justify-between">
                            <div>
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#F5C736]" x-text="item.category_name"></span>
                                    <template x-if="item.is_seasonal">
                                        <span class="text-[10px] font-bold uppercase tracking-[0.12em] px-1.5 py-0.5 bg-[#F7D9E6] text-[#181411]">Musiman</span>
                                    </template>
                                </div>
                                <h4 class="font-display text-xl sm:text-2xl uppercase tracking-tight text-[#FAF8F5] leading-tight mb-1.5" x-text="item.name"></h4>
                                <p class="text-xs text-[#FAF8F5]/70 leading-relaxed line-clamp-2 mb-2" x-text="item.tasting_notes"></p>
                            </div>

                            <div class="pt-3 border-t border-[#FAF8F5]/10 flex items-center justify-between gap-2">
                                <span class="text-sm font-bold text-[#FAF8F5]" x-text="item.formatted_price"></span>
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="openMenuDetail(item)"
                                        class="text-[11px] font-semibold uppercase tracking-[0.1em] text-[#FAF8F5]/75 hover:text-[#FAF8F5] underline underline-offset-4 cursor-pointer"
                                    >
                                        Detail
                                    </button>
                                    <button
                                        type="button"
                                        @click="addToCart(item.id)"
                                        class="bg-[#FAF8F5] hover:bg-[#F5C736] text-[#181411] px-3 py-1.5 text-[11px] font-bold uppercase tracking-[0.1em] transition-colors cursor-pointer"
                                    >
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty Search State -->
            <div x-show="filteredMenus.length === 0" x-cloak class="text-center py-14 border border-[#FAF8F5]/15 bg-[#221C17]/60 mt-4">
                <p class="text-sm text-[#FAF8F5]/80 mb-3">Tidak ada menu yang cocok dengan pencarian Anda.</p>
                <button
                    type="button"
                    @click="activeCategory = 'semua'; searchQuery = ''"
                    class="bg-[#F5C736] text-[#181411] px-5 py-2.5 text-xs font-bold uppercase tracking-[0.12em] cursor-pointer"
                >
                    Tampilkan Semua Menu
                </button>
            </div>
        </div>
    </div>
</section>
