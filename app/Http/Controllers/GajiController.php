<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Gaji;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GajiController extends Controller
{
    private const TARIF_LEMBUR_PER_JAM = 10000;

    public function index(Request $request)
    {
        $periode = $request->query('periode') ?: now()->format('Y-m');

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $periode = now()->format('Y-m');
        }

        [$tahun, $bulan] = explode('-', $periode);
        $labelPeriode = Carbon::createFromDate((int) $tahun, (int) $bulan, 1)
            ->locale('id')
            ->translatedFormat('F Y');

        $karyawan = Karyawan::orderBy('nama')->get();

        $gaji = Gaji::where('periode', $periode)
            ->get()
            ->keyBy('karyawan_id');

        $jamLembur = Absensi::whereMonth('tanggal', (int) $bulan)
            ->whereYear('tanggal', (int) $tahun)
            ->where('status', 'hadir')
            ->get()
            ->groupBy('karyawan_id')
            ->map(function ($rows) {
                return (int) $rows->sum('jam_lembur');
            });

        $tarifLembur = self::TARIF_LEMBUR_PER_JAM;

        return view('owner.gaji', compact('periode', 'labelPeriode', 'karyawan', 'gaji', 'jamLembur', 'tarifLembur'));
    }

    public function edit(Request $request, Karyawan $karyawan)
    {
        $periode = $request->query('periode') ?: now()->format('Y-m');

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $periode = now()->format('Y-m');
        }

        [$tahun, $bulan] = explode('-', $periode);
        $labelPeriode = Carbon::createFromDate((int) $tahun, (int) $bulan, 1)
            ->locale('id')
            ->translatedFormat('F Y');

        $gaji = Gaji::where('karyawan_id', $karyawan->id)
            ->where('periode', $periode)
            ->first();

        $totalJamLembur = (int) Absensi::where('karyawan_id', $karyawan->id)
            ->whereMonth('tanggal', (int) $bulan)
            ->whereYear('tanggal', (int) $tahun)
            ->where('status', 'hadir')
            ->sum('jam_lembur');

        $tarifLembur = self::TARIF_LEMBUR_PER_JAM;
        $lemburOtomatis = $totalJamLembur * $tarifLembur;

        return view('owner.gaji-edit', compact(
            'karyawan',
            'periode',
            'labelPeriode',
            'gaji',
            'totalJamLembur',
            'tarifLembur',
            'lemburOtomatis'
        ));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $data = $request->validate([
            'periode'    => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'gaji_pokok' => 'required|integer|min:0',
            'potongan'   => 'required|integer|min:0',
        ]);

        [$tahun, $bulan] = explode('-', $data['periode']);

        $totalJamLembur = (int) Absensi::where('karyawan_id', $karyawan->id)
            ->whereMonth('tanggal', (int) $bulan)
            ->whereYear('tanggal', (int) $tahun)
            ->where('status', 'hadir')
            ->sum('jam_lembur');

        $gajiPokok = (int) $data['gaji_pokok'];
        $lembur = $totalJamLembur * self::TARIF_LEMBUR_PER_JAM;
        $potongan = (int) $data['potongan'];
        $total = max(0, $gajiPokok + $lembur - $potongan);

        Gaji::updateOrCreate(
            [
                'karyawan_id' => $karyawan->id,
                'periode'     => $data['periode'],
            ],
            [
                'gaji_pokok' => $gajiPokok,
                'lembur'     => $lembur,
                'potongan'   => $potongan,
                'total'      => $total,
            ]
        );

        return redirect()
            ->route('owner.gaji', ['periode' => $data['periode']])
            ->with('success', 'Data gaji ' . $karyawan->nama . ' berhasil disimpan.');
    }

    public function rekap(Request $request)
    {
        $tahun = (string) ($request->query('tahun') ?: now()->year);
        if (! preg_match('/^\d{4}$/', $tahun)) {
            $tahun = (string) now()->year;
        }

        $daftarTahun = Gaji::pluck('periode')
            ->map(fn ($p) => substr($p, 0, 4))
            ->push((string) now()->year)
            ->unique()
            ->sortDesc()
            ->values();

        $totalKaryawan = Karyawan::count();

        $dataGaji = Gaji::where('periode', 'like', $tahun . '-%')
            ->orderByDesc('periode')
            ->get()
            ->groupBy('periode');

        $rekap = $dataGaji->map(function ($rows, $periode) use ($totalKaryawan) {
            [$th, $bl] = explode('-', $periode);
            $namaBulan = Carbon::createFromDate((int) $th, (int) $bl, 1)
                ->locale('id')
                ->translatedFormat('F');

            $jumlahKaryawan = $rows->count();
            $totalGaji = (int) $rows->sum('total');
            $selesai = $totalKaryawan > 0 && $jumlahKaryawan >= $totalKaryawan;

            return [
                'periode'         => $periode,
                'nama_bulan'      => $namaBulan,
                'jumlah_karyawan' => $jumlahKaryawan,
                'total_karyawan'  => $totalKaryawan,
                'total_gaji'      => $totalGaji,
                'status'          => $selesai ? 'Selesai' : 'Belum Lengkap',
                'selesai'         => $selesai,
            ];
        })->values();

        return view('owner.rekap-gaji', compact('tahun', 'daftarTahun', 'rekap'));
    }

    public function unduhRekap(string $periode)
    {
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            abort(404);
        }

        [$tahun, $bulan] = explode('-', $periode);
        $labelPeriode = Carbon::createFromDate((int) $tahun, (int) $bulan, 1)
            ->locale('id')
            ->translatedFormat('F Y');

        $daftarGaji = Gaji::with('karyawan')
            ->where('periode', $periode)
            ->get()
            ->sortBy(fn ($item) => strtolower($item->karyawan->nama ?? ''))
            ->values();

        $totalPokok = (int) $daftarGaji->sum('gaji_pokok');
        $totalLembur = (int) $daftarGaji->sum('lembur');
        $totalPotongan = (int) $daftarGaji->sum('potongan');
        $totalKeseluruhan = (int) $daftarGaji->sum('total');

        return view('owner.rekap-gaji-unduh', compact(
            'periode',
            'labelPeriode',
            'daftarGaji',
            'totalPokok',
            'totalLembur',
            'totalPotongan',
            'totalKeseluruhan'
        ));
    }
}