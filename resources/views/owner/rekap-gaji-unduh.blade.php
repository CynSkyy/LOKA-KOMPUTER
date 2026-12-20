<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Gaji {{ $labelPeriode }} - GAJI LOKA KOMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            body {
                background: #fff !important;
            }
            .container {
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-light">

    <main class="container py-4">
        <div class="col-lg-10 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
                <a href="{{ route('owner.rekap-gaji', ['tahun' => substr($periode, 0, 4)]) }}" class="btn btn-secondary btn-sm px-4">Kembali</a>
                <button type="button" onclick="window.print()" class="btn btn-success btn-sm px-4">Cetak / Simpan PDF</button>
            </div>

            <div class="bg-white border p-4 p-md-5 shadow-sm">
                <div class="text-center border-bottom border-dark pb-3 mb-4">
                    <h4 class="fw-bold mb-1">LOKA KOMPUTER</h4>
                    <p class="mb-0">Laporan Rekap Penggajian Karyawan</p>
                    <p class="mb-0 text-muted small">Periode {{ $labelPeriode }}</p>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-4">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th class="text-start">Nama Karyawan</th>
                                <th>Gaji Pokok</th>
                                <th>Lembur</th>
                                <th>Potongan</th>
                                <th>Total Gaji</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarGaji as $index => $row)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $row->karyawan->nama ?? '-' }}</td>
                                    <td class="text-end">Rp {{ number_format($row->gaji_pokok, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($row->lembur, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($row->potongan, 0, ',', '.') }}</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Belum ada data gaji pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($daftarGaji->isNotEmpty())
                            <tfoot class="table-light fw-semibold">
                                <tr>
                                    <td colspan="2" class="text-center">Total</td>
                                    <td class="text-end">Rp {{ number_format($totalPokok, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($totalLembur, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                <div class="row justify-content-end mt-5">
                    <div class="col-sm-4 text-center">
                        <p class="mb-5">{{ now()->locale('id')->translatedFormat('j F Y') }}<br>Owner Loka Komputer</p>
                        <p class="mb-0 fw-semibold border-top border-dark pt-1">________________________</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>