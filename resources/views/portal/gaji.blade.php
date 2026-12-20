<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gaji Saya - GAJI LOKA KOMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold text-white-50" href="{{ route('portal.dashboard') }}">Dashboard</a>
            <ul class="navbar-nav ms-auto flex-row align-items-center gap-4">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('portal.riwayat-gaji') }}">Riwayat Gaji</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="{{ route('portal.gaji') }}">Gaji</a>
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
        <div class="col-lg-8 mx-auto">
            <h4 class="text-center fw-normal mb-4">Gaji Saya</h4>

            @if (! $karyawan)
                <div class="alert alert-warning">
                    Akun ini belum dihubungkan ke data karyawan. Hubungi Admin atau Owner untuk melengkapi relasi akun.
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <p class="mb-0 fs-5">Periode {{ $labelPeriode }}</p>
                <form action="{{ route('portal.gaji') }}" method="GET">
                    <input type="month" name="periode" class="form-control form-control-sm border-dark" style="width: 170px;" value="{{ $periode }}" onchange="this.form.submit()">
                </form>
            </div>

            @if ($karyawan && ! $dataGaji)
                <div class="alert alert-light border text-center text-muted py-4">
                    Data gaji untuk periode <strong>{{ $labelPeriode }}</strong> belum diinput oleh Owner.
                </div>
            @else
                @php
                    $gajiPokok = $dataGaji ? (int) $dataGaji->gaji_pokok : 0;
                    $uangLembur = $dataGaji ? (int) $dataGaji->lembur : 0;
                    $potongan = $dataGaji ? (int) $dataGaji->potongan : 0;
                    $total = $dataGaji ? (int) $dataGaji->total : 0;
                @endphp
                <div class="border border-dark p-4 p-md-5">
                    <div class="mb-4">
                        <p class="mb-1 text-muted">Rincian Gaji</p>
                        <h4 class="fw-semibold mb-0">{{ number_format($total, 0, ',', '.') }}</h4>
                    </div>

                    <table class="table table-borderless align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="fw-normal ps-0">Komponen</th>
                                <th class="fw-normal text-end pe-0">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-0">Gaji Pokok</td>
                                <td class="text-end pe-0">{{ number_format($gajiPokok, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="ps-0">Uang Lembur</td>
                                <td class="text-end pe-0">{{ number_format($uangLembur, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="ps-0">Potongan</td>
                                <td class="text-end pe-0">{{ number_format($potongan, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                        <tfoot class="border-top border-dark">
                            <tr>
                                <td class="ps-0 pt-2 fw-semibold">Total</td>
                                <td class="text-end pe-0 pt-2 fw-semibold">{{ number_format($total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </main>

</body>
</html>