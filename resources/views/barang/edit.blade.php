@extends('layouts.main')

@section('content')
    <div class="section-header">
        <h1>Edit Data Barang</h1>
        <div class="ml-auto">
            <a href="/barang" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="section-body">
        <form action="/barang/{{ $barang->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-lg-8">
                    <div class="card card-primary">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input type="text" class="form-control" name="tgl_penambahan" readonly
                                    value="{{ \Carbon\Carbon::parse($barang->created_at)->format('Y-m-d') }}">
                            </div>

                            <div class="form-group">
                                <label>Nama Barang <span style="color: red">*</span></label>
                                <input type="text" class="form-control" name="nm_barang"
                                    value="{{ old('nm_barang', $barang->nm_barang) }}">
                                @error('nm_barang')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Satuan <span style="color: red">*</span></label>
                                <select class="form-control" name="merk_id">
                                    <option value="">-- Pilih Satuan --</option>
                                    @foreach ($merks as $merk)
                                        <option value="{{ $merk->id }}"
                                            {{ $merk->id == $barang->merk_id ? 'selected' : '' }}>
                                            {{ $merk->merk }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('merk_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Stok Barang <span style="color: red">*</span></label>
                                <input type="number" class="form-control" name="stok"
                                    value="{{ old('stok', $barang->stok) }}">
                                @error('stok')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card card-primary">
                        <div class="card-body">
                            <div class="form-group">
                                <img src="{{ asset('storage/' . $barang->gambar) }}"
                                    class="img-preview img-fluid mb-3 mt-2" id="preview"
                                    style="border-radius: 5px; max-height:300px;">
                                <label>Gambar <span style="color: red">*</span></label>
                                <input type="file" class="form-control" name="gambar" onchange="previewImage()">
                                @error('gambar')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary float-right">Update</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Preview Image Script -->
    <script>
        function previewImage() {
            const image = document.querySelector('input[name=gambar]').files[0];
            if (image) {
                document.getElementById('preview').src = URL.createObjectURL(image);
            }
        }
    </script>
@endsection
