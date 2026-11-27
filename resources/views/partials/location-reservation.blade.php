<!-- Section 7: Closing CTA Banner -->
<section class="bg-closing-pastel text-[#181411] py-20 sm:py-28 border-b border-[#181411]/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 text-center">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#181411]/70 mb-5">
            06 / SINGGAH HARI INI
        </p>

        <h2 class="font-display text-5xl sm:text-7xl lg:text-[6.5rem] uppercase leading-[0.94] flex flex-wrap items-center justify-center gap-x-4 sm:gap-x-6 gap-y-2">
            <span>MEJA ANDA</span>
            <span class="inline-block w-20 h-14 sm:w-32 sm:h-20 overflow-hidden border border-[#181411]/20 align-middle">
                <img src="/images/hero-espresso.jpg" alt="Cangkir kopi Arahpulang" class="w-full h-full object-cover">
            </span>
            <span>SUDAH MENUNGGU</span>
        </h2>

        <p class="max-w-lg mx-auto text-sm sm:text-base text-[#181411]/75 mt-6">
            Baik untuk rapat tenang di pagi hari, kerja fokus sore hari, atau jeda hangat sebelum pulang ke rumah.
        </p>
    </div>
</section>

<!-- Location, Store Hours & Reservation Form -->
<section id="lokasi" class="bg-[#F7F5F0] text-[#181411] py-20 sm:py-24">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start">
            <!-- Left Column: Store Info, Live Open/Closed Status, Copy Address, Maps -->
            <div class="lg:col-span-5 space-y-8">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 text-[11px] font-bold uppercase tracking-[0.14em] mb-5 {{ $storeInfo['is_open'] ? 'bg-[#E8F59C] text-[#181411]' : 'bg-[#16120E] text-[#FAF8F5]' }}">
                        <span class="w-2 h-2 rounded-full {{ $storeInfo['is_open'] ? 'bg-[#181411]' : 'bg-[#F5C736]' }}"></span>
                        <span>
                            {{ $storeInfo['is_open'] ? 'Sedang Buka' : 'Sedang Tutup' }} &middot; {{ $storeInfo['current_time_wib'] }}
                        </span>
                    </div>

                    <h3 class="font-display text-4xl sm:text-5xl uppercase leading-[0.96] mb-3">
                        RUANG SINGGAH KEMANG
                    </h3>
                    <p class="text-sm sm:text-base text-[#181411]/80 leading-relaxed">
                        {{ $storeInfo['full_address'] }}
                    </p>
                </div>

                <!-- Action Buttons: Copy Address & Google Maps -->
                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        @click="copyAddress(@js($storeInfo['full_address']))"
                        class="inline-flex items-center gap-2 border border-[#181411] hover:bg-[#181411] hover:text-[#FAF8F5] px-5 py-3 text-xs font-bold uppercase tracking-[0.12em] transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="9" y="9" width="11" height="11"/><path d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"/>
                        </svg>
                        Salin Alamat
                    </button>

                    <a
                        href="{{ $storeInfo['maps_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 bg-[#181411] hover:bg-[#221C17] text-[#FAF8F5] px-5 py-3 text-xs font-bold uppercase tracking-[0.12em] transition-colors"
                    >
                        Buka Google Maps &rarr;
                    </a>
                </div>

                <!-- Operating Hours -->
                <div class="pt-6 border-t border-[#181411]/15 space-y-2.5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#181411]/60">Jam Operasional</p>
                    <p class="text-sm font-medium">{{ $storeInfo['weekday_hours'] }}</p>
                    <p class="text-sm font-medium">{{ $storeInfo['weekend_hours'] }}</p>
                </div>

                <!-- Facilities -->
                <div class="pt-6 border-t border-[#181411]/15">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#181411]/60 mb-3">Fasilitas Ruang</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($storeInfo['facilities'] as $facility)
                            <span class="px-3 py-1.5 bg-[#FAF8F5] border border-[#181411]/15 text-xs font-medium">
                                {{ $facility }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Table Reservation Form ("Your Table Is Waiting") -->
            <div id="reservasi" class="lg:col-span-7 bg-[#FAF8F5] border border-[#181411]/15 p-6 sm:p-10 shadow-sm">
                <div class="mb-7">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#181411]/60 mb-2">
                        RESERVASI MEJA &amp; KUNJUNGAN
                    </p>
                    <h3 class="font-display text-3xl sm:text-4xl uppercase leading-none">
                        PILIH SUDUT FAVORIT ANDA
                    </h3>
                </div>

                @if (session('reservation_success'))
                    <div class="mb-6 p-4 bg-[#E8F59C] border border-[#181411]/20 text-[#181411] text-sm font-medium leading-relaxed">
                        <p class="font-bold uppercase text-xs tracking-[0.12em] mb-1">Reservasi Diterima</p>
                        <p>{{ session('reservation_success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-[#F7D9E6] border border-[#181411]/20 text-[#181411] text-sm">
                        <p class="font-bold uppercase text-xs tracking-[0.12em] mb-1">Mohon Periksa Kembali Isian Anda</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('reservations.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="guest_name" class="block text-[11px] font-bold uppercase tracking-[0.12em] mb-2">
                                Nama Lengkap *
                            </label>
                            <input
                                id="guest_name"
                                name="guest_name"
                                type="text"
                                value="{{ old('guest_name') }}"
                                required
                                placeholder="Misal: Nadira Putri"
                                class="w-full bg-[#F7F5F0] border border-[#181411]/20 focus:border-[#181411] focus:outline-none px-4 py-3 text-sm"
                            >
                            @error('guest_name')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone_or_email" class="block text-[11px] font-bold uppercase tracking-[0.12em] mb-2">
                                WhatsApp / Email *
                            </label>
                            <input
                                id="phone_or_email"
                                name="phone_or_email"
                                type="text"
                                value="{{ old('phone_or_email') }}"
                                required
                                placeholder="0812xxxx atau email@domain.com"
                                class="w-full bg-[#F7F5F0] border border-[#181411]/20 focus:border-[#181411] focus:outline-none px-4 py-3 text-sm"
                            >
                            @error('phone_or_email')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label for="visit_date" class="block text-[11px] font-bold uppercase tracking-[0.12em] mb-2">
                                Tanggal Kunjungan *
                            </label>
                            <input
                                id="visit_date"
                                name="visit_date"
                                type="date"
                                min="{{ now('Asia/Jakarta')->toDateString() }}"
                                value="{{ old('visit_date', now('Asia/Jakarta')->toDateString()) }}"
                                required
                                class="w-full bg-[#F7F5F0] border border-[#181411]/20 focus:border-[#181411] focus:outline-none px-4 py-3 text-sm"
                            >
                            @error('visit_date')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="visit_time" class="block text-[11px] font-bold uppercase tracking-[0.12em] mb-2">
                                Jam Kedatangan *
                            </label>
                            <select
                                id="visit_time"
                                name="visit_time"
                                required
                                class="w-full bg-[#F7F5F0] border border-[#181411]/20 focus:border-[#181411] focus:outline-none px-4 py-3 text-sm"
                            >
                                @foreach (['09:00', '11:00', '13:30', '16:00', '18:30', '19:30', '20:30'] as $slot)
                                    <option value="{{ $slot }}" @selected(old('visit_time', '18:30') === $slot)>{{ $slot }} WIB</option>
                                @endforeach
                            </select>
                            @error('visit_time')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="guest_count" class="block text-[11px] font-bold uppercase tracking-[0.12em] mb-2">
                                Jumlah Tamu *
                            </label>
                            <input
                                id="guest_count"
                                name="guest_count"
                                type="number"
                                min="1"
                                max="20"
                                value="{{ old('guest_count', 2) }}"
                                required
                                class="w-full bg-[#F7F5F0] border border-[#181411]/20 focus:border-[#181411] focus:outline-none px-4 py-3 text-sm"
                            >
                            @error('guest_count')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="seating_area" class="block text-[11px] font-bold uppercase tracking-[0.12em] mb-2">
                            Pilihan Area Duduk *
                        </label>
                        <select
                            id="seating_area"
                            name="seating_area"
                            x-model="seatingArea"
                            required
                            class="w-full bg-[#F7F5F0] border border-[#181411]/20 focus:border-[#181411] focus:outline-none px-4 py-3 text-sm"
                        >
                            @foreach (['Indoor AC', 'Slow Bar Counter', 'Teras Taman', 'Ruang Tenang WFC'] as $area)
                                <option value="{{ $area }}" @selected(old('seating_area', 'Indoor AC') === $area)>{{ $area }}</option>
                            @endforeach
                        </select>
                        @error('seating_area')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-[11px] font-bold uppercase tracking-[0.12em] mb-2">
                            Catatan Tambahan (Opsional)
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            placeholder="Butuh meja dekat stopkontak, kursi bayi, atau sesi tasting slow bar?"
                            class="w-full bg-[#F7F5F0] border border-[#181411]/20 focus:border-[#181411] focus:outline-none px-4 py-3 text-sm"
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full sm:w-auto bg-[#F5C736] hover:bg-[#eab81f] text-[#181411] px-8 py-4 text-xs font-bold uppercase tracking-[0.14em] transition-colors cursor-pointer"
                    >
                        Konfirmasi Reservasi &rarr;
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Editorial Footer -->
<footer class="bg-[#16120E] text-[#FAF8F5] py-14 border-t border-[#FAF8F5]/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
        <div>
            <div class="flex items-center gap-2.5 mb-2">
                <span class="w-2.5 h-2.5 bg-[#F5C736]"></span>
                <span class="font-display text-3xl uppercase tracking-tight">ARAHPULANG</span>
            </div>
            <p class="text-xs text-[#FAF8F5]/65 max-w-sm">
                {{ $storeInfo['short_address'] }} &middot; {{ $storeInfo['weekday_hours'] }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-6 text-xs font-semibold uppercase tracking-[0.12em] text-[#FAF8F5]/80">
            <a href="#cerita" class="hover:text-[#F5C736]">Cerita</a>
            <a href="#menu" class="hover:text-[#F5C736]">Menu</a>
            <a href="#ulasan" class="hover:text-[#F5C736]">Ulasan</a>
            <a href="#reservasi" class="hover:text-[#F5C736]">Reservasi</a>
            <a href="https://wa.me/{{ $storeInfo['whatsapp'] }}" target="_blank" rel="noopener noreferrer" class="text-[#F5C736] hover:underline">WhatsApp</a>
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="hover:text-[#F5C736]">{{ $storeInfo['instagram'] }}</a>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-5 sm:px-8 mt-10 pt-6 border-t border-[#FAF8F5]/10 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-[#FAF8F5]/50">
        <p>&copy; {{ date('Y') }} Arahpulang Coffee. Ruang Singgah &amp; Seduhan Nusantara.</p>
        <p>Dibangun dengan kehangatan di Jakarta Selatan.</p>
    </div>
</footer>
