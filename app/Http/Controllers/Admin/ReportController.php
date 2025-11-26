<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Event;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman laporan dengan filter event
     */
    public function index(Request $request)
    {
        // Ambil semua event milik admin yang login
        $events = Event::where('admin_id', Auth::guard('admin')->id())
                      ->orderBy('created_at', 'desc')
                      ->get();
        
        // ✅ TIDAK ADA REDIRECT - Inisialisasi variabel
        $selectedEventId = $request->get('event_id');
        $event = null;
        $totalGuests = 0;
        $totalHadir = 0;
        $totalBelumHadir = 0;
        $guests = collect(); // Empty collection
        
        // ✅ Hanya proses jika ada event
        if ($events->count() > 0) {
            // Jika tidak ada event_id di request, ambil event yang aktif atau event pertama
            if (!$selectedEventId) {
                $activeEvent = $events->where('status', 'aktif')->first();
                $selectedEventId = $activeEvent ? $activeEvent->id : $events->first()->id;
            }
            
            // Ambil data event yang dipilih
            $event = Event::find($selectedEventId);
            
            // Validasi event exists dan milik admin ini
            if ($event && $event->admin_id === Auth::guard('admin')->id()) {
                // Statistik kehadiran
                $totalGuests = Guest::where('event_id', $selectedEventId)->count();
                $totalHadir = Guest::where('event_id', $selectedEventId)
                    ->where('status_kehadiran', 'hadir')
                    ->count();
                $totalBelumHadir = $totalGuests - $totalHadir;
                
                // Data tamu yang hadir
                $guests = Guest::with('event')
                    ->where('event_id', $selectedEventId)
                    ->where('status_kehadiran', 'hadir')
                    ->orderBy('waktu_scan', 'desc')
                    ->get();
            } else {
                // Reset jika event tidak valid
                $event = null;
                $selectedEventId = null;
            }
        }

        return view('admin.reports.index', compact(
            'events',
            'event',
            'selectedEventId',
            'totalGuests',
            'totalHadir',
            'totalBelumHadir',
            'guests'
        ));
    }

    /**
     * Export ke PDF
     */
    public function exportPdf(Request $request)
    {
        $eventId = $request->get('event_id');
        
        // Validasi event_id
        if (!$eventId) {
            return redirect()->route('admin.reports.index')
                ->with('error', 'Silakan pilih event terlebih dahulu.');
        }
        
        $event = Event::where('id', $eventId)
                     ->where('admin_id', Auth::guard('admin')->id())
                     ->first();
        
        // Validasi event exists
        if (!$event) {
            return redirect()->route('admin.reports.index')
                ->with('error', 'Event tidak ditemukan.');
        }
        
        $guests = Guest::with('event')
            ->where('event_id', $eventId)
            ->where('status_kehadiran', 'hadir')
            ->orderBy('waktu_scan', 'asc')
            ->get();

        try {
            $pdf = Pdf::loadView('admin.reports.guests-pdf', compact('guests', 'event'))
                ->setPaper('a4', 'portrait');

            $filename = 'laporan-kehadiran-' . str_replace(' ', '-', $event->nama_event) . '-' . date('Y-m-d') . '.pdf';
            
            return $pdf->download($filename);
        } catch (\Exception $e) {
            return redirect()->route('admin.reports.index')
                ->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }

    /**
     * Export ke Excel/CSV
     */
    public function exportExcel(Request $request)
    {
        $eventId = $request->get('event_id');
        
        // Validasi event_id
        if (!$eventId) {
            return redirect()->route('admin.reports.index')
                ->with('error', 'Silakan pilih event terlebih dahulu.');
        }
        
        $event = Event::where('id', $eventId)
                     ->where('admin_id', Auth::guard('admin')->id())
                     ->first();
        
        // Validasi event exists
        if (!$event) {
            return redirect()->route('admin.reports.index')
                ->with('error', 'Event tidak ditemukan.');
        }
        
        $guests = Guest::where('event_id', $eventId)
            ->where('status_kehadiran', 'hadir')
            ->orderBy('waktu_scan', 'asc')
            ->get();

        try {
            // Header CSV dengan BOM untuk Excel compatibility
            $csvContent = "\xEF\xBB\xBF"; // UTF-8 BOM
            $csvContent .= "No,Nama,Alamat,Umur,Jenis Kelamin,Nomor WA,Email,Waktu Kehadiran\n";
            
            $no = 1;
            foreach ($guests as $guest) {
                $csvContent .= sprintf(
                    "%d,\"%s\",\"%s\",%d,\"%s\",\"%s\",\"%s\",\"%s\"\n",
                    $no++,
                    str_replace('"', '""', $guest->nama ?? ''),
                    str_replace('"', '""', $guest->alamat ?? '-'),
                    $guest->umur ?? 0,
                    ucfirst($guest->jenis_kelamin ?? 'N/A'),
                    $guest->nomor_wa ?? $guest->nomor_kontak ?? '-',
                    str_replace('"', '""', $guest->email ?? '-'),
                    $guest->waktu_scan ? $guest->waktu_scan->format('d/m/Y H:i:s') : '-'
                );
            }

            $filename = 'laporan-kehadiran-' . str_replace(' ', '-', $event->nama_event) . '-' . date('Y-m-d') . '.csv';

            return response($csvContent)
                ->header('Content-Type', 'text/csv; charset=UTF-8')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        } catch (\Exception $e) {
            return redirect()->route('admin.reports.index')
                ->with('error', 'Gagal membuat Excel: ' . $e->getMessage());
        }
    }
}
