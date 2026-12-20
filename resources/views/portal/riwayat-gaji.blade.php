<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Gaji Saya - GAJI LOKA KOMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold text-white-50" href="{{ route('portal.dashboard') }}">Dashboard</a>
            <ul class="navbar-nav ms-auto flex-row align-items-center gap-4">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="{{ route('portal.riwayat-gaji') }}">Riwayat Gaji</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('portal.gaji') }}">Gaji</a>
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
            <h4 class="text-center fw-normal mb-4">Riwayat Gaji Saya</h4>

            @if (! $karyawan)
                <div class="alert alert-warning">
                    Akun ini belum dihubungkan ke data karyawan. Hubungi Admin atau Owner untuk melengkapi relasi akun.
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-secondary text-center">
                        <tr>
                            <th class="text-start">Periode</th>
                            <th>Total Gaji</th>
                            <th>Total Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $item)
                            <tr>
                                <td>{{ $item['label_periode'] }}</td>
                                <td class="text-center">{{ number_format($item['total_gaji'], 0, ',', '.') }}</td>
                                <td class="text-center">{{ $item['total_kehadiran'] }} Hari</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    Belum ada riwayat gaji tersimpan.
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