<x-app-layout>
    <x-slot name="title">Armada Kami</x-slot>
    <x-slot name="description">Lihat koleksi armada premium PT Yavasta Tiga Harmoni — Alphard, Velfire, Mercedes V-Class, Bus Pariwisata, dan Truk Cargo untuk semua kebutuhan Anda.</x-slot>

    <!-- Page Hero -->
    <section class="relative pt-40 pb-20 px-6 lg:px-12 xl:px-20 overflow-hidden" aria-label="Fleet Hero">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/fleet-cars.png') }}" alt="Armada Mewah Yavasta" class="w-full h-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-b from-charcoal/70 via-charcoal/85 to-charcoal"></div>
        </div>
        <div class="relative z-10 text-center max-w-3xl mx-auto">
            <p class="section-subtitle mb-4">Koleksi Kami</p>
            <h1 class="section-title text-6xl md:text-7xl mb-6">Armada <span class="text-gold">Premium</span></h1>
            <div class="gold-divider"></div>
            <p class="font-inter text-base text-white/50 mt-6 leading-relaxed">
                Setiap kendaraan dipilih dengan teliti untuk memastikan standar kenyamanan, keamanan, dan kemewahan tertinggi bagi Anda.
            </p>
        </div>
    </section>

    <!-- Fleet Grid -->
    <section class="px-6 lg:px-12 xl:px-20 py-20" aria-label="Daftar Armada">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @foreach($fleet as $vehicle)
            <article class="service-card group" id="fleet-{{ $loop->index }}">
                <div class="relative mb-5 overflow-hidden">
                    <img src="{{ asset('images/fleet-cars.png') }}"
                         alt="{{ $vehicle['name'] }}"
                         class="w-full h-52 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal-light/70 to-transparent"></div>
                    <div class="absolute top-3 right-3">
                        <span class="font-inter text-[9px] tracking-widest uppercase bg-gold text-charcoal px-2 py-0.5 font-semibold">{{ $vehicle['category'] }}</span>
                    </div>
                    <div class="absolute bottom-3 left-3">
                        <span class="font-inter text-xs text-gold font-medium">{{ $vehicle['capacity'] }} Penumpang</span>
                    </div>
                </div>
                <h3 class="font-cormorant text-2xl font-medium text-white mb-1 group-hover:text-gold transition-colors">{{ $vehicle['name'] }}</h3>
                <p class="font-inter text-xs tracking-widest text-gold/70 uppercase mb-3">{{ $vehicle['type'] }}</p>
                <p class="font-inter text-sm text-white/50 leading-relaxed mb-4">{{ $vehicle['description'] }}</p>

                <!-- Features -->
                <ul class="flex flex-wrap gap-2 mb-6">
                    @foreach($vehicle['features'] as $feature)
                    <li class="font-inter text-[10px] tracking-wider uppercase text-white/40 border border-white/10 px-2 py-1">{{ $feature }}</li>
                    @endforeach
                </ul>

                <a href="{{ route('booking') }}?vehicle={{ $vehicle['slug'] }}"
                   class="{{ $vehicle['type'] === 'Cargo' ? 'btn-gold-outline' : 'btn-gold' }} w-full text-xs py-3"
                   id="fleet-btn-{{ $loop->index }}">
                    {{ $vehicle['type'] === 'Cargo' ? 'Get Quote' : 'Book Now' }}
                </a>
            </article>
            @endforeach
        </div>
    </section>
</x-app-layout>
