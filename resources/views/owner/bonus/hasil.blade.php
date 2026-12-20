<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Perhitungan Bonus - GAJI LOKA KOMP</title>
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
        <div class="col-lg-9 mx-auto">
            <div class="card border-secondary-subtle shadow-sm">
                <div class="card-body p-4">
                    <h4 class="text-center fw-normal mb-4">Hasil Perhitungan Bonus Gaji</h4>

                    @if ($sudahAda)
                        <div class="alert alert-warning py-2 small">
                            Periode <strong>{{ $labelPeriode }}</strong> sudah ada di database. Menekan <strong>Simpan Hasil Perhitungan</strong> akan menimpa data lama.
                        </div>
                    @endif

                    {{-- Kotak Highlight Peringkat 1 --}}
                    <div class="border border-dark p-3 mb-4">
                        <p class="mb-1 fs-6">Hasil Perhitungan · Periode {{ $labelPeriode }}</p>
                        <h3 class="fw-normal mb-2">
                            Peringkat 1: {{ $juara['nama'] }} ({{ number_format($juara['nilai_akhir'], 2, ',', '.') }})
                        </h3>
                        <span class="d-inline-block border border-dark px-2 py-1 small fw-semibold">
                            Bonus Rp{{ number_format($juara['nominal_bonus'], 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- 1. Tabel Kriteria dan Bobot --}}
                    <p class="mb-2 fw-semibold">1. Tabel Kriteria dan Bobot</p>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-secondary text-center">
                                <tr>
                                    <th class="text-start">Kriteria</th>
                                    <th>Jenis</th>
                                    <th>Bobot (w<sub>j</sub>)</th>
                                    <th>Normalisasi (W<sub>j</sub>)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kriteria as $k)
                                    <tr>
                                        <td>{{ $k['nama'] }}</td>
                                        <td class="text-center">{{ $k['jenis'] }}</td>
                                        <td class="text-center">{{ $k['bobot'] }}</td>
                                        <td class="text-center">{{ number_format($k['normalisasi'], 2, '.', '') }}</td>
                                    </tr>
                                @endforeach
                                <tr class="fw-semibold">
                                    <td>Total</td>
                                    <td class="text-center">-</td>
                                    <td class="text-center">{{ $totalBobot }}</td>
                                    <td class="text-center">{{ number_format($totalNormalisasi, 2, '.', '') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- 2. Tabel Nilai Utiliti --}}
                    <p class="mb-2 fw-semibold">2. Tabel Nilai Utiliti (Skala 0–100)</p>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-secondary text-center">
                                <tr>
                                    <th class="text-start">Alternatif</th>
                                    <th>Kehadiran</th>
                                    <th>Keterlambatan</th>
                                    <th>Lembur</th>
                                    <th>Sikap</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hasilUtiliti as $u)
                                    <tr>
                                        <td>{{ $u['nama'] }}</td>
                                        <td class="text-center">{{ number_format($u['kehadiran'], 2, '.', '') }}</td>
                                        <td class="text-center">{{ number_format($u['keterlambatan'], 2, '.', '') }}</td>
                                        <td class="text-center">{{ number_format($u['lembur'], 2, '.', '') }}</td>
                                        <td class="text-center">{{ number_format($u['sikap'], 2, '.', '') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- 3. Tabel Nilai Akhir, Perangkingan & Pemberian Bonus --}}
                    <p class="mb-2 fw-semibold">3. Tabel Nilai Akhir, Perangkingan & Pemberian Bonus</p>
                    <div class="table-responsive mb-2">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-secondary text-center">
                                <tr>
                                    <th class="text-start">Peringkat / Alternatif</th>
                                    <th>Kehadiran</th>
                                    <th>Keterlambatan</th>
                                    <th>Lembur</th>
                                    <th>Sikap</th>
                                    <th>Nilai Akhir</th>
                                    <th>Bonus</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hasilAkhir as $row)
                                    <tr>
                                        <td>{{ $row['peringkat'] }}. {{ $row['nama'] }}</td>
                                        <td class="text-center">{{ number_format($row['skor_kehadiran'], 2, '.', '') }}</td>
                                        <td class="text-center">{{ number_format($row['skor_keterlambatan'], 2, '.', '') }}</td>
                                        <td class="text-center">{{ number_format($row['skor_lembur'], 2, '.', '') }}</td>
                                        <td class="text-center">{{ number_format($row['skor_sikap'], 2, '.', '') }}</td>
                                        <td class="text-center fw-semibold">{{ number_format($row['nilai_akhir'], 2, '.', '') }}</td>
                                        <td class="text-center">Rp{{ number_format($row['nominal_bonus'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <p class="small text-muted mb-4">
                        Catatan: Normalisasi bobot dan nilai dihitung dengan 2 angka desimal tanpa pembulatan. Jika seluruh karyawan memiliki nilai sama pada suatu kriteria, nilai utiliti kriteria tersebut otomatis diset <strong>100.00</strong>.
                    </p>

                    <div class="d-flex gap-2">
                        <a href="{{ route('owner.bonus.create', ['periode' => $periode, 'sikap' => $sikapInput]) }}" class="btn btn-secondary px-4">
                            Ubah Penilaian
                        </a>

                        <form action="{{ route('owner.bonus.store') }}" method="POST" class="flex-grow-1">
                            @csrf
                            <input type="hidden" name="periode" value="{{ $periode }}">
                            @foreach ($sikapInput as $karyawanId => $nilaiSikap)
                                <input type="hidden" name="sikap[{{ $karyawanId }}]" value="{{ $nilaiSikap }}">
                            @endforeach
                            <button type="submit" class="btn btn-info text-dark fw-semibold w-100">
                                Simpan Hasil Perhitungan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>