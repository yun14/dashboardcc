@extends('layouts.app')

@section('title','Detail Belanja')

@push('styles')
<style>
/* =============================
   TABLE FINANCIAL STYLE
============================= */
.table td, .table th {
    vertical-align: middle;
    white-space: nowrap;
}

.table-finance tbody tr:hover {
    background-color: #f6f9fc;
}

.row-kategori td {
    background: #343a40;
    color: #fff;
    font-weight: 600;
}

.row-jenis td {
    background: #f1f3f5;
    font-style: italic;
    font-weight: 500;
}

.row-subtotal td {
    background: #fff3cd;
    font-weight: 600;
}

.badge-status {
    padding: 5px 8px;
    font-size: 12px;
}

.card-summary {
    background: linear-gradient(135deg,#f8f9fa,#ffffff);
    border-left: 4px solid #007bff;
}

.filter-box label {
    font-size: 13px;
    margin-bottom: 4px;
}
</style>
@endpush

@section('content')


{{-- ================= HEADER ================= --}}
<section class="content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="mb-0">Detail Belanja Daerah</h1>
            <span class="badge badge-primary px-3 py-2">
                Tahun {{ $tahun }}
            </span>
        </div>
    </div>
</section>

<section class="content">
<div class="container-fluid">

{{-- ================= FILTER ================= --}}
<div class="card card-outline card-primary mb-3">
    <div class="card-body filter-box">
        <form method="GET">
            <div class="row">
                <div class="col-md-3">
                    <label>Tahun</label>
                    <input type="number"
                           name="tahun"
                           value="{{ request('tahun',$tahun) }}"
                           class="form-control form-control-sm">
                </div>

                <div class="col-md-4">
                    <label>OPD</label>
                    <select name="kd_opd"
                            class="form-control form-control-sm"
                            onchange="this.form.submit()">
                        <option value="">-- Semua OPD --</option>
                        @foreach($listOpd as $opd)
                            <option value="{{ $opd->kd_opd }}"
                                {{ request('kd_opd')==$opd->kd_opd?'selected':'' }}>
                                {{ $opd->nama_opd }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ================= SUMMARY ================= --}}
<div class="row mb-3">
    <div class="col-md-6">
        <div class="card card-summary">
            <div class="card-body">
                <h6 class="text-muted">Total Pagu</h6>
                <h4 class="mb-0 text-primary">
                    Rp {{ number_format($totalPagu,0,',','.') }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-summary">
            <div class="card-body">
                <h6 class="text-muted">Total Realisasi</h6>
                <h4 class="mb-0 text-success">
                    Rp {{ number_format($totalRealisasi,0,',','.') }}
                </h4>
            </div>
        </div>
    </div>
</div>

{{-- ================= TABLE ================= --}}
<div class="card card-outline card-primary">
<div class="card-body table-responsive p-0">

<table class="table table-bordered table-hover table-finance text-sm">
<thead class="thead-dark">
<tr>
    <th>Nama Rekening</th>
    <th class="text-right">Pagu</th>
    <th class="text-right">Realisasi</th>
    <th class="text-right">Selisih</th>
</tr>
</thead>

<tbody>
@foreach($data as $kategori => $jenisGroup)

<tr class="row-kategori">
    <td colspan="4">{{ $kategori }}</td>
</tr>

@foreach($jenisGroup as $jenis => $rowsGroup)

<tr class="row-jenis">
    <td colspan="4">{{ $jenis }}</td>
</tr>

@php $subPagu=0; $subReal=0; @endphp

@foreach($rowsGroup as $r)
@php
    $subPagu += $r->pagu;
    $subReal += $r->realisasi;
@endphp

<tr>
    <td>{{ $r->nama_rekening }}</td>
    <td class="text-right">Rp {{ number_format($r->pagu,0,',','.') }}</td>
    <td class="text-right">Rp {{ number_format($r->realisasi,0,',','.') }}</td>
    <td class="text-right">
        Rp {{ number_format(abs($r->selisih),0,',','.') }}
    </td>
</tr>
@endforeach

<tr class="row-subtotal">
    <td colspan="1">Subtotal {{ $jenis }}</td>
    <td class="text-right">Rp {{ number_format($subPagu,0,',','.') }}</td>
    <td class="text-right">Rp {{ number_format($subReal,0,',','.') }}</td>
    <td colspan="1"></td>
</tr>

@endforeach
@endforeach
</tbody>
</table>

</div>

{{-- ================= PAGINATION ================= --}}
<div class="card-footer d-flex justify-content-between align-items-center">
    <small class="text-muted">
        Menampilkan {{ $rows->firstItem() }} –
        {{ $rows->lastItem() }} dari {{ $rows->total() }} data
    </small>
    {{ $rows->links('pagination::bootstrap-4') }}
</div>

</div>

</div>
</section>

@endsection
