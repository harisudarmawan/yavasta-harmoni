<x-app-layout>
    <x-slot name="title">Get Quote — Cargo Logistics</x-slot>
    <x-slot name="description">Dapatkan penawaran harga kargo terbaik dari PT Yavasta Tiga Harmoni. Pengiriman domestik dan internasional dengan harga kompetitif.</x-slot>

    <!-- Header -->
    <section class="pt-36 pb-12 px-6 lg:px-12 xl:px-20 border-b border-gold/10">
        <div class="max-w-2xl">
            <p class="section-subtitle mb-4">Cargo Logistics</p>
            <h1 class="section-title mb-4">Minta <span class="text-gold">Penawaran</span></h1>
            <div class="w-12 h-px bg-gold mb-6"></div>
            <p class="font-inter text-sm text-white/40 leading-relaxed">
                Isi formulir di bawah dan tim logistik kami akan memberikan penawaran terbaik dalam 2 jam kerja.
            </p>
        </div>
    </section>

    <!-- Quote Form -->
    <section class="px-6 lg:px-12 xl:px-20 py-16">
        @if(session('success'))
        <div class="mb-8 p-4 border border-gold/30 bg-gold/5 text-gold font-inter text-sm" role="alert" id="quote-success">
            <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-12">
            <div class="xl:col-span-2">
                <form action="{{ route('quote.store') }}" method="POST"
                      id="quote-form"
                      aria-label="Form Permintaan Penawaran Kargo"
                      class="space-y-8">
                    @csrf

                    <fieldset class="border border-white/5 p-6">
                        <legend class="font-cormorant text-xl font-medium text-gold px-3 -ml-3">Informasi Pengirim</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label for="company_name" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Nama Perusahaan</label>
                                <input type="text" id="company_name" name="company_name"
                                       value="{{ old('company_name') }}"
                                       class="form-input-luxury"
                                       placeholder="PT / CV / Nama Usaha">
                            </div>
                            <div>
                                <label for="contact_name" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Nama Kontak *</label>
                                <input type="text" id="contact_name" name="contact_name"
                                       value="{{ old('contact_name') }}"
                                       class="form-input-luxury" required
                                       placeholder="Nama PIC">
                            </div>
                            <div>
                                <label for="quote_phone" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Telepon *</label>
                                <input type="tel" id="quote_phone" name="phone"
                                       value="{{ old('phone') }}"
                                       class="form-input-luxury" required
                                       placeholder="+62 8XX XXXX XXXX">
                            </div>
                            <div>
                                <label for="quote_email" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Email *</label>
                                <input type="email" id="quote_email" name="email"
                                       value="{{ old('email') }}"
                                       class="form-input-luxury" required
                                       placeholder="email@perusahaan.com">
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="border border-white/5 p-6">
                        <legend class="font-cormorant text-xl font-medium text-gold px-3 -ml-3">Detail Kargo</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label for="cargo_origin" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Kota Asal *</label>
                                <input type="text" id="cargo_origin" name="origin"
                                       value="{{ old('origin') }}"
                                       class="form-input-luxury" required
                                       placeholder="Kota atau alamat asal">
                            </div>
                            <div>
                                <label for="cargo_destination" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Kota Tujuan *</label>
                                <input type="text" id="cargo_destination" name="destination"
                                       value="{{ old('destination') }}"
                                       class="form-input-luxury" required
                                       placeholder="Kota atau alamat tujuan">
                            </div>
                            <div>
                                <label for="cargo_type" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Jenis Barang *</label>
                                <div class="relative">
                                    <select id="cargo_type" name="cargo_type"
                                            class="form-select-luxury pr-10" required>
                                        <option value="" disabled selected class="bg-charcoal-light">Pilih jenis barang</option>
                                        <option value="general" class="bg-charcoal-light">Barang Umum</option>
                                        <option value="electronics" class="bg-charcoal-light">Elektronik</option>
                                        <option value="furniture" class="bg-charcoal-light">Furnitur</option>
                                        <option value="machinery" class="bg-charcoal-light">Mesin/Industri</option>
                                        <option value="cold-chain" class="bg-charcoal-light">Cold Chain (Frozen)</option>
                                        <option value="hazmat" class="bg-charcoal-light">B3 / Hazmat</option>
                                        <option value="oversized" class="bg-charcoal-light">Oversized</option>
                                    </select>
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gold pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <label for="shipment_date" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Tanggal Pengiriman *</label>
                                <input type="date" id="shipment_date" name="shipment_date"
                                       value="{{ old('shipment_date') }}"
                                       min="{{ now()->format('Y-m-d') }}"
                                       class="form-input-luxury [color-scheme:dark]" required>
                            </div>
                            <div>
                                <label for="cargo_weight" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Berat Kargo (kg) *</label>
                                <input type="number" id="cargo_weight" name="cargo_weight"
                                       value="{{ old('cargo_weight') }}"
                                       class="form-input-luxury" required min="1"
                                       placeholder="Contoh: 500">
                            </div>
                            <div>
                                <label for="cargo_volume" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Volume (m³)</label>
                                <input type="number" id="cargo_volume" name="cargo_volume"
                                       value="{{ old('cargo_volume') }}"
                                       class="form-input-luxury" step="0.1" min="0"
                                       placeholder="Contoh: 2.5">
                            </div>
                            <div class="md:col-span-2">
                                <label for="quote_notes" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Keterangan Tambahan</label>
                                <textarea id="quote_notes" name="notes" rows="4"
                                          class="form-input-luxury resize-none"
                                          placeholder="Informasi tambahan tentang barang, instruksi khusus, dll...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </fieldset>

                    <button type="submit" class="btn-gold w-full py-4 text-sm tracking-[0.2em]" id="quote-submit-btn">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Kirim Permintaan Penawaran
                    </button>
                </form>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('images/cargo-logistics.png') }}" alt="Cargo Logistics Yavasta" class="w-full h-48 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal/90 to-transparent flex items-end p-5">
                        <p class="font-cormorant text-xl text-white">Layanan Kargo <span class="text-gold">Terpercaya</span></p>
                    </div>
                </div>
                <div class="border border-white/5 p-5">
                    <h3 class="font-cormorant text-xl font-medium text-gold mb-4">Keunggulan Cargo Kami</h3>
                    <ul class="space-y-2 font-inter text-sm text-white/50">
                        <li class="flex gap-2"><span class="text-gold">✓</span> GPS Tracking Realtime</li>
                        <li class="flex gap-2"><span class="text-gold">✓</span> Asuransi Kargo</li>
                        <li class="flex gap-2"><span class="text-gold">✓</span> Domestik & Internasional</li>
                        <li class="flex gap-2"><span class="text-gold">✓</span> Cold Chain Available</li>
                        <li class="flex gap-2"><span class="text-gold">✓</span> Door-to-Door Service</li>
                        <li class="flex gap-2"><span class="text-gold">✓</span> Penawaran dalam 2 Jam</li>
                    </ul>
                </div>
                <div class="border border-gold/20 p-5 bg-gold/5">
                    <h3 class="font-cormorant text-lg font-medium text-gold mb-2">Diskusi Langsung</h3>
                    <p class="font-inter text-xs text-white/40 mb-4 leading-relaxed">Butuh konsultasi sebelum request quote?</p>
                    <a href="https://wa.me/62812XXXXXXXX"
                       class="btn-gold-outline w-full text-xs py-2.5"
                       id="quote-wa-btn"
                       target="_blank">
                        WhatsApp Team Kargo
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
