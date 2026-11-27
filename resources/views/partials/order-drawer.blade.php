<!-- Tasting Notes / Menu Detail Modal -->
<div
    x-show="activeMenuModal !== null"
    x-transition.opacity
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#16120E]/80 backdrop-blur-sm"
    @click.self="activeMenuModal = null"
>
    <template x-if="activeMenuModal">
        <div class="bg-[#F7F5F0] text-[#181411] max-w-2xl w-full grid grid-cols-1 sm:grid-cols-12 overflow-hidden border border-[#181411]/20 shadow-2xl relative">
            <button
                type="button"
                @click="activeMenuModal = null"
                class="absolute top-3 right-3 z-10 w-9 h-9 bg-[#FAF8F5] border border-[#181411]/20 flex items-center justify-center text-lg hover:bg-[#181411] hover:text-[#FAF8F5] transition-colors cursor-pointer"
                aria-label="Tutup detail menu"
            >
                &times;
            </button>

            <div class="sm:col-span-5 aspect-[4/3] sm:aspect-auto bg-[#221C17]">
                <img :src="activeMenuModal.image" :alt="activeMenuModal.name" class="w-full h-full object-cover">
            </div>

            <div class="sm:col-span-7 p-6 sm:p-8 flex flex-col justify-between gap-6">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#181411]/60 mb-1.5" x-text="activeMenuModal.category_name"></p>
                    <h3 class="font-display text-3xl uppercase leading-none mb-3" x-text="activeMenuModal.name"></h3>
                    <p class="text-sm text-[#181411]/80 leading-relaxed mb-5" x-text="activeMenuModal.description"></p>

                    <div class="p-3.5 bg-[#FAF8F5] border border-[#181411]/15 mb-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#181411]/60 mb-1">Catatan Rasa (Tasting Notes)</p>
                        <p class="text-xs sm:text-sm font-semibold text-[#181411]" x-text="activeMenuModal.tasting_notes"></p>
                    </div>

                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="tag in (activeMenuModal.tags || [])" :key="tag">
                            <span class="px-2.5 py-1 bg-[#E8F59C] text-[#181411] text-[10px] font-bold uppercase tracking-[0.1em]" x-text="tag"></span>
                        </template>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#181411]/15 flex items-center justify-between gap-4">
                    <span class="font-display text-2xl" x-text="activeMenuModal.formatted_price"></span>
                    <button
                        type="button"
                        @click="addToCart(activeMenuModal.id); activeMenuModal = null"
                        class="bg-[#F5C736] hover:bg-[#eab81f] text-[#181411] px-5 py-3 text-xs font-bold uppercase tracking-[0.12em] transition-colors cursor-pointer"
                    >
                        + Tambah ke Pesanan
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

<!-- Slide-Over Order Drawer (Dine-In / Takeaway Session Cart) -->
<div
    x-show="orderDrawerOpen"
    x-transition.opacity
    x-cloak
    class="fixed inset-0 z-50 bg-[#16120E]/75 backdrop-blur-sm flex justify-end"
    @click.self="orderDrawerOpen = false"
>
    <aside
        x-show="orderDrawerOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="w-full max-w-md bg-[#F7F5F0] text-[#181411] h-full flex flex-col shadow-2xl border-l border-[#181411]/15"
    >
        <!-- Drawer Header -->
        <div class="px-6 py-5 bg-[#16120E] text-[#FAF8F5] flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#F5C736]">DAFTAR PESANAN</p>
                <h3 class="font-display text-2xl uppercase tracking-tight">RACIKAN PILIHAN ANDA</h3>
            </div>
            <button
                type="button"
                @click="orderDrawerOpen = false"
                class="w-9 h-9 border border-[#FAF8F5]/25 hover:border-[#F5C736] text-[#FAF8F5] flex items-center justify-center text-lg cursor-pointer"
                aria-label="Tutup daftar pesanan"
            >
                &times;
            </button>
        </div>

        <!-- Dine-In / Takeaway Mode Switch -->
        <div class="px-6 py-3 bg-[#FAF8F5] border-b border-[#181411]/10 grid grid-cols-2 gap-2">
            <button
                type="button"
                @click="setServiceType('dine-in')"
                :class="cart.service_type === 'dine-in' ? 'bg-[#181411] text-[#FAF8F5]' : 'bg-transparent text-[#181411]/70 border border-[#181411]/20'"
                class="py-2 text-xs font-bold uppercase tracking-[0.1em] transition-colors cursor-pointer"
            >
                Dine-In (Di Kedai)
            </button>
            <button
                type="button"
                @click="setServiceType('takeaway')"
                :class="cart.service_type === 'takeaway' ? 'bg-[#181411] text-[#FAF8F5]' : 'bg-transparent text-[#181411]/70 border border-[#181411]/20'"
                class="py-2 text-xs font-bold uppercase tracking-[0.1em] transition-colors cursor-pointer"
            >
                Takeaway (Bawa Pulang)
            </button>
        </div>

        <!-- Drawer Body -->
        <div class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
            <!-- Order Confirmed Banner -->
            <template x-if="orderSummary">
                <div class="p-5 bg-[#E8F59C] border border-[#181411]/20 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-[0.14em]">Pesanan Tercatat</span>
                        <span class="font-bold text-xs px-2 py-0.5 bg-[#181411] text-[#FAF8F5]" x-text="orderSummary.order_code"></span>
                    </div>
                    <p class="text-sm font-medium">
                        Terima kasih, <strong x-text="orderSummary.customer_name"></strong>. Pesanan <span x-text="orderSummary.service_label"></span> senilai <strong x-text="orderSummary.subtotal"></strong> siap diteruskan ke barista.
                    </p>
                    <a
                        :href="orderSummary.whatsapp_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center w-full bg-[#181411] text-[#FAF8F5] py-2.5 text-xs font-bold uppercase tracking-[0.12em]"
                    >
                        Kirim Ringkasan ke WhatsApp Bar &rarr;
                    </a>
                </div>
            </template>

            <!-- Empty Cart State -->
            <template x-if="!cart.items || cart.items.length === 0">
                <div class="text-center py-14 space-y-4">
                    <p class="text-sm text-[#181411]/70">Daftar pesanan Anda masih kosong.</p>
                    <a
                        href="#katalog"
                        @click="orderDrawerOpen = false"
                        class="inline-block bg-[#F5C736] text-[#181411] px-5 py-3 text-xs font-bold uppercase tracking-[0.12em]"
                    >
                        Pilih Menu Sekarang
                    </a>
                </div>
            </template>

            <!-- Cart Items -->
            <template x-for="item in cart.items" :key="item.id">
                <div class="bg-[#FAF8F5] border border-[#181411]/12 p-3.5 flex gap-3.5 items-center">
                    <img :src="item.image" :alt="item.name" class="w-16 h-20 object-cover shrink-0 bg-[#221C17]">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <h4 class="font-display text-lg uppercase leading-tight truncate" x-text="item.name"></h4>
                            <button
                                type="button"
                                @click="removeItem(item.id)"
                                class="text-xs text-[#181411]/50 hover:text-red-700 cursor-pointer"
                                aria-label="Hapus item"
                            >
                                Hapus
                            </button>
                        </div>
                        <p class="text-xs text-[#181411]/65 mb-2.5" x-text="item.formatted_price"></p>
                        <div class="flex items-center justify-between">
                            <div class="inline-flex items-center border border-[#181411]/20">
                                <button
                                    type="button"
                                    @click="updateQty(item.id, item.quantity - 1)"
                                    class="w-7 h-7 flex items-center justify-center text-sm hover:bg-[#181411] hover:text-[#FAF8F5] cursor-pointer"
                                >-</button>
                                <span class="w-8 text-center text-xs font-bold" x-text="item.quantity"></span>
                                <button
                                    type="button"
                                    @click="updateQty(item.id, item.quantity + 1)"
                                    class="w-7 h-7 flex items-center justify-center text-sm hover:bg-[#181411] hover:text-[#FAF8F5] cursor-pointer"
                                >+</button>
                            </div>
                            <span class="text-sm font-bold" x-text="item.formatted_line_total"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Drawer Footer / Summary Checkout -->
        <div x-show="cart.items && cart.items.length > 0" class="p-6 bg-[#FAF8F5] border-t border-[#181411]/15 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-[0.14em] text-[#181411]/70">Subtotal Pesanan</span>
                <span class="font-display text-2xl" x-text="cart.formatted_subtotal"></span>
            </div>

            <div class="space-y-2.5">
                <input
                    type="text"
                    x-model="customerName"
                    placeholder="Nama Pemesan (wajib)"
                    class="w-full bg-[#F7F5F0] border border-[#181411]/20 focus:border-[#181411] focus:outline-none px-3.5 py-2.5 text-sm"
                >
                <input
                    type="text"
                    x-model="orderNote"
                    placeholder="Catatan: less sugar / oat milk / no ice (opsional)"
                    class="w-full bg-[#F7F5F0] border border-[#181411]/20 focus:border-[#181411] focus:outline-none px-3.5 py-2.5 text-sm"
                >
                <p x-show="orderError" x-text="orderError" class="text-xs text-red-700 font-medium"></p>
            </div>

            <button
                type="button"
                @click="submitOrder()"
                :disabled="cartBusy"
                class="w-full bg-[#F5C736] hover:bg-[#eab81f] disabled:opacity-60 text-[#181411] py-3.5 text-xs font-bold uppercase tracking-[0.14em] transition-colors cursor-pointer"
            >
                <span x-show="!cartBusy">Simpan &amp; Buat Ringkasan Pesanan &rarr;</span>
                <span x-show="cartBusy">Memproses...</span>
            </button>
        </div>
    </aside>
</div>
