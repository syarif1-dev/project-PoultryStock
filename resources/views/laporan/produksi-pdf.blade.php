
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produksi PoultryStock</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #243041;
        }

        h2 {
            text-align: center;
            color: #183b32;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #183b32;
            color: white;
            padding: 10px 6px;
        }

        td {
            border: 1px solid #ddd;
            padding: 8px 6px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f4f6f8;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>

    <h2>POULTRYSTOCK</h2>
    <div class="subtitle">Laporan Hasil Produksi</div>

    <table>
        <thead>
            <tr>
                <th>Kode Produksi</th>
                <th>Tanggal</th>
                <th>Bahan (Kg)</th>
                <th>Hasil (Kg)</th>
                <th>Yield (%)</th>
            </tr>
        </thead>

        <tbody>
            @forelse($produksi as $p)
                <tr>
                    <td>{{ $p->kode_produksi }}</td>
                    <td>{{ $p->tanggal }}</td>
                    <td>{{ $p->total_bahan_kg }}</td>
                    <td>{{ $p->total_hasil_kg }}</td>
                    <td>{{ $p->yield_persen }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data produksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </div>

</body>
</html>
