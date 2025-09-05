<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengaduan</title>
    <style>
        /* Kontainer untuk logo dan teks */
        .header-container {
            overflow: hidden; /* Untuk memastikan float bekerja dengan baik */
            margin-bottom: 20px;
        }

        /* Gaya untuk logo */
        .header-container img {
            float: left; /* Letakkan logo di kiri */
            width: 80px; /* Atur lebar logo */
            height: auto; /* Jaga rasio aspek */
            margin-right: 15px; /* Beri jarak dengan teks */
        }

        /* Gaya untuk teks header */
        .header-container h1 {
            font-size: 25px;
            margin: 0; /* Hilangkan margin default */
            line-height: 80px; /* Pastikan teks sejajar dengan logo */
        }

        /* Gaya tabel */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="header-container">
        <img src="{{ public_path('asset/images/bandung.png') }}" alt="Logo Bandung" style="width:100px">
        <h1>Laporan Pengaduan Masyarakat Kota Bandung</h1>
    </div>

    <div class="justify-content-center">
        <h2>Tanggal Pengaduan  : {{$farhan_data->tgl_pengaduan}}</h2>
        <h2>Penyusun : Tim pengaduan masyarakat</h2>
        <h2>Wilayah  : Kota Bandung</h2>
        @if ($farhan_data->showMasyarakat && $farhan_data->showMasyarakat->nama)
        <h2>Nama Pengadu  : {{$farhan_data->showMasyarakat->nama}}</h2>
        @endif
        <h2>Keterangan  : {{$farhan_data->isi_laporan}}</h2>
        <h2>Foto Bukti  : <img src="{{ public_path('asset/' . $farhan_data->foto) }}"  style="width:100px"></h2>
        <h2> @if ($farhan_data->tanggapan->isnotempty())
            <td>
                @foreach ($farhan_data->tanggapan as $farhan_tanggapan )
                Tanggapan Ke {{$loop->iteration}}.{{$farhan_tanggapan->tanggapan}}<br>
                @endforeach
                @else
                <td>Belum Diberi Tanggapan</td>
                @endif
            </td></h2>
        @if ($farhan_data->status === '0')
        <h2>Status  : Belum Di Proses</h2>
        @else
        <h2>Status  : {{ucfirst($farhan_data->status)}}</h2>
        @endif

    </div>
</body>
</html>
