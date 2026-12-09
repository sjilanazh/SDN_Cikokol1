<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Layanan - SDN Cikokol 1</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #b91c1c; padding-bottom: 10px; margin-bottom: 18px; }
        .header h2 { margin: 0 0 4px 0; color: #b91c1c; font-size: 16px; }
        .header p { margin: 2px 0; font-size: 10px; color: #555; }
        .title { text-align: center; font-size: 13px; font-weight: bold; margin-bottom: 12px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #b91c1c; color: #fff; font-size: 10px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { margin-top: 24px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $profil->nama_sekolah ?? 'SDN CIKOKOL 1 TANGERANG' }}</h2>
        <p>{{ $profil->alamat ?? 'Jl. MH. Thamrin KM 2, Kel. Cikokol, Kec. Tangerang, Kota Tangerang, Banten' }}</p>
        <p>Telp: {{ $profil->telepon ?? '(021) 55529709' }} | Email: {{ $profil->email ?? 'sdncikokol1@yahoo.com' }}</p>
    </div>

    <div class="title">Laporan Data Layanan Administrasi Sekolah</div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="22%">Nama Layanan</th>
                <th width="14%">Kategori</th>
                <th width="16%">Teknologi</th>
                <th width="10%">Status</th>
                <th width="33%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($layanans as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $item->title }}</strong></td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->teknologi }}</td>
                <td>{{ $item->status }}</td>
                <td>{{ $item->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Tangerang, {{ date('d F Y') }}</p>
        <br><br>
        <p><strong>{{ $profil->kepala_sekolah ?? 'Kepala Sekolah SDN Cikokol 1' }}</strong></p>
    </div>
</body>
</html>