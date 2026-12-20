<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Gaji - GAJI LOKA KOMP</title>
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
                    <a class="nav-link active fw-semibold" href="/owner/rekap-gaji">Rekap Gaji</a>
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
        <div class="col-lg-10 mx-auto">
            <h4 class="text-center fw-normal mb-4">Daftar Rekap Penggajian Tahun {{ $tahun }}</h4>

            <div class="d-flex justify-content-end mb-3">
                <form action="{{ route('owner.rekap-gaji') }}" method="GET" class="d-flex align-items-center gap-2">
                    <label for="tahun" class="form-label mb-0 small text-muted">Tahun:</label>
                    <select id="tahun" name="tahun" class="form-select form-select-sm border-dark" style="width: 110px;" onchange="this.form.submit()">
                        @foreach ($daftarTahun as $itemTahun)
                            <option value="{{ $itemTahun }}" {{ $tahun === $itemTahun ? 'selected' : '' }}>
                                {{ $itemTahun }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-secondary text-center">
                        <tr>
                            <th class="text-start">Periode</th>
                            <th>Jumlah Karyawan</th>
                            <th>Total Gaji</th>
                            <th>Status</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekap as $item)
                            <tr>
                                <td>{{ $item['nama_bulan'] }}</td>
                                <td class="text-center">{{ $item['jumlah_karyawan'] }}</td>
                                <td class="text-center">Rp {{ number_format($item['total_gaji'], 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if ($item['selesai'])
                                        <span class="text-success fw-semibold">{{ $item['status'] }}</span>
                                    @else
                                        <span class="text-warning-emphasis fw-semibold">
                                            {{ $item['status'] }} ({{ $item['jumlah_karyawan'] }}/{{ $item['total_karyawan'] }})
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('owner.rekap-gaji.unduh', $item['periode']) }}" class="btn btn-sm bg-success-subtle text-dark border border-success px-3">Unduh</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data gaji tersimpan untuk tahun {{ $tahun }}. Simpan dulu di menu <strong>Gaji</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>