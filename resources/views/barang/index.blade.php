@extends('layouts.main')

@section('content')
    <div class="section-header">
        <h1>Data Barang</h1>
        <div class="ml-auto">
            @if (auth()->user()->role->role == 'admin')
            <a href="/barang/create" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Produk</a>
            @endif
        </div>
    </div>

    <div class="section-body">
        @if (session()->has('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="row">
            <div class="col">
                <div class="card card-primary">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="table_id" class="table table-bordered table-hover table-striped table-condensed">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Barang (Barcode)</th>
                                        <th>Nama Barang</th>
                                        <th>Stok</th>
                                        <th>Status</th>
                                        @if (auth()->user()->role->role == 'admin')
                                        <th>Opsi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barangs as $barang)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <img src="{{ asset('storage/qrcode/' . $barang->kd_barang . '.png') }}"
                                                    alt="qr-code"
                                                    style="width: 250px; height: 250px; display: block; margin: 0 auto;">
                                            </td>
                                            <td>{{ $barang->nm_barang }}</td>
                                            <td>{{ $barang->stok }} {{ $barang->merk->merk ?? '' }}</td>
                                            <td>
                                                @if ($barang->stok <= 10)
                                                    <span class="badge badge-danger">Stok Hampir Habis</span>
                                                @else
                                                    <span class="badge badge-success">Stok Aman</span>
                                                @endif
                                            </td>
                                            @if (auth()->user()->role->role == 'admin')
                                            <td>
                                                <a href="/barang/{{ $barang->id }}"
                                                    class="btn btn-success btn-sm">Detail</a>
                                                <a href="/barang/{{ $barang->id }}/edit"
                                                    class="btn btn-warning btn-sm">Edit</a>
                                                <form id="form-{{ $barang->id }}" action="/barang/{{ $barang->id }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Datatables + JsBarcode CDN -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#table_id').DataTable();
        });
    </script>
@endsection
