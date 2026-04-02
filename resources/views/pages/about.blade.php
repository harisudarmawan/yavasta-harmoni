<x-app-layout>
    <x-slot name="title">Tentang Kami</x-slot>
    <x-slot name="description">PT Yavasta Tiga Harmoni — Perusahaan transportasi premium terkemuka di Indonesia. Berpengalaman lebih dari 15 tahun melayani klien eksekutif, keluarga, dan korporasi.</x-slot>

    <!-- Page Hero -->
    <section class="relative pt-40 pb-20 px-6 lg:px-12 xl:px-20 overflow-hidden" aria-label="About Hero">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero-interior.png') }}" alt="Tentang PT Yavasta Tiga Harmoni" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-b from-charcoal/80 via-charcoal/90 to-charcoal"></div>
        </div>
        <div class="relative z-10 max-w-4xl">
            <p class="section-subtitle mb-4">Tentang Kami</p>
            <h1 class="section-title text-6xl md:text-7xl mb-6">Mengenal <span class="text-gold">Yavasta</span></h1>
            <div class="w-16 h-px bg-gold mb-8"></div>
            <p class="font-inter text-lg text-white/60 leading-relaxed max-w-2xl">
                Selama lebih dari 15 tahun, PT Yavasta Tiga Harmoni telah dipercaya sebagai mitra transportasi premium oleh ribuan klien di seluruh Indonesia.
            </p>
        </div>
    </section>

    <!-- Story Section -->
    <section class="px-6 lg:px-12 xl:px-20 py-20" aria-label="Kisah Kami">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center max-w-6xl mx-auto">
            <div>
                <p class="section-subtitle mb-4">Sejarah Kami</p>
                <h2 class="font-cormorant text-4xl font-light text-white mb-6">Dibangun di Atas<br><span class="text-gold">Kepercayaan</span></h2>
                <div class="w-12 h-px bg-gold mb-8"></div>
                <div class="space-y-4 font-inter text-sm text-white/50 leading-relaxed">
                    <p>PT Yavasta Tiga Harmoni didirikan pada tahun 2008 dengan visi sederhana namun kuat: memberikan standar transportasi premium yang belum pernah ada sebelumnya di Indonesia.</p>
                    <p>Berawal dari armada kecil 5 kendaraan, kini kami telah berkembang menjadi lebih dari 500 unit armada yang mencakup segala kebutuhan transportasi Anda.</p>
                    <p>Kami berkomitmen mempertahankan standar layanan tertinggi, memastikan setiap perjalanan menjadi pengalaman yang tak terlupakan bagi penumpang kami.</p>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -top-4 -left-4 w-full h-full border border-gold/10"></div>
                <img src="{{ asset('images/fleet-cars.png') }}" alt="Armada Yavasta" class="w-full h-96 object-cover relative z-10">
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="bg-charcoal-light border-t border-gold/10 px-6 lg:px-12 xl:px-20 py-20" aria-label="Nilai Perusahaan">
        <div class="text-center mb-16">
            <p class="section-subtitle mb-3">Fondasi Kami</p>
            <h2 class="section-title">Nilai Perusahaan</h2>
            <div class="gold-divider"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            @foreach([
                ['Integritas', 'Kami percaya bahwa kepercayaan dibangun melalui transparansi dan kejujuran dalam setiap aspek layanan.', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['Keunggulan', 'Standar premium bukan sekadar tujuan, melainkan komitmen kami kepada setiap pelanggan setia Yavasta.', 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
                ['Harmoni', 'Kami percaya pada keselarasan antara layanan prima, armada terbaik, dan kepuasan pelanggan yang sejati.', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
            ] as [$val, $desc, $icon])
            <div class="text-center p-8 border border-white/5 hover:border-gold/30 transition-colors duration-300 group">
                <div class="w-14 h-14 border border-gold/20 flex items-center justify-center mx-auto mb-6 group-hover:border-gold group-hover:bg-gold/5 transition-all duration-300">
                    <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/>
                    </svg>
                </div>
                <h3 class="font-cormorant text-2xl font-medium text-gold mb-3">{{ $val }}</h3>
                <p class="font-inter text-sm text-white/50 leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <!-- CTA -->
    <section class="px-6 lg:px-12 xl:px-20 py-20 text-center">
        <h2 class="font-cormorant text-4xl font-light text-white mb-6">Bergabunglah dengan <span class="text-gold">10.000+ Pelanggan</span> Puas Kami</h2>
        <a href="{{ route('booking') }}" class="btn-gold" id="about-cta">Mulai Perjalanan Anda</a>
    </section>
</x-app-layout>
