<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Karyawan - GAJI LOKA KOMP</title>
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
                    <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <main class="container py-4">
        <div class="col-lg-6 mx-auto">
            <h4 class="text-center fw-normal mb-4">Edit Data Karyawan</h4>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h6 class="fw-semibold border-bottom pb-2 mb-3">Profil Karyawan</h6>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $karyawan->nama) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea id="alamat" name="alamat" class="form-control" rows="2" required>{{ old('alamat', $karyawan->alamat) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No HP</label>
                            <input type="text" id="no_hp" name="no_hp" class="form-control" value="{{ old('no_hp', $karyawan->no_hp) }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                            <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $karyawan->tanggal_masuk ? \Carbon\Carbon::parse($karyawan->tanggal_masuk)->format('Y-m-d') : '') }}" required>
                        </div>

                        <h6 class="fw-semibold border-bottom pb-2 mb-3">Akun Login Karyawan</h6>

                        @if (! $karyawan->user)
                            <div class="alert alert-warning py-2 small">
                                Karyawan ini belum punya akun login. Isi email dan password di bawah untuk membuatnya sekarang.
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Login</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="contoh: dani@loka.test" value="{{ old('email', $karyawan->user?->email) }}" {{ $karyawan->user ? 'required' : '' }}>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">
                                {{ $karyawan->user ? 'Password Baru (Opsional)' : 'Password Awal' }}
                            </label>
                            <input type="password" id="password" name="password" class="form-control" minlength="6" placeholder="{{ $karyawan->user ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 6 karakter' }}">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>
</html>