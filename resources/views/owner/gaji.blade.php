<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gaji Karyawan - GAJI LOKA KOMP</title>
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
        <div class="col-lg-10 mx-auto">
            <h4 class="text-center fw-normal mb-4">Gaji Karyawan Loka Komputer</h4>

            @if (session('success'))
                <div class="alert alert-success py-2">
                    {{ session('success') }}
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <p class="mb-0 fs-5">Periode {{ $labelPeriode }}</p>

                <form action="{{ route('owner.gaji') }}" method="GET">
                    <input type="month" name="periode" class="form-control form-control-sm border-dark" style="width: 170px;" value="{{ $periode }}" onchange="this.form.submit()">
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-secondary text-center">
                        <tr>
                            <th class="text-start">Nama</th>
                            <th>Gaji Pokok</th>
                            <th>Lembur</th>
                            <th>Potongan</th>
                            <th>Total</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($karyawan as $item)
                            @php
                                $dataGaji = $gaji->get($item->id);
                                $gajiPokok = $dataGaji ? (int) $dataGaji->gaji_pokok : 0;
                                $totalJamLembur = (int) $jamLembur->get($item->id, 0);
                                $lemburNominal = $totalJamLembur * $tarifLembur;
                                $potongan = $dataGaji ? (int) $dataGaji->potongan : 0;
                                $total = max(0, $gajiPokok + $lemburNominal - $potongan);
                            @endphp
                            <tr>
                                <td>{{ $item->nama }}</td>
                                <td class="text-center">{{ number_format($gajiPokok, 0, ',', '.') }}</td>
                                <td class="text-center">{{ number_format($lemburNominal, 0, ',', '.') }}</td>
                                <td class="text-center">{{ number_format($potongan, 0, ',', '.') }}</td>
                                <td class="text-center fw-semibold">{{ number_format($total, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('owner.gaji.edit', ['karyawan' => $item->id, 'periode' => $periode]) }}" class="btn btn-sm bg-success-subtle text-dark border border-success px-3">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada data karyawan. Tambahkan dulu di menu Karyawan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>