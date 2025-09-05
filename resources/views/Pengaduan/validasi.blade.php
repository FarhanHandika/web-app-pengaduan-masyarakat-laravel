@extends('layouts.admin')
@section('main')
<div class="container my-4">
    <h2>Halaman Validasi</h2>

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
                <th>Tanggal Pengaduan</th>
                <th>Nik</th>
                <th>Isi Laporan</th>
                <th>Foto</th>
                <th>Status</th>
                <th>Tanggapan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = $pengaduan->firstItem(); ?>
            @forelse($pengaduan as $item)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $item->tgl_pengaduan }}</td>
                <td>{{ $item->nik }}</td>
                <td>{{ $item->isi_laporan }}</td>
                <td>
                    <img src="{{ asset('asset/' . $item->foto) }}" style="width: 100px" alt="Gambar Pengaduan">
                </td>
                <td>
                    <form id="statusForm-{{ $item->id_pengaduan }}" action="{{ route('pengaduan.update', $item->id_pengaduan) }}" method="POST">
                        @csrf
                        @method('PUT')
              <div class="form-check form-check">
                  <input class="form-check-input status-radio" type="radio" name="farhan_status" value="1"
                  id="status-1-{{ $item->id_pengaduan }}"
                  {{ $item->status == '1' ? 'checked' : '' }}
                  onchange="updateStatus('{{ $item->id_pengaduan }}', 1)">
                  <label class="form-check-label" for="status-1-{{ $item->id_pengaduan }}">belum di proses</label>
                </div>
                <div class="form-check form-check">
                    <input class="form-check-input status-radio" type="radio" name="farhan_status" value="2"
                    id="status-2-{{ $item->id_pengaduan }}"
                    {{ $item->status == '2' ? 'checked' : '' }}
                    onchange="updateStatus('{{ $item->id_pengaduan }}', 2)">
                      <label class="form-check-label" for="status-2-{{ $item->id_pengaduan }}">proses</label>
                    </div>
              <div class="form-check form-check">
                  <input class="form-check-input status-radio" type="radio" name="farhan_status" value="3"
                      id="status-3-{{ $item->id_pengaduan }}"
                      {{ $item->status == '3' ? 'checked' : '' }}
                      onchange="updateStatus('{{ $item->id_pengaduan }}', 3)">
                      <label class="form-check-label" for="status-3-{{ $item->id_pengaduan }}">selesai</label>
                    </div>
                </form>

                </td>
                <td>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#farhanadmin_chatting{{ $item->id_pengaduan }}">
                    <i class="bx bxs-chat"></i>
                    </button>
                </td>
                @include('tanggapan.ModalAdmin')
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data validasi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Paginasi -->
    <div class="d-flex justify-content-center">
        {{ $pengaduan->links() }}
    </div>
</div>
<script>
    function updateStatus(id, status) {
        // Kirim form secara otomatis untuk memperbarui status
        document.getElementById('statusForm-' + id).submit();

        // Simpan status yang dipilih ke localStorage
        localStorage.setItem('status-' + id, status);

        // Panggil fungsi untuk memperbarui label
        updateLabelColor(id, status);
    }

    function updateLabelColor(id, status) {
        const label = document.querySelector(`#status-${status}-${id}`).parentElement.querySelector('label');
        label.classList.add('btn-success');

        // Hapus kelas btn-success dari label lainnya
        const otherLabels = document.querySelectorAll(`#statusForm-${id} label`);
        otherLabels.forEach(el => {
            if (el !== label) {
                el.classList.remove('btn-success');
            }
        });
    }

    // Terapkan status yang disimpan ketika halaman dimuat
    document.addEventListener('DOMContentLoaded', () => {
        const radios = document.querySelectorAll('.status-radio');

        radios.forEach(radio => {
            const id = radio.id.split('-')[2]; // Ambil id_pengaduan
            const savedStatus = localStorage.getItem('status-' + id);

            if (savedStatus && radio.value === savedStatus) {
                // Tandai radio button yang sesuai
                radio.checked = true;
                updateLabelColor(id, savedStatus);
            }
        });
    });
    </script>
@endsection
