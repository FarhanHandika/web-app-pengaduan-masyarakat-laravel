@extends('layouts.admin')

@section('main')
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
  </head>
  <body class="bg-light">
    <h2>Halaman Edit Data Masyarakat</h2>
    <main class="container">

<!-- START FORM -->

@if ($errors->any())
<div class="pt-3">
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $item)
            <li>{{$item}}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<form action='{{ url ('Data_Masyarakat/'.$farhan_data->nik)}}' method='post'>
    @csrf
    @method('PUT')
    <div class="my-3 p-3 bg-body rounded shadow-sm">

        <div class="mb-3 row">
            <label for="nik" class="col-sm-2 col-form-label">Nik</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name='farhan_nik' value="{{$farhan_data->nik}}" >
            </div>
        </div>
        <div class="mb-3 row">
            <label for="nama" class="col-sm-2 col-form-label">Nama</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name='farhan_nama' value="{{$farhan_data->nama}}" >
            </div>
        </div>
        <div class="mb-3 row">
            <label for="username" class="col-sm-2 col-form-label">Username</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name='farhan_username' value="{{$farhan_data->username}}">
            </div>
        </div>
        <div class="mb-3 row">
            <label for="password" class="col-sm-2 col-form-label">Password</label>
            <div class="col-sm-10">
                <input type="password" class="form-control" name='password'  >
            </div>
        </div>
        <div class="mb-3 row">
            <label for="telpon" class="col-sm-2 col-form-label">No Telpon</label>
            <div class="col-sm-10">
                <input type="number" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control" name='farhan_kontak' value="{{$farhan_data->telp}}" required>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="simpan" class="col-sm-2 col-form-label"></label>
            <div class="col-sm-10"> <button class="btn btn-danger" ='{{url('Data_Petugas.index')}}'>Kembali</button>    <button type="submit" class="btn btn-primary" name="submit">SIMPAN</button></div>
        </div>
    </div>
      </form>
    </div>
    <!-- AKHIR FORM -->

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
</body>
</html>
@endsection
