@extends('layouts.main')

@section('content')
    <div class="section-header">
        <h1>Detail Stock Opname</h1>
    </div>

    <div class="section-body">
        <a href="/stock-opname/index" class="btn btn-secondary mb-3">← Kembali</a>

        <div class="row">
            <div class="col">
                <div class="card card-primary">
                    <div class="card-header d-flex justify-content-between">
                        <h4>Tanggal Opname: {{ $so->created_at->format('d-m-Y H:i') }}</h4>

                        <a href="{{ route('stock_opname.pdf', $so->id) }}"target="_blank">
                            <button class="btn btn-primary">Cetak PDF</button>
                        </a>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="table_detail" class="table table-bordered table-hover table-striped table-condensed">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Satuan</th>
                                        <th>Stok Sebelumnya</th>
                                        <th>Stok Yang Digunakan</th>
                                        <th>Selisih</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($so->details as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->barang->nm_barang ?? '-' }}</td>
                                            <td>{{ $item->barang->merk->merk ?? '-' }}</td>
                                            <td>{{ $item->stok_lama }}</td>
                                            <td>{{ $item->stok_saat_ini }}</td>
                                            <td>{{ $item->selisih }}</td>
                                        </tr>
                                    @endforeach

                                    @if ($so->details->isEmpty())
                                        <tr>
                                            <td colspan="6" class="text-center">Belum ada data barang untuk opname ini.
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Datatables Jquery -->
    <script>
        $(document).ready(function() {
            $('#table_detail').DataTable();
        });
    </script>
@endsection
