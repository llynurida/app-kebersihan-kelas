<!DOCTYPE html>
<html>
<head>
    <title>Ranking Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">🏆 Ranking Kebersihan Kelas</h2>

    <table class="table table-bordered shadow">
        <thead class="table-dark">
            <tr>
                <th>Ranking</th>
                <th>Nama Kelas</th>
                <th>Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $item->kelas->nama_kelas }}</td>
                <td>{{ $item->total_nilai }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-center">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>