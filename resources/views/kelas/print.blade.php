<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kebersihan - SMKN 1 Maja</title>
    <style>
        /* Gaya Umum */
        body { font-family: 'Arial', sans-serif; padding: 20px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        
        /* Tabel Laporan */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #000; }
        th { background-color: #f2f2f2; padding: 12px; text-align: center; }
        td { padding: 10px; text-align: center; }
        .text-left { text-align: left; padding-left: 15px; }

        /* Tombol Navigasi (Hanya muncul di layar) */
        .navigation { margin-bottom: 20px; display: flex; gap: 10px; }
        .btn { 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
            font-weight: bold; 
            cursor: pointer;
            border: none;
            font-size: 14px;
        }
        .btn-back { background-color: #6c757d; color: white; }
        .btn-print { background-color: #007bff; color: white; }

        /* KUNCI: Sembunyikan tombol saat di-print */
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .header { border-bottom: 2px solid #000; }
        }
    </style>
</head>
<body>

    <div class="navigation no-print">
        <a href="{{ url('/') }}" class="btn btn-back">← KEMBALI KE SISTEM</a>
        <button onclick="window.print()" class="btn btn-print">CETAK LAPORAN (PDF)</button>
    </div>

    <div class="header">
        <h2>LAPORAN KEBERSIHAN KELAS</h2>
        <h3>SMKN 1 MAJA</h3>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Jurusan</th>
                <th>Lantai</th>
                <th>Debu</th>
                <th>Sampah</th>
                <th>Rata-rata</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assessments as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="text-left">{{ $item->classroom->nama_kelas ?? 'N/A' }}</td>
                <td>{{ $item->classroom->jurusan ?? '-' }}</td>
                <td>{{ $item->score_floor }}</td>
                <td>{{ $item->score_dust }}</td>
                <td>{{ $item->score_trash }}</td>
                <td style="font-weight: bold;">{{ number_format($item->total_score, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Belum ada data penilaian.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 50px; text-align: right; padding-right: 50px;">
        <p>Majalengka, {{ date('d M Y') }}</p>
        <br><br><br>
        <p><strong>( Petugas Kebersihan )</strong></p>
    </div>

</body>
</html>