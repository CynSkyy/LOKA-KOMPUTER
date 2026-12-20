<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Gaji - GAJI LOKA KOMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold text-white-50" href="/owner">Dashboard</a>
            <ul class="navbar-nav ms-auto flex-row gap-4">
                <li class="nav-item">
                    <a class="nav-link" href="/owner/bonus">Bonus</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/owner/rekap-gaji">Rekap Gaji</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="/owner/gaji">Gaji</a>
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

    <main class="container py-4">
        <div class="col-lg-6 mx-auto">
            <h4 class="text-center fw-normal mb-4">Edit Gaji Karyawan</h4>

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
                    <form action="{{ route('owner.gaji.update', $karyawan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="periode" value="{{ $periode }}">

                        <div class="mb-3">
                            <label class="form-label">Nama Karyawan</label>
                            <input type="text" class="form-control bg-light" value="{{ $karyawan->nama }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Periode</label>
                            <input type="text" class="form-control bg-light" value="{{ $labelPeriode }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="gaji_pokok" class="form-label">Gaji Pokok (Rp)</label>
                            <input type="number" id="gaji_pokok" name="gaji_pokok" class="form-control hitung-gaji" min="0" step="1" value="{{ old('gaji_pokok', $gaji ? $gaji->gaji_pokok : 0) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lembur (Otomatis)</label>
                            <input type="text" class="form-control bg-light" value="Rp {{ number_format($lemburOtomatis, 0, ',', '.') }}" readonly>
                            <div class="form-text">
                                Dari absensi {{ $labelPeriode }}: <strong>{{ $totalJamLembur }} jam</strong> × Rp {{ number_format($tarifLembur, 0, ',', '.') }}.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="potongan" class="form-label">Potongan (Rp)</label>
                            <input type="number" id="potongan" name="potongan" class="form-control hitung-gaji" min="0" step="1" value="{{ old('potongan', $gaji ? $gaji->potongan : 0) }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="total_preview" class="form-label">Total Gaji (Otomatis)</label>
                            <input type="text" id="total_preview" class="form-control bg-light fw-semibold" value="0" readonly>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('owner.gaji', ['periode' => $periode]) }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success px-4">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        const inputPokok = document.getElementById('gaji_pokok');
        const inputPotongan = document.getElementById('potongan');
        const totalPreview = document.getElementById('total_preview');
        const lemburOtomatis = {{ $lemburOtomatis }};

        function hitungTotal() {
            const pokok = parseInt(inputPokok.value, 10) || 0;
            const potongan = parseInt(inputPotongan.value, 10) || 0;
            const total = Math.max(0, pokok + lemburOtomatis - potongan);
            totalPreview.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        }

        document.querySelectorAll('.hitung-gaji').forEach(function (el) {
            el.addEventListener('input', hitungTotal);
        });

        hitungTotal();
    </script>

</body>
</html>