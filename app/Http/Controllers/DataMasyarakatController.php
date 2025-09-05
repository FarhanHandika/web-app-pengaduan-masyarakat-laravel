<?php

namespace App\Http\Controllers;

use App\Models\Masyarakat;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class DataMasyarakatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $farhan_katakunci=$request->farhan_katakunci;
        if(strlen("farhan_katakunci")){
            $farhan_data= Masyarakat::where('nik', 'like', "%$farhan_katakunci%")
            ->orWhere('nama', 'like', "%$farhan_katakunci%")
            ->paginate(3);
        }else
        {
            $farhan_data = Masyarakat::paginate(3);
        }
        return view('Data_Masyarakat.Data_Masyarakat')->with('farhan_data', $farhan_data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Data_Masyarakat.Create_Masyarakat');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'farhan_nik' => 'required|unique:masyarakat,nik|numeric',
            'farhan_nama' => 'required',
            'farhan_kontak' => 'required|numeric',
            'farhan_username' => 'required|unique:masyarakat,username|unique:petugas,username',
            'farhan_password' => 'required',
        ], [
            'farhan_nik.required' => 'nik',
            'farhan_nik.unique' => 'NIK sudah digunakan',
            'farhan_nama.required' => 'nama isi terlebih dahulu',
            'farhan_kontak.required' => 'kontak isi terlebih dahulu',
             'farhan_kontak' =>'telpon tidak boleh huruf',
            'farhan_username.unique' => 'username sudah terdaftar',
            'farhan_password.required' => 'password isi terlebih dahulu',
        ]);
        $farhan_data = [
            'nik' => $request->farhan_nik,
            'nama' => $request->farhan_nama,
            'telp' => $request->farhan_kontak,
            'username' => $request->farhan_username,
            'password' => Hash::make($request->farhan_password),
            'telp' => $request->farhan_kontak,
        ];
        Masyarakat::create($farhan_data);
        activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan penambahan data masyarakat');
        Session::flash('success', 'Berhasil menambahkan data masyarakat.');
        return redirect()->to('Data_Masyarakat');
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
    public function edit(string $farhan_nik)
    {
        $farhan_data=Masyarakat::where('nik', $farhan_nik)->first();
        return view('Data_Masyarakat.Edit_Masyarakat')->with('farhan_data', $farhan_data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $farhan_nik)
    {
        // Validasi data yang dikirim
        $request->validate([
            'farhan_nik' => 'required|numeric|unique:masyarakat,nik,' . $farhan_nik . ',nik', // Ignore the current NIK
            'farhan_username' => 'required|unique:masyarakat,username,' . $farhan_nik . ',nik|unique:petugas,username',
            'farhan_kontak' => 'required|numeric',
        ], [
            'farhan_nik.required' => 'NIK wajib diisi',
            'farhan_nik.unique' => 'NIK sudah digunakan',
            'farhan_username.required' => 'Username wajib diisi',
            'farhan_username.unique' => 'Username sudah terdaftar',
            'farhan_kontak.required' => 'Nomor telepon wajib diisi',
            'farhan_kontak.numeric' => 'Nomor telepon hanya boleh berupa angka',
        ]);

        // Data yang akan diupdate
        $farhan_data = [
            'nik' => $request->farhan_nik,
            'nama' => $request->farhan_nama,  // Assuming you have this field in the form
            'username' => $request->farhan_username,
            'password' => $request->farhan_password ? Hash::make($request->farhan_password) : null, // Only update password if provided
            'telp' => $request->farhan_kontak,
        ];

        // Update data masyarakat
        Masyarakat::where('nik', $farhan_nik)->update(array_filter($farhan_data)); // Filter null values for password
        activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan pengeditan data masyarakat');
        Session::flash('success', 'Berhasil mengedit data masyarakat.');
        return redirect()->route('Data_Masyarakat.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $farhan_nik)
    {
        Masyarakat::where('nik', $farhan_nik)->delete();
        activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan penghapusan data masyarakat');
        Session::flash('success', 'Berhasil menambahkan data masyarakat.');
        return redirect()->to('Data_Masyarakat');
    }
}
