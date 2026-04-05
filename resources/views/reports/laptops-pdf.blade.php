<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Katalog Laptop</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h1 {
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f3f3f3;
        }
    </style>
</head>

<body>
    <h1>Laporan Katalog Laptop</h1>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Merk</th>
                <th>Kategori</th>
                <th>Processor</th>
                <th>RAM</th>
                <th>Harga</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laptops as $laptop)
                <tr>
                    <td>{{ $laptop->name }}</td>
                    <td>{{ $laptop->merk?->name }}</td>
                    <td>{{ $laptop->kategori?->name }}</td>
                    <td>{{ $laptop->processor }}</td>
                    <td>{{ $laptop->ram }}</td>
                    <td>Rp {{ number_format($laptop->price, 0, ',', '.') }}</td>
                    <td>{{ $laptop->stock }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>