<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Event;
use App\Imports\GuestsImport;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// ✅ IMPORT ENDROID QR CODE
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;

class GuestController extends Controller
{
    // =====================================================
    // CRUD METHODS
    // =====================================================

    public function index(Request $request): View
    {
        $events = Event::where('admin_id', Auth::guard('admin')->id())
                      ->orderBy('created_at', 'desc')
                      ->get();

        $query = Guest::whereHas('event', function($q) {
                        $q->where('admin_id', Auth::guard('admin')->id());
                    })
                    ->with('event');

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        $guests = $query->latest()->paginate(15);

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

        return view('admin.guests.index', compact('guests', 'events', 'stats'));
    }

    public function create(): View
    {
        $events = Event::where('admin_id', Auth::guard('admin')->id())
                      ->whereIn('status', ['aktif', 'draft'])
                      ->get();

        return view('admin.guests.create', compact('events'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nomor_kontak' => 'required|string|max:20',
        ]);

        $event = Event::where('id', $validated['event_id'])
                     ->where('admin_id', Auth::guard('admin')->id())
                     ->firstOrFail();

        $guest = Guest::create([
            'event_id' => $validated['event_id'],
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'nomor_kontak' => $validated['nomor_kontak'],
            'qr_code' => Str::random(32),
            'status_kehadiran' => 'belum_hadir',
        ]);

        $this->generateQrCodeFile($guest);

        return redirect()->route('admin.guests.index')
                        ->with('success', 'Tamu berhasil ditambahkan dengan QR Code!');
    }

    public function show(Guest $guest): View
    {
        if ($guest->event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        if (!$guest->qr_code) {
            $guest->qr_code = Str::random(32);
            $guest->save();
        }

        $this->generateQrCodeFile($guest);

        $qrCodePath = 'qrcodes/' . $guest->id . '.png';
        $qrCodeExists = file_exists(public_path($qrCodePath));

        return view('admin.guests.show', compact('guest', 'qrCodePath', 'qrCodeExists'));
    }

    // ✅ UPDATED: edit() - Tidak perlu $events lagi
    public function edit(Guest $guest): View
    {
        if ($guest->event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Tidak perlu ambil events karena form edit tidak punya dropdown event
        return view('admin.guests.edit', compact('guest'));
    }

    // ✅ UPDATED: update() - Hapus event_id dari validation
    public function update(Request $request, Guest $guest): RedirectResponse
    {
        if ($guest->event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Hanya validate 3 field, event_id tidak berubah
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_kontak' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        // Update hanya field yang divalidasi
        $guest->update($validated);
        
        // Regenerate QR Code
        $this->generateQrCodeFile($guest);

        return redirect()->route('admin.guests.index')
                        ->with('success', 'Data tamu berhasil diupdate!');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        if ($guest->event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $qrCodePath = public_path('qrcodes/' . $guest->id . '.png');
        if (file_exists($qrCodePath)) {
            unlink($qrCodePath);
        }
        
        $guest->delete();
        
        return redirect()->route('admin.guests.index')
                        ->with('success', 'Tamu berhasil dihapus!');
    }

    // =====================================================
    // QR CODE METHODS - ENDROID VERSION
    // =====================================================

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

            Log::info("QR Code generated for guest #{$guest->id}: {$guest->nama}");
            return true;

        } catch (\Exception $e) {
            Log::error("QR Code generation failed for guest #{$guest->id}: " . $e->getMessage());
            return false;
        }
    }

    public function shareWhatsapp(Guest $guest): RedirectResponse
    {
        if ($guest->event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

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

    // =====================================================
    // IMPORT EXCEL METHODS
    // =====================================================

    public function importForm(): View
    {
        $events = Event::where('admin_id', Auth::guard('admin')->id())
                      ->whereIn('status', ['aktif', 'draft'])
                      ->get();

        return view('admin.guests.import', compact('events'));
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        $event = Event::where('id', $request->event_id)
                     ->where('admin_id', Auth::guard('admin')->id())
                     ->firstOrFail();

        try {
            Excel::import(new GuestsImport($request->event_id), $request->file('file'));

            return redirect()->route('admin.guests.index', ['event_id' => $request->event_id])
                            ->with('success', 'Data tamu berhasil diimport dan QR Code telah digenerate!');

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            
            foreach ($failures as $failure) {
                $errorMessages[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
            }
            
            return redirect()->back()
                            ->with('error', 'Gagal import data: ' . implode(' | ', $errorMessages))
                            ->withInput();

        } catch (\Exception $e) {
            return redirect()->back()
                            ->with('error', 'Gagal import data: ' . $e->getMessage())
                            ->withInput();
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="template_import_tamu.xlsx"',
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setTitle('Data Tamu');
        
        $sheet->setCellValue('A1', 'nama');
        $sheet->setCellValue('B1', 'nomor_kontak');
        $sheet->setCellValue('C1', 'alamat');
        
        $sheet->setCellValue('A2', 'John Doe');
        $sheet->setCellValue('B2', '08123456789');
        $sheet->setCellValue('C2', 'Jl. Contoh No. 123, Jakarta');
        
        $sheet->setCellValue('A3', 'Jane Smith');
        $sheet->setCellValue('B3', '08987654321');
        $sheet->setCellValue('C3', 'Jl. Example No. 456, Bandung');

        $sheet->setCellValue('A4', 'Ahmad Rizki');
        $sheet->setCellValue('B4', '08567891234');
        $sheet->setCellValue('C4', 'Jl. Merdeka No. 789, Surabaya');

        $sheet->getStyle('A1:C1')->getFont()->setBold(true);
        $sheet->getStyle('A1:C1')->getFill()
              ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('FFD3D3D3');

        $sheet->getStyle('A1:C1')->getBorders()->getAllBorders()
              ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        foreach(range('A','C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $sheet->freezePane('A2');

        $writer = new Xlsx($spreadsheet);
        
        return response()->stream(
            function() use ($writer) {
                $writer->save('php://output');
            },
            200,
            $headers
        );
    }

    // =====================================================
    // PUBLIC GUEST DASHBOARD METHODS
    // =====================================================

    public function dashboard($qr_code)
    {
        $guest = Guest::where('qr_code', $qr_code)->with('event')->firstOrFail();
        return view('guests.dashboard', compact('guest'));
    }

    public function scanConfirmation($qr_code)
    {
        try {
            $guest = Guest::where('qr_code', $qr_code)->firstOrFail();
            
            $guest->update([
                'status_kehadiran' => 'hadir',
                'waktu_scan' => now(),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Kehadiran berhasil dikonfirmasi!',
                'data' => [
                    'nama' => $guest->nama,
                    'waktu_scan' => $guest->waktu_scan->format('d F Y, H:i'),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Scan confirmation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengkonfirmasi kehadiran.',
            ], 500);
        }
    }

    // =====================================================
    // QR SCANNER METHODS (untuk receptionist/petugas)
    // =====================================================

    /**
     * Halaman QR Scanner untuk petugas
     */
    public function scannerPage(): View
    {
        // Get events milik admin yang login dengan status aktif
        $events = Event::where('admin_id', Auth::guard('admin')->id())
                      ->whereIn('status', ['aktif', 'berlangsung'])
                      ->orderBy('waktu_mulai', 'desc')
                      ->get();
        
        // Get statistics untuk semua event admin
        $stats = [
            'total' => Guest::whereHas('event', function($q) {
                $q->where('admin_id', Auth::guard('admin')->id());
            })->count(),
            'hadir' => Guest::whereHas('event', function($q) {
                $q->where('admin_id', Auth::guard('admin')->id());
            })->where('status_kehadiran', 'hadir')->count(),
            'belum_hadir' => 0,
        ];
        
        $stats['belum_hadir'] = $stats['total'] - $stats['hadir'];
        
        return view('admin.scanner.index', compact('events', 'stats'));
    }

    /**
     * Verify QR Code dan update kehadiran
     */
    public function verifyScan(Request $request)
    {
        try {
            $rawQrCode = $request->input('qr_code');
            $qrCode = $this->extractQrCodeValue($rawQrCode);

            if (!$qrCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data QR Code tidak dikenali.',
                ], 422);
            }

            // Cari guest berdasarkan QR code
            $guest = Guest::where('qr_code', $qrCode)
                         ->whereHas('event', function($q) {
                             $q->where('admin_id', Auth::guard('admin')->id());
                         })
                         ->with('event')
                         ->first();

            if (!$guest) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR Code tidak valid atau tidak ditemukan.',
                ], 404);
            }

            // Cek apakah sudah hadir
            if ($guest->status_kehadiran === 'hadir') {
                return response()->json([
                    'success' => false,
                    'already_present' => true,
                    'message' => 'Tamu sudah melakukan check-in sebelumnya.',
                    'data' => [
                        'nama' => $guest->nama,
                        'event' => $guest->event->nama_event,
                        'alamat' => $guest->alamat,
                        'waktu_scan' => $guest->waktu_scan ? $guest->waktu_scan->format('d M Y, H:i') : '-',
                    ]
                ]);
            }

            // Update kehadiran
            $guest->update([
                'status_kehadiran' => 'hadir',
                'waktu_scan' => now(),
            ]);

            Log::info("Guest check-in: {$guest->nama} (ID: {$guest->id}) at " . now()->format('Y-m-d H:i:s'));

            return response()->json([
                'success' => true,
                'message' => 'Check-in berhasil! Selamat datang.',
                'data' => [
                    'nama' => $guest->nama,
                    'event' => $guest->event->nama_event,
                    'alamat' => $guest->alamat,
                    'waktu_scan' => $guest->waktu_scan->format('d M Y, H:i'),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('QR Scanner error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses QR Code.',
            ], 500);
        }
    }

    /**
     * Ambil nilai token QR code dari payload yang dipindai.
     */
    private function extractQrCodeValue($payload): ?string
    {
        if (!is_string($payload)) {
            return null;
        }

        $payload = trim($payload);
        if ($payload === '') {
            return null;
        }

        // Jika berformat URL, ambil segmen terakhir path
        if (filter_var($payload, FILTER_VALIDATE_URL)) {
            $path = parse_url($payload, PHP_URL_PATH);
            if ($path) {
                $segments = array_values(array_filter(explode('/', $path)));
                if (!empty($segments)) {
                    return end($segments);
                }
            }

            // Jika token dikirim via query parameter (backup)
            $query = parse_url($payload, PHP_URL_QUERY);
            if ($query) {
                parse_str($query, $params);
                if (!empty($params['qr_code'])) {
                    return $params['qr_code'];
                }
            }
        }

        // Tangani payload berbentuk 'qr_code=xxxx'
        if (preg_match('/qr_code=([A-Za-z0-9]+)/', $payload, $matches)) {
            return $matches[1];
        }

        // Deteksi blok alfanumerik panjang (biasanya token acak 32 karakter)
        if (preg_match('/([A-Za-z0-9]{16,})$/', $payload, $matches)) {
            return $matches[1];
        }

        return $payload;
    }
}
