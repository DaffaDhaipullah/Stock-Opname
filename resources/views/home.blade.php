@extends('layouts.main')

@section('content')
    <div class="section-header">
        <h1>Dashboard</h1>
    </div>

    <div class="section-body">
        <div class="row">
            <div class="col-lg-4">
                <div class="card card-primary">
                    <div class="card-header">Total Barang</div>
                    <div class="card-body">
                        <H5>{{ $totalInventaris }} Barang</H5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card card-info">
                    <div class="card-header">Total Penyesuaian Stok</div>
                    <div class="card-body">
                        <H5>{{ $totalPenyesuaian }} Penyesuaian</H5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card card-warning">
                    <div class="card-header">Total Stock Opname</div>
                    <div class="card-body">
                        <H5>{{ $totalOpname }} Opname</H5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col">
                <div class="card card-primary">
                    <div class="card-header">
                        Laporan Stock Opname Terbaru
                        <div class="ml-auto">
                            <a href="/cek-pelaporan" class="btn btn-sm btn-light">Lihat Semua</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal Opname</th>
                                    <th>Jumlah Barang Dicek</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stockOpnames as $opname)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ \Carbon\Carbon::parse($opname->created_at)->translatedFormat('l, d F Y H:i') }}
                                        </td>
                                        <td>{{ $opname->details->count() }} Barang</td>
                                        <td>
                                            <a href="/cek-pelaporan/detail/{{ $opname->id }}"
                                                class="btn btn-sm btn-info">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($stockOpnames->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada data stock opname.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
