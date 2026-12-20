<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - GAJI LOKA KOMP</title>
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
            <a class="navbar-brand fw-semibold" style="color: #f4cb2a;" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <ul class="navbar-nav ms-auto flex-row align-items-center gap-4">
                <li class="nav-item">
                    <a class="nav-link" href="/karyawan">Karyawan</a>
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

    <main class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
            <div>
                <h5 class="fw-semibold mb-1">Selamat Datang!! {{ auth()->user()->name }}</h5>
                <p class="text-muted small mb-0">Ringkasan operasional absensi Loka Komputer · {{ $labelTanggal }}</p>
            </div>
        </div>

        {{-- 4 Kotak Ringkasan --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-people"></i></div>
                        <div class="fs-3 fw-bold text-dark lh-1">{{ $totalKaryawan }}</div>
                    </div>
                    <div class="text-muted small fw-medium">Total Karyawan</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-calendar-check"></i></div>
                        <div class="fs-3 fw-bold text-dark lh-1">{{ $hadirHariIni }}</div>
                    </div>
                    <div class="text-muted small fw-medium">Hadir Hari Ini</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-calendar-minus"></i></div>
                        <div class="fs-3 fw-bold text-dark lh-1">{{ $izinSakitHariIni }}</div>
                    </div>
                    <div class="text-muted small fw-medium">Izin / Sakit Hari Ini</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-clock-history"></i></div>
                        <div class="fs-3 fw-bold text-dark lh-1">{{ $belumAbsenHariIni }}</div>
                    </div>
                    <div class="text-muted small fw-medium">Belum Absen Hari Ini</div>
                </div>
            </div>
        </div>

        {{-- Diagram & Aktivitas Hari Ini --}}
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="content-card p-4 h-100">
                    <h6 class="text-center fw-semibold mb-3">Statistik Absensi Tahun {{ $tahun }}</h6>
                    <div style="position: relative; height: 300px;">
                        <canvas id="chartAbsensiAdmin"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="content-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-semibold mb-0">Status Hari Ini</h6>
                        <a href="{{ route('absensi.index') }}" class="small text-decoration-none fw-medium">Lihat semua</a>
                    </div>

                    <div class="flex-grow-1" style="max-height: 260px; overflow-y: auto;">
                        @forelse ($absensiHariIni as $row)
                            @php
                                $badgeClass = match ($row->status) {
                                    'hadir' => 'text-bg-success',
                                    'izin'  => 'text-bg-warning',
                                    'sakit' => 'text-bg-info',
                                    default => 'text-bg-danger',
                                };
                            @endphp
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <div class="fw-medium small">{{ $row->karyawan->nama ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        @if ($row->status === 'hadir')
                                            Masuk: {{ $row->jam_masuk ? substr($row->jam_masuk, 0, 5) : '-' }}
                                            · Pulang: {{ $row->jam_pulang ? substr($row->jam_pulang, 0, 5) : '-' }}
                                        @else
                                            Tercatat hari ini
                                        @endif
                                    </div>
                                </div>
                                <span class="badge {{ $badgeClass }} text-uppercase">{{ $row->status }}</span>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-5">
                                Belum ada karyawan yang melakukan absensi hari ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctxAdmin = document.getElementById('chartAbsensiAdmin');
        if (ctxAdmin) {
            new Chart(ctxAdmin, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Hadir',
                            data: @json($chartHadir),
                            backgroundColor: '#f4cb2a',
                            borderColor: '#111111',
                            borderWidth: 1,
                            borderRadius: 4
                        },
                        {
                            label: 'Izin / Sakit',
                            data: @json($chartIzinSakit),
                            backgroundColor: '#6c757d',
                            borderRadius: 4
                        },
                        {
                            label: 'Alfa',
                            data: @json($chartAlfa),
                            backgroundColor: '#111111',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            }
                        }
                    }
                }
            });
        }
    </script>

</body>
</html>