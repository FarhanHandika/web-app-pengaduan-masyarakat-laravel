<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PengaduanController extends Controller
{

    // Halaman Verifikasi
    public function verifikasiIndex()
    {

        // Gunakan paginate untuk mendukung pagination
        $pengaduan = Pengaduan::where('status', '0')->paginate(10);
        return view('pengaduan.verifikasi', compact('pengaduan'));
    }


    // Validasi pengaduan (ubah status menjadi 'verifikasi')
    public function validasi($id_pengaduan)
{
    $pengaduan = Pengaduan::where('id_pengaduan', $id_pengaduan)->first();

    if (!$pengaduan) {
        return redirect()->back()->with('error', 'Data pengaduan tidak ditemukan.');
    }

    // Ubah status menjadi 'validasi'
    $pengaduan->status = 'proses';
    $pengaduan->save();

    activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan verifikasi pengaduan');
    return redirect()->route('verifikasi.verifikasi')->with('success', 'Pengaduan berhasil diverifikasi dan dipindahkan ke halaman validasi.');
}

public function validasiIndex()
{
    $farhan_data = Pengaduan::with('tg')->get();
    $pengaduan = Pengaduan::where('status', 'proses')->paginate(10);
    return view('pengaduan.validasi', compact('pengaduan','farhan_data'));
}

public function selesaiIndex()
{
    $farhan_data = Pengaduan::where('status', 'selesai')->paginate(10); // Menggunakan pagination

    // Mengirim data ke view
    activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan penyelesaian pengaduan');
    return view('Pengaduan.PengaduanSelesai', compact('farhan_data'));
}
    /**
     * Display a listing of the resource.
     */ public function pengaduansaya()
    {
        $user = Auth::guard('masyarakat')->user();

        $farhan_data = Pengaduan::with('tg')->get();
        // Ambil pengaduan yang sesuai dengan nik pengguna
        $pengaduan = Pengaduan::where('nik', $user->nik)->get();
        return view('masyarakat.PengaduanSaya', compact('pengaduan','farhan_data'));
    }
    public function index()
    {
        return view('masyarakat.pengaduan');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('masyarakat.pengaduan');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'farhan_tgl_pengaduan' => 'required|date',
            'farhan_nik' => 'required|exists:masyarakat,nik',
            'farhan_foto' => 'required|image|mimes:jpeg,png,jpg|',
        ]);


        // Simpan pengaduan
        $farhan_data = Pengaduan::create([
            'tgl_pengaduan' => $request->farhan_tgl_pengaduan,
            'nik' =>Auth::guard('masyarakat')->user()->nik,
            'isi_laporan' => $request->farhan_isi_laporan,
            'foto' => $request->farhan_foto,
            'status' => $request->farhan_status,
        ]);

        if ($request ->hasFile('farhan_foto')) {
            $request->file('farhan_foto')->move('asset',$request->file('farhan_foto')->getClientOriginalName());
            $farhan_data->foto = $request->file('farhan_foto')->getClientOriginalName();
            $farhan_data ->save();
        }

        session()->flash('success', 'Pengaduan berhasil dikirim, ayo lihat di halaman pengaduan saya.');
        return redirect()->route('pengaduan.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_pengaduan)
    {
        $pengaduan = Pengaduan::findOrFail($id_pengaduan); // Ambil satu data berdasarkan ID
        return view('pengaduan.validasi', compact('pengaduan')); // Kirim ke view
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_pengaduan)
    {
        $request->validate([
            'farhan_status' => 'required|string', // Validasi input status
        ]);

        $pengaduan = Pengaduan::findOrFail($id_pengaduan); // Ambil data berdasarkan ID
        $pengaduan->status = $request->farhan_status; // Update status
        $pengaduan->save(); // Simpan perubahan

        return redirect()->route('validasi.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_pengaduan)
    {
        $farhan_item=Pengaduan::find($id_pengaduan);

        // Periksa status
    if ($farhan_item->status == 'proses') {
        return redirect()->back()->with('error', 'Tidak bisa dihapus, pengaduan sedang diproses.');
    } elseif ($farhan_item->status == 'selesai') {
        return redirect()->back()->with('error', 'Tidak bisa dihapus, pengaduan sudah selesai.');
    }

    // Jika status 0, hapus data
    $farhan_item->delete();
    return redirect()->route('PengaduanSaya.pengaduansaya')->with('success', 'Data berhasil dihapus.');

    }
}
