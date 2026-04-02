<x-app-layout>
    <x-slot name="title">Hubungi Kami</x-slot>
    <x-slot name="description">Hubungi PT Yavasta Tiga Harmoni untuk informasi layanan, reservasi armada, dan penawaran khusus. Kami siap melayani Anda 24/7.</x-slot>

    <!-- Page Header -->
    <section class="pt-36 pb-12 px-6 lg:px-12 xl:px-20 border-b border-gold/10">
        <div class="max-w-2xl">
            <p class="section-subtitle mb-4">Kontak Kami</p>
            <h1 class="section-title mb-4">Hubungi <span class="text-gold">Kami</span></h1>
            <div class="w-12 h-px bg-gold"></div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="px-6 lg:px-12 xl:px-20 py-16">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-12">

            <!-- Contact Form -->
            <div class="xl:col-span-2">
                @if(session('success'))
                <div class="mb-8 p-4 border border-gold/30 bg-gold/5 text-gold font-inter text-sm" role="alert">
                    <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST"
                      id="contact-form"
                      aria-label="Formulir Kontak"
                      class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="contact_name" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Nama Lengkap *</label>
                            <input type="text" id="contact_name" name="name" value="{{ old('name') }}"
                                   class="form-input-luxury" placeholder="Nama Anda" required>
                        </div>
                        <div>
                            <label for="contact_email" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Email *</label>
                            <input type="email" id="contact_email" name="email" value="{{ old('email') }}"
                                   class="form-input-luxury" placeholder="email@anda.com" required>
                        </div>
                        <div>
                            <label for="contact_phone" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Telepon</label>
                            <input type="tel" id="contact_phone" name="phone" value="{{ old('phone') }}"
                                   class="form-input-luxury" placeholder="+62 8XX XXXX XXXX">
                        </div>
                        <div>
                            <label for="contact_subject" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Subjek</label>
                            <div class="relative">
                                <select id="contact_subject" name="subject" class="form-select-luxury pr-10">
                                    <option value="general" class="bg-charcoal-light">Informasi Umum</option>
                                    <option value="booking" class="bg-charcoal-light">Reservasi Armada</option>
                                    <option value="cargo" class="bg-charcoal-light">Cargo Logistics</option>
                                    <option value="complaint" class="bg-charcoal-light">Keluhan</option>
                                    <option value="partnership" class="bg-charcoal-light">Kerjasama</option>
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gold pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label for="contact_message" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Pesan *</label>
                            <textarea id="contact_message" name="message" rows="6"
                                      class="form-input-luxury resize-none"
                                      placeholder="Tulis pesan Anda di sini..." required>{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn-gold py-4 px-10 text-sm tracking-[0.2em]" id="contact-submit-btn">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="space-y-6">
                @foreach([
                    ['Kantor Pusat', 'Jl. Premium Business Park No. 12, Jakarta Selatan, DKI Jakarta 12560', 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['Telepon Kantor', '+62 21 XXXX XXXX\nSenin — Jumat, 08.00 — 17.00', 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
                    ['Email', 'info@yavasta.co.id\nbooking@yavasta.co.id', 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['WhatsApp 24/7', '+62 812 XXXX XXXX\nLayanan darurat tersedia 24 jam', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ] as [$label, $value, $icon])
                <div class="border border-white/5 p-5 hover:border-gold/20 transition-colors duration-300">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 flex-shrink-0 border border-gold/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-inter text-xs tracking-widest uppercase text-gold/70 mb-1">{{ $label }}</p>
                            <p class="font-inter text-sm text-white/60 leading-relaxed whitespace-pre-line">{{ $value }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
