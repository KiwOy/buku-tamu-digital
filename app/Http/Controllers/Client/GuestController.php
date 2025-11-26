<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

// Import Endroid QR Code
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;

class GuestController extends Controller
{
    /**
     * Display listing of guests (seperti Admin)
     */
    public function index(Request $request): View
    {
        // Client bisa lihat SEMUA event (yang dibuat Admin/EO)
        $events = Event::orderBy('created_at', 'desc')->get();

        // Query guests dengan filter event (sama seperti Admin)
        $query = Guest::with('event');

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        $guests = $query->latest()->paginate(15);

        // Statistik per event
        $stats = [
            'total' => 0,
            'hadir' => 0,
            'belum_hadir' => 0,
            'percentage' => 0,
        ];

        if ($request->filled('event_id')) {
            $stats['total'] = Guest::where('event_id', $request->event_id)->count();
            $stats['hadir'] = Guest::where('event_id', $request->event_id)
                                  ->where('status_kehadiran', 'hadir')
                                  ->count();
            $stats['belum_hadir'] = $stats['total'] - $stats['hadir'];
            $stats['percentage'] = $stats['total'] > 0 
                                  ? round(($stats['hadir'] / $stats['total']) * 100, 1) 
                                  : 0;
        }

        return view('client.guests.index', compact('guests', 'events', 'stats'));
    }

    /**
     * Show form to create new guest
     */
    public function create(): View
    {
        // Client bisa pilih dari semua event yang ada
        $events = Event::whereIn('status', ['aktif', 'draft'])->get();

        return view('client.guests.create', compact('events'));
    }

    /**
     * Store new guest (sama seperti Admin)
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nomor_kontak' => 'required|string|max:20',
        ]);

        // Validasi event exists
        $event = Event::findOrFail($validated['event_id']);

        // Buat guest baru
        $guest = Guest::create([
            'event_id' => $validated['event_id'],
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'nomor_kontak' => $validated['nomor_kontak'],
            'qr_code' => Str::random(32),
            'status_kehadiran' => 'belum_hadir',
        ]);

        // Generate QR Code
        $this->generateQrCodeFile($guest);

        return redirect()->route('client.guests.index', ['event_id' => $validated['event_id']])
                        ->with('success', 'Tamu berhasil ditambahkan dengan QR Code!');
    }

    /**
     * Show detail guest
     */
    public function show(Guest $guest): View
    {
        // Regenerate QR Code jika belum ada
        if (!$guest->qr_code) {
            $guest->qr_code = Str::random(32);
            $guest->save();
        }

        $this->generateQrCodeFile($guest);

        $qrCodePath = 'qrcodes/' . $guest->id . '.png';
        $qrCodeExists = file_exists(public_path($qrCodePath));

        return view('client.guests.show', compact('guest', 'qrCodePath', 'qrCodeExists'));
    }

    /**
     * Show edit form
     */
    public function edit(Guest $guest): View
    {
        $events = Event::all();

        return view('client.guests.edit', compact('guest', 'events'));
    }

    /**
     * Update guest data
     */
    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nomor_kontak' => 'required|string|max:20',
        ]);

        $guest->update($validated);
        $this->generateQrCodeFile($guest);

        return redirect()->route('client.guests.index', ['event_id' => $guest->event_id])
                        ->with('success', 'Data tamu berhasil diupdate!');
    }

    /**
     * Delete guest
     */
    public function destroy(Guest $guest): RedirectResponse
    {
        $eventId = $guest->event_id;
        
        // Hapus QR Code file
        $qrCodePath = public_path('qrcodes/' . $guest->id . '.png');
        if (file_exists($qrCodePath)) {
            unlink($qrCodePath);
        }
        
        $guest->delete();
        
        return redirect()->route('client.guests.index', ['event_id' => $eventId])
                        ->with('success', 'Tamu berhasil dihapus!');
    }

    /**
     * Generate QR Code file (sama seperti Admin)
     */
    private function generateQrCodeFile(Guest $guest): bool
    {
        try {
            $qrCodeFolder = public_path('qrcodes');
            if (!file_exists($qrCodeFolder)) {
                mkdir($qrCodeFolder, 0755, true);
            }

            $qrCodePath = $qrCodeFolder . '/' . $guest->id . '.png';
            
            $result = Builder::create()
                ->writer(new PngWriter())
                ->writerOptions([])
                ->data(route('guest.dashboard', $guest->qr_code))
                ->encoding(new Encoding('UTF-8'))
                ->errorCorrectionLevel(ErrorCorrectionLevel::High)
                ->size(300)
                ->margin(10)
                ->roundBlockSizeMode(RoundBlockSizeMode::Margin)
                ->build();
            
            $result->saveToFile($qrCodePath);

            Log::info("QR Code generated for guest #{$guest->id}: {$guest->nama} by Client");
            return true;

        } catch (\Exception $e) {
            Log::error("QR Code generation failed for guest #{$guest->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Share via WhatsApp (sama seperti Admin)
     */
    public function shareWhatsapp(Guest $guest): RedirectResponse
    {
        if (!$guest->qr_code) {
            $guest->qr_code = Str::random(32);
            $guest->save();
        }

        $this->generateQrCodeFile($guest);

        $whatsappNumber = preg_replace('/[^0-9]/', '', $guest->nomor_kontak);
        if (substr($whatsappNumber, 0, 1) === '0') {
            $whatsappNumber = '62' . substr($whatsappNumber, 1);
        }

        $dashboardUrl = route('guest.dashboard', $guest->qr_code);
        $message = "Halo *{$guest->nama}*,\n\n";
        $message .= "Anda diundang ke acara: *{$guest->event->nama_event}*! 🎉\n\n";
        $message .= "📅 Waktu: " . ($guest->event->waktu_mulai ? $guest->event->waktu_mulai->format('d M Y, H:i') : '-') . "\n";
        $message .= "📍 Lokasi: " . ($guest->event->lokasi ?? '-') . "\n\n";
        $message .= "Silakan akses dashboard Anda melalui link berikut:\n";
        $message .= "{$dashboardUrl}\n\n";
        $message .= "Atau scan QR Code yang terlampir saat hadir di acara.\n\n";
        $message .= "Terima kasih! 😊";

        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);

        return redirect($whatsappUrl);
    }
}
