<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Fleet page with all vehicle data.
     */
    public function fleet(): \Illuminate\View\View
    {
        $fleet = $this->getFleetData();

        return view('pages.fleet', compact('fleet'));
    }

    /**
     * Car Rental service page.
     */
    public function carRental(): \Illuminate\View\View
    {
        $vehicles = collect($this->getFleetData())
            ->where('category', 'Car Rental')
            ->values()
            ->all();

        return view('pages.service', [
            'serviceTitle'    => 'Sewa Mobil Mewah',
            'serviceSubtitle' => 'Premium Car Rental — Alphard & Velfire',
            'description'     => 'Nikmati perjalanan eksklusif dengan armada Alphard dan Velfire terbaru kami. Dilengkapi driver profesional berpengalaman siap mengantar Anda ke mana saja.',
            'vehicles'        => $vehicles,
            'serviceKey'      => 'car-rental',
        ]);
    }

    /**
     * Family Travel service page.
     */
    public function familyTravel(): \Illuminate\View\View
    {
        $vehicles = collect($this->getFleetData())
            ->where('category', 'Family')
            ->values()
            ->all();

        return view('pages.service', [
            'serviceTitle'    => 'Travel Keluarga',
            'serviceSubtitle' => 'Family Travel — Luxury Van',
            'description'     => 'Perjalanan keluarga yang nyaman dan aman dengan armada luas berkapasitas hingga 12 orang. Sempurna untuk liburan, pernikahan, atau acara keluarga.',
            'vehicles'        => $vehicles,
            'serviceKey'      => 'family-travel',
        ]);
    }

    /**
     * VVIP service page.
     */
    public function vvip(): \Illuminate\View\View
    {
        $vehicles = collect($this->getFleetData())
            ->where('category', 'VVIP')
            ->values()
            ->all();

        return view('pages.service', [
            'serviceTitle'    => 'Layanan VVIP',
            'serviceSubtitle' => 'VVIP Events — Black Sedan',
            'description'     => 'Layanan eksklusif untuk tamu VIP, pejabat, dan eksekutif. Pengamanan maksimal, privasi terjaga, dengan kendaraan premium kelas dunia.',
            'vehicles'        => $vehicles,
            'serviceKey'      => 'vvip',
        ]);
    }

    /**
     * Cargo Logistics service page.
     */
    public function cargo(): \Illuminate\View\View
    {
        $vehicles = collect($this->getFleetData())
            ->where('category', 'Cargo')
            ->values()
            ->all();

        return view('pages.service', [
            'serviceTitle'    => 'Cargo Logistics',
            'serviceSubtitle' => 'Jasa Pengiriman Barang Terpercaya — Domestik & Internasional',
            'description'     => 'Solusi kargo profesional untuk kebutuhan bisnis Anda. Pengiriman aman, tepat waktu, dengan armada truk berkapasitas besar dan sistem pelacakan real-time.',
            'vehicles'        => $vehicles,
            'serviceKey'      => 'cargo',
        ]);
    }

    /**
     * Master fleet data — can later be migrated to DB.
     */
    private function getFleetData(): array
    {
        return [
            [
                'name'        => 'Toyota Alphard G',
                'slug'        => 'alphard-g',
                'type'        => 'MPV Premium',
                'category'    => 'Car Rental',
                'capacity'    => 7,
                'description' => 'Armada andalan kami dengan teknologi terkini, kursi kulit premium, dan audio entertainment canggih.',
                'features'    => ['Leather Seats', 'AC Dual Zone', 'USB Charging', 'Wifi On-Board'],
                'image'       => 'fleet-cars.png',
            ],
            [
                'name'        => 'Toyota Velfire ZG',
                'slug'        => 'velfire-zg',
                'type'        => 'MPV Executive',
                'category'    => 'Car Rental',
                'capacity'    => 7,
                'description' => 'Pilihan terbaik untuk eksklusivitas perjalanan bisnis dengan desain sporty dan interior mewah.',
                'features'    => ['Power Sliding Door', 'Ottoman Seat', 'Moonroof', 'Captain Seat'],
                'image'       => 'fleet-cars.png',
            ],
            [
                'name'        => 'Hyundai H1 Royale XG',
                'slug'        => 'h1-royale',
                'type'        => 'MPV Keluarga',
                'category'    => 'Family',
                'capacity'    => 8,
                'description' => 'Van keluarga premium berkapasitas 8 penumpang dengan ruang bagasi luas untuk perjalanan jauh.',
                'features'    => ['In-Car Entertainment', 'Rear AC', 'Extra Legroom', 'Child Safety Lock'],
                'image'       => 'fleet-cars.png',
            ],
            [
                'name'        => 'Toyota Hiace Premio',
                'slug'        => 'hiace-premio',
                'type'        => 'Van Premium',
                'category'    => 'Family',
                'capacity'    => 12,
                'description' => 'Solusi perjalanan grup keluarga besar dengan kapasitas 12 orang, nyaman dan terpercaya.',
                'features'    => ['Curtain Blinds', 'Luggage Rack', 'USB Ports', 'Emergency Exit'],
                'image'       => 'fleet-cars.png',
            ],
            [
                'name'        => 'Mercedes-Benz S-Class',
                'slug'        => 'mercedes-s-class',
                'type'        => 'Sedan Eksekutif',
                'category'    => 'VVIP',
                'capacity'    => 3,
                'description' => 'Definisi kemewahan sejati untuk tamu VVIP dan keperluan diplomatik dengan standar internasional.',
                'features'    => ['Armored Option', 'Privacy Glass', 'Massage Seats', 'Chauffeur Service'],
                'image'       => 'fleet-cars.png',
            ],
            [
                'name'        => 'BMW 7 Series',
                'slug'        => 'bmw-7-series',
                'type'        => 'Sedan Mewah',
                'category'    => 'VVIP',
                'capacity'    => 3,
                'description' => 'Penggabungan sempurna antara performa dinamis dan kemewahan interior untuk eksekutif kelas dunia.',
                'features'    => ['Panoramic Roof', 'Executive Lounge', 'Merino Leather', 'Display Key'],
                'image'       => 'hero-interior.png',
            ],
            [
                'name'        => 'Truk Fuso Canter',
                'slug'        => 'fuso-canter',
                'type'        => 'Cargo',
                'category'    => 'Cargo',
                'capacity'    => 3,
                'description' => 'Kendaraan kargo andalan untuk pengiriman barang skala menengah dengan jangkauan nasional.',
                'features'    => ['GPS Tracking', 'Sealed Container', 'Max 3 Ton', 'Insurance'],
                'image'       => 'cargo-logistics.png',
            ],
            [
                'name'        => 'Truk Hino Ranger',
                'slug'        => 'hino-ranger',
                'type'        => 'Cargo',
                'category'    => 'Cargo',
                'capacity'    => 2,
                'description' => 'Solusi kargo kapasitas besar untuk pengiriman industri dan distribusi barang dalam skala besar.',
                'features'    => ['GPS Tracking', 'Max 8 Ton', 'Cold Chain Option', 'Door-to-Door'],
                'image'       => 'cargo-logistics.png',
            ],
        ];
    }
}
