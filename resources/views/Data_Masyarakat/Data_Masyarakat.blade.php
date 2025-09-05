@extends('layouts.admin')

@section('main')
    <!doctype html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Data Masyarakat</title>
        <link href="{{('https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css')}}" rel="stylesheet"
            integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    </head>

    <body class="bg-light">
            <h2>Halaman Data Masyarakat</h2>
        <main class="container">

     @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif



            <!-- START DATA -->
            <div class="my-3 p-2 bg-body rounded shadow-sm">
                <!-- FORM PENCARIAN -->
                <div class="pb-3">
                    <form class="d-flex" action="{{ url ('Data_Masyarakat') }}" method="get">
                        <input class="form-control me-1" type="search" name="farhan_katakunci"
                            value="{{Request::get('farhan_katakunci')}}" placeholder="Masukkan kata kunci" aria-label="Search">
                        <button class="btn btn-secondary" type="submit">Cari</button>
                    </form>
                </div>

                <!-- TOMBOL TAMBAH DATA -->
                <div class="pb-3">
                    <a href='{{ route('Data_Masyarakat.create') }}' class="btn btn-primary">+ Tambah Data</a>
                </div>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="col-md-1">No</th>
                            <th class="col-md-1">Nik</th>
                            <th class="col-md-2">Nama</th>
                            <th class="col-md-2">Username</th>
                            <th class="col-md-2">No Telepon</th>
                            <th class="col-md-2">Aksi</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = $farhan_data->firstItem(); ?>
                        @foreach ($farhan_data as $item)
                            <tr>
                                <td>{{ $no }}</td>
                                <td>{{ $item->nik }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->username }}</td>
                                <td>{{ $item->telp }}</td>
                                <td>
                                    <a href='{{ url('Data_Masyarakat/' . $item->nik . '/edit') }}''
                                        class="btn btn-warning btn-sm">Edit</a>

                                        <form onsubmit="return confirm('yakin akan menghapus data?')" class="d-inline" action="{{ url('Data_Masyarakat/'.$item->nik) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" name="submit" class="btn btn-danger btn-sm">Del</button>
                                        </form>

                                </td>
                            </tr>
                            <?php $no++; ?>
                        @endforeach

                    </tbody>
                </table>
                {{ $farhan_data->withQueryString()->links() }}
            </div>
            <!-- AKHIR DATA -->
        </main>
        <script src="{{('https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js')}}"
            integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous">
        </script>
    </body>

    </html>
@endsection
