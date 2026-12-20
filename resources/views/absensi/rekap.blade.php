<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Absensi - GAJI LOKA KOMP</title>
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
                    <a class="nav-link active fw-semibold" href="/absensi/rekap">Rekap Absensi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/absensi">Absensi</a>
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
            <h4 class="text-center fw-normal mb-4">Rekap Absensi Bulanan Karyawan Loka Komputer</h4>

            <form action="{{ route('absensi.rekap') }}" method="GET" class="mb-3">
                <select name="periode" class="form-select form-select-sm border-dark" style="width: 190px;" onchange="this.form.submit()">
                    <option value="" {{ ! $periode ? 'selected' : '' }} disabled>Periode</option>
                    @foreach ($daftarPeriode as $itemPeriode)
                        @php
                            [$th, $bl] = explode('-', $itemPeriode);
                            $label = \Carbon\Carbon::createFromDate((int) $th, (int) $bl, 1)
                                ->locale('id')
                                ->translatedFormat('F Y');
                        @endphp
                        <option value="{{ $itemPeriode }}" {{ $periode === $itemPeriode ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </form>

            @if ($periode)
                <p class="mb-2 fs-5">Rekap Periode {{ $labelPeriode }}</p>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th class="text-start">Nama</th>
                                <th class="text-center">Hadir</th>
                                <th class="text-center">Izin</th>
                                <th class="text-center">Sakit</th>
                                <th class="text-center">Alfa</th>
                                <th class="text-center">Lembur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekap as $item)
                                @php
                                    $hadir = $item->absensi->where('status', 'hadir')->count();
                                    $izin = $item->absensi->where('status', 'izin')->count();
                                    $sakit = $item->absensi->where('status', 'sakit')->count();
                                    $alfa = $item->absensi->where('status', 'alfa')->count();
                                    $lembur = $item->absensi->where('status', 'hadir')->sum('jam_lembur');
                                @endphp
                                <tr>
                                    <td>{{ $item->nama }}</td>
                                    <td class="text-center">{{ $hadir }}</td>
                                    <td class="text-center">{{ $izin }}</td>
                                    <td class="text-center">{{ $sakit }}</td>
                                    <td class="text-center">{{ $alfa }}</td>
                                    <td class="text-center">{{ $lembur }} Jam</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Belum ada data karyawan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-light border text-center text-muted py-4">
                    Silakan pilih periode bulan terlebih dahulu untuk menampilkan rekap absensi.
                </div>
            @endif
        </div>
    </main>

</body>
</html>