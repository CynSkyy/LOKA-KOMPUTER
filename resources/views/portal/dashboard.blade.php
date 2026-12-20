<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Karyawan - GAJI LOKA KOMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f6f7f9;
        }
        .stat-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.07);
        }
        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background-color: #fff6cf;
            border: 1px solid #f4cb2a;
            color: #b58900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .content-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold" style="color: #f4cb2a;" href="{{ route('portal.dashboard') }}">Dashboard</a>
            <ul class="navbar-nav ms-auto flex-row align-items-center gap-4">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('portal.riwayat-gaji') }}">Riwayat Gaji</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('portal.gaji') }}">Gaji</a>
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

    <main class="container-fluid px-4 py-4">
        <div class="mb-4">
            <h5 class="fw-semibold mb-1">Selamat Datang!! {{ auth()->user()->name }}</h5>
            <p class="text-muted small mb-0">Ringkasan absensi bulan {{ $labelBulanIni }} · {{ $labelTanggal }}</p>
        </div>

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

        {{-- 4 Kotak Ringkasan --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-calendar-check"></i></div>
                        <div class="fs-3 fw-bold text-dark lh-1">{{ $totalKehadiran }}</div>
                    </div>
                    <div class="text-muted small fw-medium">Total Kehadiran</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-calendar-event"></i></div>
                        <div class="fs-3 fw-bold text-dark lh-1">{{ $totalIzin }}</div>
                    </div>
                    <div class="text-muted small fw-medium">
                        Total Izin
                        @if ($totalSakit > 0)
                            <span class="text-secondary">(Sakit: {{ $totalSakit }})</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-clock"></i></div>
                        <div class="fs-3 fw-bold text-dark lh-1">{{ $totalLembur }} Jam</div>
                    </div>
                    <div class="text-muted small fw-medium">Total Jam Lembur</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-cash-coin"></i></div>
                        <div class="fs-5 fw-bold text-dark lh-1">{{ number_format($gajiTerakhir, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-muted small fw-medium">Gaji Terakhir <span class="fw-normal">({{ $labelGajiTerakhir }})</span></div>
                </div>
            </div>
        </div>

        {{-- Diagram & Panel Absensi Hari Ini --}}
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="content-card p-4 h-100">
                    <h6 class="text-center fw-semibold mb-3">Total Gaji Tahun {{ $tahun }}</h6>
                    <div style="position: relative; height: 300px;">
                        <canvas id="chartGajiKaryawan"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="content-card p-4 h-100">
                    @if (! $karyawan)
                        <div class="alert alert-warning mb-0 small">
                            Akun ini belum dihubungkan ke data karyawan. Hubungi Admin untuk melengkapi relasi akun.
                        </div>
                    @else
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <h6 class="fw-semibold mb-1">Absensi Hari Ini</h6>
                                <p class="text-muted small mb-0">{{ $labelTanggal }}</p>
                            </div>
                            <span id="jam-sekarang" class="badge text-bg-dark fw-normal">--:--:-- WIB</span>
                        </div>

                        @if (! $absensiHariIni)
                            <p class="small text-muted mb-3">Pilih status kehadiran Anda hari ini:</p>
                            <div class="d-grid gap-2">
                                <form action="{{ route('portal.absensi') }}" method="POST" class="m-0">
                                    @csrf
                                    <input type="hidden" name="status" value="hadir">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-check-circle me-1"></i> Hadir (Absen Masuk)
                                    </button>
                                </form>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <form action="{{ route('portal.absensi') }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="status" value="izin">
                                            <button type="submit" class="btn btn-warning text-dark w-100">Izin</button>
                                        </form>
                                    </div>
                                    <div class="col-6">
                                        <form action="{{ route('portal.absensi') }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="status" value="sakit">
                                            <button type="submit" class="btn btn-info text-dark w-100">Sakit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            @php
                                $badgeClass = match ($absensiHariIni->status) {
                                    'hadir' => 'text-bg-success',
                                    'izin'  => 'text-bg-warning',
                                    'sakit' => 'text-bg-info',
                                    default => 'text-bg-danger',
                                };
                            @endphp

                            <div class="mb-3">
                                <span class="text-muted small me-2">Status:</span>
                                <span class="badge {{ $badgeClass }} text-uppercase">{{ $absensiHariIni->status }}</span>
                            </div>

                            @if ($absensiHariIni->status === 'hadir')
                                <div class="row g-2 small mb-3">
                                    <div class="col-4">
                                        <div class="border rounded p-2 text-center bg-light">
                                            <div class="text-muted">Masuk</div>
                                            <div class="fw-semibold">{{ $absensiHariIni->jam_masuk ? substr($absensiHariIni->jam_masuk, 0, 5) : '-' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2 text-center bg-light">
                                            <div class="text-muted">Pulang</div>
                                            <div class="fw-semibold">{{ $absensiHariIni->jam_pulang ? substr($absensiHariIni->jam_pulang, 0, 5) : '-' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2 text-center bg-light">
                                            <div class="text-muted">Lembur</div>
                                            <div class="fw-semibold">{{ $absensiHariIni->jam_lembur }} jam</div>
                                        </div>
                                    </div>
                                </div>

                                @if (! $absensiHariIni->jam_pulang)
                                    <form action="{{ route('portal.absensi.pulang') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-dark w-100" style="color: #f4cb2a;">
                                            <i class="bi bi-box-arrow-right me-1"></i> Absen Pulang
                                        </button>
                                    </form>
                                @else
                                    <p class="small text-success mb-0 fw-medium text-center">
                                        <i class="bi bi-check-all me-1"></i> Absensi hari ini sudah lengkap.
                                    </p>
                                @endif
                            @else
                                <p class="small text-muted mb-0">
                                    Absensi Anda hari ini sudah tercatat sebagai <strong>{{ ucfirst($absensiHariIni->status) }}</strong>. Jika ada perubahan, hubungi Admin.
                                </p>
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function updateJam() {
            const elJam = document.getElementById('jam-sekarang');
            if (!elJam) return;
            const waktu = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            }).format(new Date()).replace(/\./g, ':');
            elJam.textContent = waktu + ' WIB';
        }
        updateJam();
        setInterval(updateJam, 1000);

        const ctxKaryawan = document.getElementById('chartGajiKaryawan');
        if (ctxKaryawan) {
            new Chart(ctxKaryawan, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Total Gaji (Rp)',
                        data: @json($chartGaji),
                        backgroundColor: @json($chartLabels).map((_, i) => i % 2 === 0 ? '#f4cb2a' : '#212529'),
                        borderRadius: 6,
                        maxBarThickness: 48
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return 'Rp ' + Number(context.raw).toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return 'Rp ' + Number(value).toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>

</body>
</html>