<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran Tamu</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            padding: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h2 {
            color: #333;
            margin-bottom: 10px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
            font-size: 12px;
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Kehadiran Tamu</h2>
        <p>Tanggal: {{ date('d F Y') }}</p>
        <p>Total Tamu Hadir: {{ $guests->count() }} orang</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama</th>
                <th width="25%">Alamat</th>
                <th width="8%">Umur</th>
                <th width="12%">Jenis Kelamin</th>
                <th width="15%">Nomor WA</th>
                <th width="15%">Waktu Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $index => $guest)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $guest->nama }}</td>
                <td>{{ $guest->alamat }}</td>
                <td>{{ $guest->umur }}</td>
                <td>{{ $guest->jenis_kelamin }}</td>
                <td>{{ $guest->nomor_wa }}</td>
                <td>{{ $guest->waktu_scan ? $guest->waktu_scan->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #666;">Belum ada tamu yang hadir</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem Buku Tamu Digital</p>
        <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
