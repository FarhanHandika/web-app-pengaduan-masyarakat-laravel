@extends('layouts.admin')

@section('main')
<div class="container">
    <h1>Laporan Pengaduan</h1>
    <form action="{{ route('Laporan.index') }}" method="GET">
        <div class="row">
            <div class="col-md-3">
                <label for="farhan_start_date">Tanggal Mulai:</label>
                <input type="date" name="farhan_start_date" class="form-control" value="{{ request('farhan_start_date') }}">
            </div>
            <div class="col-md-3">
                <label for="farhan_end_date">Tanggal Selesai:</label>
                <input type="date" name="farhan_end_date" class="form-control" value="{{ request('farhan_end_date') }}">
            </div>
            <div class="col-md-3">
                <label for="farhan_status">Status:</label>
                <select name="farhan_status[]" class="form-control">
                    <option value="" {{ empty(request('farhan_status')) ? 'selected' : '' }}>Semua</option>
                    <option value="0" {{ collect(request('farhan_status'))->contains('0') ? 'selected' : '' }}>Belum Di Proses</option>
                    <option value="proses" {{ collect(request('farhan_status'))->contains('proses') ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ collect(request('farhan_status'))->contains('selesai') ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary btn-block">Filter</button>
            </div>
        </div>
    </form>
    <hr>

    @if($farhan_pengaduan->isNotEmpty())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Pengaduan</th>
                    <th>Tanggal Pengaduan</th>
                    <th>NIK</th>
                    <th>Isi Laporan</th>
                    <th>Status</th>
                    {{-- <th>aksi</th> --}}
                </tr>
            </thead>
            <tbody>
                @foreach ($farhan_pengaduan as $item)
                    <tr>
                        <td>{{ $item->id_pengaduan }}</td>
                        <td>{{ $item->tgl_pengaduan }}</td>
                        <td>{{ $item->nik }}</td>
                        <td>{{ $item->isi_laporan }}</td>
                        <td>{{ $item->status }}</td>
                        {{-- @foreach ($farhan_data as $item)
                        <td><a href="{{ route('print.byId', $item->id_pengaduan) }}" class="btn btn-info">Print</a></td>
                        @endforeach --}}

                    </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('Laporan.generate-pdf', request()->all()) }}" class="btn btn-danger">Download PDF</a>
    @else
        <p class="text-muted">Silakan masukkan filter untuk melihat data.</p>
    @endif
</div>
@endsection
