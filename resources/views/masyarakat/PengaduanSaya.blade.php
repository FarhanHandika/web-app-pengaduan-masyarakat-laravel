@extends('layouts.masyarakat')
@section('title', 'pengaduan saya')
@section('goww')
<div class="container mt-5">
    <center>
    <h3>Pengaduan Saya</h3>
</center>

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
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Isi Laporan</th>
                <th>Foto</th>
                <th>Status</th>
                <th>Aksi</th>
                <th>Tanggapan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengaduan as $farhan_key => $farhan_item)
            <tr>
                <td>{{ $farhan_key + 1 }}</td>
                <td>{{ $farhan_item->tgl_pengaduan }}</td>
                <td>{{ $farhan_item->isi_laporan }}</td>
                <td><img src="{{asset('asset/'.$farhan_item->foto)}}" style="width: 100px" alt=""> </td>
                <td>
                    @if($farhan_item->status == '0')
                        Belum Diproses
                    @elseif($farhan_item->status == 'proses')
                        Sedang Diproses
                    @elseif($farhan_item->status == 'selesai')
                        Selesai
                    @endif
                </td>
                <td>
                        <form onsubmit="return confirm('yakin akan menghapus pengaduan?')" class="d-inline" action="{{ route('pengaduansaya.destroy', $farhan_item->id_pengaduan) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" name="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>

                </td>
                <td>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#farhanmasyarakat_chatting{{ $farhan_item->id_pengaduan }}">
                        <i class="bx bxs-chat"></i>
                        </button>
                    @include('tanggapan.ModalMasyarakat')
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada pengaduan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>


@endsection
