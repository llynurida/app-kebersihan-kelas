<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - SMKN 1 Maja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">SMKN 1 MAJA</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/">Penilaian</a>
                <a class="nav-link active" href="/kelas">Data Kelas</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Daftar Kelas & Wali Kelas</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Jurusan</th>
                            <th>Wali Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classrooms as $index => $class)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $class->nama_kelas }}</td>
                            <td>{{ $class->jurusan ?? '-' }}</td>
                            <td>{{ $class->wali_kelas }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="/" class="btn btn-secondary mt-3">Kembali ke Penilaian</a>
            </div>
        </div>
    </div>
</body>
</html>