<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BelanjaController extends Controller
{
    public function index(Request $request)
    {
        /* =====================================================
         * PARAMETER FILTER
         * ===================================================== */
        $tahun       = $request->get('tahun', 2025);
        $kd_opd      = $request->get('kd_opd');

        /* =====================================================
         * LIST OPD (dari tb_belanja)
         * ===================================================== */
        $listOpd = DB::table('tb_belanja')
            ->select('kd_opd', 'nama_opd')
            ->where('tahun', $tahun)
            ->groupBy('kd_opd', 'nama_opd')
            ->orderBy('kd_opd')
            ->get();


        /* =====================================================
         * TOTAL PAGU (TANPA JOIN)
         * ===================================================== */
        $totalPagu = DB::table('tb_belanja')
            ->where('tahun', $tahun)
            ->when($kd_opd, fn($q) => $q->where('kd_opd', $kd_opd))
            ->sum('pagu');

        /* =====================================================
         * TOTAL REALISASI (TANPA JOIN)
         * ===================================================== */
        $totalRealisasi = DB::table('tr_belanja')
            ->where('tahun', $tahun)
            ->when($kd_opd, fn($q) => $q->where('kd_opd', $kd_opd))
            ->sum('nominal');

        /* =====================================================
         * QUERY DETAIL (JOIN BOLEH, TAPI TIDAK UNTUK TOTAL)
         * ===================================================== */
        $rows = DB::table('tb_belanja as b')
            ->leftJoin('tr_belanja as r', function ($join) {
                $join->on('r.tahun', '=', 'b.tahun')
                     ->on('r.kd_opd', '=', 'b.kd_opd')
                     ->on('r.kd_sub_kegiatan', '=', 'b.kd_sub_kegiatan')
                     ->on('r.kd_rekening', '=', 'b.kd_rekening');
            })
            ->where('b.tahun', $tahun)
            ->when($kd_opd, fn($q) => $q->where('b.kd_opd', $kd_opd))
            ->selectRaw("
                b.nama_opd,
                b.nama_subunit,
                b.kd_rekening,
                b.nama_rekening,
                b.pagu,
                LEFT(b.kd_rekening,3) AS kategori_kode,
                LEFT(b.kd_rekening,6) AS jenis_kode,
                COALESCE(SUM(r.nominal),0) AS realisasi
            ")
            ->groupBy(
                'b.nama_opd',
                'b.nama_subunit',
                'b.kd_rekening',
                'b.nama_rekening',
                'b.pagu'
            )
            ->orderBy('kategori_kode')
            ->orderBy('jenis_kode')
            ->orderBy('b.kd_rekening')
            ->paginate(50)
            ->withQueryString();

        /* =====================================================
         * OLAH DATA UNTUK TAMPILAN HIERARKI
         * ===================================================== */
        $data = [];

        $mapJenis = [
            '5.1.01' => 'Belanja Pegawai',
            '5.1.02' => 'Barang & Jasa',
            '5.1.05' => 'Belanja Hibah',
            '5.2.02' => 'Modal Peralatan & Mesin',
            '5.2.03' => 'Modal Gedung & Bangunan',
            '5.2.04' => 'Modal Jalan, Jaringan & Irigasi',
        ];

        foreach ($rows as $r) {

            $kategori = str_starts_with($r->kategori_kode, '5.1')
                ? 'Belanja Operasi'
                : 'Belanja Modal';

            $jenis = $mapJenis[$r->jenis_kode] ?? $r->jenis_kode;

            $r->selisih = $r->pagu - $r->realisasi;

            $data[$kategori][$jenis][] = $r;
        }

        /* =====================================================
         * KIRIM KE VIEW
         * ===================================================== */
        return view('belanja.detail', [
            'tahun'           => $tahun,
            'listOpd'         => $listOpd,
            'rows'            => $rows,
            'data'            => $data,
            'totalPagu'       => $totalPagu,
            'totalRealisasi'  => $totalRealisasi
        ]);
    }
}
