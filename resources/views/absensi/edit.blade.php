<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Absensi - GAJI LOKA KOMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold text-white-50" href="/">Dashboard</a>
            <ul class="navbar-nav ms-auto flex-row gap-4">
                <li class="nav-item">
                    <a class="nav-link" href="/karyawan">Karyawan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/absensi/rekap">Rekap Absensi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="/absensi">Absensi</a>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    @php
        $statusValue = old('status', $absensi ? $absensi->status : 'hadir');
        $jamMasukValue = old('jam_masuk', $absensi && $absensi->jam_masuk ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i') : '');
        $jamPulangValue = old('jam_pulang', $absensi && $absensi->jam_pulang ? \Carbon\Carbon::parse($absensi->jam_pulang)->format('H:i') : '');
        $lemburValue = old('jam_lembur', $absensi ? $absensi->jam_lembur : 0);
    @endphp

    <main class="container py-4">
        <div class="col-lg-6 mx-auto">
            <h4 class="text-center fw-normal mb-4">Edit Absensi</h4>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('absensi.update', $karyawan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="tanggal" value="{{ \Carbon\Carbon::parse($tanggal)->format('Y-m-d') }}">

                        <div class="mb-3">
                            <label class="form-label">Nama Karyawan</label>
                            <input type="text" class="form-control bg-light" value="{{ $karyawan->nama }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="text" class="form-control bg-light" value="{{ \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, j F Y') }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="hadir" {{ $statusValue === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="izin" {{ $statusValue === 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="sakit" {{ $statusValue === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="alfa" {{ $statusValue === 'alfa' ? 'selected' : '' }}>Alfa</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="jam_masuk" class="form-label">Jam Masuk</label>
                            <input type="time" id="jam_masuk" name="jam_masuk" class="form-control field-hadir" value="{{ $jamMasukValue }}">
                        </div>

                        <div class="mb-3">
                            <label for="jam_pulang" class="form-label">Jam Pulang</label>
                            <input type="time" id="jam_pulang" name="jam_pulang" class="form-control field-hadir" value="{{ $jamPulangValue }}">
                        </div>

                        <div class="mb-4">
                            <label for="jam_lembur" class="form-label">Lembur (Jam)</label>
                            <input type="number" id="jam_lembur" name="jam_lembur" class="form-control field-hadir" min="0" value="{{ $lemburValue }}">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('absensi.index', ['tanggal' => $tanggal]) }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success px-4">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        const statusSelect = document.getElementById('status');
        const fieldHadir = document.querySelectorAll('.field-hadir');

        function toggleFieldHadir() {
            const isHadir = statusSelect.value === 'hadir';
            fieldHadir.forEach(function (input) {
                input.disabled = !isHadir;
                if (!isHadir) {
                    input.value = input.id === 'jam_lembur' ? 0 : '';
                }
            });
        }

        statusSelect.addEventListener('change', toggleFieldHadir);
        toggleFieldHadir();
    </script>

</body>
</html>