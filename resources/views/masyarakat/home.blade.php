@extends('layouts.masyarakat')
@section('title')
@section('goww')
<section class="hero-section">
    <h1>Kami Solusi Pengaduan Anda</h1>
    <p>Laporkan masalah Anda dan bantu kami menciptakan lingkungan yang lebih baik. Bersama kita bisa berkontribusi untuk perubahan positif.</p>
    <a href="{{ route('pengaduan.index') }}" class="cta-button">Laporkan Sekarang</a>
</section>
    <!-- Bagian Layanan -->
    <section id="services" class="services">
        <div class="service-item">
            <img src="asset/images/lingkungan.png" alt="Ikon Layanan lingkungan">
            <h3>Pengaduan Lingkungan</h3>
            <p>Laporkan masalah lingkungan yang perlu diperhatikan oleh pihak berwenang.</p>
        </div>
        <div class="service-item">
            <img src="asset/images/infrastructure.png" alt="Ikon Layanan infrastructure">
            <h3>Pengaduan Infrastruktur</h3>
            <p>Ajukan keluhan terkait infrastruktur publik yang membutuhkan perbaikan.</p>
        </div>
        <div class="service-item">
            <img src="asset/images/work.png" alt="Ikon Layanan sosial">
            <h3>Pengaduan Sosial</h3>
            <p>Laporkan isu sosial yang mempengaruhi kehidupan masyarakat di sekitar Anda.</p>
        </div>
    </section>
    @endsection


