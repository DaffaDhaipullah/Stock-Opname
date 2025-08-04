@extends('layouts.main')

@section('content')
    <div class="section-header">
        <h1>Stok Opname</h1>
    </div>

    <div class="section-body">
        @if (session()->has('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('stock_opname.store') }}" id="form-opname">
            @csrf
            <div class="row">
                <!-- SCAN -->
                <div class="col-lg-4">
                    <div class="card card-primary">
                        <div class="card-header">Scan Barcode Disini</div>
                        <div class="card-body">
                            <div id="reader" width="600px"></div>
                        </div>
                    </div>
                </div>

                <!-- FORM BARANG -->
                <div class="col-lg-8">
                    <div class="card card-primary">
                        <div class="card-header">Detail Barang</div>
                        <div class="card-body">
                            <input type="hidden" id="barang_id">
                            <div class="form-group">
                                <label>Nama Barang</label>
                                <input type="text" id="nm_barang" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-6"> <label>Stok Sistem</label>
                                        <div class="input-group">
                                            <input type="number" id="stok_lama" class="form-control" readonly>
                                            <span class="input-group-text" id="merk_sistem" style="display: none;"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6"><label>Stok Yang Digunakan</label>
                                        <div class="input-group">
                                            <input type="number" id="stok_saat_ini" class="form-control">
                                            <span class="input-group-text" id="merk_saat_ini" style="display: none;"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary" onclick="tambahBarang()">Tambah ke
                                Daftar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL DAFTAR OPNAME -->
            <hr>
            <h4>Daftar Barang Opname</h4>
            <table class="table table-bordered" id="tabel-opname">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Stok Lama</th>
                        <th>Stok Yang Digunakan</th>
                        <th>Selisih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="list-opname"></tbody>
            </table>

            <button type="submit" class="btn btn-primary float-end">Simpan Opname</button>
        </form>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        let dataBarang = [];

        function onScanSuccess(decodedText) {
            $.get('/get-data-barang', {
                result: decodedText
            }, function(res) {
                $('#barang_id').val(res.id);
                $('#nm_barang').val(res.nm_barang);
                $('#stok_lama').val(res.stok);

                // Tampilkan merk
                if (res.merk) {
                    $('#merk_sistem').text(res.merk).show();
                    $('#merk_saat_ini').text(res.merk).show();
                } else {
                    $('#merk_sistem').hide();
                    $('#merk_saat_ini').hide();
                }
            });
        }

        const scanner = new Html5QrcodeScanner("reader", {
            fps: 10,
            qrbox: 250
        });
        scanner.render(onScanSuccess);

        function tambahBarang() {
            const id = $('#barang_id').val();
            const nama = $('#nm_barang').val();
            const stokLama = $('#stok_lama').val();
            const stokBaru = $('#stok_saat_ini').val();
            const selisih = stokBaru - stokLama;

            if (!id || stokBaru === '') {
                alert("Scan dan isi stok saat ini");
                return;
            }

            const index = dataBarang.findIndex(item => item.barang_id == id);
            if (index !== -1) {
                alert("Barang sudah ditambahkan!");
                return;
            }

            const idx = dataBarang.length;
            dataBarang.push({
                barang_id: id,
                stok_saat_ini: stokBaru
            });

            $('#list-opname').append(`
            <tr>
                <td>${nama}<input type="hidden" name="items[${idx}][barang_id]" value="${id}"></td>
                <td>${stokLama}</td>
                <td>${stokBaru}<input type="hidden" name="items[${idx}][stok_saat_ini]" value="${stokBaru}"></td>
                <td>${selisih}</td>
                <td><button type="button" onclick="hapusBarang(this, ${id})" class="btn btn-danger btn-sm">Hapus</button></td>
            </tr>
        `);

            // reset form input
            $('#barang_id, #nm_barang, #stok_lama, #stok_saat_ini').val('');
            $('#merk_sistem, #merk_saat_ini').hide();
        }

        function hapusBarang(el, id) {
            $(el).closest('tr').remove();
            dataBarang = dataBarang.filter(item => item.barang_id != id);
        }
    </script>
@endsection
