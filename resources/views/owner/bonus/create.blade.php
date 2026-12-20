<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Perhitungan Bonus - GAJI LOKA KOMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold text-white-50" href="/owner">Dashboard</a>
            <ul class="navbar-nav ms-auto flex-row gap-4">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="/owner/bonus">Bonus</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/owner/rekap-gaji">Rekap Gaji</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/owner/gaji">Gaji</a>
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
        <div class="col-lg-9 mx-auto">
            <div class="card border-secondary-subtle shadow-sm">
                <div class="card-body p-4">
                    <h4 class="text-center fw-normal mb-4">Form Perhitungan Bonus Gaji</h4>

                    @if (session('error'))
                        <div class="alert alert-danger py-2">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($sudahAda)
                        <div class="alert alert-warning py-2 small">
                            Periode <strong>{{ $labelPeriode }}</strong> sudah pernah disimpan. Kalau disimpan ulang, data lama akan diperbarui.
                        </div>
                    @endif

                    <form action="{{ route('owner.bonus.create') }}" method="GET" class="mb-4">
                        <label for="periode" class="form-label fw-semibold">Periode Penilaian</label>
                        <input type="month" id="periode" name="periode" class="form-control form-control-sm border-dark" style="width: 190px;" value="{{ $periode }}" onchange="this.form.submit()">
                    </form>

                    <form action="{{ route('owner.bonus.hasil') }}" method="POST">
                        @csrf
                        <input type="hidden" name="periode" value="{{ $periode }}">

                        <div class="d-flex justify-content-between align-items-end mb-2 flex-wrap gap-2">
                            <span class="fw-semibold text-uppercase small">Data Karyawan ({{ $labelPeriode }})</span>
                            <small class="text-muted">Kehadiran, Keterlambatan (> 08.00), dan Lembur otomatis dari Absensi</small>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle mb-2">
                                <thead class="table-secondary text-center">
                                    <tr>
                                        <th class="text-start">Nama</th>
                                        <th>Kehadiran</th>
                                        <th>Keterlambatan</th>
                                        <th>Lembur</th>
                                        <th style="width: 170px;">Sikap (Manual)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($daftarKaryawan as $item)
                                        @php
                                            $nilaiSikap = (int) old('sikap.' . $item['id'], $item['sikap']);
                                        @endphp
                                        <tr>
                                            <td>{{ $item['nama'] }}</td>
                                            <td class="text-center">{{ $item['kehadiran'] }} hari</td>
                                            <td class="text-center">{{ $item['keterlambatan'] }} kali</td>
                                            <td class="text-center">{{ $item['lembur'] }} jam</td>
                                            <td>
                                                <select name="sikap[{{ $item['id'] }}]" class="form-select form-select-sm border-dark" required>
                                                    <option value="3" {{ $nilaiSikap === 3 ? 'selected' : '' }}>Baik (3)</option>
                                                    <option value="2" {{ $nilaiSikap === 2 ? 'selected' : '' }}>Cukup (2)</option>
                                                    <option value="1" {{ $nilaiSikap === 1 ? 'selected' : '' }}>Kurang (1)</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">
                                                Belum ada data karyawan. Tambahkan dulu di menu Karyawan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <p class="small text-muted mb-4">
                            Keterangan nilai Sikap (diisi manual oleh Owner): <strong>Baik = 3</strong>, <strong>Cukup = 2</strong>, <strong>Kurang = 1</strong>.
                        </p>

                        <div class="d-flex gap-2">
                            <a href="{{ route('owner.bonus.index') }}" class="btn btn-secondary px-4">Kembali</a>
                            <button type="submit" class="btn btn-info text-dark fw-semibold flex-grow-1" {{ $daftarKaryawan->isEmpty() ? 'disabled' : '' }}>
                                Hitung Nilai SMART
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>
</html>