<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kebersihan SMKN 1 Maja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 15px; border: none; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
        .table-responsive { max-height: 500px; overflow-y: auto; border-radius: 10px; }
        .table thead th { position: sticky; top: 0; background-color: #212529; color: white; z-index: 10; }
    </style>
</head>
<body class="container py-5">
    <h2 class="text-center mb-4 text-primary fw-bold">APLIKASI KEBERSIHAN SMKN 1 MAJA</h2>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="text-end mb-3">
        <button type="button" class="btn btn-outline-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="fas fa-school me-2"></i> + Tambah Daftar Kelas
        </button>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white fw-bold py-3">Input Penilaian</div>
        <div class="card-body p-4">
            <form action="{{ route('assessment.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Pilih Kelas</label>
                        <select name="classroom_id" class="form-select border-primary" required>
                            <option value="" selected disabled>-- Pilih Kelas --</option>
                            @foreach($classrooms as $class)
                                <option value="{{ $class->id }}">{{ $class->nama_kelas }} ({{ $class->jurusan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2"><label class="form-label fw-bold">Lantai</label><input type="number" name="score_floor" class="form-control" required></div>
                    <div class="col-md-2"><label class="form-label fw-bold">Debu</label><input type="number" name="score_dust" class="form-control" required></div>
                    <div class="col-md-2"><label class="form-label fw-bold">Sampah</label><input type="number" name="score_trash" class="form-control" required></div>
                    <div class="col-md-3 d-flex align-items-end"><button type="submit" class="btn btn-success w-100 fw-bold">Simpan</button></div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
            <span class="fw-bold">Riwayat Penilaian</span>
            <a href="{{ route('kelas.print') }}" class="btn btn-warning btn-sm fw-bold" target="_blank">CETAK LAPORAN</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th class="text-center">No</th><th>Kelas</th><th class="text-center">Lantai</th><th class="text-center">Debu</th><th class="text-center">Sampah</th><th class="text-center">Rata-rata</th><th class="text-center">Tanggal</th></tr>
                    </thead>
                    <tbody>
                        @foreach($assessments as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $item->classroom->nama_kelas ?? 'N/A' }}</td>
                            <td class="text-center">{{ $item->score_floor }}</td>
                            <td class="text-center">{{ $item->score_dust }}</td>
                            <td class="text-center">{{ $item->score_trash }}</td>
                            <td class="text-center"><span class="badge bg-info text-dark">{{ number_format($item->total_score, 2) }}</span></td>
                            <td class="text-center text-muted">{{ $item->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahKelas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('classroom.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">Tambah Kelas & Jurusan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3"><label class="form-label fw-bold">Nama Kelas</label><input type="text" name="name" class="form-control" placeholder="X RPL 1" required></div>
                        <div class="mb-3"><label class="form-label fw-bold">Jurusan</label><input type="text" name="jurusan" class="form-control" placeholder="RPL" required></div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Kelas</button></div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>