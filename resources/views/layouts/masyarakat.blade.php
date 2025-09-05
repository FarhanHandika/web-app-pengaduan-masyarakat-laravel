<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengaduan Masyarakat')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/masyarakat.css') }}">
    <link href="{{asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
</head>
<body>
    <header class="navbar">
        <div class="logo">Pengaduan<span>Masyarakat</span></div>
        <ul>
            <li><a href ="/home" id="homeLink">Beranda</a></li>
            <li><a href="/pengaduan" id="pengaduanLink">Pengaduan</a></li>
            <li><a href="/PengaduanSaya" id="PengaduanSayaLink">Pengaduan Saya</a></li>
            <li><a href="{{ route('login.index') }}">Logout</a></li>
        </ul>
    </header>
    <main class="py-4">
        @yield('goww')
    </main>
    <center>
    <footer class="footer text-center">
        <p>❤️ By Kota Bandung </p>
    </footer>
    </center>
    <script src="{{ ('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Ambil URL halaman saat ini
            var currentPath = window.location.pathname;

            // Menentukan elemen yang ada di navbar
            var homeLink = document.getElementById('homeLink');
            var pengaduanLink = document.getElementById('pengaduanLink');
            var PengaduanSayaLink = document.getElementById('PengaduanSayaLink');


            // Cek apakah halaman saat ini adalah /home
            if (currentPath === '/home') {
                homeLink.classList.add('active');
                homeLink.querySelector('span').classList.add('active-span');
            }

            // Cek apakah halaman saat ini adalah /pengaduan
            if (currentPath === '/pengaduan') {
                pengaduanLink.classList.add('active');
                pengaduanLink.querySelector('span').classList.add('active-span');
            }

            //  Cek apakah halaman saat ini adalah /pengaduansaya
            if (currentPath === '/PengaduanSaya') {
                PengaduanSayaLink.classList.add('active');
                PengaduanSayaLink.querySelector('span').classList.add('active-span');
            }

        });
    </script>
</body>
</html>
