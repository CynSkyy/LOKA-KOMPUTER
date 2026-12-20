<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Absensi - GAJI LOKA KOMP</title>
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

    <main class="container py-4">
        <div class="col-lg-10 mx-auto">
            <h4 class="text-center fw-normal mb-4">Absensi Karyawan Loka Komputer</h4>

            @if (session('success'))
                <div class="alert alert-success py-2">
                    {{ session('success') }}
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <p class="mb-0 fs-5">
                    @if ($tanggal)
                        Hari {{ \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, j F Y') }}
                    @endif
                </p>

                <form action="{{ route('absensi.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <label for="tanggal" class="form-label mb-0 small text-muted">Pilih Tanggal:</label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control form-control-sm border-dark" style="width: 170px;" value="{{ $tanggal }}" onchange="this.form.submit()">
                </form>
            </div>

            @if ($tanggal)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th class="text-start">Nama</th>
                                <th class="text-center">Masuk</th>
                                <th class="text-center">Pulang</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Lembur</th>
                                <th class="text-center" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($karyawan as $item)
                                @php
                                    $absen = $absensi->get($item->id);
                                @endphp
                                <tr>
                                    <td>{{ $item->nama }}</td>
                                    <td class="text-center">
                                        {{ $absen && $absen->jam_masuk ? \Carbon\Carbon::parse($absen->jam_masuk)->format('H.i') : '-' }}
                                    </td>
                                    <td class="text-center">
                                        {{ $absen && $absen->jam_pulang ? \Carbon\Carbon::parse($absen->jam_pulang)->format('H.i') : '-' }}
                                    </td>
                                    <td class="text-center">
                                        @if ($absen)
                                            {{ ucfirst($absen->status) }}
                                        @else
                                            <span class="text-muted">Belum diisi</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{ $absen && $absen->status === 'hadir' ? $absen->jam_lembur . ' Jam' : '-' }}
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('absensi.edit', ['karyawan' => $item->id, 'tanggal' => $tanggal]) }}" class="btn btn-sm bg-success-subtle text-dark border border-success px-3">Edit</a>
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
            @else
                <div class="alert alert-light border text-center text-muted py-4">
                    Silakan pilih tanggal di kanan atas untuk menampilkan tabel absensi karyawan.
                </div>
            @endif
        </div>
    </main>

</body>
</html>