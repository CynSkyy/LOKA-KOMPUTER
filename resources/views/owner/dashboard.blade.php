<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Owner - GAJI LOKA KOMP</title>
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
            <a class="navbar-brand fw-semibold" style="color: #f4cb2a;" href="{{ route('owner.dashboard') }}">Dashboard</a>
            <ul class="navbar-nav ms-auto flex-row align-items-center gap-4">
                <li class="nav-item">
                    <a class="nav-link" href="/owner/bonus">Bonus</a>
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

    <main class="container-fluid px-4 py-4">
        <div class="mb-4">
            <h5 class="fw-semibold mb-1">Selamat Datang!! {{ auth()->user()->name }}</h5>
            <p class="text-muted small mb-0">Ringkasan penggajian & bonus Loka Komputer · Periode {{ $labelPeriodeIni }}</p>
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
                        <div class="icon-box"><i class="bi bi-cash-coin"></i></div>
                        <div class="fs-5 fw-bold text-dark lh-1">Rp {{ number_format($totalGajiBulanIni, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-muted small fw-medium">Total Gaji {{ $labelPeriodeIni }}</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-trophy"></i></div>
                        <div class="fs-5 fw-bold text-dark lh-1">Rp {{ number_format($totalBonusTahunIni, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-muted small fw-medium">Total Bonus Tahun {{ $tahun }}</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box"><i class="bi bi-clock"></i></div>
                        <div class="fs-3 fw-bold text-dark lh-1">{{ $totalLemburBulanIni }} Jam</div>
                    </div>
                    <div class="text-muted small fw-medium">Total Lembur Bulan Ini</div>
                </div>
            </div>
        </div>

        {{-- Diagram & Top Bonus Terbaru --}}
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="content-card p-4 h-100">
                    <h6 class="text-center fw-semibold mb-3">Total Gaji Tahun {{ $tahun }}</h6>
                    <div style="position: relative; height: 300px;">
                        <canvas id="chartGajiOwner"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="content-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-semibold mb-0">Top Bonus Terbaru</h6>
                        @if ($periodeBonusTerbaru)
                            <a href="{{ route('owner.bonus.detail', $periodeBonusTerbaru) }}" class="small text-decoration-none fw-medium">Detail</a>
                        @endif
                    </div>

                    @if ($topBonus->isNotEmpty())
                        <p class="text-muted small mb-3">Periode {{ $labelBonusTerbaru }}</p>
                        <div class="flex-grow-1">
                            @foreach ($topBonus as $item)
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge {{ $item->peringkat === 1 ? 'text-dark' : 'text-bg-dark' }}" style="{{ $item->peringkat === 1 ? 'background-color: #f4cb2a;' : '' }}">
                                            #{{ $item->peringkat }}
                                        </span>
                                        <div>
                                            <div class="fw-medium small">{{ $item->karyawan->nama ?? '-' }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">Nilai SMART: {{ number_format($item->nilai_akhir, 2, ',', '.') }}</div>
                                        </div>
                                    </div>
                                    <div class="fw-semibold small text-dark">
                                        Rp {{ number_format($item->nominal_bonus, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted small my-auto py-4">
                            Belum ada perhitungan bonus tersimpan.
                            <div class="mt-3">
                                <a href="{{ route('owner.bonus.create') }}" class="btn btn-dark btn-sm">Hitung Bonus</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctxOwner = document.getElementById('chartGajiOwner');
        if (ctxOwner) {
            new Chart(ctxOwner, {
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