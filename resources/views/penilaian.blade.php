<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 1 Maja - Monitoring Kebersihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header-section { background: #4e73df; color: white; padding: 30px 0; margin-bottom: 30px; border-radius: 0 0 20px 20px; }
    </style>
</head>
<body>

<div class="header-section text-center">
    <h1 class="fw-bold">SMKN 1 MAJA</h1>
    <p>Sistem Informasi Penilaian Kebersihan Kelas</p>
</div>

<div class="container">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Input Nilai</h5>
                <form action="{{ route('simpan.nilai') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Kelas</label>
                        <select name="classroom_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($classrooms as $class)
                                <option value="{{ $class->id }}">{{ $class->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Skor Lantai</label>
                        <input type="number" name="score_floor" class="form-control" min="0" max="100" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Skor Debu</label>
                        <input type="number" name="score_dust" class="form-control" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Skor Sampah</label>
                        <input type="number" name="score_trash" class="form-control" min="0" max="100" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Nilai</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white fw-bold py-3">Rekapitulasi Penilaian</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kelas</th>
                                <th>Lantai</th>
                                <th>Debu</th>
                                <th>Sampah</th>
                                <th>Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assessments as $as)
                            <tr>
                                <td class="fw-bold">{{ $as->classroom->nama_kelas }}</td>
                                <td>{{ $as->score_floor }}</td>
                                <td>{{ $as->score_dust }}</td>
                                <td>{{ $as->score_trash }}</td>
                                <td><span class="badge bg-info">{{ number_format($as->total_score, 1) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4">Belum ada data nilai.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header bg-dark text-white fw-bold">Master Data Kelas</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th>Jurusan</th>
                                <th>Wali Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($classrooms as $index => $c)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $c->nama_kelas }}</td>
                                <td>{{ $c->jurusan ?? '-' }}</td>
                                <td>{{ $c->wali_kelas }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>