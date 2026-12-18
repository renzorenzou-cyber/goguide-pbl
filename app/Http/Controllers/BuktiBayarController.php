<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuktiBayarController extends Controller
{
    /** Bukti transfer wisatawan: hanya admin dan wisatawan pemilik booking. */
    public function show(Request $request, $id)
    {
        $booking = Booking::with('wisatawan')->findOrFail($id);
        $user = $request->user();

        $boleh = $user->role === 'admin'
            || ($booking->wisatawan && (int) $booking->wisatawan->id_user === (int) $user->id);
        abort_unless($boleh, 403);
        abort_unless($booking->bukti_bayar && Storage::exists($booking->bukti_bayar), 404, 'Bukti pembayaran tidak ditemukan.');

        return Storage::response($booking->bukti_bayar);
    }
}