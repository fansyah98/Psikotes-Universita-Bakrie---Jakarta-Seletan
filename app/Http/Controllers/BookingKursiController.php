<?php

namespace App\Http\Controllers;

use App\Models\BookingKursi;
use App\Models\Flim;
use App\Models\Jadwal;
use App\Models\Kursi;
use Illuminate\Support\Str;

use Illuminate\Http\Request;

class BookingKursiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{

    $kodeBooking = 'BK' . date('Ymd') . '-' . strtoupper(Str::random(4));

    $flim = Flim::all();
    $jadwal = Jadwal::with(['flim', 'studio'])->get();
    $kursi = Kursi::whereNotIn('id', BookingKursi::pluck('id_kursi'))->get();
    return view('booking.form-booking', compact('flim', 'jadwal', 'kursi' , 'kodeBooking'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // Validasi
        $request->validate([
            'booking_code' => 'required',
            'nama_pemesan' => 'required|string',
            'id_jadwal' => 'required',
            'id_kursi' => 'required'
        ]);

        // Generate Kode Booking
        $booking_code = 'BK' . date('Ymd') . '-' . Str::upper(Str::random(5));

        // Simpan ke DB
        BookingKursi::create([
            'booking_code'  => $booking_code,
            'nama_pemesan'  => $request->nama_pemesan,
            // 'judul'  => $request->judul,
            'id_jadwal'     => $request->id_jadwal,
            'id_kursi'      => $request->id_kursi,
        ]);

        return redirect()->route('booking.index')->with('success', 'Booking berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BookingKursi $bookingKursi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BookingKursi $bookingKursi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BookingKursi $bookingKursi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BookingKursi $bookingKursi)
    {
        //
    }
}
