<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima ATK - {{ $transaksi->penerima }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; line-height: 1.5; padding: 20px; max-width: 800px; margin: auto; }
        
        /* CSS Khusus untuk KOP Surat */
        .kop-surat { width: 100%; margin-bottom: 10px; }
        .kop-surat td { vertical-align: middle; }
        .teks-kop { text-align: center; line-height: 1.2; }
        .garis-kop { border: none; border-top: 3px solid black; border-bottom: 1px solid black; height: 2px; margin-bottom: 30px; }
        
        /* CSS Konten Dokumen */
        .title { text-align: center; font-weight: bold; font-size: 18px; margin-bottom: 30px; text-decoration: underline; }
        .info-table { width: 100%; margin-bottom: 20px; font-size: 15px; }
        .info-table td { padding: 5px 0; vertical-align: top; }
        .info-table td:first-child { width: 180px; font-weight: bold; }
        .item-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; font-size: 15px; }
        .item-table th, .item-table td { border: 1px solid #000; padding: 10px; text-align: left; }
        .item-table th { background-color: #f0f0f0; text-align: center; }
        .signatures { width: 100%; margin-top: 50px; font-size: 15px; }
        .signatures td { border: none; text-align: center; width: 50%; padding-top: 50px; vertical-align: bottom; }
        .sign-name { font-weight: bold; text-decoration: underline; margin-top: 70px; }
    </style>
</head>
<body>
    
    <table class="kop-surat">
        <tr>
            <td style="width: 15%; text-align: left;">
                <img src="{{ asset('images/logo_pemkab.png') }}" width="95" alt="Logo Kabupaten Batang">
            </td>
            <td style="width: 85%;" class="teks-kop">
                <div style="font-size: 18px;">PEMERINTAH KABUPATEN BATANG</div>
                <div style="font-size: 24px; font-weight: bold;">DINAS KESEHATAN</div>
                <div style="font-size: 14px;">Jalan Jenderal Sudirman Nomor 417 Batang 51214</div>
                <div style="font-size: 14px;">Laman dinkes@batangkab.go.id, https://dinkes.batangkab.go.id/</div>
            </td>
        </tr>
    </table>
    <hr class="garis-kop">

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

    <table class="item-table" border="1" cellspacing="0" cellpadding="8">
        <thead>
            <tr>
                <th style="width: 50px; text-align: center;">No</th>
                <th>Nama Barang / ATK</th>
                <th style="width: 150px; text-align: center;">Jumlah Diambil</th>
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