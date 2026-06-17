<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang Keluar</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 12px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; }
        th { background-color: #f4f6f9; font-weight: bold; font-size: 11px; text-transform: uppercase; }
        td { font-size: 11px; }
        .text-center { text-align: center; }
        .footer { margin-top: 30px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>

    <table width="100%" style="border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 20px;">
        <tr>
            <td width="100%" style="text-align: center; border: none; padding: 0;">
                <h1 style="margin: 0; font-size: 26px; color: #1e293b; font-weight: bold; text-transform: uppercase;">APOTEK TEMPLEK SEHAT</h1>
                <p style="margin: 5px 0; font-size: 14px; color: #475569;">Jl. Kesehatan No. 123, Kel. Sehat, Kec. Bahagia</p>
                <p style="margin: 0; font-size: 14px; color: #475569;">Telp: (021) 123-4567 | Email: info@apotektempleksehat.com</p>
            </td>
        </tr>
    </table>

    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="margin: 0; font-size: 18px; text-transform: uppercase; color: #0f172a;">Laporan Transaksi Barang Keluar</h2>
        <p style="margin: 5px 0 0; font-size: 12px; color: #64748b;">
            Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="15%">Kode Barang</th>
                <th width="25%">Nama Barang</th>
                <th width="15%">Tanggal Keluar</th>
                <th width="10%">Satuan</th>
                <th width="10%">Jumlah</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->obat->kode ?? '-' }}</td>
                <td>{{ $item->obat->nama ?? 'Dihapus' }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $item->obat->satuan->nama ?? '-' }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->keterangan }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data transaksi keluar pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Mengetahui,<br><br><br><br>
        <strong>Administrator</strong>
    </div>

</body>
</html>
