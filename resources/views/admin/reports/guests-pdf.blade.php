<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran Tamu</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap');

        body { 
            font-family: 'Montserrat', Arial, sans-serif; 
            margin: 0;
            padding: 20px;
            color: #4A4A4A;
            background-color: #FEFEFE;
        }

        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 3px solid #7C6AA2;
            padding-bottom: 20px;
        }

        .header h2 {
            color: #7C6AA2;
            margin-bottom: 8px;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 12px;
            font-weight: 500;
        }

        .info-box {
            background: linear-gradient(135deg, #F0E9DF 0%, #FFF8E7 100%);
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #7C6AA2;
        }

        .info-box p {
            margin: 8px 0;
            font-size: 12px;
            color: #4A4A4A;
        }

        .info-box strong {
            color: #7C6AA2;
            font-weight: 600;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }

        th, td { 
            border: 1px solid #E8E8E8; 
            padding: 12px 10px;
            text-align: left; 
            font-size: 11px;
        }

        th { 
            background: linear-gradient(135deg, #7C6AA2 0%, #9B89C0 100%);
            color: white;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        tr:nth-child(even) {
            background-color: #FFF8E7;
        }

        tr:nth-child(odd) {
            background-color: #FFFFFF;
        }

        tbody tr:hover {
            background-color: #F0E9DF;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #888;
            border-top: 2px solid #F7CAC9;
            padding-top: 20px;
        }

        .footer strong {
            color: #7C6AA2;
            font-weight: 600;
        }

        .stats-summary {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            text-align: center;
        }

        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            border: 2px solid #F7CAC9;
            flex: 1;
            margin: 0 10px;
        }

        .stat-item h3 {
            color: #7C6AA2;
            font-size: 24px;
            margin: 0;
            font-weight: 700;
        }

        .stat-item p {
            color: #888;
            font-size: 11px;
            margin: 5px 0 0 0;
            font-weight: 500;
        }

        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            background: linear-gradient(135deg, #7C6AA2 0%, #9B89C0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            font-weight: 700;
        }

        @media print {
            body {
                background-color: white;
            }
            
            .info-box {
                break-inside: avoid;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">📊</div>
        <h2>Laporan Kehadiran Tamu</h2>
        <p><strong>Event:</strong> {{ $event->nama_event ?? 'N/A' }}</p>
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y H:i') }} WIB</p>
    </div>

    @if($event)
    <div class="info-box">
        <p><strong>Nama Event:</strong> {{ $event->nama_event }}</p>
        <p><strong>Lokasi:</strong> {{ $event->lokasi ?? '-' }}</p>
        <p><strong>Waktu Event:</strong> 
            @if($event->waktu_mulai)
                {{ $event->waktu_mulai->format('d F Y, H:i') }} WIB
            @else
                -
            @endif
        </p>
        <p><strong>Status Event:</strong> 
            <span style="background: #B8E8C0; padding: 3px 10px; border-radius: 10px; color: white; font-weight: 600;">
                {{ ucfirst($event->status) }}
            </span>
        </p>
    </div>
    @endif

    <div class="stats-summary">
        <div class="stat-item">
            <h3>{{ $guests->count() }}</h3>
            <p>Total Hadir</p>
        </div>
        <div class="stat-item">
            <h3>{{ $event->guests()->count() }}</h3>
            <p>Total Undangan</p>
        </div>
        <div class="stat-item">
            <h3>{{ $event->guests()->count() > 0 ? round(($guests->count() / $event->guests()->count()) * 100) : 0 }}%</h3>
            <p>Tingkat Kehadiran</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Tamu</th>
                <th width="30%">Alamat</th>
                <th width="15%">Nomor Kontak</th>
                <th width="25%">Waktu Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $index => $guest)
            <tr>
                <td style="text-align: center; font-weight: 600;">{{ $index + 1 }}</td>
                <td style="font-weight: 600;">{{ $guest->nama ?? 'N/A' }}</td>
                <td>{{ $guest->alamat ?? '-' }}</td>
                <td>{{ $guest->nomor_kontak ?? '-' }}</td>
                <td>
                    @if($guest->waktu_scan)
                        <span style="color: #B8E8C0; font-weight: 600;">✓</span> 
                        {{ $guest->waktu_scan->format('d/m/Y H:i') }} WIB
                    @else
                        <span style="color: #E8E8E8;">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #888; padding: 25px; font-style: italic;">
                    Belum ada tamu yang hadir untuk event ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Buku Tamu Digital</strong> - Sistem Manajemen Kehadiran Event Modern</p>
        <p>Laporan dicetak pada: {{ date('d F Y H:i:s') }} WIB</p>
        <p style="margin-top: 10px; color: #7C6AA2;">Dokumen ini dihasilkan secara otomatis oleh sistem</p>
    </div>
</body>
</html>
