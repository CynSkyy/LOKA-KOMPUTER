<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Gaji;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    private const JAM_PULANG_NORMAL = 17;
    private const LABEL_BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public function dashboard(Request $request)
    {
        $karyawan = $request->user()->karyawan;
        $sekarang = Carbon::now('Asia/Jakarta');
        $tahun = $sekarang->year;
        $tanggalHariIni = $sekarang->toDateString();
        $labelTanggal = $sekarang->copy()->locale('id')->translatedFormat('l, j F Y');
        $labelBulanIni = $sekarang->copy()->locale('id')->translatedFormat('F Y');

        $absensiHariIni = null;
        $totalKehadiran = 0;
        $totalIzin = 0;
        $totalSakit = 0;
        $totalLembur = 0;
        $gajiTerakhir = 0;
        $labelGajiTerakhir = 'Belum ada data';
        $chartGaji = array_fill(0, 12, 0);

        if ($karyawan) {
            $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
                ->where('tanggal', $tanggalHariIni)
                ->first();

            $absensiBulanIni = Absensi::where('karyawan_id', $karyawan->id)
                ->whereYear('tanggal', $sekarang->year)
                ->whereMonth('tanggal', $sekarang->month)
                ->get();

            $totalKehadiran = $absensiBulanIni->where('status', 'hadir')->count();
            $totalIzin = $absensiBulanIni->where('status', 'izin')->count();
            $totalSakit = $absensiBulanIni->where('status', 'sakit')->count();
            $totalLembur = (int) $absensiBulanIni->where('status', 'hadir')->sum('jam_lembur');

            $gajiTerakhirRow = Gaji::where('karyawan_id', $karyawan->id)
                ->orderByDesc('periode')
                ->first();

            if ($gajiTerakhirRow) {
                $gajiTerakhir = (int) $gajiTerakhirRow->total;
                [$thG, $blG] = explode('-', $gajiTerakhirRow->periode);
                $labelGajiTerakhir = Carbon::createFromDate((int) $thG, (int) $blG, 1)
                    ->locale('id')
                    ->translatedFormat('F Y');
            }

            $gajiPerBulan = Gaji::where('karyawan_id', $karyawan->id)
                ->where('periode', 'like', $tahun . '-%')
                ->get()
                ->groupBy(fn ($row) => (int) substr($row->periode, 5, 2));

            $chartGaji = [];
            for ($bulan = 1; $bulan <= 12; $bulan++) {
                $chartGaji[] = (int) $gajiPerBulan->get($bulan, collect())->sum('total');
            }
        }

        $chartLabels = self::LABEL_BULAN;

        return view('portal.dashboard', compact(
            'karyawan',
            'tahun',
            'labelTanggal',
            'labelBulanIni',
            'absensiHariIni',
            'totalKehadiran',
            'totalIzin',
            'totalSakit',
            'totalLembur',
            'gajiTerakhir',
            'labelGajiTerakhir',
            'chartLabels',
            'chartGaji'
        ));
    }

    public function absen(Request $request)
    {
        $karyawan = $request->user()->karyawan;

        if (! $karyawan) {
            return redirect()
                ->route('portal.dashboard')
                ->with('error', 'Akun ini belum dihubungkan ke data karyawan. Hubungi Admin.');
        }

        $data = $request->validate([
            'status' => 'required|in:hadir,izin,sakit',
        ]);

        $sekarang = Carbon::now('Asia/Jakarta');
        $tanggal = $sekarang->toDateString();

        $sudahAbsen = Absensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $tanggal)
            ->exists();

        if ($sudahAbsen) {
            return redirect()
                ->route('portal.dashboard')
                ->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        $jamMasuk = $data['status'] === 'hadir' ? $sekarang->format('H:i:s') : null;

        Absensi::create([
            'karyawan_id' => $karyawan->id,
            'tanggal'     => $tanggal,
            'status'      => $data['status'],
            'jam_masuk'   => $jamMasuk,
            'jam_pulang'  => null,
            'jam_lembur'  => 0,
        ]);

        $pesan = match ($data['status']) {
            'hadir' => 'Absen masuk berhasil dicatat pukul ' . $sekarang->format('H:i') . ' WIB'
                . ($jamMasuk > '08:00:00' ? ' (terlambat).' : '.'),
            'izin'  => 'Status izin hari ini berhasil dicatat.',
            'sakit' => 'Status sakit hari ini berhasil dicatat.',
        };

        return redirect()
            ->route('portal.dashboard')
            ->with('success', $pesan);
    }

    public function absenPulang(Request $request)
    {
        $karyawan = $request->user()->karyawan;

        if (! $karyawan) {
            return redirect()
                ->route('portal.dashboard')
                ->with('error', 'Akun ini belum dihubungkan ke data karyawan. Hubungi Admin.');
        }

        $sekarang = Carbon::now('Asia/Jakarta');
        $tanggal = $sekarang->toDateString();

        $absensi = Absensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $tanggal)
            ->first();

        if (! $absensi || $absensi->status !== 'hadir') {
            return redirect()
                ->route('portal.dashboard')
                ->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }

        if ($absensi->jam_pulang) {
            return redirect()
                ->route('portal.dashboard')
                ->with('error', 'Anda sudah melakukan absen pulang hari ini.');
        }

        $batasPulang = Carbon::parse(
            $tanggal . ' ' . sprintf('%02d:00:00', self::JAM_PULANG_NORMAL),
            'Asia/Jakarta'
        );

        $jamLembur = $sekarang->greaterThan($batasPulang)
            ? intdiv($sekarang->timestamp - $batasPulang->timestamp, 3600)
            : 0;

        $absensi->update([
            'jam_pulang' => $sekarang->format('H:i:s'),
            'jam_lembur' => $jamLembur,
        ]);

        return redirect()
            ->route('portal.dashboard')
            ->with(
                'success',
                'Absen pulang berhasil dicatat pukul ' . $sekarang->format('H:i') . ' WIB'
                . ($jamLembur > 0 ? ' (lembur ' . $jamLembur . ' jam).' : '.')
            );
    }

    public function gaji(Request $request)
    {
        $karyawan = $request->user()->karyawan;

        $periode = $request->query('periode') ?: Carbon::now('Asia/Jakarta')->format('Y-m');
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $periode = Carbon::now('Asia/Jakarta')->format('Y-m');
        }

        [$tahun, $bulan] = explode('-', $periode);
        $labelPeriode = Carbon::createFromDate((int) $tahun, (int) $bulan, 1)
            ->locale('id')
            ->translatedFormat('F Y');

        $dataGaji = null;
        if ($karyawan) {
            $dataGaji = Gaji::where('karyawan_id', $karyawan->id)
                ->where('periode', $periode)
                ->first();
        }

        return view('portal.gaji', compact('periode', 'labelPeriode', 'karyawan', 'dataGaji'));
    }

    public function riwayatGaji(Request $request)
    {
        $karyawan = $request->user()->karyawan;
        $riwayat = collect();

        if ($karyawan) {
            $daftarGaji = Gaji::where('karyawan_id', $karyawan->id)
                ->orderByDesc('periode')
                ->get();

            $hadirPerPeriode = Absensi::where('karyawan_id', $karyawan->id)
                ->where('status', 'hadir')
                ->get()
                ->groupBy(fn ($row) => Carbon::parse($row->tanggal)->format('Y-m'))
                ->map(fn ($rows) => $rows->count());

            $riwayat = $daftarGaji->map(function ($row) use ($hadirPerPeriode) {
                [$tahun, $bulan] = explode('-', $row->periode);
                $labelPeriode = Carbon::createFromDate((int) $tahun, (int) $bulan, 1)
                    ->locale('id')
                    ->translatedFormat('F Y');

                return [
                    'periode'         => $row->periode,
                    'label_periode'   => $labelPeriode,
                    'total_gaji'      => (int) $row->total,
                    'total_kehadiran' => (int) $hadirPerPeriode->get($row->periode, 0),
                ];
            });
        }

        return view('portal.riwayat-gaji', compact('karyawan', 'riwayat'));
    }
}