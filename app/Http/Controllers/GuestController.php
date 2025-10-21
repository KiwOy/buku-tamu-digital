<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GuestController extends Controller
{
    public function dashboard($qrCode)
    {
        $guest = Guest::where('qr_code', $qrCode)->with('event')->firstOrFail();
        return view('guest.dashboard', compact('guest'));
    }

    public function scanQr(Request $request, $qrCode)
    {
        $guest = Guest::where('qr_code', $qrCode)->firstOrFail();
        
        if ($guest->status_kehadiran === 'belum_hadir') {
            $guest->update([
                'status_kehadiran' => 'hadir',
                'waktu_scan' => Carbon::now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Selamat datang! Silahkan tunjukkan hasil ini ke meja receptionist untuk mengambil souvenir',
            'guest' => $guest
        ]);
    }
}
