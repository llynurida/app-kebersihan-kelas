<!DOCTYPE html>
<html>
<head>
    <title>Form Penilaian Kebersihan</title>
</head>
<body>

    <h2>Form Penilaian Kebersihan Kelas</h2>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Pesan error validasi --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('penilaian.store') }}" method="POST">
        @csrf

        {{-- Pilih Kelas --}}
        <label>Pilih Kelas:</label>
        <select name="kelas_id" required>
            <option value="">-- Pilih Kelas --</option>
            @foreach($kelas as $k)
                <option value="{{ $k->id }}">
                    {{ $k->nama_kelas }}
                </option>
            @endforeach
        </select>
        <br><br>

        {{-- Minggu Ke --}}
        <label>Minggu Ke:</label>
        <input type="number" name="minggu_ke" min="1" required>
        <br><br>

        {{-- Tahun --}}
        <label>Tahun:</label>
        <input type="number" name="tahun" value="{{ date('Y') }}" required>
        <br><br>

        <h4>Nilai Kriteria:</h4>

        @foreach($kriteria as $kr)
            <div>
                <label>{{ $kr->nama_kriteria }}</label>
                <input type="number"
                       name="nilai[{{ $kr->id }}]"
                       min="0"
                       max="100"
                       required>
            </div>
            <br>
        @endforeach

        <button type="submit">Simpan Penilaian</button>

    </form>

</body>
</html>
