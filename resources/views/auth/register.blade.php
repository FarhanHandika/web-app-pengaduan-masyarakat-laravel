<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaduan Masyarakat - Registrasi</title>
  <link rel="stylesheet" href="{{'/css/regis.css'}}">
</head>
<body>
    @if(session('success'))
    <div class="alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <div class="wrapper">
      <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <h2>Registrasi</h2>
        <div class="input-field">
            <input type="text" name="farhan_nik" maxlength="16" autocomplete="off">
            <label>Masukan NIK Anda</label>
        </div>
        <div class="input-field">
            <input type="text" name="farhan_nama" required autocomplete="off">
            <label>Masukan Nama Anda</label>
        </div>
        <div class="input-field">
            <input type="text" name="farhan_username" required autocomplete="off">
            <label>Masukan Username Anda</label>
        </div>
        <div class="input-field">
            <input type="password" name="farhan_password" required autocomplete="off">
            <label>Masukan Password Anda</label>
        </div>
        <div class="input-field">
            <input type="number" oninput="this.value = this.value.replace(/[^0-9]/g, '');" name="farhan_kontak" required autocomplete="off">
            <label>Masukan Nomor Telephone Anda</label>
        </div>
        <button type="submit" class="btn">Register</button>
        <div class="register">
          <p>Sudah punya akun? <a href="{{ route('login.index') }}">Login disini</a></p>
        </div>
      </form>
    </div>
</body>
</html>
