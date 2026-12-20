<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Bonus - GAJI LOKA KOMP</title>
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
        <div class="col-lg-8 mx-auto">
            <h4 class="text-center fw-normal mb-4">Halaman Rekap Bonus Karyawan</h4>

            @if (session('success'))
                <div class="alert alert-success py-2">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger py-2">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-2">
                <a href="{{ route('owner.bonus.create') }}" class="btn btn-info text-dark fw-semibold btn-sm px-3">Tambah</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th colspan="2">Periode Bonus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekap as $item)
                            <tr>
                                <td>{{ $item['label_periode'] }}</td>
                                <td class="text-center" style="width: 140px;">
                                    <a href="{{ route('owner.bonus.detail', $item['periode']) }}" class="btn btn-sm bg-success-subtle text-dark border border-success px-3">detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">
                                    Belum ada riwayat perhitungan bonus. Klik tombol <strong>Tambah</strong> untuk mulai menghitung.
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