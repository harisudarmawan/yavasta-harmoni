<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Show the booking form.
     */
    public function index(Request $request): \Illuminate\View\View
    {
        return view('pages.booking');
    }

    /**
     * Store a new booking reservation.
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'full_name'      => ['required', 'string', 'max:100'],
            'phone'          => ['required', 'string', 'max:20'],
            'email'          => ['nullable', 'email', 'max:150'],
            'service_type'   => ['required', 'string', 'in:car-rental,family-travel,vvip,cargo'],
            'passengers'     => ['required', 'string'],
            'pickup_location'=> ['required', 'string', 'max:255'],
            'destination'    => ['required', 'string', 'max:255'],
            'departure_date' => ['required', 'date', 'after:now'],
            'return_date'    => ['nullable', 'date', 'after:departure_date'],
            'notes'          => ['nullable', 'string', 'max:1000'],
        ], [
            'full_name.required'       => 'Nama lengkap wajib diisi.',
            'phone.required'           => 'Nomor telepon wajib diisi.',
            'service_type.required'    => 'Pilih jenis layanan yang diinginkan.',
            'service_type.in'          => 'Jenis layanan tidak valid.',
            'passengers.required'      => 'Jumlah penumpang wajib dipilih.',
            'pickup_location.required' => 'Lokasi penjemputan wajib diisi.',
            'destination.required'     => 'Tujuan wajib diisi.',
            'departure_date.required'  => 'Tanggal keberangkatan wajib diisi.',
            'departure_date.after'     => 'Tanggal keberangkatan harus di masa mendatang.',
            'return_date.after'        => 'Tanggal kembali harus setelah tanggal berangkat.',
        ]);

        // Save to database
        $booking = \App\Models\Booking::create($validated + [
            'status' => 'pending',
            'booking_code' => 'YVT-' . strtoupper(substr(uniqid(), -6))
        ]);
        // TODO: Send WhatsApp/email notification

        return redirect()
            ->route('booking')
            ->with('success', 'Pemesanan Anda berhasil dikirim! Nomor referensi: YVT-' . strtoupper(substr(uniqid(), -6)) . '. Tim kami akan menghubungi Anda dalam 30 menit.');
    }

    /**
     * Show the cargo quote form.
     */
    public function quoteForm(): \Illuminate\View\View
    {
        return view('pages.quote');
    }

    /**
     * Handle Get Quote submission for cargo.
     */
    public function quote(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'company_name'  => ['nullable', 'string', 'max:150'],
            'contact_name'  => ['required', 'string', 'max:100'],
            'phone'         => ['required', 'string', 'max:20'],
            'email'         => ['required', 'email', 'max:150'],
            'origin'        => ['required', 'string', 'max:255'],
            'destination'   => ['required', 'string', 'max:255'],
            'cargo_type'    => ['required', 'string', 'max:100'],
            'cargo_weight'  => ['required', 'numeric', 'min:1'],
            'cargo_volume'  => ['nullable', 'numeric'],
            'shipment_date' => ['required', 'date', 'after_or_equal:today'],
            'notes'         => ['nullable', 'string', 'max:1000'],
        ]);

        // Save to DB
        \App\Models\CargoQuote::create($validated + ['status' => 'pending']);
        return redirect()
            ->route('quote')
            ->with('success', 'Permintaan penawaran kargo Anda telah diterima! Tim logistik kami akan menghubungi Anda dalam 2 jam kerja.');
    }

    /**
     * Show the check booking form.
     */
    public function checkForm(): \Illuminate\View\View
    {
        return view('pages.check-booking');
    }

    /**
     * Process check booking request.
     */
    public function checkSubmit(Request $request)
    {
        $validated = $request->validate([
            'booking_code' => ['required', 'string'],
            'phone'        => ['required', 'string'],
        ], [
            'booking_code.required' => 'Nomor tiket (Booking Code) wajib diisi.',
            'phone.required'        => 'Nomor telepon wajib diisi.',
        ]);

        $booking = \App\Models\Booking::where('booking_code', $validated['booking_code'])
            ->where('phone', $validated['phone'])
            ->first();

        if (!$booking) {
            return back()->withInput()->with('error', 'Pesanan tidak ditemukan. Pastikan Nomor Tiket dan Nomor Telepon sudah benar.');
        }

        return view('pages.check-booking', ['booking' => $booking]);
    }
}
