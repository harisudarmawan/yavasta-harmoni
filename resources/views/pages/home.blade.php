<x-app-layout>
    <x-slot name="title">Beranda</x-slot>
    <x-slot name="description">PT Yavasta Tiga Harmoni — Layanan transportasi premium terpercaya: Sewa Mobil Mewah Alphard, Travel Keluarga, Layanan VVIP, dan Cargo Logistics Domestik & Internasional.</x-slot>

    {{-- ========================================================== --}}
    {{-- SECTION 1: HERO                                            --}}
    {{-- ========================================================== --}}
    <section id="hero"
             class="relative min-h-screen flex items-end pb-0 overflow-hidden"
             aria-label="Hero Section">

        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero-interior.png') }}"
                 alt="Interior mewah armada PT Yavasta Tiga Harmoni"
                 class="w-full h-full object-cover object-center"
                 loading="eager">
            <!-- Multi-layer overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-charcoal via-charcoal/60 to-charcoal/20"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-charcoal/40 to-transparent"></div>
        </div>

        <!-- Gold corner accents -->
        <div class="absolute top-24 left-8 lg:left-16 z-10 opacity-40">
            <div class="w-8 h-8 border-t border-l border-gold"></div>
        </div>
        <div class="absolute top-24 right-8 lg:right-16 z-10 opacity-40">
            <div class="w-8 h-8 border-t border-r border-gold"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 w-full px-6 lg:px-12 xl:px-20 pt-32 pb-12">
            <div class="max-w-3xl">
                <!-- Eyebrow -->
                <p class="section-subtitle mb-4 animate-fade-in" style="animation-delay:0.1s">
                    Transportasi Eksklusif
                </p>

                <!-- Main Headline -->
                <h1 class="font-cormorant text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-light text-white leading-[1.05] mb-6 animate-fade-in" style="animation-delay:0.2s">
                    Solusi Transportasi<br>
                    <em class="text-gold not-italic">Premium</em> Anda
                </h1>

                <!-- Sub headline -->
                <p class="font-inter text-base md:text-lg text-white/60 max-w-xl leading-relaxed mb-8 animate-fade-in" style="animation-delay:0.3s">
                    Nikmati perjalanan eksklusif bersama armada mewah pilihan kami. Profesional, nyaman, dan terpercaya untuk setiap momen istimewa Anda.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap gap-4 mb-16 animate-fade-in" style="animation-delay:0.4s">
                    <a href="{{ route('booking') }}" class="btn-gold" id="hero-cta-primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Temukan Armada Anda
                    </a>
                    <a href="{{ route('fleet') }}" class="btn-ghost" id="hero-cta-secondary">
                        Lihat Armada
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <!-- Stats -->
                <div class="flex flex-wrap gap-8 animate-fade-in" style="animation-delay:0.5s">
                    @foreach([['500+', 'Armada Premium'], ['10K+', 'Pelanggan Puas'], ['24/7', 'Layanan Aktif'], ['15+', 'Tahun Pengalaman']] as [$val, $label])
                    <div class="text-center">
                        <p class="font-cormorant text-3xl font-semibold text-gold">{{ $val }}</p>
                        <p class="font-inter text-xs text-white/40 tracking-widest uppercase mt-1">{{ $label }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 right-8 lg:right-16 z-10 hidden md:flex flex-col items-center gap-2 opacity-40">
            <p class="font-inter text-xs tracking-[0.3em] uppercase text-white rotate-90 mb-4">Scroll</p>
            <div class="w-px h-16 bg-gradient-to-b from-gold to-transparent"></div>
        </div>
    </section>

    {{-- ========================================================== --}}
    {{-- SECTION 2: BOOKING WIDGET                                   --}}
    {{-- ========================================================== --}}
    <section id="booking-widget"
             class="relative z-20 -mt-0 bg-charcoal border-t border-b border-gold/10"
             aria-label="Form Pencarian Armada">

        <div class="px-6 lg:px-12 xl:px-20 py-8">
            <!-- Section label -->
            <div class="flex items-center gap-4 mb-6">
                <div class="w-8 h-px bg-gold"></div>
                <p class="font-inter text-xs tracking-[0.25em] uppercase text-gold">Cari & Pesan Sekarang</p>
                <div class="flex-1 h-px bg-white/5"></div>
            </div>

            <form action="{{ route('booking') }}" method="GET"
                  class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 xl:grid-cols-6 gap-4 items-end"
                  id="booking-search-form"
                  aria-label="Form pencarian armada">

                <!-- Pick-up Location -->
                <div class="lg:col-span-1 xl:col-span-1">
                    <label for="pickup_location" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">
                        <svg class="inline w-3 h-3 mr-1 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        Pick-up Location
                    </label>
                    <input type="text"
                           id="pickup_location"
                           name="pickup_location"
                           placeholder="Masukkan lokasi penjemputan"
                           value="{{ request('pickup_location') }}"
                           class="form-input-luxury"
                           required>
                </div>

                <!-- Destination -->
                <div class="lg:col-span-1 xl:col-span-1">
                    <label for="destination" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">
                        <svg class="inline w-3 h-3 mr-1 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        Destination
                    </label>
                    <input type="text"
                           id="destination"
                           name="destination"
                           placeholder="Tujuan perjalanan"
                           value="{{ request('destination') }}"
                           class="form-input-luxury"
                           required>
                </div>

                <!-- Date & Time -->
                <div class="lg:col-span-1 xl:col-span-1">
                    <label for="travel_date" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">
                        <svg class="inline w-3 h-3 mr-1 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Date & Time
                    </label>
                    <input type="datetime-local"
                           id="travel_date"
                           name="travel_date"
                           value="{{ request('travel_date') }}"
                           min="{{ now()->format('Y-m-d\TH:i') }}"
                           class="form-input-luxury [color-scheme:dark]"
                           required>
                </div>

                <!-- Family Size -->
                <div class="lg:col-span-1 xl:col-span-1">
                    <label for="family_size" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">
                        <svg class="inline w-3 h-3 mr-1 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Family Size
                    </label>
                    <div class="relative">
                        <select id="family_size"
                                name="family_size"
                                class="form-select-luxury pr-10"
                                required>
                            <option value="" disabled selected class="bg-charcoal-light">Jumlah penumpang</option>
                            <option value="1-2" {{ request('family_size') === '1-2' ? 'selected' : '' }} class="bg-charcoal-light">1 - 2 Orang</option>
                            <option value="3-5" {{ request('family_size') === '3-5' ? 'selected' : '' }} class="bg-charcoal-light">3 - 5 Orang</option>
                            <option value="6-10" {{ request('family_size') === '6-10' ? 'selected' : '' }} class="bg-charcoal-light">6 - 10 Orang</option>
                            <option value="10+" {{ request('family_size') === '10+' ? 'selected' : '' }} class="bg-charcoal-light">10+ Orang</option>
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gold pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="sm:col-span-2 lg:col-span-1 xl:col-span-2">
                    <button type="submit"
                            id="booking-search-btn"
                            class="btn-gold w-full py-3.5 text-xs tracking-[0.2em]">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Temukan Armada Anda
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- ========================================================== --}}
    {{-- SECTION 3: LAYANAN KAMI (SERVICE CARDS)                    --}}
    {{-- ========================================================== --}}
    <section id="layanan-kami"
             class="px-6 lg:px-12 xl:px-20 py-20 md:py-28"
             aria-label="Layanan Kami">

        <!-- Section Header -->
        <div class="text-center mb-16">
            <p class="section-subtitle mb-3">Apa yang Kami Tawarkan</p>
            <h2 class="section-title">Layanan Kami</h2>
            <div class="gold-divider"></div>
            <p class="font-inter text-sm text-white/40 max-w-lg mx-auto mt-4 leading-relaxed">
                Kami menyediakan solusi transportasi premium untuk semua kebutuhan perjalanan Anda, dari rental mobil mewah hingga logistik kargo profesional.
            </p>
        </div>

        <!-- 4 Service Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6" id="service-grid">

            {{-- Card 1: Sewa Mobil Mewah --}}
            <article class="service-card group" id="card-car-rental">
                <div class="relative mb-5 overflow-hidden">
                    <img src="{{ asset('images/fleet-cars.png') }}"
                         alt="Sewa Mobil Mewah Alphard"
                         class="w-full h-44 object-cover object-center transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal-light/80 to-transparent"></div>
                    <!-- Icon overlay -->
                    <div class="absolute bottom-3 left-3">
                        <div class="w-10 h-10 bg-charcoal/80 border border-gold/30 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-2-6H7L5 9m14 0H5m14 0l1 3H4l1-3m0 0v7a1 1 0 001 1h1m12-8v7a1 1 0 01-1 1h-1M9 20h6"/>
                            </svg>
                        </div>
                    </div>
                    <!-- Premium badge -->
                    <div class="absolute top-3 right-3">
                        <span class="font-inter text-[9px] tracking-widest uppercase bg-gold text-charcoal px-2 py-0.5 font-semibold">Premium</span>
                    </div>
                </div>

                <h3 class="font-cormorant text-2xl font-medium text-white mb-1 group-hover:text-gold transition-colors duration-200">
                    Sewa Mobil Mewah
                </h3>
                <p class="font-inter text-xs tracking-widest text-gold/70 uppercase mb-3">Premium Car Rental — Alphard</p>
                <p class="font-inter text-sm text-white/50 leading-relaxed mb-6">
                    Nikmati kenyamanan berkendara dengan armada Alphard & Velfire terbaru. Lengkap dengan driver profesional berpengalaman.
                </p>

                <a href="{{ route('booking') }}?service=car-rental"
                   class="btn-gold w-full text-xs py-3"
                   id="btn-car-rental">
                    Book Now
                </a>
            </article>

            {{-- Card 2: Travel Keluarga --}}
            <article class="service-card group" id="card-family-travel">
                <div class="relative mb-5 overflow-hidden">
                    <img src="{{ asset('images/fleet-cars.png') }}"
                         alt="Travel Keluarga Luxury Van"
                         class="w-full h-44 object-cover object-center object-right transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal-light/80 to-transparent"></div>
                    <div class="absolute bottom-3 left-3">
                        <div class="w-10 h-10 bg-charcoal/80 border border-gold/30 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="font-inter text-[9px] tracking-widest uppercase bg-gold text-charcoal px-2 py-0.5 font-semibold">Keluarga</span>
                    </div>
                </div>

                <h3 class="font-cormorant text-2xl font-medium text-white mb-1 group-hover:text-gold transition-colors duration-200">
                    Travel Keluarga
                </h3>
                <p class="font-inter text-xs tracking-widest text-gold/70 uppercase mb-3">Family Travel — Luxury Van</p>
                <p class="font-inter text-sm text-white/50 leading-relaxed mb-6">
                    Perjalanan keluarga yang nyaman dan aman. Armada luas dengan kapasitas hingga 12 penumpang untuk liburan tak terlupakan.
                </p>

                <a href="{{ route('booking') }}?service=family-travel"
                   class="btn-gold w-full text-xs py-3"
                   id="btn-family-travel">
                    Book Now
                </a>
            </article>

            {{-- Card 3: Layanan VVIP --}}
            <article class="service-card group" id="card-vvip">
                <div class="relative mb-5 overflow-hidden">
                    <img src="{{ asset('images/hero-interior.png') }}"
                         alt="Layanan VVIP Black Sedan"
                         class="w-full h-44 object-cover object-center transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal-light/80 to-transparent"></div>
                    <div class="absolute bottom-3 left-3">
                        <div class="w-10 h-10 bg-charcoal/80 border border-gold/30 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="font-inter text-[9px] tracking-widest uppercase bg-gold text-charcoal px-2 py-0.5 font-semibold">VVIP</span>
                    </div>
                </div>

                <h3 class="font-cormorant text-2xl font-medium text-white mb-1 group-hover:text-gold transition-colors duration-200">
                    Layanan VVIP
                </h3>
                <p class="font-inter text-xs tracking-widest text-gold/70 uppercase mb-3">VVIP Events — Black Sedan</p>
                <p class="font-inter text-sm text-white/50 leading-relaxed mb-6">
                    Layanan eksklusif untuk tamu VIP, pejabat, dan eksekutif. Pengamanan maksimal dengan kendaraan lapis baja pilihan.
                </p>

                <a href="{{ route('booking') }}?service=vvip"
                   class="btn-gold w-full text-xs py-3"
                   id="btn-vvip">
                    Book Now
                </a>
            </article>

            {{-- Card 4: Cargo Logistics --}}
            <article class="service-card group border-gold/20" id="card-cargo">
                <div class="relative mb-5 overflow-hidden">
                    <img src="{{ asset('images/cargo-logistics.png') }}"
                         alt="Cargo Logistics Yavasta"
                         class="w-full h-44 object-cover object-center transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal-light/80 to-transparent"></div>
                    <div class="absolute bottom-3 left-3">
                        <div class="w-10 h-10 bg-charcoal/80 border border-gold/30 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="font-inter text-[9px] tracking-widest uppercase border border-gold text-gold px-2 py-0.5 font-semibold">Cargo</span>
                    </div>
                </div>

                <h3 class="font-cormorant text-2xl font-medium text-white mb-1 group-hover:text-gold transition-colors duration-200">
                    Cargo Logistics
                </h3>
                <p class="font-inter text-xs tracking-widest text-gold/70 uppercase mb-3">Jasa Pengiriman Barang Terpercaya</p>
                <p class="font-inter text-sm text-white/50 leading-relaxed mb-6">
                    Solusi logistik kargo domestik & internasional. Pengiriman aman dan tepat waktu dengan armada truk berkapasitas besar.
                </p>

                {{-- Different button: Get Quote (outlined style) --}}
                <a href="{{ route('quote') }}"
                   class="btn-gold-outline w-full text-xs py-3"
                   id="btn-cargo-quote">
                    <svg class="w-3.5 h-3.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Get Quote
                </a>
            </article>
        </div>
    </section>

    {{-- ========================================================== --}}
    {{-- SECTION 4: WHY CHOOSE US                                   --}}
    {{-- ========================================================== --}}
    <section id="why-us"
             class="bg-charcoal-light border-t border-b border-gold/10 px-6 lg:px-12 xl:px-20 py-20 md:py-28"
             aria-label="Mengapa Memilih Kami">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- Left: Content -->
            <div>
                <p class="section-subtitle mb-4">Keunggulan Kami</p>
                <h2 class="section-title mb-4">Mengapa Memilih<br><span class="text-gold">Yavasta?</span></h2>
                <div class="w-16 h-px bg-gold mb-8"></div>

                <div class="space-y-6">
                    @foreach([
                        ['Armada Terbaru & Terawat', 'Semua kendaraan kami merupakan unit terbaru dengan perawatan rutin setiap bulan.', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                        ['Driver Profesional Bersertifikat', 'Semua driver kami terlatih, berpengalaman, dan memiliki sertifikasi resmi.', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                        ['Layanan 24/7 Non-Stop', 'Tim kami siap membantu Anda kapan saja, termasuk hari libur dan tengah malam.', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['Harga Transparan & Kompetitif', 'Tidak ada biaya tersembunyi. Harga yang kami tawarkan sudah all-in dan kompetitif.', 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
                    ] as [$title, $desc, $icon])
                    <div class="flex gap-4 group">
                        <div class="w-12 h-12 flex-shrink-0 border border-gold/20 flex items-center justify-center group-hover:border-gold group-hover:bg-gold/5 transition-all duration-200">
                            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-cormorant text-lg font-medium text-white mb-1 group-hover:text-gold transition-colors">{{ $title }}</h4>
                            <p class="font-inter text-sm text-white/40 leading-relaxed">{{ $desc }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Right: Fleet Image -->
            <div class="relative">
                <div class="absolute -top-6 -left-6 w-full h-full border border-gold/10"></div>
                <img src="{{ asset('images/fleet-cars.png') }}"
                     alt="Armada Mewah PT Yavasta Tiga Harmoni"
                     class="w-full h-80 lg:h-[480px] object-cover relative z-10">
                <div class="absolute bottom-0 left-0 right-0 z-20 bg-gradient-to-t from-charcoal-light/90 to-transparent h-24 flex items-end p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                        <p class="font-inter text-xs text-white/60 tracking-wider">500+ Armada Tersedia Hari Ini</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================== --}}
    {{-- SECTION 5: CALL TO ACTION STRIP                            --}}
    {{-- ========================================================== --}}
    <section id="cta-strip"
             class="relative overflow-hidden px-6 lg:px-12 xl:px-20 py-20"
             aria-label="Hubungi Kami">

        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, #C5A059 0, #C5A059 1px, transparent 0, transparent 50%); background-size: 20px 20px;"></div>
        </div>

        <div class="relative z-10 text-center max-w-3xl mx-auto">
            <p class="section-subtitle mb-4">Siap Berangkat?</p>
            <h2 class="font-cormorant text-4xl md:text-5xl font-light text-white mb-6">
                Hubungi Kami Sekarang untuk<br><span class="text-gold">Penawaran Terbaik</span>
            </h2>
            <p class="font-inter text-sm text-white/50 mb-10 leading-relaxed">
                Tim kami siap membantu Anda merencanakan perjalanan impian. Dapatkan penawaran eksklusif hari ini.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="{{ route('booking') }}" class="btn-gold" id="cta-strip-book">
                    Pesan Sekarang
                </a>
                <a href="https://wa.me/62812XXXXXXXX" class="btn-gold-outline" id="cta-strip-wa" target="_blank" rel="noopener">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </section>

</x-app-layout>
