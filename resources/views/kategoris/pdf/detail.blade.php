<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kategori - {{ $kategori->nama }}</title>
    <style>
        /* DomPDF menggunakan DejaVu Sans sebagai font default yang mendukung UTF-8 */
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0; color: #555; font-size: 11px; }

        .info-box {
            margin-bottom: 20px;
            width: 100%;
        }
        .info-box td {
            padding: 4px 8px;
            vertical-align: top;
        }
        .info-box td:first-child {
            width: 30%;
            font-weight: bold;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Footer PDF */
        .footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 1px dashed #999;
            text-align: right;
            font-size: 10px;
            color: #666;
        }

        /* Atur margin halaman */
        @page {
            margin: 15mm 12mm 25mm 12mm;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>DETAIL MASTER KATEGORI</h2>
        <p>Sistem Inventaris Medify</p>
    </div>

    <table class="info-box">
        <tr>
            <td>Kode Kategori</td>
            <td>: {{ $kategori->kode }}</td>
        </tr>
        <tr>
            <td>Nama Kategori</td>
            <td>: <strong>{{ $kategori->nama }}</strong></td>
        </tr>
    </table>

    <h3>Daftar Item dalam Kategori Ini</h3>
    <table class="items-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 15%;">Kode Item</th>
                <th style="width: 25%;">Nama Item</th>
                <th style="width: 20%;">Supplier</th>
                <th class="text-right" style="width: 15%;">Harga Beli</th>
                <th class="text-center" style="width: 10%;">Laba</th>
                <th class="text-right" style="width: 15%;">Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori->masterItems as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->supplier ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                <td class="text-center">{{ $item->laba }}%</td>
                <td class="text-right">Rp {{ number_format(round($item->harga_beli + ($item->harga_beli * $item->laba / 100)), 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 15px;">Tidak ada item yang terdaftar pada kategori ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ $tanggal_cetak }}
    </div>
</body>
</html>
