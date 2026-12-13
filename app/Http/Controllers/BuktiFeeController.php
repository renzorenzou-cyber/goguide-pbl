<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuktiFeeController extends Controller
{
    /** Bukti transfer fee: hanya admin dan guide pemilik booking. */
    public function show(Request $request, $id)
    {
        $booking = Booking::with('guide')->findOrFail($id);
        $user = $request->user();

        $boleh = $user->role === 'admin'
            || ($user->role === 'guide' && $booking->guide && (int) $booking->guide->id_user === (int) $user->id);
        abort_unless($boleh, 403);
        abort_unless($booking->bukti_bayar_guide && Storage::exists($booking->bukti_bayar_guide), 404, 'Bukti pembayaran tidak ditemukan.');

        return Storage::response($booking->bukti_bayar_guide);
    }
}