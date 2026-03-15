<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kebersihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4 text-center">🏫 Dashboard Kebersihan Kelas</h2>

    <div class="row text-center">

        <div class="col-md-4">
            <div class="card shadow p-4">
                <h5>Total Kelas</h5>
                <h2>{{ $totalKelas }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-4">
                <h5>Total Penilaian</h5>
                <h2>{{ $totalPenilaian }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-4">
                <h5>Rata-rata Nilai</h5>
                <h2>{{ number_format($rataRata,2) }}</h2>
            </div>
        </div>

    </div>

    <div class="card mt-5 shadow p-4">
        <h4>🥇 Kelas Terbaik</h4>
        @if($topKelas)
            <h3>{{ $topKelas->kelas->nama_kelas }}</h3>
            <p>Total Nilai: {{ $topKelas->total_nilai }}</p>
        @else
            <p>Belum ada data.</p>
        @endif
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('penilaian.create') }}" class="btn btn-primary">
            Input Penilaian
        </a>

        <a href="{{ route('penilaian.ranking') }}" class="btn btn-success">
            Lihat Ranking
        </a>
    </div>

</div>

</body>
</html>