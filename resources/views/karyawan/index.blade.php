<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Karyawan - GAJI LOKA KOMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold text-white-50" href="/admin">Dashboard</a>
            <ul class="navbar-nav ms-auto flex-row align-items-center gap-4">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="/karyawan">Karyawan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/absensi/rekap">Rekap Absensi</a>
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
        <div class="col-lg-11 mx-auto">
            <h4 class="text-center fw-normal mb-4">Data Karyawan Loka Komputer</h4>

            @if (session('success'))
                <div class="alert alert-success py-2">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-2">
                <a href="{{ route('karyawan.create') }}" class="btn btn-info text-dark fw-semibold btn-sm px-3">Tambah Karyawan</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-secondary text-center">
                        <tr>
                            <th class="text-start">Nama</th>
                            <th class="text-start">Alamat</th>
                            <th>No HP</th>
                            <th>Tanggal Masuk</th>
                            <th>Akun Login</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($karyawan as $item)
                            <tr>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td class="text-center">{{ $item->no_hp }}</td>
                                <td class="text-center">
                                    {{ $item->tanggal_masuk ? \Carbon\Carbon::parse($item->tanggal_masuk)->format('d-m-Y') : '-' }}
                                </td>
                                <td class="text-center">
                                    @if ($item->user)
                                        <span class="small">{{ $item->user->email }}</span>
                                    @else
                                        <span class="badge text-bg-warning">Belum ada akun</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('karyawan.edit', $item->id) }}" class="btn btn-sm bg-success-subtle text-dark border border-success px-2">Edit</a>
                                        <form action="{{ route('karyawan.destroy', $item->id) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus {{ $item->nama }} beserta akun login-nya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data karyawan. Klik tombol <strong>Tambah Karyawan</strong> untuk menambahkan.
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