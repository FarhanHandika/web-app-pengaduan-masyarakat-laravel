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

    <div class="awal">
        <h3>Periode  : {{$startDate}} sampai {{$endDate}}</h3>
        <h3>Penyusun : Tim pengaduan masyarakat</h3>
        <h3>Wilayah  : Kota Bandung</h3>
    </div>

    <div class="pendahuluan">
        <h2>I.Pendahuluan</h2>
        <p>Laporan ini bertujuan untuk memberikan gambaran umum mengenai jumlah pengaduan masyarakat
            yang diterima di Kota Bandung sepanjang periode {{$startDate}} hingga {{$endDate}}.
            Laporan ini juga mencatat status penyelesaian pengaduan, apakah sudah selesai atau masih
            dalam proses.
        </p>
    </div>

    <h2>II.Rekapitulasi Pengaduan per Bulan</h2>
    <table>
        <thead>
            <tr>
                <th>ID Pengaduan</th>
                <th>Tanggal Pengaduan</th>
                <th>NIK</th>
                <th>Isi Laporan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($farhan_pengaduan as $item)
                <tr>
                    <td>{{ $item->id_pengaduan }}</td>
                    <td>{{ $item->tgl_pengaduan }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->isi_laporan }}</td>
                    <td>
                        @if ($item->status === '0')
                            Menunggu
                        @elseif ($item->status === 'proses')
                            Proses
                        @elseif ($item->status === 'selesai')
                            Selesai
                        @else
                            Tidak Diketahui
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
