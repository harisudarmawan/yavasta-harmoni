<x-app-layout>
    <x-slot name="title">Cek Status Booking - PT Yavasta Tiga Harmoni</x-slot>
<!-- Header Padding -->
<div class="pt-24 lg:pt-32"></div>

<section class="py-12 lg:py-20 bg-charcoal min-h-[60vh] flex items-center">
    <div class="container mx-auto px-6 lg:px-20 max-w-4xl relative z-10">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="font-cormorant text-4xl lg:text-5xl font-light text-white mb-4">
                Cek <span class="text-gold font-bold">Status Booking</span>
            </h1>
            <p class="font-inter text-white/70 max-w-lg mx-auto">
                Silakan masukkan Nomor Tiket (Booking Code) dan Nomor Telepon yang Anda gunakan saat pemesanan untuk melacak status perjalanan Anda.
            </p>
        </div>

        <!-- Check Form -->
        <div class="glass flex flex-col p-8 md:p-10 border border-gold/20 relative mx-auto max-w-2xl overflow-hidden rounded-lg">
            
            @if(session('error'))
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('check-booking.submit') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="booking_code" class="block font-inter text-sm text-white/80 mb-2">Nomor Tiket (YVT-XXXXXX) <span class="text-gold">*</span></label>
                    <input type="text" id="booking_code" name="booking_code" value="{{ old('booking_code') }}" required
                           class="w-full bg-white/5 border border-white/10 rounded-none px-4 py-3 text-white focus:outline-none focus:border-gold transition-colors font-inter placeholder:text-white/30"
                           placeholder="Contoh: YVT-A1B2C3">
                    @error('booking_code')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block font-inter text-sm text-white/80 mb-2">Nomor Telepon <span class="text-gold">*</span></label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                           class="w-full bg-white/5 border border-white/10 rounded-none px-4 py-3 text-white focus:outline-none focus:border-gold transition-colors font-inter placeholder:text-white/30"
                           placeholder="Masukkan nomor telepon saat memesan">
                    @error('phone')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full btn-gold">
                        Cek Status
                    </button>
                </div>
            </form>

            <!-- Search Result -->
            @if(isset($booking))
                <div class="mt-10 pt-8 border-t border-white/10 animate-fade-in-up">
                    <h2 class="font-cormorant text-2xl text-gold mb-6 text-center">Detail Pesanan Anda</h2>
                    
                    <div class="bg-white/5 border border-white/10 p-6 rounded-lg font-inter text-sm space-y-4">
                        
                        <!-- Status Badge -->
                        <div class="flex justify-between items-center pb-4 border-b border-white/10">
                            <span class="text-white/60">Status</span>
                            @if($booking->status === 'pending')
                                <span class="px-3 py-1 bg-amber-500/20 text-amber-300 border border-amber-500/30 rounded-full font-medium">Pending</span>
                            @elseif($booking->status === 'confirmed')
                                <span class="px-3 py-1 bg-blue-500/20 text-blue-300 border border-blue-500/30 rounded-full font-medium">Confirmed</span>
                            @elseif($booking->status === 'completed')
                                <span class="px-3 py-1 bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 rounded-full font-medium">Completed</span>
                            @else
                                <span class="px-3 py-1 bg-red-500/20 text-red-300 border border-red-500/30 rounded-full font-medium">Cancelled</span>
                            @endif
                        </div>

                        <div class="flex flex-col md:flex-row justify-between gap-2 pb-2">
                            <span class="text-white/60">Nama Pemesan</span>
                            <span class="text-white font-medium text-right">{{ $booking->full_name }}</span>
                        </div>
                        
                        <div class="flex flex-col md:flex-row justify-between gap-2 pb-2">
                            <span class="text-white/60">Jenis Layanan</span>
                            <span class="text-white font-medium text-right capitalize">{{ str_replace('-', ' ', $booking->service_type) }}</span>
                        </div>

                        <div class="flex flex-col md:flex-row justify-between gap-2 pb-2">
                            <span class="text-white/60">Rute</span>
                            <span class="text-white font-medium text-right">{{ $booking->pickup_location }} &rarr; {{ $booking->destination }}</span>
                        </div>

                        <div class="flex flex-col md:flex-row justify-between gap-2 pb-2">
                            <span class="text-white/60">Tanggal Berangkat</span>
                            <span class="text-white font-medium text-right">{{ \Carbon\Carbon::parse($booking->departure_date)->format('d F Y') }}</span>
                        </div>
                        
                        @if($booking->return_date)
                        <div class="flex flex-col md:flex-row justify-between gap-2 pb-2">
                            <span class="text-white/60">Tanggal Kembali</span>
                            <span class="text-white font-medium text-right">{{ \Carbon\Carbon::parse($booking->return_date)->format('d F Y') }}</span>
                        </div>
                        @endif

                    </div>
                </div>
            @endif

        </div>
    </div>
</section>

</x-app-layout>
