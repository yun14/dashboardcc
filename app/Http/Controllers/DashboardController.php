<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', 2025);

        /* ==========================
         * CARD DATA Pendapatan
         * ========================== */
        $card = DB::table('tr_pendapatan')
            ->where('tahun', $tahun)
            ->selectRaw('
                COALESCE(SUM(nominal),0) as total_realisasi_pendapatan
            ')
            ->first();


        $totalRealisasiPendapatan = $card->total_realisasi_pendapatan ?? 0;

        $card = DB::table('tb_pendapatan')
            ->where('tahun', $tahun)
            ->selectRaw('
                COALESCE(SUM(pagu),0) as total_pagu_pendapatan
            ')
            ->first();


        $totalPaguPendapatan = $card->total_pagu_pendapatan ?? 0;

        /* ==========================
         * CARD DATA Belanja
         * ========================== */
        $card = DB::table('tr_belanja')
            ->where('tahun', $tahun)
            ->selectRaw('
                COALESCE(SUM(nominal),0) as total_realisasi_belanja
            ')
            ->first();


        $totalRealisasiBelanja = $card->total_realisasi_belanja ?? 0;

        $card = DB::table('tb_belanja')
            ->where('tahun', $tahun)
            ->selectRaw('
                COALESCE(SUM(pagu),0) as total_pagu_belanja
            ')
            ->first();


        $totalPaguBelanja = $card->total_pagu_belanja ?? 0;

        /* ==========================
         * CARD DATA Pendapatan
         * ========================== */
        $card = DB::table('tr_pendapatan')
            ->where('tahun', $tahun)
            ->selectRaw('
                COALESCE(SUM(nominal),0) as total_realisasi_pendapatan
            ')
            ->first();


        $totalRealisasiPendapatan = $card->total_realisasi_pendapatan ?? 0;

        /* ==========================
         * CARD DATA Pembiayaan
         * ========================== */

        /* 🔻Pengeluaran Pembiayaan */
        $pengeluaran = DB::table('tb_pembiayaan')
            ->where('tahun', $tahun)
            ->whereIn('nama_akun', [
                'Penyertaan Modal Daerah pada BUMD',
                'Pembayaran Pinjaman dari Lembaga Keuangan Bank (LKB)-BUMD-Jangka Pendek'
            ])
            ->selectRaw('COALESCE(SUM(pagu),0) as total')
            ->first();

        $totalPengeluaranPembiayaan = $pengeluaran->total ?? 0;

         /* 🔺 Penerimaan Pembiayaan */
         $penerimaan = DB::table('tb_pembiayaan')
            ->where('tahun', $tahun)
            ->where(function ($q) {
                $q->where('nama_akun', 'LIKE', 'Pelampauan Penerimaan Pendapatan Transfer%')
                  ->orWhere('nama_akun', 'LIKE', 'Pinjaman Daerah dari Pemerintah Pusat%')
                  ->orWhere('nama_akun', 'LIKE', 'Pinjaman Daerah dari LKB-BUMD-Jangka Pendek%')
                  ->orWhere('nama_akun', 'LIKE', 'Pinjaman Daerah dari Lembaga Keuangan Bank (LKB)-BUMD-Jangka Panjang%');
            })
            ->selectRaw('COALESCE(SUM(pagu),0) as total')
            ->first();

        $totalPenerimaanPembiayaan = $penerimaan->total ?? 0;

        $totalNettoPembiayaan = $totalPenerimaanPembiayaan - $totalPengeluaranPembiayaan;

         /* ==========================
         * Prosentase dari Belanja / Pendapatan
         * ========================== */
        // Pendapatan
            $persenPendapatan = $totalPaguPendapatan > 0
            ? round(($totalRealisasiPendapatan / $totalPaguPendapatan) * 100, 2)
            : 0;

        // Belanja
            $persenBelanja = $totalPaguBelanja > 0
            ? round(($totalRealisasiBelanja / $totalPaguBelanja) * 100, 2)
            : 0;

            // Tentukan warna knob berdasarkan persen
            if ($persenBelanja >= 100) {
            $fgColorBelanja = '#28a745'; // hijau → target tercapai
            } elseif ($persenBelanja >= 90) {
            $fgColorBelanja = '#ffc107'; // oranye → mendekati target
            } else {
            $fgColorBelanja = '#dc3545'; // merah → kurang
            }

            // Pendapatan
            $persenPendapatan = $totalPaguPendapatan > 0
            ? round(($totalRealisasiPendapatan / $totalPaguPendapatan) * 100, 2)
            : 0;

            // Tentukan warna knob berdasarkan persen
            if ($persenPendapatan >= 100) {
            $fgColorPendapatan = '#28a745'; // hijau → target tercapai
            } elseif ($persenPendapatan >= 90) {
            $fgColorPendapatan = '#ffc107'; // oranye → mendekati target
            } else {
            $fgColorPendapatan = '#dc3545'; // merah → kurang
            }
        $selisih = $totalRealisasiPendapatan - $totalRealisasiBelanja;

        //10 TOP OPD BELANJA
        $subTbBelanja = DB::table('tb_belanja as b1')
        ->select('b1.kd_opd', 'b1.tahun', 'b1.nama_opd')
        ->where('b1.tahun', $tahun)
        ->groupBy('b1.kd_opd', 'b1.tahun', 'b1.nama_opd'); // ambil 1 baris per OPD

        // Main query: hitung total nominal dari tr_belanja
        $topOpd = DB::table('tr_belanja as t')
            ->joinSub($subTbBelanja, 'b', function($join){
                $join->on('t.kd_opd', '=', 'b.kd_opd')
                    ->on('t.tahun', '=', 'b.tahun');
            })
            ->select('b.nama_opd', DB::raw('SUM(t.nominal) as total_realisasi'))
            ->groupBy('b.nama_opd')
            ->orderByDesc('total_realisasi')
            ->limit(10)
            ->get();

        // Siapkan data untuk chart
        $labelsOpd = $topOpd->pluck('nama_opd')->toArray();
        $dataOpd   = $topOpd->pluck('total_realisasi')->toArray();

        //Pagu vs Realisasi Belanja OVERBUDGETING
        $data = DB::select("
            SELECT
                tb.kd_opd,
                tb.nama_opd,
                tb.total_pagu,
                COALESCE(tr.total_realisasi, 0) AS total_realisasi,
                (COALESCE(tr.total_realisasi, 0) - tb.total_pagu) AS nilai_over
            FROM (
                -- total pagu per OPD
                SELECT kd_opd, MAX(nama_opd) AS nama_opd, SUM(pagu) AS total_pagu
                FROM tb_belanja
                WHERE tahun = ?
                GROUP BY kd_opd
            ) tb
            LEFT JOIN (
                -- total realisasi per OPD
                SELECT kd_opd, SUM(nominal) AS total_realisasi
                FROM tr_belanja
                WHERE tahun = ?
                GROUP BY kd_opd
            ) tr ON tb.kd_opd = tr.kd_opd
            WHERE (COALESCE(tr.total_realisasi,0) - tb.total_pagu) > 0
            ORDER BY nilai_over DESC
            LIMIT 10
        ", [$tahun, $tahun]);

        $labelsOpdPaguRealBelanja = array_column($data, 'nama_opd');
        $paguDataPaguRealBelanja = array_column($data, 'total_pagu');
        $realisasiDataPaguRealBelanja = array_column($data, 'total_realisasi');

        // Komposisi Belanja Full
        $data = DB::select("
        SELECT
            LEFT(kd_rekening, 3) AS sub_belanja,
            LEFT(kd_rekening, 6) AS jenis_belanja,
            SUM(nominal) AS total
        FROM tr_belanja
        WHERE tahun = ?
        AND LEFT(kd_rekening,6) IN (
            '5.1.01','5.1.02','5.1.03','5.1.05','5.1.06',
            '5.2.02','5.2.03','5.2.04','5.2.05',
            '5.3.01',
            '5.4.01','5.4.02'
        )
        GROUP BY LEFT(kd_rekening,3), LEFT(kd_rekening,6)
    ", [$tahun]);

        // ============================
        // OLAH DATA (BACKEND)
        // ============================
        $mapJenis = [
            '5.1.01' => 'Belanja Pegawai',
            '5.1.02' => 'Belanja Barang & Jasa',
            '5.1.03' => 'Belanja Bunga',
            '5.1.05' => 'Belanja Hibah',
            '5.1.06' => 'Belanja Bantuan Sosial',
            '5.2.02' => 'Belanja Modal Peralatan & Mesin',
            '5.2.03' => 'Belanja Modal Gedung & Bangunan',
            '5.2.04' => 'Belanja Modal Jalan, Jaringan & Irigasi',
            '5.2.05' => 'Belanja Modal Aset Tetap Lainnya',
            '5.3.01' => 'Belanja Tidak Terduga',
            '5.4.01' => 'Belanja Bagi Hasil',
            '5.4.02' => 'Belanja Bantuan Keuangan'
        ];
        // ======================
        // Warna chart
        // ======================
        $warnaOperasi = [
        '5.1.01' => '#0d6efd', // Belanja Pegawai
        '5.1.02' => '#3d8bfd', // Belanja Barang & Jasa
        '5.1.03' => '#5fa2fc', // Belanja Bunga
        '5.1.05' => '#6ea8fe', // Belanja Hibah
        '5.1.06' => '#8bb5ff' // Belanja Bantuan Sosial
        ];

        $warnaModal = [
        '5.2.02' => '#198754', // Peralatan & Mesin
        '5.2.03' => '#4bbf73', // Gedung & Bangunan
        '5.2.04' => '#7dd3a7', // Jalan, Jaringan & Irigasi
        '5.2.05' => '#a0e0c2' // Aset Tetap Lainnya
        ];

        $warnaTdkTerduga = [
        '5.3.01' => '#fd7e14' // Belanja Tidak Terduga
        ];

        $warnaTransfer = [
        '5.4.01' => '#d63384', // Belanja Bagi Hasil
        '5.4.02' => '#e667ab' // Belanja Bantuan Keuangan
        ];

        // ======================
        // Hitung detail untuk legend
        // ======================
        $detailOperasi = [];
        $detailModal = [];
        $detailTdkTerduga = [];
        $detailTransfer = [];

        $innerData = ['5.1' => 0, '5.2' => 0, '5.3' => 0, '5.4' => 0]; // total Operasi & Modal

        foreach($data as $row) {
            $innerKey = substr($row->sub_belanja,0,3);
            $innerData[$innerKey] += $row->total;
            if($innerKey === '5.1') {
                $detailOperasi[] = (object)[
                    'label' => $mapJenis[$row->jenis_belanja],
                    'value' => $row->total,
                    'color' => $warnaOperasi[$row->jenis_belanja]
                ];
            } elseif($innerKey === '5.2') {
                $detailModal[] = (object)[
                    'label' => $mapJenis[$row->jenis_belanja],
                    'value' => $row->total,
                    'color' => $warnaModal[$row->jenis_belanja]
                ];
            } elseif($innerKey === '5.3') {
                $detailTdkTerduga[] = (object)[
                    'label' => $mapJenis[$row->jenis_belanja],
                    'value' => $row->total,
                    'color' => $warnaTdkTerduga[$row->jenis_belanja]
                ];
            } elseif ($innerKey === '5.4') {
                $detailTransfer[] = (object)[
                    'label' => $mapJenis[$row->jenis_belanja],
                    'value' => $row->total,
                    'color' => $warnaTransfer[$row->jenis_belanja]
                ];
            }
        }
        // ======================
        // Hitung persentase
        // ======================
         $totalOperasi = array_sum(array_map(fn($r) => $r->value, $detailOperasi));
        foreach($detailOperasi as $row){
            $row->pct = $totalOperasi ? round(($row->value / $totalPaguBelanja)*100,1) : 0;
        }

        $totalModal = array_sum(array_map(fn($r) => $r->value, $detailModal));
        foreach($detailModal as $row){
            $row->pct = $totalModal ? round(($row->value / $totalPaguBelanja)*100,1) : 0;
        }

        $totalTdkTerduga = array_sum(array_map(fn($r) => $r->value, $detailTdkTerduga));
        foreach($detailTdkTerduga as $row){
            $row->pct = $totalTdkTerduga ? round(($row->value / $totalPaguBelanja)*100,1) : 0;
        }

        $totalTransfer = array_sum(array_map(fn($r) => $r->value, $detailTransfer));
        foreach($detailTransfer as $row){
            $row->pct = $totalTransfer ? round(($row->value / $totalPaguBelanja)*100,1) : 0;
        }

        // Chart.js data
       $outerLabels = array_merge(
            array_map(fn($r) => $r->label, $detailOperasi),
            array_map(fn($r) => $r->label, $detailModal),
            array_map(fn($r) => $r->label, $detailTdkTerduga),
            array_map(fn($r) => $r->label, $detailTransfer)
        );

        $outerData = array_merge(
            array_map(fn($r) => $r->value, $detailOperasi),
            array_map(fn($r) => $r->value, $detailModal),
            array_map(fn($r) => $r->value, $detailTdkTerduga),
            array_map(fn($r) => $r->value, $detailTransfer),
        );

        $innerLabels = ['Belanja Operasi','Belanja Modal','Belanja Tidak Terduga', 'Belanja Transfer'];
        $innerDataValues = [$innerData['5.1'],$innerData['5.2'],$innerData['5.3'],$innerData['5.4']];

        return view('dashboard.index', compact(
            'tahun',
            'totalRealisasiPendapatan',
            'totalPaguPendapatan',
            'totalRealisasiBelanja',
            'totalPaguBelanja',
            'totalNettoPembiayaan',
            'totalPenerimaanPembiayaan',
            'totalPengeluaranPembiayaan',
            'persenPendapatan',
            'persenBelanja',
            'fgColorBelanja',
            'fgColorPendapatan',
            'selisih',


            //5TOPOPDBelanja
            'labelsOpd',
            'dataOpd',

            //PaguRealBelanja
            'labelsOpdPaguRealBelanja',
            'paguDataPaguRealBelanja',
            'realisasiDataPaguRealBelanja',

            //piechart
            'innerLabels',
            'innerDataValues',
            'outerLabels',
            'outerData',
            'detailOperasi',
            'detailModal',
            'detailTdkTerduga',
            'detailTransfer',
            'totalOperasi',
            'totalModal',
            'totalTdkTerduga',
            'totalTransfer'
        ));
    }
}
