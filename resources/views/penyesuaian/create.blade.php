@extends('layouts.main')

@section('content')
    <div class="section-header">
        <h1>Penyesuaian Stok Barang</h1>
        <div class="ml-auto">
            <a href="{{ route('penyesuaian.index') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="section-body">
        <form action="{{ route('penyesuaian.store') }}" method="POST">
            @csrf
            <div class="row">
                <!-- Form Pilih Barang -->
                <div class="col-lg-8">
                    <div class="card card-primary">
                        <div class="card-body">

                            <div class="form-group">
                                <label>Barang <span style="color: red">*</span></label>
                                <select name="barang_id" class="form-control" id="barang_id" required
                                    onchange="loadBarangImage()">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach ($barangs as $barang)
                                        <option value="{{ $barang->id }}"
                                            data-gambar="{{ asset('storage/' . $barang->gambar) }}">
                                            {{ $barang->nm_barang }} - Stok: {{ $barang->stok }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('barang_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Tipe Penyesuaian <span style="color: red">*</span></label>
                                <select name="tipe" class="form-control" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="penambahan">Penambahan</option>
                                    <option value="pengurangan">Pengurangan</option>
                                </select>
                                @error('tipe')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Jumlah <span style="color: red">*</span></label>
                                <input type="number" name="jumlah" class="form-control" min="1" required>
                                @error('jumlah')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3"></textarea>
                                @error('keterangan')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Preview Gambar -->
                <div class="col-lg-4">
                    <div class="card card-primary">
                        <div class="card-body text-center">
                            <label>Gambar Barang</label>
                            <img id="barangImage" src="" alt="Preview" class="img-fluid"
                                style="border-radius: 5px; max-height: 300px; display: none;">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary float-right">Simpan Penyesuaian</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Script untuk Preview Gambar Barang -->
    <script>
        function loadBarangImage() {
            var select = document.getElementById("barang_id");
            var selected = select.options[select.selectedIndex];
            var imageUrl = selected.getAttribute("data-gambar");

            if (imageUrl) {
                document.getElementById("barangImage").src = imageUrl;
                document.getElementById("barangImage").style.display = 'block';
            } else {
                document.getElementById("barangImage").style.display = 'none';
            }
        }
    </script>
@endsection
