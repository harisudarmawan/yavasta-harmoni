<x-app-layout>
    <x-slot name="title">{{ $serviceTitle }}</x-slot>
    <x-slot name="description">PT Yavasta Tiga Harmoni — {{ $serviceSubtitle }}. {{ $description }}</x-slot>

    <!-- Page Hero -->
    <section class="relative pt-40 pb-20 px-6 lg:px-12 xl:px-20 overflow-hidden" aria-label="Service Hero">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/fleet-cars.png') }}" alt="{{ $serviceTitle }}" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-b from-charcoal/80 via-charcoal/90 to-charcoal"></div>
        </div>
        <div class="relative z-10 max-w-3xl">
            <p class="section-subtitle mb-4">Executive Services</p>
            <h1 class="section-title text-5xl md:text-6xl mb-4">{{ $serviceTitle }}</h1>
            <p class="font-inter text-sm tracking-widest uppercase text-gold/70 mb-6">{{ $serviceSubtitle }}</p>
            <div class="w-16 h-px bg-gold mb-8"></div>
            <p class="font-inter text-base text-white/50 leading-relaxed max-w-xl">{{ $description }}</p>
        </div>
    </section>

    <!-- Vehicles Grid -->
    <section class="px-6 lg:px-12 xl:px-20 py-20" aria-label="Armada {{ $serviceTitle }}">
        @if(count($vehicles) > 0)
        <div class="text-center mb-16">
            <p class="section-subtitle mb-3">Pilihan Armada</p>
            <h2 class="section-title">Armada <span class="text-gold">{{ $serviceTitle }}</span></h2>
            <div class="gold-divider"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @foreach($vehicles as $index => $vehicle)
            <article class="service-card group" id="service-vehicle-{{ $index }}">
                <div class="relative mb-5 overflow-hidden">
                    <img src="{{ asset('images/' . $vehicle['image']) }}"
                         alt="{{ $vehicle['name'] }}"
                         class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal-light/70 to-transparent"></div>
                    <div class="absolute top-3 right-3">
                        <span class="font-inter text-[9px] tracking-widest uppercase bg-gold text-charcoal px-2 py-0.5 font-semibold">{{ $vehicle['category'] }}</span>
                    </div>
                    <div class="absolute bottom-3 left-3">
                        <span class="font-inter text-xs text-gold">{{ $vehicle['capacity'] }} Penumpang</span>
                    </div>
                </div>
                <h3 class="font-cormorant text-2xl font-medium text-white mb-1 group-hover:text-gold transition-colors">{{ $vehicle['name'] }}</h3>
                <p class="font-inter text-xs tracking-widest text-gold/70 uppercase mb-3">{{ $vehicle['type'] }}</p>
                <p class="font-inter text-sm text-white/50 leading-relaxed mb-4">{{ $vehicle['description'] }}</p>
                <ul class="flex flex-wrap gap-2 mb-6">
                    @foreach($vehicle['features'] as $feat)
                    <li class="font-inter text-[10px] tracking-wider uppercase text-white/40 border border-white/10 px-2 py-1">{{ $feat }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('booking') }}?service={{ $serviceKey }}&vehicle={{ $vehicle['slug'] }}"
                   class="{{ $serviceKey === 'cargo' ? 'btn-gold-outline' : 'btn-gold' }} w-full text-xs py-3"
                   id="service-btn-{{ $index }}">
                    {{ $serviceKey === 'cargo' ? 'Get Quote' : 'Book Now' }}
                </a>
            </article>
            @endforeach
        </div>
        @else
        <div class="text-center py-20">
            <p class="font-cormorant text-3xl text-white/30">Armada sedang diperbarui</p>
            <a href="{{ route('contact') }}" class="btn-gold-outline mt-8 inline-flex">Hubungi Kami</a>
        </div>
        @endif
    </section>

    <!-- CTA -->
    <section class="bg-charcoal-light border-t border-gold/10 px-6 lg:px-12 xl:px-20 py-16 text-center">
        <h2 class="font-cormorant text-4xl font-light text-white mb-6">
            Siap Memesan <span class="text-gold">{{ $serviceTitle }}</span>?
        </h2>
        <div class="flex flex-wrap gap-4 justify-center">
            @if($serviceKey === 'cargo')
            <a href="{{ route('quote') }}" class="btn-gold" id="service-page-cta">Get Quote Sekarang</a>
            @else
            <a href="{{ route('booking') }}?service={{ $serviceKey }}" class="btn-gold" id="service-page-cta">Book Now</a>
            @endif
            <a href="{{ route('contact') }}" class="btn-ghost" id="service-page-contact">Tanya Tim Kami</a>
        </div>
    </section>
</x-app-layout>
