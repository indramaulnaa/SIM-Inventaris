<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima ATK - {{ $transaksi->penerima }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; line-height: 1.5; padding: 20px; max-width: 800px; margin: auto; }
        .header { text-align: center; border-bottom: 3px solid #000; padding-bottom: 15px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 22px; text-transform: uppercase; font-weight: bold; }
        .header p { margin: 5px 0 0 0; font-size: 14px; }
        .title { text-align: center; font-weight: bold; font-size: 18px; margin-bottom: 30px; text-decoration: underline; }
        .info-table { width: 100%; margin-bottom: 20px; font-size: 15px; }
        .info-table td { padding: 5px 0; vertical-align: top; }
        .info-table td:first-child { width: 180px; font-weight: bold; }
        .item-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; font-size: 15px; }
        .item-table th, .item-table td { border: 1px solid #000; padding: 10px; text-align: left; }
        .item-table th { background-color: #f0f0f0; text-align: center; }
        .signatures { width: 100%; margin-top: 50px; font-size: 15px; }
        .signatures td { border: none; text-align: center; width: 50%; padding-top: 80px; vertical-align: bottom; }
        .sign-name { font-weight: bold; text-decoration: underline; margin-top: 80px; }
        
        /* Pengaturan Kertas Print */
        @media print {
            @page { size: A4 portrait; margin: 20mm; }
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #2c3e50; color: #fff; border: none; cursor: pointer; border-radius: 5px; font-weight: bold;">🖨️ Cetak Dokumen</button>
    </div>

    <div class="header">
        <h1>DINAS KESEHATAN</h1>
        <p>Jl. Contoh Alamat Dinas No. 123, Kabupaten/Kota</p>
        <p>Sistem Manajemen Alat Tulis Kantor (ATK)</p>
    </div>

    <div class="title">
        BERITA ACARA SERAH TERIMA BARANG / ATK
    </div>

    <table class="info-table">
        <tr>
            <td>No. Transaksi Sistem</td>
            <td>: OUT-{{ date('Ym', strtotime($transaksi->tanggal_keluar)) }}-{{ str_pad($transaksi->id, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td>Tanggal Pengambilan</td>
            <td>: {{ date('d F Y', strtotime($transaksi->tanggal_keluar)) }}</td>
        </tr>
        <tr>
            <td>Nama Penerima / Bidang</td>
            <td>: <strong>{{ $transaksi->penerima }}</strong></td>
        </tr>
    </table>

    <p>Telah diserahkan barang/alat tulis kantor dengan rincian sebagai berikut:</p>

    <table class="item-table">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama Barang / ATK</th>
                <th style="width: 150px;">Jumlah Diambil</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">1</td>
                <td>{{ $transaksi->barang->nama_barang ?? 'Data barang tidak ditemukan' }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $transaksi->jumlah_keluar }} {{ $transaksi->barang->satuan ?? 'Unit' }}</td>
            </tr>
        </tbody>
    </table>

    <p>Demikian tanda terima ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>

    <table class="signatures">
        <tr>
            <td>
                Yang Menyerahkan,<br>
                Admin Gudang / Pengelola ATK
                <div class="sign-name">_______________________</div>
                NIP.
            </td>
            <td>
                Yang Menerima,<br>
                {{ $transaksi->penerima }}
                <div class="sign-name">_______________________</div>
                NIP.
            </td>
        </tr>
    </table>

</body>
</html>