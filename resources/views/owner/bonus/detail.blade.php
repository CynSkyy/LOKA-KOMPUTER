<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Bonus Gaji - GAJI LOKA KOMP</title>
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

    <main class="container py-5">
        <div class="col-lg-6 mx-auto">
            <div class="border border-dark p-4 p-md-5">
                <h4 class="text-center fw-normal mb-1">Detail Bonus Gaji</h4>
                <p class="text-center text-muted small mb-4">Periode {{ $labelPeriode }}</p>

                <table class="table table-borderless align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="fw-normal ps-0">Nama</th>
                            <th class="fw-normal text-end pe-0">Bonus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarBonus as $row)
                            <tr>
                                <td class="ps-0">{{ $row->peringkat }}. {{ $row->karyawan->nama ?? '-' }}</td>
                                <td class="text-end pe-0">{{ number_format($row->nominal_bonus, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-top border-dark">
                        <tr>
                            <td class="ps-0 pt-2 fw-semibold">Total</td>
                            <td class="text-end pe-0 pt-2 fw-semibold">{{ number_format($totalBonus, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('owner.bonus.index') }}" class="btn btn-secondary btn-sm px-4">Kembali</a>
                <a href="{{ route('owner.bonus.create', ['periode' => $periode]) }}" class="btn btn-info text-dark fw-semibold btn-sm px-4">Hitung Ulang</a>
            </div>
        </div>
    </main>

</body>
</html>