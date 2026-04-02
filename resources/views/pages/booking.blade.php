<x-app-layout>
    <x-slot name="title">Booking</x-slot>
    <x-slot name="description">Pesan armada premium PT Yavasta Tiga Harmoni sekarang. Isi form booking dan kami akan konfirmasi dalam 30 menit.</x-slot>

    <!-- Page Header -->
    <section class="pt-36 pb-12 px-6 lg:px-12 xl:px-20 border-b border-gold/10" aria-label="Booking Header">
        <div class="max-w-2xl">
            <p class="section-subtitle mb-4">Reservasi Armada</p>
            <h1 class="section-title mb-4">Buat <span class="text-gold">Booking</span></h1>
            <div class="w-12 h-px bg-gold mb-6"></div>
            <p class="font-inter text-sm text-white/40 leading-relaxed">
                Isi formulir di bawah ini dan tim kami akan menghubungi Anda dalam 30 menit untuk konfirmasi pemesanan.
            </p>
        </div>
    </section>

    <!-- Booking Form -->
    <section class="px-6 lg:px-12 xl:px-20 py-16" aria-label="Form Booking">
        @if(session('success'))
        <div class="mb-8 p-4 border border-gold/30 bg-gold/5 text-gold font-inter text-sm" role="alert" id="booking-success">
            <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-12">
            <!-- Form -->
            <div class="xl:col-span-2">
                <form action="{{ route('booking.store') }}" method="POST"
                      id="booking-form"
                      aria-label="Formulir Booking Armada"
                      class="space-y-8">
                    @csrf

                    <!-- Personal Info -->
                    <fieldset class="border border-white/5 p-6">
                        <legend class="font-cormorant text-xl font-medium text-gold px-3 -ml-3">Informasi Pemesan</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label for="full_name" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Nama Lengkap *</label>
                                <input type="text" id="full_name" name="full_name"
                                       value="{{ old('full_name') }}"
                                       class="form-input-luxury @error('full_name') border-red-500/50 @enderror"
                                       placeholder="Masukkan nama lengkap" required>
                                @error('full_name')<p class="mt-1 font-inter text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Nomor Telepon *</label>
                                <input type="tel" id="phone" name="phone"
                                       value="{{ old('phone') }}"
                                       class="form-input-luxury @error('phone') border-red-500/50 @enderror"
                                       placeholder="+62 8XX XXXX XXXX" required>
                                @error('phone')<p class="mt-1 font-inter text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="email" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Email</label>
                                <input type="email" id="email" name="email"
                                       value="{{ old('email') }}"
                                       class="form-input-luxury"
                                       placeholder="email@contoh.com">
                            </div>
                        </div>
                    </fieldset>

                    <!-- Trip Info -->
                    <fieldset class="border border-white/5 p-6">
                        <legend class="font-cormorant text-xl font-medium text-gold px-3 -ml-3">Detail Perjalanan</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label for="service_type" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Jenis Layanan *</label>
                                <div class="relative">
                                    <select id="service_type" name="service_type"
                                            class="form-select-luxury pr-10 @error('service_type') border-red-500/50 @enderror"
                                            required>
                                        <option value="" disabled {{ old('service_type') ? '' : 'selected' }} class="bg-charcoal-light">Pilih Layanan</option>
                                        <option value="car-rental" {{ old('service_type', request('service')) === 'car-rental' ? 'selected' : '' }} class="bg-charcoal-light">Sewa Mobil Mewah</option>
                                        <option value="family-travel" {{ old('service_type', request('service')) === 'family-travel' ? 'selected' : '' }} class="bg-charcoal-light">Travel Keluarga</option>
                                        <option value="vvip" {{ old('service_type', request('service')) === 'vvip' ? 'selected' : '' }} class="bg-charcoal-light">Layanan VVIP</option>
                                        <option value="cargo" {{ old('service_type', request('service')) === 'cargo' ? 'selected' : '' }} class="bg-charcoal-light">Cargo Logistics</option>
                                    </select>
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gold pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                @error('service_type')<p class="mt-1 font-inter text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="passengers" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Jumlah Penumpang *</label>
                                <div class="relative">
                                    <select id="passengers" name="passengers"
                                            class="form-select-luxury pr-10" required>
                                        <option value="" disabled selected class="bg-charcoal-light">Pilih jumlah</option>
                                        <option value="1-2" {{ old('passengers') === '1-2' ? 'selected' : '' }} class="bg-charcoal-light">1 - 2 Orang</option>
                                        <option value="3-5" {{ old('passengers') === '3-5' ? 'selected' : '' }} class="bg-charcoal-light">3 - 5 Orang</option>
                                        <option value="6-10" {{ old('passengers') === '6-10' ? 'selected' : '' }} class="bg-charcoal-light">6 - 10 Orang</option>
                                        <option value="10+" {{ old('passengers') === '10+' ? 'selected' : '' }} class="bg-charcoal-light">10+ Orang</option>
                                    </select>
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gold pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <label for="pickup_location" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Lokasi Penjemputan *</label>
                                <input type="text" id="pickup_location" name="pickup_location"
                                       value="{{ old('pickup_location', request('pickup_location')) }}"
                                       class="form-input-luxury"
                                       placeholder="Alamat atau nama tempat" required>
                            </div>
                            <div>
                                <label for="destination" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Tujuan *</label>
                                <input type="text" id="destination" name="destination"
                                       value="{{ old('destination', request('destination')) }}"
                                       class="form-input-luxury"
                                       placeholder="Alamat atau nama tempat" required>
                            </div>
                            <div>
                                <label for="departure_date" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Tanggal & Waktu *</label>
                                <input type="datetime-local" id="departure_date" name="departure_date"
                                       value="{{ old('departure_date', request('travel_date')) }}"
                                       min="{{ now()->format('Y-m-d\TH:i') }}"
                                       class="form-input-luxury [color-scheme:dark]" required>
                            </div>
                            <div>
                                <label for="return_date" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Tanggal Kembali</label>
                                <input type="datetime-local" id="return_date" name="return_date"
                                       value="{{ old('return_date') }}"
                                       class="form-input-luxury [color-scheme:dark]">
                            </div>
                            <div class="md:col-span-2">
                                <label for="notes" class="block font-inter text-xs tracking-widest uppercase text-white/40 mb-2">Catatan Tambahan</label>
                                <textarea id="notes" name="notes" rows="4"
                                          class="form-input-luxury resize-none"
                                          placeholder="Permintaan khusus, kebutuhan tambahan, atau informasi lain...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </fieldset>

                    <button type="submit"
                            class="btn-gold w-full py-4 text-sm tracking-[0.2em]"
                            id="booking-submit-btn">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Konfirmasi Pemesanan
                    </button>
                </form>
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-6">
                <div class="border border-white/5 p-6">
                    <h3 class="font-cormorant text-xl font-medium text-gold mb-4">Informasi Penting</h3>
                    <ul class="space-y-3 font-inter text-sm text-white/50">
                        <li class="flex gap-2"><span class="text-gold">✓</span> Konfirmasi dalam 30 menit</li>
                        <li class="flex gap-2"><span class="text-gold">✓</span> Pembayaran DP 30% pada booking</li>
                        <li class="flex gap-2"><span class="text-gold">✓</span> Driver profesional & berseragam</li>
                        <li class="flex gap-2"><span class="text-gold">✓</span> Armada diasuransikan</li>
                        <li class="flex gap-2"><span class="text-gold">✓</span> Pembatalan gratis H-2</li>
                    </ul>
                </div>
                <div class="border border-gold/20 p-6 bg-gold/5">
                    <h3 class="font-cormorant text-xl font-medium text-gold mb-3">Butuh Bantuan?</h3>
                    <p class="font-inter text-sm text-white/50 mb-4">Tim kami siap membantu Anda 24/7.</p>
                    <a href="https://wa.me/62812XXXXXXXX"
                       class="btn-gold-outline w-full text-xs py-3"
                       id="booking-wa-help"
                       target="_blank">
                        Chat via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
