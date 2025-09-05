<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaduan Masyarakat</title>
  <link rel="stylesheet" href="{{'/css/login.css'}}">
</head>
<body>
    @if(session('success'))
    <div class="alert success">{{ session('success') }}</div>
    @endif

    <div class="wrapper">
      <form action="{{ route('aksi') }}" method="POST">
        @csrf
        @if($errors->any())
    <div class="alert error">{{ $errors->first() }}</div>
    @endif
        <h2>Login</h2>
        <div class="input-field">
          <input type="text" name="farhan_username" required autocomplete="off">
          <label>Masukan Username Anda</label>
        </div>
        <div class="input-field">
          <input type="password" name="farhan_password" required autocomplete="off">
          <label> Masukan Password Anda</label>
        </div>
        <button type="submit">Log In</button>
        <div class="register">
          <p>Tidak Memiliki Akun? <a href="{{ route('register.create') }}">Daftar Disini</a></p>
        </div>
      </form>
    </div>
</body>
</html>
