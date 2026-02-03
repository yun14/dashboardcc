@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@push('styles')
<style>
/* CARD GRADIENT */
.summary-knob {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex-grow: 1;
    position: relative;
    min-height: 135px;
    overflow: hidden;
    color : #fff;
}

.summary-knob--info {
    background: linear-gradient(135deg, #17a2b8, #138496);
}

.summary-knob--success {
    background: linear-gradient(135deg, #28a745, #1e7e34);
}

.summary-knob--danger {
    background: linear-gradient(135deg, #dc3545, #a71d2a);
}

.summary-knob--grey {
    background: linear-gradient(135deg, #343a40, #212529);
}
/* PENERIMAAN – hijau mint */
.summary-knob--danger .text-receive {
    color: rgba(255,255,255,0.9);
    font-weight: 600;
}

/* PENGELUARAN – putih lembut */
.summary-knob--danger .text-spend {
   color: rgba(255,255,255,0.7);
}

/* DATA KIRI */
.summary-knob .inner {
    padding-right: 130px; /* ruang knob */
}

/* ICON WATERMARK UMUM */
.summary-icon {
    position: absolute;
    top: 75%;
    right: 19%;
    transform: translate(-50%, -50%);
    font-size: 80px;
    color: rgba(0, 0, 0, 0.18); /* INI ADMINLTE STYLE */
    z-index: 1;
    pointer-events: none;
    filter: blur(0.3px);           /* soften halus */
    transition: transform 0.4s ease, opacity 0.4s ease;
}
/* ICON WATERMARK UMUM */
.summary-icon-anggaran {
    position: absolute;
    top: 40%;
    left: 85%;
    transform: translate(-50%, -50%);
    font-size: 175px;
    color: #87CEEB; /* INI ADMINLTE STYLE */
    z-index: 1;
    pointer-events: none;
    filter: blur(0.3px);           /* soften halus */
    transition: transform 0.4s ease, opacity 0.4s ease;
}
.badge-custom {
    background-color: #87CEEB; /* Warna kuning */
    color: #000;
    font-size: 14px; /* Ukuran lebih kecil dari h5 */
    padding: 0.25em 0.5em;
    border-radius: 0.25rem;
    vertical-align: middle; /* Sejajar dengan teks */
}
.bg-warning .summary-icon,
.bg-light .summary-icon {
    color: rgba(0,0,0,0.08);
}

/* ANIMASI SAAT HOVER CARD */
.summary-knob:hover .summary-icon {
    transform: translate(-50%, -52%) scale(1.08);
    opacity: 0.25s;
}

/* ANIMASI SAAT HOVER CARD */
.summary-knob:hover .summary-icon-anggaran {
    transform: translate(-50%, -52%) scale(1.08);
    opacity: 0.25s;
}

/* LAPISAN KONTEN */
.summary-knob .inner,
.summary-knob .knob-container {
    position: relative;
    z-index: 2;
}

/* KNOB */
.summary-knob .knob-container {
    position: absolute;
    top: 60%;
    right: 15px;
    transform: translateY(-50%);
}

/* ANGKA */
.money-value {
    font-size: 1.2rem;
    font-weight: 700;
    white-space: nowrap;
}

/* WARNA STATUS */
.status-success {
    color: #28a745;
}

.status-info {
    color: #ffffff;
}

.status-danger {
    color: #dc3545;
}

.status-secondary {
    color: #adb5bd;
}

.status-center {
    display: flex;
    justify-content: center;
}

/* ===== Custom Card ===== */
.custom-card {
    background-color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 20px;
}
.custom-card-header {
    padding: 0.5rem 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(90deg, #17a2b8 0%, #138496 100%);
    color: #fff;
    border-bottom: 1px solid rgba(255,255,255,0.2);
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;
    box-shadow: inset 0 -1px 3px rgba(0,0,0,0.1);
}
.custom-card-title {
    font-weight: 400;
    font-size: 1rem;
    display: flex;
    align-items: center;
}
.header-icon {
    font-size: 0.8rem;
}
.badge-success {
    background-color: #28a745;
    color: #fff;
    font-weight: 500;
    padding: 0.45em 0.8em;
    border-radius: 12px;
}

.badge-danger {
    background-color: #dc3545;
    color: #fff;
    font-weight: 500;
    padding: 0.45em 0.8em;
    border-radius: 12px;
}

.custom-card-body {
    padding: 1rem 1.25rem;
}

.chart-description {
    font-size: 0.9rem;
    color: #555;
}
/* ===== Chart Container ===== */
.custom-chart-container {
    position: relative;
    width: 100%;
    height: 250px;
    padding-top: 10px;
}
.legend-belanja {
    font-size: 0.85rem;
}

.legend-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    display: inline-block;
}

/* 📱 RESPONSIVE */
@media (max-width: 768px) {
    .summary-knob .inner {
        padding-right: 15px;
        text-align: center;
    }

    .summary-knob .knob-container {
        position: relative;
        top: auto;
        right: auto;
        transform: none;
        margin: 10px auto 0;
    }

    @media (max-width: 768px) {
        .summary-icon {
            font-size: 50px;
        }
    }

}

</style>
@endpush

{{-- HELPER RUPIAH --}}
@php
    function rupiah($angka) {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
@endphp

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h6 class="m-0">Dashboard</h6>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <!-- Card Summary -->
        <div class="row align-items-stretch">

            <!-- PENDAPATAN -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="small-box summary-knob summary-knob--info">
                    {{-- DATA UTAMA --}}
                    <div class="inner">
                        <h6 class="font-weight-bold mb-1">Pendapatan</h6>
                        <h4 class="money-value mb-1">
                            {{ rupiah($totalRealisasiPendapatan) }}
                        </h4>
                        <small class="text-white">
                            <strong>PA: {{ rupiah($totalPaguPendapatan) }}</strong>
                        </small>
                    </div>
                    {{-- KNOB --}}
                    <div class="knob-container">
                        <input type="text"
                            class="knob"
                            value="{{ (float) $persenPendapatan }}"
                            data-width="80"
                            data-height="80"
                            data-thickness="0.25"
                            data-angleArc="250"
                            data-angleOffset="-125"
                            data-fgColor="{{ $fgColorPendapatan }}"
                            data-displayInput="true"
                            data-readonly="true">
                    </div>
                    {{-- ICON --}}
                    <div class="summary-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
            </div>

            <!-- BELANJA -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="small-box summary-knob summary-knob--success">
                     {{-- DATA UTAMA --}}
                    <div class="inner">
                        <h6 class="font-weight-bold mb-1">Belanja</h6>
                        <h4 class="money-value mb-1">
                            {{ rupiah($totalRealisasiBelanja) }}
                        </h4>
                        <small class="text-white">
                            <strong>PA: {{ rupiah($totalPaguBelanja) }}</strong>
                        </small>
                    </div>
                    {{-- KNOB --}}
                    <div class="knob-container">
                        <input type="text"
                            class="knob"
                            value="{{ (float) $persenBelanja }}"
                            data-width="80"
                            data-height="80"
                            data-thickness="0.25"
                            data-angleArc="250"
                            data-angleOffset="-125"
                            data-fgColor="{{ $fgColorBelanja }}"
                            data-displayInput="true"
                            data-readonly="true">
                    </div>
                    {{-- ICON --}}
                     <div class="summary-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>

            <!-- PEMBIAYAAN -->
            @php
                //RASIO KONDISI (KAPASITAS TERSISA)
                if ($totalNettoPembiayaan > 0) {
                    $rasioSisa = max(0, min(100, ($totalNettoPembiayaan / $totalPenerimaanPembiayaan) * 100)
                    );
                } else {
                    $rasioSisa = 0;
                }
                $rasioSisa = round ($rasioSisa, 2);
            @endphp
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="small-box summary-knob summary-knob--danger">
                    {{-- DATA UTAMA --}}
                    <div class="inner">
                        <h6 class="font-weight-bold mb-1">Pembiayaan</h6>
                         <h4 class="money-value mb-1">
                            {{ rupiah($totalNettoPembiayaan) }}
                        </h4>
                        <small class="text-receive d-block">
                            ▲ {{ rupiah($totalPenerimaanPembiayaan) }}
                        </small>
                        <small class="text-spend d-block">
                            ▼ {{ rupiah($totalPengeluaranPembiayaan) }}
                        </small>
                    </div>
                    {{-- KNOB KONDISI --}}
                    <div class="knob-container">
                        <input type="text"
                            class="knob"
                            value="{{ (float) ($rasioSisa) }}"
                            data-width="80"
                            data-height="80"
                            data-thickness="0.25"
                            data-angleArc="250"
                            data-angleOffset="-125"
                            data-fgColor="#F8F9FA"
                            data-bgColor="rgba(255,255,255,0.35)"
                            data-readonly="true">
                    </div>
                    {{-- ICON --}}
                    <div class="summary-icon">
                        <i class="fas fa-money-bill-wave-alt"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRAFIK -->
        <div class="row">

        <!-- PENDAPATAN VS BELANJA -->
        <div class="col-lg-6">
            <div class="custom-card">
                <div class="custom-card-header">
                    <div class="d-flex align-items-center">
                        <div class="header-icon">
                            <i class="fas fa-coins"></i>
                        </div>
                        <h5 class="custom-card-title ml-2 mb-0">
                            Perbandingan Pendapatan dan Belanja
                        </h5>
                    </div>
                    @php $surplus = $totalRealisasiPendapatan - $totalRealisasiBelanja; @endphp
                    <span class=" badge {{ $surplus >= 0 ? 'badge-success' : 'badge-danger' }}">
                        <i class="fas {{ $surplus >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                        {{ rupiah(abs($surplus)) }}
                    </span>
                </div>
                <div class="custom-card-body">
                    <div class="custom-chart-container">
                        <canvas id="barChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- 10 OPD TOP BELANJA -->
        <div class="col-lg-6">
            <div class="custom-card">
                <div class="custom-card-header">
                    <div class="d-flex align-items-center">
                        <div class="header-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                         <h5 class="custom-card-title ml-2 mb-0">
                            10 OPD dengan Realisasi Belanja Tertinggi
                        </h5>
                    </div>
                    <span class="badge badge-danger">
                        <i class="fas fa-calendar mr-1"></i>
                        {{ $tahun }}
                    </span>
                </div>
                <div class="custom-card-body">
                    <div class="custom-chart-container">
                        <canvas id="topOpdChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGU VS REALISASI BELANJA OPD -->
        <div class="col-lg-6">
            <div class="custom-card chart-card">
                <div class="custom-card-header">
                    <div class="d-flex align-items-center">
                        <div class="header-icon">
                            <i class="fas fa-stream"></i>
                        </div>
                        <h5 class="custom-card-title ml-2 mb-0">
                            OPD OverBudget Realisasi Belanja
                        </h5>
                    </div>
                    <span class="badge badge-danger">
                        <i class="fas fa-calendar mr-1"></i>
                        {{ $tahun }}
                    </span>
                </div>
                <div class="custom-card-body">
                    <div class="custom-chart-container">
                        <canvas id="paguRealisasiChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOMPOSISI BELANJA -->
        <div class="col-lg-6">
            <div class="custom-card chart-card">
                <div class="custom-card-header">
                    <div class="d-flex align-items-center">
                        <div class="header-icon">
                            <i class="fas fa-stream"></i>
                        </div>
                        <h5 class="custom-card-title ml-2 mb-0">
                            Komposisi Belanja Daerah
                        </h5>
                    </div>
                    <span class="badge badge-danger">
                        <i class="fas fa-calendar mr-1"></i>
                        {{ $tahun }}
                    </span>
                </div>
                <div class="custom-card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="custom-chart-container">
                                <canvas id="komposisiBelanjaChart" height="200"></canvas>
                            </div>
                        </div>
                        <!-- Legend custom -->
                        <div class="col-md-6">
                            <div class="legend-belanja">
                                <div class="mb-3">
                                    <div class="p-2 rounded bg-light">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-primary font-weight-bold">Belanja Operasi</span>
                                            <span class="font-weight-bold">
                                                Rp {{ number_format($totalOperasi,0,',','.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @foreach($detailOperasi as $row)
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="legend-dot" style="background-color: {{ $row->color }}"></span>
                                        <div class="flex-grow-1 ml-2">{{ $row->label }}</div>
                                        <small class="text-muted">
                                            Rp {{ number_format($row->value,0,',','.') }} ({{ $row->pct }}%)
                                        </small>
                                    </div>
                                @endforeach

                                <hr>

                                <div class="mb-3">
                                    <div class="p-2 rounded bg-light">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-success font-weight-bold">Belanja Modal</span>
                                            <span class="font-weight-bold">
                                                Rp {{ number_format($totalModal,0,',','.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @foreach($detailModal as $row)
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="legend-dot" style="background-color: {{ $row->color }}"></span>
                                        <div class="flex-grow-1 ml-2">{{ $row->label }}</div>
                                        <small class="text-muted">
                                            Rp {{ number_format($row->value,0,',','.') }} ({{ $row->pct }}%)
                                        </small>
                                    </div>
                                @endforeach

                                <hr>

                                <div class="mb-3">
                                    <div class="p-2 rounded bg-light">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-success font-weight-bold">Belanja Tidak Terduga</span>
                                            <span class="font-weight-bold">
                                                Rp {{ number_format($totalTdkTerduga,0,',','.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @foreach($detailTdkTerduga as $row)
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="legend-dot" style="background-color: {{ $row->color }}"></span>
                                        <div class="flex-grow-1 ml-2">{{ $row->label }}</div>
                                        <small class="text-muted">
                                            Rp {{ number_format($row->value,0,',','.') }} ({{ $row->pct }}%)
                                        </small>
                                    </div>
                                @endforeach

                                <hr>

                                 <div class="mb-3">
                                    <div class="p-2 rounded bg-light">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-success font-weight-bold">Belanja Transfer</span>
                                            <span class="font-weight-bold">
                                                Rp {{ number_format($totalTransfer,0,',','.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @foreach($detailTransfer as $row)
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="legend-dot" style="background-color: {{ $row->color }}"></span>
                                        <div class="flex-grow-1 ml-2">{{ $row->label }}</div>
                                        <small class="text-muted">
                                            Rp {{ number_format($row->value,0,',','.') }} ({{ $row->pct }}%)
                                        </small>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('js')
<!-- JS GRAFIK PERBANDINGAN PENDAPATAN VS BELANJA -->
<script>
var ctx = document.getElementById('barChart').getContext('2d');

// Pendapatan
var gradientPendapatan = ctx.createLinearGradient(0, 0, 0, 250);
gradientPendapatan.addColorStop(0, 'rgba(23, 162, 184, 1)');
gradientPendapatan.addColorStop(1, 'rgba(23, 162, 184, 0.9)');

// Belanja
var gradientBelanja = ctx.createLinearGradient(0, 0, 0, 250);
gradientBelanja.addColorStop(0, 'rgba(40, 167, 69, 1)');
gradientBelanja.addColorStop(1, 'rgba(40, 167, 69, 0.9)');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['2025', '2026', '2027'],
        datasets: [{
            label: 'Pendapatan',
            data: [
                {{ (float) $totalRealisasiPendapatan }},
                0,0
            ],
            backgroundColor: gradientPendapatan,
            barPercentage: 0.5,
            categoryPercentage: 0.8
        },
        {
            label: 'Belanja',
            data: [
                {{ (float) $totalRealisasiBelanja }},
                0,0
            ],
            backgroundColor: gradientBelanja,
            barPercentage: 0.5,
            categoryPercentage: 0.8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
         plugins: {
            legend: {
                display: true,
                position: 'bottom',
                labels: {
                    font: { size: 13, weight: '500' }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let value = context.raw;
                        return context.dataset.label + ': Rp ' + Number(value).toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { font: { size: 13, weight: '500' } }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    font: { size: 13, weight: '500' },
                    callback: function(value) {
                        if (value >= 1e12) return (value / 1e12) + ' T';
                        if (value >= 1e9) return (value / 1e9) + ' M';
                        if (value >= 1e6) return (value / 1e6) + ' Jt';
                        return value;
                    }
                },
                grid: { borderDash: [4,4], color: '#eaeaea' }
            }
        }
    }
});
</script>

<!-- JS GRAFIK 10 OPD TOP BELANJA -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('topOpdChart').getContext('2d');

    // Gradasi HIJAU untuk Belanja
    const gradientBelanja = ctx.createLinearGradient(0, 0, 400, 0); // horizontal
    gradientBelanja.addColorStop(0, 'rgba(40, 167, 69, 1)');
    gradientBelanja.addColorStop(1, 'rgba(40, 167, 69, 0.9)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labelsOpd),
            datasets: [{
                label: 'Nominal Realisasi Belanja (Rp)',
                data: @json($dataOpd),
                backgroundColor: gradientBelanja,
                barThickness: 16
            }]
        },
        options: {
            indexAxis: 'y', // horizontal bar
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + Number(context.raw).toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: {
                        callback: function(value) {
                            // Format angka supaya tidak terlalu panjang
                            if (value >= 1e12) return (value / 1e12) + ' T';
                            if (value >= 1e9) return (value / 1e9) + ' M';
                            if (value >= 1e6) return (value / 1e6) + ' Jt';
                            return value;
                        }
                    }
                },
                y: {
                    grid: { display: false },
                    ticks: {
                        autoSkip: false, // jangan skip label
                        maxRotation: 0,
                        minRotation: 0,
                        callback:function(value) {
                            const label = this.getLabelForValue(value);
                            const maxChar = 22; // batas karakter
                            if (label.length > maxChar) {
                                return label.substring(0, maxChar) + '…';
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
});
</script>

<!-- JS GRAFIK PAGU VS REALISASI BELANJA -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    // ===============================
    // DATA DARI BACKEND
    // ===============================
    const labels = @json($labelsOpdPaguRealBelanja);
    const pagu = @json($paguDataPaguRealBelanja);
    const realisasi = @json($realisasiDataPaguRealBelanja);

    // ===============================
    // HITUNG OVER BUDGET SAJA
    // ===============================
    const over = pagu.map((p, i) =>
        realisasi[i] > p ? realisasi[i] - p : 0
    );

    // ===============================
    // INIT CHART
    // ===============================
    const canvas = document.getElementById('paguRealisasiChart');
    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pagu',
                    data: pagu,
                    stack: 'total',
                    barThickness: 18,


                    backgroundColor: (context) => {
                        const chart = context.chart;
                        const { ctx, chartArea } = chart;
                        if (!chartArea) return null;

                        const gradient = ctx.createLinearGradient(
                            chartArea.left,
                            0,
                            chartArea.right,
                            0
                        );
                        gradient.addColorStop(0, 'rgba(13,27,42,1)');
                        gradient.addColorStop(1, 'rgba(13,27,42,0.85)');
                        return gradient;
                    }
                },
                {
                    label: 'Over Budget',
                    data: over,
                    stack: 'total',
                    barThickness: 18,

                    backgroundColor: (context) => {
                        const chart = context.chart;
                        const { ctx, chartArea } = chart;
                        if (!chartArea) return null;

                        const gradient = ctx.createLinearGradient(
                            chartArea.left,
                            0,
                            chartArea.right,
                            0
                        );
                        gradient.addColorStop(0, 'rgba(255,193,7,1)');
                        gradient.addColorStop(1, 'rgba(255,193,7,0.85)');
                        return gradient;
                    }
                }
            ]
        },

        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'nearest',
                axis: 'y',
                intersect: false
            },

            plugins: {
                legend: {
                    position: 'top'
                },

                // ===============================
                // TOOLTIP SATU OPD (TIDAK DUPLIKAT)
                // ===============================
                tooltip: {
                    callbacks: {
                        title: function (items) {
                            return items[0].label;
                        },
                        label: function (ctx) {
                            // tampilkan tooltip hanya sekali
                            if (ctx.datasetIndex !== 0) return null;

                            const i = ctx.dataIndex;
                            const paguVal = pagu[i];
                            const realVal = realisasi[i];

                            let rows = [];
                            rows.push('Pagu       : Rp ' + Number(paguVal).toLocaleString('id-ID'));
                            rows.push('Realisasi  : Rp ' + Number(realVal).toLocaleString('id-ID'));

                            if (realVal > paguVal) {
                                rows.push('⚠ Over     : Rp ' +
                                    (realVal - paguVal).toLocaleString('id-ID'));
                            }

                            return rows;
                        }
                    }
                }
            },

            scales: {
                x: {
                    stacked: true,
                    ticks: {
                        callback: function (value) {
                            if (value >= 1e12) return (value / 1e12) + ' T';
                            if (value >= 1e9)  return (value / 1e9) + ' M';
                            if (value >= 1e6)  return (value / 1e6) + ' Jt';
                            return value;
                        }
                    }
                },
                y: {
                    stacked: true,
                    ticks: {
                        autoSkip: false,
                        callback: function (value) {
                            const label = this.getLabelForValue(value);
                            return label.length > 22
                                ? label.substring(0, 22) + '…'
                                : label;
                        }
                    }
                }
            }
        }
    });
});
</script>

<!-- JS PIECHART KOMPOSISI BELANJA -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('komposisiBelanjaChart').getContext('2d');

    const outerLabels = @json($outerLabels);       // jenis belanja
    const outerData   = @json($outerData);
    const innerLabels = @json($innerLabels);       // Operasi / Modal
    const innerDataValues = @json($innerDataValues);

    const warnaOperasi = @json(array_map(fn($r)=> $r->color, $detailOperasi));
    const warnaModal   = @json(array_map(fn($r)=> $r->color, $detailModal));
    const warnaTdkTerduga   = @json(array_map(fn($r)=> $r->color, $detailTdkTerduga));
    const warnaTransfer   = @json(array_map(fn($r)=> $r->color, $detailTransfer));

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [
                // 🔹 RING LUAR – JENIS BELANJA
                {
                    data: outerData,
                    backgroundColor: [...warnaOperasi, ...warnaModal, ...warnaTdkTerduga, ...warnaTransfer],
                    borderWidth: 1,
                    radius: '100%'
                },

                // 🔸 RING DALAM – SUB BELANJA
                {
                    data: innerDataValues,
                    backgroundColor: ['#0d6efd', '#198754', '#fd7e14', '#d63384'],
                    radius: '70%'
                }
            ]
        },
        options: {
            responsive: true,
            cutout: '45%',
            plugins: {
                legend: { display: false }, // pakai custom legend blade
                tooltip: {
                    callbacks: {

                        // Judul tooltip
                        title: function(items) {
                            const item = items[0];
                            return item.datasetIndex === 1
                                ? 'Kategori Belanja'
                                : 'Jenis Belanja';
                        },

                        // Isi tooltip (TANPA NILAI)
                        label: function(ctx) {

                            // 🔸 Ring dalam
                            if (ctx.datasetIndex === 1) {
                                return innerLabels[ctx.dataIndex];
                            }

                            // 🔹 Ring luar
                            return outerLabels[ctx.dataIndex];
                        }
                    }
                }
            }
        }
    });
});
</script>



@endpush

@endsection

