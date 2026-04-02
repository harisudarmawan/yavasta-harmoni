{{-- ===== HEADER / NAVBAR ===== --}}
<header id="main-header" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500" role="banner">
    <!-- Top border gold line -->
    <div class="h-px bg-gold-gradient"></div>

    <nav class="px-6 lg:px-12 xl:px-20 py-4 flex items-center justify-between"
         style="background: rgba(26,26,26,0.85); backdrop-filter: blur(12px);"
         id="navbar-inner">

        <!-- ===== LOGO ===== -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 group" aria-label="PT Yavasta Tiga Harmoni - Beranda">
            <!-- Gold Triangle SVG Logo -->
            <div class="relative">
                <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg"
                     class="transition-transform duration-300 group-hover:scale-110">
                    <polygon points="21,3 39,38 3,38"
                             fill="none" stroke="#C5A059" stroke-width="1.5"/>
                    <polygon points="21,10 33,34 9,34"
                             fill="#C5A059" opacity="0.15"/>
                    <line x1="21" y1="3" x2="21" y2="38" stroke="#C5A059" stroke-width="0.5" opacity="0.5"/>
                    <text x="21" y="30" text-anchor="middle" fill="#C5A059" font-size="8" font-family="serif" font-weight="600">Y</text>
                </svg>
            </div>
            <div class="leading-tight">
                <p class="font-cormorant font-bold text-gold text-lg tracking-wider leading-none">PT YAVASTA</p>
                <p class="font-cormorant font-light text-white/80 text-sm tracking-[0.15em] leading-none mt-0.5">TIGA HARMONI</p>
            </div>
        </a>

        <!-- ===== DESKTOP NAV ===== -->
        <ul class="hidden lg:flex items-center gap-8" role="menubar" aria-label="Menu utama">

            <li role="none">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'text-gold' : '' }}"
                   role="menuitem" id="nav-home">Home</a>
            </li>

            <li role="none">
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'text-gold' : '' }}"
                   role="menuitem" id="nav-about">About Us</a>
            </li>

            <!-- Dropdown: Executive Services -->
            <li class="relative group" role="none" id="dropdown-parent">
                <button class="nav-link flex items-center gap-1.5 {{ request()->routeIs('services.*') ? 'text-gold' : '' }}"
                        id="dropdown-btn"
                        aria-haspopup="true"
                        aria-expanded="false"
                        aria-controls="dropdown-executive">
                    Executive Services
                    <svg id="dropdown-arrow" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="dropdown-executive"
                     class="dropdown-menu"
                     role="menu"
                     aria-label="Layanan Executive">
                    <a href="{{ route('services.car-rental') }}" class="dropdown-item" role="menuitem" id="dd-car-rental">
                        🚗 Car Rental
                    </a>
                    <a href="{{ route('services.family-travel') }}" class="dropdown-item" role="menuitem" id="dd-family">
                        👨‍👩‍👧‍👦 Family Travel
                    </a>
                    <a href="{{ route('services.vvip') }}" class="dropdown-item" role="menuitem" id="dd-vvip">
                        👑 VVIP Fleet
                    </a>
                    <a href="{{ route('services.cargo') }}" class="dropdown-item" role="menuitem" id="dd-cargo">
                        📦 Cargo Logistics
                    </a>
                </div>
            </li>

            <li role="none">
                <a href="{{ route('fleet') }}" class="nav-link {{ request()->routeIs('fleet') ? 'text-gold' : '' }}"
                   role="menuitem" id="nav-fleet">Fleet</a>
            </li>

            <li role="none">
                <a href="{{ route('booking') }}" class="nav-link {{ request()->routeIs('booking') ? 'text-gold' : '' }}"
                   role="menuitem" id="nav-booking">Booking</a>
            </li>

            <li role="none">
                <a href="{{ route('check-booking') }}" class="nav-link {{ request()->routeIs('check-booking') ? 'text-gold' : '' }}"
                   role="menuitem" id="nav-check-booking">Cek Booking</a>
            </li>

            <li role="none">
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'text-gold' : '' }}"
                   role="menuitem" id="nav-contact">Contact</a>
            </li>
        </ul>

        <!-- ===== CTA Desktop + Theme Toggle + Mobile Hamburger ===== -->
        <div class="flex items-center gap-3">
            <!-- Desktop CTA -->
            <a href="{{ route('booking') }}"
               class="hidden lg:inline-flex btn-gold text-xs py-2.5 px-5"
               id="header-cta-btn">
                <span>Book Now</span>
            </a>

            <!-- ===== THEME TOGGLE BUTTON ===== -->
            <button id="theme-toggle-btn"
                    class="theme-toggle-btn"
                    aria-label="Ganti tema tampilan"
                    title="Dark Mode">

                <!-- Wrapper: clips overflow so icon slides in/out -->
                <span class="theme-icon-wrapper" aria-hidden="true">

                    <!-- DARK icon: Moon -->
                    <span class="theme-icon" data-icon="dark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                    </span>

                    <!-- LIGHT icon: Sun -->
                    <span class="theme-icon" data-icon="light">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="5"/>
                            <line x1="12" y1="1"  x2="12" y2="3"/>
                            <line x1="12" y1="21" x2="12" y2="23"/>
                            <line x1="4.22" y1="4.22"  x2="5.64" y2="5.64"/>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                            <line x1="1"  y1="12" x2="3"  y2="12"/>
                            <line x1="21" y1="12" x2="23" y2="12"/>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                            <line x1="18.36" y1="5.64"  x2="19.78" y2="4.22"/>
                        </svg>
                    </span>

                    <!-- SYSTEM icon: Monitor/Desktop -->
                    <span class="theme-icon" data-icon="system">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                            <line x1="8"  y1="21" x2="16" y2="21"/>
                            <line x1="12" y1="17" x2="12" y2="21"/>
                        </svg>
                    </span>

                </span>

                <!-- Mode label (visible on desktop) -->
                <span class="theme-label" id="theme-label-text">Dark</span>
            </button>

            <!-- Mobile Hamburger -->
            <button id="hamburger-btn"
                    class="lg:hidden flex flex-col gap-1.5 p-2 group"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="mobile-menu">
                <span class="w-6 h-px bg-white transition-all duration-300 group-hover:bg-gold" id="ham-1"></span>
                <span class="w-4 h-px bg-white transition-all duration-300 group-hover:bg-gold" id="ham-2"></span>
                <span class="w-6 h-px bg-white transition-all duration-300 group-hover:bg-gold" id="ham-3"></span>
            </button>
        </div>
    </nav>

    <!-- ===== MOBILE MENU ===== -->
    <div id="mobile-menu"
         class="lg:hidden fixed inset-0 z-40 opacity-0 invisible transition-all duration-300"
         aria-hidden="true">
        <!-- Backdrop -->
        <div id="mobile-backdrop"
             class="absolute inset-0 bg-charcoal/95 backdrop-blur-lg"></div>

        <!-- Menu Content -->
        <div class="relative z-10 h-full flex flex-col px-8 pt-24 pb-12">
            <!-- Close btn -->
            <button id="mobile-close-btn"
                    class="absolute top-6 right-6 text-white/60 hover:text-gold transition-colors"
                    aria-label="Tutup menu">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Gold divider top -->
            <div class="w-12 h-px bg-gold mb-10"></div>

            <nav class="flex flex-col gap-6">
                <a href="{{ route('home') }}"
                   class="font-cormorant text-3xl font-light text-white hover:text-gold transition-colors duration-200 mobile-nav-link">
                   Home
                </a>
                <a href="{{ route('about') }}"
                   class="font-cormorant text-3xl font-light text-white hover:text-gold transition-colors duration-200 mobile-nav-link">
                   About Us
                </a>

                <!-- Mobile Dropdown -->
                <div>
                    <button id="mobile-dd-btn"
                            class="font-cormorant text-3xl font-light text-white hover:text-gold transition-colors duration-200 flex items-center gap-2"
                            aria-expanded="false">
                        Executive Services
                        <svg class="w-5 h-5 transition-transform" id="mobile-dd-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="mobile-dd-menu" class="hidden mt-4 ml-4 flex flex-col gap-3">
                        <a href="{{ route('services.car-rental') }}" class="font-inter text-sm tracking-widest uppercase text-white/60 hover:text-gold transition-colors">🚗 Car Rental</a>
                        <a href="{{ route('services.family-travel') }}" class="font-inter text-sm tracking-widest uppercase text-white/60 hover:text-gold transition-colors">👨‍👩‍👧‍👦 Family Travel</a>
                        <a href="{{ route('services.vvip') }}" class="font-inter text-sm tracking-widest uppercase text-white/60 hover:text-gold transition-colors">👑 VVIP Fleet</a>
                        <a href="{{ route('services.cargo') }}" class="font-inter text-sm tracking-widest uppercase text-white/60 hover:text-gold transition-colors">📦 Cargo Logistics</a>
                    </div>
                </div>

                <a href="{{ route('fleet') }}"
                   class="font-cormorant text-3xl font-light text-white hover:text-gold transition-colors duration-200 mobile-nav-link">
                   Fleet
                </a>
                <a href="{{ route('booking') }}"
                   class="font-cormorant text-3xl font-light text-white hover:text-gold transition-colors duration-200 mobile-nav-link">
                   Booking
                </a>
                <a href="{{ route('check-booking') }}"
                   class="font-cormorant text-3xl font-light text-white hover:text-gold transition-colors duration-200 mobile-nav-link">
                   Cek Booking
                </a>
                <a href="{{ route('contact') }}"
                   class="font-cormorant text-3xl font-light text-white hover:text-gold transition-colors duration-200 mobile-nav-link">
                   Contact
                </a>
            </nav>

            <div class="mt-auto">
                <div class="w-12 h-px bg-gold mb-6"></div>
                <a href="{{ route('booking') }}" class="btn-gold w-full text-center">
                    Temukan Armada Anda
                </a>
            </div>
        </div>
    </div>
</header>
