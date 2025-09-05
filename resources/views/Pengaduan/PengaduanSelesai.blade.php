@extends('layouts.admin')
@section('main')
<div class="container my-4">
    <h2>Daftar Pengaduan Selesai</h2>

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

    <!-- TABEL DATA -->
    <div class="my-3 p-2 bg-body rounded shadow-sm">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Pengaduan</th>
                    <th>NIK</th>
                    <th>Isi Laporan</th>
                    <th>Foto</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $farhan_data->firstItem(); @endphp
                @forelse($farhan_data as $item)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $item->tgl_pengaduan }}</td>
                        <td>{{ $item->nik }}</td>
                        <td>{{ $item->isi_laporan }}</td>
                        <td>
                            <img src="{{ asset('asset/' . $item->foto) }}" style="width: 100px" alt="Gambar Pengaduan">
                        </td>
                        <td>{{ $item->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada pengaduan selesai</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $farhan_data->links() }}
        </div>
    </div>
</div>
@endsection
