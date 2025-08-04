<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Stock Opname PDF</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        h2 {
            margin-bottom: 0;
        }
    </style>
</head>

<body>
    <h2>Laporan Stock Opname</h2>
    <p><strong>Tanggal Opname:</strong> {{ $so->created_at->format('d-m-Y H:i') }}</p>

    <table>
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
                    <td colspan="6" style="text-align: center;">Belum ada data barang untuk opname ini.</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>

</html>
