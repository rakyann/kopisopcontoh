<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Arahpulang — Kopi & Ruang Singgah Hangat')</title>
    <meta name="description" content="Arahpulang Coffee: kopi sangrai Nusantara, seduhan slow bar perlahan, dan ruang singgah hangat di Kemang, Jakarta Selatan.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-[#F7F5F0] text-[#181411] antialiased selection:bg-[#F5C736] selection:text-[#181411]"
    x-data="arahpulangApp({
        initialCart: @js($cart ?? ['service_type' => 'dine-in', 'items' => [], 'count' => 0, 'subtotal' => 0, 'formatted_subtotal' => 'Rp0']),
        initialMenus: @js($allMenusData ?? []),
        initialCategory: @js($activeCategory ?? 'semua'),
        defaultArea: @js(old('seating_area', 'Indoor AC'))
    })"
    @keydown.escape.window="orderDrawerOpen = false; activeMenuModal = null; storyModalOpen = false"
>
    @yield('content')

    <!-- Global Toast Feedback -->
    <div
        x-show="toast.visible"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-3"
        x-cloak
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-[#16120E] text-[#FAF8F5] border border-[#F5C736]/40 px-4 py-3 shadow-2xl max-w-sm"
    >
        <span class="inline-block w-2 h-2 bg-[#F5C736] shrink-0"></span>
        <p class="text-xs sm:text-sm font-medium leading-snug" x-text="toast.message"></p>
    </div>

    <script>
        function arahpulangApp(config) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            async function requestJson(url, method = 'GET', body = null) {
                const options = {
                    method,
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                };
                if (body !== null) {
                    options.headers['Content-Type'] = 'application/json';
                    options.body = JSON.stringify(body);
                }
                const res = await fetch(url, options);
                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || 'Terjadi kesalahan. Silakan coba lagi.');
                }
                return data;
            }

            return {
                scrolled: false,
                mobileNavOpen: false,
                orderDrawerOpen: false,
                storyModalOpen: false,
                activeMenuModal: null,
                menus: config.initialMenus || [],
                activeCategory: config.initialCategory || 'semua',
                searchQuery: '',
                loadingMenus: false,
                cart: config.initialCart,
                cartBusy: false,
                customerName: '',
                orderNote: '',
                orderSummary: null,
                orderError: '',
                seatingArea: config.defaultArea || 'Indoor AC',
                toast: { visible: false, message: '', timer: null },

                init() {
                    this.scrolled = window.scrollY > 36;
                    window.addEventListener('scroll', () => {
                        this.scrolled = window.scrollY > 36;
                    }, { passive: true });
                },

                showToast(message) {
                    if (this.toast.timer) clearTimeout(this.toast.timer);
                    this.toast.message = message;
                    this.toast.visible = true;
                    this.toast.timer = setTimeout(() => {
                        this.toast.visible = false;
                    }, 3000);
                },

                get filteredMenus() {
                    const q = this.searchQuery.trim().toLowerCase();
                    return this.menus.filter((item) => {
                        const matchCat = this.activeCategory === 'semua' || item.category_slug === this.activeCategory;
                        const matchQuery = !q
                            || item.name.toLowerCase().includes(q)
                            || (item.tasting_notes || '').toLowerCase().includes(q)
                            || (item.description || '').toLowerCase().includes(q);
                        return matchCat && matchQuery;
                    });
                },

                async filterByCategory(slug) {
                    this.activeCategory = slug;
                    this.loadingMenus = true;
                    try {
                        const params = new URLSearchParams();
                        if (slug && slug !== 'semua') params.set('category', slug);
                        if (this.searchQuery.trim()) params.set('q', this.searchQuery.trim());
                        const url = params.toString() ? `/menu?${params.toString()}` : '/menu';
                        if (slug === 'semua' && !this.searchQuery.trim()) {
                            const data = await requestJson(url);
                            this.menus = data.items;
                        }
                    } catch (_) {
                        // Fallback uses preloaded items smoothly
                    } finally {
                        this.loadingMenus = false;
                    }
                },

                async openMenuDetail(slugOrItem) {
                    if (typeof slugOrItem === 'object' && slugOrItem !== null) {
                        this.activeMenuModal = slugOrItem;
                    }
                    const slug = typeof slugOrItem === 'string' ? slugOrItem : slugOrItem.slug;
                    try {
                        const data = await requestJson(`/menu/${slug}`);
                        this.activeMenuModal = data.item;
                    } catch (e) {
                        if (!this.activeMenuModal) this.showToast(e.message);
                    }
                },

                async addToCart(menuItemId, quantity = 1) {
                    this.cartBusy = true;
                    try {
                        const data = await requestJson('/cart/add', 'POST', {
                            menu_item_id: menuItemId,
                            quantity,
                            service_type: this.cart.service_type || 'dine-in',
                        });
                        this.cart = data.cart;
                        this.orderSummary = null;
                        this.showToast(data.message);
                    } catch (e) {
                        this.showToast(e.message);
                    } finally {
                        this.cartBusy = false;
                    }
                },

                async updateQty(menuItemId, quantity) {
                    this.cartBusy = true;
                    try {
                        const data = await requestJson('/cart/update', 'PATCH', {
                            menu_item_id: menuItemId,
                            quantity,
                        });
                        this.cart = data.cart;
                    } catch (e) {
                        this.showToast(e.message);
                    } finally {
                        this.cartBusy = false;
                    }
                },

                async removeItem(menuItemId) {
                    this.cartBusy = true;
                    try {
                        const data = await requestJson(`/cart/remove/${menuItemId}`, 'DELETE');
                        this.cart = data.cart;
                    } catch (e) {
                        this.showToast(e.message);
                    } finally {
                        this.cartBusy = false;
                    }
                },

                async setServiceType(type) {
                    this.cart.service_type = type;
                    try {
                        const data = await requestJson('/cart/update', 'PATCH', { service_type: type });
                        this.cart = data.cart;
                    } catch (_) {}
                },

                async submitOrder() {
                    this.orderError = '';
                    if (!this.customerName.trim()) {
                        this.orderError = 'Mohon tuliskan nama pemesan terlebih dahulu.';
                        return;
                    }
                    this.cartBusy = true;
                    try {
                        const data = await requestJson('/cart/checkout', 'POST', {
                            customer_name: this.customerName.trim(),
                            service_type: this.cart.service_type || 'dine-in',
                            order_note: this.orderNote.trim(),
                        });
                        this.orderSummary = data.order;
                        this.cart = data.cart;
                        this.orderNote = '';
                        this.showToast(data.message);
                    } catch (e) {
                        this.orderError = e.message;
                    } finally {
                        this.cartBusy = false;
                    }
                },

                copyAddress(text) {
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(text).then(() => {
                            this.showToast('Alamat kedai berhasil disalin ke papan klip.');
                        });
                    } else {
                        this.showToast(text);
                    }
                },

                reserveWithArea(area) {
                    this.seatingArea = area;
                    document.getElementById('reservasi')?.scrollIntoView({ behavior: 'smooth' });
                }
            };
        }
    </script>
</body>
</html>
