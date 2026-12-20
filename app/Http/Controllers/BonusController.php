<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Bonus;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BonusController extends Controller
{
    private const BOBOT = [
        'kehadiran'     => ['nama' => 'Kehadiran',     'jenis' => 'Benefit', 'bobot' => 20],
        'keterlambatan' => ['nama' => 'Keterlambatan', 'jenis' => 'Cost',    'bobot' => 10],
        'lembur'        => ['nama' => 'Lembur',        'jenis' => 'Benefit', 'bobot' => 20],
        'sikap'         => ['nama' => 'Sikap',         'jenis' => 'Benefit', 'bobot' => 20],
    ];

    private const NOMINAL_BONUS = [
        1 => 300000,
        2 => 200000,
        3 => 100000,
    ];

    public function index()
    {
        $rekap = Bonus::select('periode', DB::raw('COUNT(*) as jumlah_karyawan'), DB::raw('SUM(nominal_bonus) as total_bonus'))
            ->groupBy('periode')
            ->orderByDesc('periode')
            ->get()
            ->map(function ($row) {
                [$tahun, $bulan] = explode('-', $row->periode);
                $labelPeriode = Carbon::createFromDate((int) $tahun, (int) $bulan, 1)
                    ->locale('id')
                    ->translatedFormat('F Y');

                return [
                    'periode'         => $row->periode,
                    'label_periode'   => $labelPeriode,
                    'jumlah_karyawan' => (int) $row->jumlah_karyawan,
                    'total_bonus'     => (int) $row->total_bonus,
                ];
            });

        return view('owner.bonus.index', compact('rekap'));
    }

    public function create(Request $request)
    {
        $periode = $request->query('periode') ?: now()->format('Y-m');
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $periode = now()->format('Y-m');
        }

        $labelPeriode = $this->formatPeriode($periode);
        $karyawan = Karyawan::orderBy('nama')->get();
        $dataAbsensi = $this->rekapAbsensiPerKaryawan($periode);

        $bonusTersimpan = Bonus::where('periode', $periode)
            ->get()
            ->keyBy('karyawan_id');

        $sikapQuery = $request->query('sikap', []);
        if (! is_array($sikapQuery)) {
            $sikapQuery = [];
        }

        $daftarKaryawan = $karyawan->map(function ($item) use ($dataAbsensi, $bonusTersimpan, $sikapQuery) {
            $stat = $dataAbsensi[$item->id] ?? [
                'kehadiran'     => 0,
                'keterlambatan' => 0,
                'lembur'        => 0,
            ];

            $sikapDefault = 2;
            if (isset($bonusTersimpan[$item->id])) {
                $sikapDefault = (int) $bonusTersimpan[$item->id]->sikap;
            }
            if (isset($sikapQuery[$item->id]) && in_array((int) $sikapQuery[$item->id], [1, 2, 3], true)) {
                $sikapDefault = (int) $sikapQuery[$item->id];
            }

            return [
                'id'            => $item->id,
                'nama'          => $item->nama,
                'kehadiran'     => $stat['kehadiran'],
                'keterlambatan' => $stat['keterlambatan'],
                'lembur'        => $stat['lembur'],
                'sikap'         => $sikapDefault,
            ];
        });

        $sudahAda = $bonusTersimpan->isNotEmpty();

        return view('owner.bonus.create', compact('periode', 'labelPeriode', 'daftarKaryawan', 'sudahAda'));
    }

    public function hasil(Request $request)
    {
        $data = $request->validate([
            'periode' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'sikap'   => 'required|array',
            'sikap.*' => 'required|in:1,2,3',
        ]);

        $periode = $data['periode'];
        $karyawan = Karyawan::orderBy('nama')->get();

        if ($karyawan->isEmpty()) {
            return redirect()
                ->route('owner.bonus.create', ['periode' => $periode])
                ->with('error', 'Belum ada data karyawan untuk dihitung.');
        }

        $perhitungan = $this->hitungSmart($periode, $karyawan, $data['sikap']);
        $sudahAda = Bonus::where('periode', $periode)->exists();

        return view('owner.bonus.hasil', [
            'periode'         => $periode,
            'labelPeriode'    => $this->formatPeriode($periode),
            'kriteria'        => $perhitungan['kriteria'],
            'totalBobot'      => $perhitungan['total_bobot'],
            'totalNormalisasi'=> $perhitungan['total_normalisasi'],
            'hasilUtiliti'    => $perhitungan['utiliti'],
            'hasilAkhir'      => $perhitungan['hasil'],
            'juara'           => $perhitungan['hasil'][0],
            'sikapInput'      => $perhitungan['sikap_input'],
            'sudahAda'        => $sudahAda,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'periode' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'sikap'   => 'required|array',
            'sikap.*' => 'required|in:1,2,3',
        ]);

        $periode = $data['periode'];
        $karyawan = Karyawan::orderBy('nama')->get();

        if ($karyawan->isEmpty()) {
            return redirect()
                ->route('owner.bonus.index')
                ->with('error', 'Belum ada data karyawan untuk disimpan.');
        }

        $perhitungan = $this->hitungSmart($periode, $karyawan, $data['sikap']);

        DB::transaction(function () use ($periode, $perhitungan) {
            Bonus::where('periode', $periode)->delete();

            foreach ($perhitungan['hasil'] as $row) {
                Bonus::create([
                    'karyawan_id'            => $row['karyawan_id'],
                    'periode'                => $periode,
                    'kehadiran'              => $row['kehadiran'],
                    'keterlambatan'          => $row['keterlambatan'],
                    'lembur'                 => $row['lembur'],
                    'sikap'                  => $row['sikap'],
                    'utilitas_kehadiran'     => $row['utilitas_kehadiran'],
                    'utilitas_keterlambatan' => $row['utilitas_keterlambatan'],
                    'utilitas_lembur'        => $row['utilitas_lembur'],
                    'utilitas_sikap'         => $row['utilitas_sikap'],
                    'skor_kehadiran'         => $row['skor_kehadiran'],
                    'skor_keterlambatan'     => $row['skor_keterlambatan'],
                    'skor_lembur'            => $row['skor_lembur'],
                    'skor_sikap'             => $row['skor_sikap'],
                    'nilai_akhir'            => $row['nilai_akhir'],
                    'peringkat'              => $row['peringkat'],
                    'nominal_bonus'          => $row['nominal_bonus'],
                ]);
            }
        });

        return redirect()
            ->route('owner.bonus.index')
            ->with('success', 'Hasil perhitungan bonus periode ' . $this->formatPeriode($periode) . ' berhasil disimpan.');
    }

    public function detail(string $periode)
    {
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            abort(404);
        }

        $daftarBonus = Bonus::with('karyawan')
            ->where('periode', $periode)
            ->orderBy('peringkat')
            ->get();

        if ($daftarBonus->isEmpty()) {
            return redirect()
                ->route('owner.bonus.index')
                ->with('error', 'Data bonus untuk periode tersebut tidak ditemukan.');
        }

        $labelPeriode = $this->formatPeriode($periode);
        $totalBonus = (int) $daftarBonus->sum('nominal_bonus');

        return view('owner.bonus.detail', compact('periode', 'labelPeriode', 'daftarBonus', 'totalBonus'));
    }

    private function formatPeriode(string $periode): string
    {
        [$tahun, $bulan] = explode('-', $periode);

        return Carbon::createFromDate((int) $tahun, (int) $bulan, 1)
            ->locale('id')
            ->translatedFormat('F Y');
    }

    private function rekapAbsensiPerKaryawan(string $periode): array
    {
        [$tahun, $bulan] = explode('-', $periode);

        $rows = Absensi::whereMonth('tanggal', (int) $bulan)
            ->whereYear('tanggal', (int) $tahun)
            ->where('status', 'hadir')
            ->get()
            ->groupBy('karyawan_id');

        $rekap = [];
        foreach ($rows as $karyawanId => $items) {
            $keterlambatan = $items->filter(function ($absen) {
                if (! $absen->jam_masuk) {
                    return false;
                }

                return Carbon::parse($absen->jam_masuk)->format('H:i:s') > '08:00:00';
            })->count();

            $rekap[$karyawanId] = [
                'kehadiran'     => $items->count(),
                'keterlambatan' => $keterlambatan,
                'lembur'        => (int) $items->sum('jam_lembur'),
            ];
        }

        return $rekap;
    }

    private function potong2(float $angka): float
    {
        return floor(($angka + 1e-9) * 100) / 100;
    }

    private function hitungUtilitas(float $nilai, float $min, float $max, string $jenis): float
    {
        if ($max == $min) {
            return 100.0;
        }

        if ($jenis === 'Cost') {
            $hasil = (($max - $nilai) / ($max - $min)) * 100;
        } else {
            $hasil = (($nilai - $min) / ($max - $min)) * 100;
        }

        return $this->potong2($hasil);
    }

    private function hitungSmart(string $periode, $karyawan, array $sikapMentah): array
    {
        $totalBobot = array_sum(array_column(self::BOBOT, 'bobot'));
        $kriteria = [];
        $totalNormalisasi = 0.0;

        foreach (self::BOBOT as $kode => $info) {
            $norm = $this->potong2($info['bobot'] / $totalBobot);
            $totalNormalisasi = round($totalNormalisasi + $norm, 2);
            $kriteria[$kode] = [
                'kode'        => $kode,
                'nama'        => $info['nama'],
                'jenis'       => $info['jenis'],
                'bobot'       => $info['bobot'],
                'normalisasi' => $norm,
            ];
        }

        $dataAbsensi = $this->rekapAbsensiPerKaryawan($periode);
        $dataMentah = [];
        $sikapInput = [];

        foreach ($karyawan as $item) {
            $stat = $dataAbsensi[$item->id] ?? [
                'kehadiran'     => 0,
                'keterlambatan' => 0,
                'lembur'        => 0,
            ];
            $sikapNilai = isset($sikapMentah[$item->id]) ? (int) $sikapMentah[$item->id] : 2;
            $sikapInput[$item->id] = $sikapNilai;

            $dataMentah[] = [
                'karyawan_id'   => $item->id,
                'nama'          => $item->nama,
                'kehadiran'     => (int) $stat['kehadiran'],
                'keterlambatan' => (int) $stat['keterlambatan'],
                'lembur'        => (int) $stat['lembur'],
                'sikap'         => $sikapNilai,
            ];
        }

        $min = [];
        $max = [];
        foreach (array_keys(self::BOBOT) as $kode) {
            $nilaiKolom = array_column($dataMentah, $kode);
            $min[$kode] = (float) min($nilaiKolom);
            $max[$kode] = (float) max($nilaiKolom);
        }

        $utiliti = [];
        $hasil = [];

        foreach ($dataMentah as $row) {
            $uKehadiran = $this->hitungUtilitas($row['kehadiran'], $min['kehadiran'], $max['kehadiran'], $kriteria['kehadiran']['jenis']);
            $uKeterlambatan = $this->hitungUtilitas($row['keterlambatan'], $min['keterlambatan'], $max['keterlambatan'], $kriteria['keterlambatan']['jenis']);
            $uLembur = $this->hitungUtilitas($row['lembur'], $min['lembur'], $max['lembur'], $kriteria['lembur']['jenis']);
            $uSikap = $this->hitungUtilitas($row['sikap'], $min['sikap'], $max['sikap'], $kriteria['sikap']['jenis']);

            $utiliti[] = [
                'nama'          => $row['nama'],
                'kehadiran'     => $uKehadiran,
                'keterlambatan' => $uKeterlambatan,
                'lembur'        => $uLembur,
                'sikap'         => $uSikap,
            ];

            $sKehadiran = $this->potong2($kriteria['kehadiran']['normalisasi'] * $uKehadiran);
            $sKeterlambatan = $this->potong2($kriteria['keterlambatan']['normalisasi'] * $uKeterlambatan);
            $sLembur = $this->potong2($kriteria['lembur']['normalisasi'] * $uLembur);
            $sSikap = $this->potong2($kriteria['sikap']['normalisasi'] * $uSikap);

            $nilaiAkhir = round($sKehadiran + $sKeterlambatan + $sLembur + $sSikap, 2);

            $hasil[] = [
                'karyawan_id'            => $row['karyawan_id'],
                'nama'                   => $row['nama'],
                'kehadiran'              => $row['kehadiran'],
                'keterlambatan'          => $row['keterlambatan'],
                'lembur'                 => $row['lembur'],
                'sikap'                  => $row['sikap'],
                'utilitas_kehadiran'     => $uKehadiran,
                'utilitas_keterlambatan' => $uKeterlambatan,
                'utilitas_lembur'        => $uLembur,
                'utilitas_sikap'         => $uSikap,
                'skor_kehadiran'         => $sKehadiran,
                'skor_keterlambatan'     => $sKeterlambatan,
                'skor_lembur'            => $sLembur,
                'skor_sikap'             => $sSikap,
                'nilai_akhir'            => $nilaiAkhir,
            ];
        }

        usort($hasil, function ($a, $b) {
            return [$b['nilai_akhir'], $b['kehadiran'], $a['keterlambatan'], $b['lembur'], $b['sikap']]
                <=> [$a['nilai_akhir'], $a['kehadiran'], $b['keterlambatan'], $a['lembur'], $a['sikap']]
                ?: strcasecmp($a['nama'], $b['nama']);
        });

        foreach ($hasil as $index => &$item) {
            $peringkat = $index + 1;
            $item['peringkat'] = $peringkat;
            $item['nominal_bonus'] = self::NOMINAL_BONUS[$peringkat] ?? 0;
        }
        unset($item);

        return [
            'kriteria'          => $kriteria,
            'total_bobot'       => $totalBobot,
            'total_normalisasi' => $totalNormalisasi,
            'utiliti'           => $utiliti,
            'hasil'             => $hasil,
            'sikap_input'       => $sikapInput,
        ];
    }
}