<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal');

        $karyawan = collect();
        $absensi = collect();

        if ($tanggal) {
            $karyawan = Karyawan::orderBy('nama')->get();
            $absensi = Absensi::whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('karyawan_id');
        }

        return view('absensi.index', compact('tanggal', 'karyawan', 'absensi'));
    }

    public function edit(Request $request, Karyawan $karyawan)
    {
        $tanggal = $request->query('tanggal');

        if (! $tanggal) {
            return redirect()->route('absensi.index');
        }

        $absensi = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        return view('absensi.edit', compact('karyawan', 'tanggal', 'absensi'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $data = $request->validate([
            'tanggal'    => 'required|date',
            'status'     => 'required|in:hadir,izin,sakit,alfa',
            'jam_masuk'  => 'nullable|date_format:H:i',
            'jam_pulang' => 'nullable|date_format:H:i',
            'jam_lembur' => 'nullable|integer|min:0',
        ]);

        if ($data['status'] !== 'hadir') {
            $jamMasuk = null;
            $jamPulang = null;
            $jamLembur = 0;
        } else {
            $jamMasuk = $data['jam_masuk'] ?? null;
            $jamPulang = $data['jam_pulang'] ?? null;
            $jamLembur = $data['jam_lembur'] ?? 0;
        }

        Absensi::updateOrCreate(
            [
                'karyawan_id' => $karyawan->id,
                'tanggal'     => $data['tanggal'],
            ],
            [
                'status'     => $data['status'],
                'jam_masuk'  => $jamMasuk,
                'jam_pulang' => $jamPulang,
                'jam_lembur' => $jamLembur,
            ]
        );

        return redirect()
            ->route('absensi.index', ['tanggal' => $data['tanggal']])
            ->with('success', 'Absensi ' . $karyawan->nama . ' berhasil disimpan.');
    }

    public function rekap(Request $request)
    {
        $periode = $request->query('periode');
        if ($periode && ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $periode = null;
        }

        $daftarPeriode = collect();
        $tahunSekarang = now()->year;
        for ($b = 1; $b <= 12; $b++) {
            $daftarPeriode->push(sprintf('%04d-%02d', $tahunSekarang, $b));
        }

        $periodeDariDb = Absensi::pluck('tanggal')->map(function ($tgl) {
            return Carbon::parse($tgl)->format('Y-m');
        });

        $daftarPeriode = $daftarPeriode->merge($periodeDariDb)->unique()->sort()->values();

        $rekap = collect();
        $labelPeriode = null;

        if ($periode) {
            [$tahun, $bulan] = explode('-', $periode);
            $labelPeriode = Carbon::createFromDate((int) $tahun, (int) $bulan, 1)
                ->locale('id')
                ->translatedFormat('F Y');

            $rekap = Karyawan::with(['absensi' => function ($query) use ($bulan, $tahun) {
                $query->whereMonth('tanggal', $bulan)
                      ->whereYear('tanggal', $tahun);
            }])->orderBy('nama')->get();
        }

        return view('absensi.rekap', compact('periode', 'daftarPeriode', 'labelPeriode', 'rekap'));
    }
}