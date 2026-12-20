<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Bonus;
use App\Models\Gaji;
use App\Models\Karyawan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private const LABEL_BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public function admin()
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $tahun = $sekarang->year;
        $tanggalHariIni = $sekarang->toDateString();
        $labelTanggal = $sekarang->copy()->locale('id')->translatedFormat('l, j F Y');

        $totalKaryawan = Karyawan::count();

        $absensiHariIni = Absensi::with('karyawan')
            ->where('tanggal', $tanggalHariIni)
            ->orderByDesc('updated_at')
            ->get();

        $hadirHariIni = $absensiHariIni->where('status', 'hadir')->count();
        $izinSakitHariIni = $absensiHariIni->whereIn('status', ['izin', 'sakit'])->count();
        $sudahAbsen = $absensiHariIni->pluck('karyawan_id')->unique()->count();
        $belumAbsenHariIni = max(0, $totalKaryawan - $sudahAbsen);

        $absensiPerBulan = Absensi::whereYear('tanggal', $tahun)
            ->get()
            ->groupBy(fn ($row) => (int) Carbon::parse($row->tanggal)->format('n'));

        $chartHadir = [];
        $chartIzinSakit = [];
        $chartAlfa = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $rows = $absensiPerBulan->get($bulan, collect());
            $chartHadir[] = $rows->where('status', 'hadir')->count();
            $chartIzinSakit[] = $rows->whereIn('status', ['izin', 'sakit'])->count();
            $chartAlfa[] = $rows->where('status', 'alfa')->count();
        }

        $chartLabels = self::LABEL_BULAN;

        return view('dashboard', compact(
            'tahun',
            'labelTanggal',
            'totalKaryawan',
            'hadirHariIni',
            'izinSakitHariIni',
            'belumAbsenHariIni',
            'absensiHariIni',
            'chartLabels',
            'chartHadir',
            'chartIzinSakit',
            'chartAlfa'
        ));
    }

    public function owner()
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $tahun = $sekarang->year;
        $periodeIni = $sekarang->format('Y-m');
        $labelPeriodeIni = $sekarang->copy()->locale('id')->translatedFormat('F Y');

        $totalKaryawan = Karyawan::count();
        $totalGajiBulanIni = (int) Gaji::where('periode', $periodeIni)->sum('total');
        $totalBonusTahunIni = (int) Bonus::where('periode', 'like', $tahun . '-%')->sum('nominal_bonus');
        $totalLemburBulanIni = (int) Absensi::whereYear('tanggal', $sekarang->year)
            ->whereMonth('tanggal', $sekarang->month)
            ->where('status', 'hadir')
            ->sum('jam_lembur');

        $gajiPerBulan = Gaji::where('periode', 'like', $tahun . '-%')
            ->get()
            ->groupBy(fn ($row) => (int) substr($row->periode, 5, 2));

        $chartGaji = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $rows = $gajiPerBulan->get($bulan, collect());
            $chartGaji[] = (int) $rows->sum('total');
        }

        $periodeBonusTerbaru = Bonus::orderByDesc('periode')->value('periode');
        $topBonus = collect();
        $labelBonusTerbaru = null;

        if ($periodeBonusTerbaru) {
            [$th, $bl] = explode('-', $periodeBonusTerbaru);
            $labelBonusTerbaru = Carbon::createFromDate((int) $th, (int) $bl, 1)
                ->locale('id')
                ->translatedFormat('F Y');

            $topBonus = Bonus::with('karyawan')
                ->where('periode', $periodeBonusTerbaru)
                ->orderBy('peringkat')
                ->limit(3)
                ->get();
        }

        $chartLabels = self::LABEL_BULAN;

        return view('owner.dashboard', compact(
            'tahun',
            'labelPeriodeIni',
            'totalKaryawan',
            'totalGajiBulanIni',
            'totalBonusTahunIni',
            'totalLemburBulanIni',
            'chartLabels',
            'chartGaji',
            'periodeBonusTerbaru',
            'labelBonusTerbaru',
            'topBonus'
        ));
    }
}