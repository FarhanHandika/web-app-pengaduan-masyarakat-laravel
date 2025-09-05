@extends('layouts.masyarakat')
@section('title', 'isi pengaduan')
@section('goww')
<div class="badan">
<div class="container mt-5">
    <div class="row justify-content-center">
    <div class="col-lg-8">
    <div class="card shadow-lg">
        <div class="card-header text-center bg-primary text-white">
            <h4 class="mb-0">Isi Pengaduan</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Tanggal -->
        <div class="mb-3">
            <label for="tgl_pengaduan">Tanggal Pengaduan</label>
            <input type="date" id="tgl_pengaduan" name="farhan_tgl_pengaduan" value="{{ now()->format('Y-m-d') }}" readonly>
            @error('tgl_pengaduan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

         <!-- Nik -->
         <div class="mb-3">
            <label for="nik">NIK</label>
            <input type="text" id="nik" name="farhan_nik" value="{{ Auth::guard('masyarakat')->user()->nik }}" readonly>
            @error('nik')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Foto -->
        <div class="mb-3">
            <label for="foto">Foto</label>
            <input type="file" id="foto" name="farhan_foto"  class="form-control">
            @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Isi Laporan -->
        <div class="mb-3">
            <label for="isi_laporan" class="form-label">Isi Laporan</label>
            <textarea name="farhan_isi_laporan" class="form-control @error('isi_laporan') is-invalid @enderror" rows="5" required>{{ old('isi_laporan') }}</textarea>
            @error('isi_laporan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

         <!-- status -->
         <div class="mb-3">
            <label for="status">Status</label>
            <input type="text" id="status" name="farhan_status" value="0" readonly hidden>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tombol -->
        <div class="d-flex justify-content-between">
            <a href="/PengaduanSaya" class="btn btn-secondary">Pengaduan Saya</a>
            <button type="submit" class="btn btn-primary">Kirim Laporan</button>
        </div>
        @if(session('success'))
        <div class="alert alert-success">
        {{ session('success') }}
        </div>
        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

@endsection
