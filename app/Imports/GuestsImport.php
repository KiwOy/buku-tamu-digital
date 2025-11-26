<?php

namespace App\Imports;

use App\Models\Guest;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Log;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class GuestsImport implements ToModel, WithHeadingRow, WithValidation
{
    protected $event_id;

    public function __construct($event_id)
    {
        $this->event_id = $event_id;
    }

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Generate unique QR code
        $qrCode = Str::random(32);

        // Create guest
        $guest = Guest::create([
            'event_id' => $this->event_id,
            'nama' => $row['nama'],
            'nomor_kontak' => $row['nomor_kontak'],
            'alamat' => $row['alamat'] ?? null,
            'qr_code' => $qrCode,
            'status_kehadiran' => 'belum_hadir',
        ]);

        // Generate QR Code image
        $this->generateQrCode($guest, $qrCode);

        return $guest;
    }

    /**
     * Generate QR Code for guest using Endroid
     */
    protected function generateQrCode($guest, $qrCode)
    {
        try {
            // Buat folder QR codes jika belum ada
            $qrCodeFolder = public_path('qrcodes');
            if (!file_exists($qrCodeFolder)) {
                mkdir($qrCodeFolder, 0755, true);
            }

            // Path file QR code
            $qrCodePath = $qrCodeFolder . '/' . $guest->id . '.png';

            // Generate QR Code URL
            $url = route('guest.dashboard', $qrCode);

            // Create QR code using Endroid
            $qrCodeObj = QrCode::create($url)
                ->setSize(300)
                ->setMargin(10);

            // Write QR code to file
            $writer = new PngWriter();
            $result = $writer->write($qrCodeObj);
            
            // Save to file
            $result->saveToFile($qrCodePath);

            Log::info('QR Code generated successfully for guest ' . $guest->id);
        } catch (\Exception $e) {
            Log::error('QR Code generation failed for guest ' . $guest->id . ': ' . $e->getMessage());
        }
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'nomor_kontak' => 'required|string|max:20',
            'alamat' => 'nullable|string',
        ];
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'nama.required' => 'Kolom nama wajib diisi',
            'nomor_kontak.required' => 'Kolom nomor kontak wajib diisi',
        ];
    }
}
