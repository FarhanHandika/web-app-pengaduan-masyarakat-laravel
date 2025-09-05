@extends('layouts.admin')
@section('main')
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class="container my-4">
        <h2>Halaman Verifikasi</h2>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- START DATA -->
        <div class="my-3 p-2 bg-body rounded shadow-sm">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pengaduan</th>
                        <th>Nik</th>
                        <th>Isi Laporan</th>
                        <th>Foto</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = $pengaduan->firstItem() ?? 1; ?>
                    @forelse($pengaduan as $farhan_item)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $farhan_item->tgl_pengaduan }}</td>
                            <td>{{ $farhan_item->nik }}</td>
                            <td>{{ $farhan_item->isi_laporan }}</td>
                            <td>
                                <img src="{{ asset('asset/' . $farhan_item->foto) }}" style="width: 100px" alt="Gambar Pengaduan">
                            </td>
                            <td>
                                @if($farhan_item->status == '0')
                                    Belum Diproses
                                @else
                                    {{ $farhan_item->status }}
                                @endif
                            </td>
                            <td>
                                <!-- Tombol Verifikasi -->
                                <form action="{{ route('verifikasi.validasi', $farhan_item->id_pengaduan) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-success">Verifikasi</button>
                                </form>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('verifikasi.destroy', $farhan_item->id_pengaduan) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada pengaduan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Paginasi -->
            <div class="d-flex justify-content-center">
                {{ $pengaduan->links() }}
            </div>
        </div>
        <!-- AKHIR DATA -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
</body>

</html>
@endsection
