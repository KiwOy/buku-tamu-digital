<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller
{
    public function exportPdf()
    {
        $guests = Guest::with('event')
            ->where('event_id', session('current_event_id', 1))
            ->where('status_kehadiran', 'hadir')
            ->get();

        $pdf = Pdf::loadView('admin.reports.guests-pdf', compact('guests'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-kehadiran-tamu.pdf');
    }

    public function exportExcel()
    {
        // Implementasi manual tanpa package Excel
        $guests = Guest::where('event_id', session('current_event_id', 1))
            ->where('status_kehadiran', 'hadir')
            ->get();

        // Buat CSV content
        $csvContent = "No,Nama,Alamat,Umur,Jenis Kelamin,Nomor WA,Email,Waktu Kehadiran\n";
        
        $no = 1;
        foreach ($guests as $guest) {
            $csvContent .= sprintf(
                "%d,\"%s\",\"%s\",%d,\"%s\",\"%s\",\"%s\",\"%s\"\n",
                $no++,
                str_replace('"', '""', $guest->nama),
                str_replace('"', '""', $guest->alamat),
                $guest->umur,
                $guest->jenis_kelamin,
                $guest->nomor_wa,
                $guest->email ?? '-',
                $guest->waktu_scan ? $guest->waktu_scan->format('d/m/Y H:i:s') : '-'
            );
        }

        // Return CSV file
        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="laporan-kehadiran-tamu.csv"');
    }
}
