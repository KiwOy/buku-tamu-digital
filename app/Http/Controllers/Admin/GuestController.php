<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class GuestController extends Controller
{
    /**
     * Menampilkan daftar semua tamu
     */
    public function index(): View
    {
        $guests = Guest::where('event_id', session('current_event_id', 1))->get();
        return view('admin.guests.index', compact('guests'));
    }

    /**
     * Menampilkan form tambah tamu baru
     */
    public function create(): View
    {
        return view('admin.guests.create');
    }

    /**
     * Menyimpan tamu baru ke database dan generate QR Code
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nomor_kontak' => 'required|string|max:20',
        ]);

        // Generate unique QR code string
        $qrCode = Str::random(32);

        // Create guest
        $guest = Guest::create([
            'event_id' => session('current_event_id', 1),
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'nomor_kontak' => $validated['nomor_kontak'],
            'qr_code' => $qrCode,
        ]);

        // Pastikan folder qrcodes ada
        $qrCodeFolder = public_path('qrcodes');
        if (!file_exists($qrCodeFolder)) {
            mkdir($qrCodeFolder, 0755, true);
        }

        // Generate QR Code image
        try {
            $qrCodePath = $qrCodeFolder . '/' . $guest->id . '.png';
            QrCode::format('png')
                  ->size(300)
                  ->margin(2)
                  ->generate(
                      route('guest.dashboard', $qrCode),
                      $qrCodePath
                  );
        } catch (\Exception $e) {
            Log::error('QR Code generation failed for guest ' . $guest->id . ': ' . $e->getMessage());
        }

        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil ditambahkan dengan QR Code!');
    }

    /**
     * Menampilkan detail tamu
     */
    public function show(Guest $guest): View
    {
        return view('admin.guests.show', compact('guest'));
    }

    /**
     * Menampilkan form edit tamu
     */
    public function edit(Guest $guest): View
    {
        return view('admin.guests.edit', compact('guest'));
    }

    /**
     * Update data tamu
     */
    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nomor_kontak' => 'required|string|max:20',
        ]);

        $guest->update($validated);

        return redirect()->route('admin.guests.index')->with('success', 'Data tamu berhasil diupdate!');
    }

    /**
     * Hapus tamu dan QR Code-nya
     */
    public function destroy(Guest $guest): RedirectResponse
    {
        // Hapus file QR Code jika ada
        $qrCodePath = public_path('qrcodes/' . $guest->id . '.png');
        if (file_exists($qrCodePath)) {
            unlink($qrCodePath);
        }
        
        $guest->delete();
        
        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil dihapus!');
    }

    /**
     * Generate QR Code manual (jika belum ada atau butuh regenerate)
     */
    public function generateQrManual(Guest $guest): RedirectResponse
    {
        // Generate QR code string jika belum ada
        if (!$guest->qr_code) {
            $guest->qr_code = Str::random(32);
            $guest->save();
        }

        // Pastikan folder ada
        $qrCodeFolder = public_path('qrcodes');
        if (!file_exists($qrCodeFolder)) {
            mkdir($qrCodeFolder, 0755, true);
        }

        try {
            $qrCodePath = $qrCodeFolder . '/' . $guest->id . '.png';
            
            // Generate QR Code
            QrCode::format('png')
                  ->size(300)
                  ->margin(2)
                  ->generate(
                      route('guest.dashboard', $guest->qr_code),
                      $qrCodePath
                  );
            
            return redirect()->back()->with('success', 'QR Code berhasil digenerate! Silakan buka modal lagi untuk melihat.');
        } catch (\Exception $e) {
            Log::error('Manual QR Code generation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal generate QR Code. Silakan coba lagi.');
        }
    }

    /**
     * Generate dan tampilkan QR Code di halaman terpisah
     */
    public function generateQr(Guest $guest)
    {
        // Generate QR Code jika belum ada
        if (!$guest->qr_code) {
            $guest->qr_code = Str::random(32);
            $guest->save();
        }

        // Path untuk QR Code
        $qrCodePath = 'qrcodes/' . $guest->id . '.png';
        $fullPath = public_path($qrCodePath);

        // Buat folder jika belum ada
        if (!file_exists(public_path('qrcodes'))) {
            mkdir(public_path('qrcodes'), 0755, true);
        }

        // Generate QR Code jika belum ada
        if (!file_exists($fullPath)) {
            try {
                QrCode::format('png')
                      ->size(300)
                      ->margin(2)
                      ->generate(
                          route('guest.dashboard', $guest->qr_code),
                          $fullPath
                      );
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Gagal generate QR Code: ' . $e->getMessage());
            }
        }

        // Return ke view untuk menampilkan QR Code
        return view('admin.guests.qr-code', compact('guest', 'qrCodePath'));
    }

    /**
     * Share QR Code via WhatsApp
     */
    public function shareWhatsapp(Guest $guest, Request $request): RedirectResponse
    {
        // Pastikan QR Code sudah ada
        if (!$guest->qr_code) {
            $guest->qr_code = Str::random(32);
            $guest->save();
        }

        // Generate QR Code jika belum ada
        $qrCodePath = 'qrcodes/' . $guest->id . '.png';
        $fullPath = public_path($qrCodePath);

        if (!file_exists(public_path('qrcodes'))) {
            mkdir(public_path('qrcodes'), 0755, true);
        }

        if (!file_exists($fullPath)) {
            try {
                QrCode::format('png')
                      ->size(300)
                      ->margin(2)
                      ->generate(
                          route('guest.dashboard', $guest->qr_code),
                          $fullPath
                      );
            } catch (\Exception $e) {
                Log::error('WhatsApp share QR generation failed: ' . $e->getMessage());
            }
        }

        // Format nomor WhatsApp
        $whatsappNumber = preg_replace('/[^0-9]/', '', $guest->nomor_kontak);

        // Jika nomor diawali 0, ganti dengan 62
        if (substr($whatsappNumber, 0, 1) === '0') {
            $whatsappNumber = '62' . substr($whatsappNumber, 1);
        }

        // URL Dashboard tamu
        $dashboardUrl = route('guest.dashboard', $guest->qr_code);

        // Pesan WhatsApp
        $message = "Halo *{$guest->nama}*,\n\n";
        $message .= "Anda diundang ke acara kami! 🎉\n\n";
        $message .= "Silakan akses dashboard Anda melalui link berikut:\n";
        $message .= "{$dashboardUrl}\n\n";
        $message .= "Atau scan QR Code yang terlampir saat hadir di acara.\n\n";
        $message .= "Terima kasih! 😊";

        // Redirect ke WhatsApp Web API
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);

        return redirect($whatsappUrl);
    }

    /**
     * Share QR Code (method lama untuk kompatibilitas)
     */
    public function shareQrCode(Guest $guest, Request $request): RedirectResponse
    {
        $method = $request->input('method');
        $qrUrl = route('guest.dashboard', $guest->qr_code);

        if ($method === 'whatsapp') {
            $whatsappNumber = preg_replace('/[^0-9]/', '', $guest->nomor_kontak);
            
            if (substr($whatsappNumber, 0, 1) === '0') {
                $whatsappNumber = '62' . substr($whatsappNumber, 1);
            }
            
            $message = "Halo {$guest->nama}, Anda diundang ke event. Akses dashboard Anda melalui: {$qrUrl}";
            $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);
            return redirect($whatsappUrl);
        }

        return back()->with('success', 'QR Code berhasil dibagikan!');
    }
}
