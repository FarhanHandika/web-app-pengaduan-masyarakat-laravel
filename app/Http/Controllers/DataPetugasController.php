<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class DataPetugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $farhan_katakunci=$request->farhan_katakunci;
        if(strlen("$farhan_katakunci")){
            $farhan_data= Petugas::where('id_petugas', 'like', "%$farhan_katakunci%")
            ->orWhere('nama_petugas', 'like', "%$farhan_katakunci%")
            ->paginate(3);

        } else
        {
            $farhan_data = Petugas::paginate(3);
        }

      return view('Data_Petugas.Data_Petugas')->with('farhan_data',$farhan_data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Data_Petugas.Create_Petugas');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'farhan_nama_petugas'=>'required',
                'farhan_username'=>'required|unique:masyarakat,username|unique:petugas,username',
                'farhan_password'=>'required',
                'farhan_telp'=>'required|numeric',
                'farhan_level'=>'required',
            ],
            [
                'farhan_nama_petuas'=>'nama petugas wajib diisi',
                'farhan_username'=>'username sudah terdaftar',
                'farhan_password'=>'password wajib diisi',
                'farhan_telp'=>'telpon wajib diisi',
                'farhan_telp'=>'telpon tidak boleh huruf',
                'farhan_level'=>'level wajib diisi',
            ]
        );
        $farhan_data=[
            'nama_petugas'=>$request->farhan_nama_petugas,
            'username'=>$request->farhan_username,
            'password'=>Hash::make($request->farhan_password),
            'telp'=>$request->farhan_telp,
            'level'=>$request->farhan_level,
        ];
        Petugas::create($farhan_data);
        activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan penambahan data petugas');
        Session::flash('success', 'Berhasil menambahkan data petugas.');
        return redirect()->to('Data_Petugas');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $farhan_id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $farhan_data=Petugas::where('id_petugas', $id)->first();
        return view('Data_Petugas.Edit_Petugas')->with('farhan_data', $farhan_data);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi data yang dikirim
        $request->validate(
            [
                'farhan_username' => [
                    'required',
                    Rule::unique('petugas', 'username')->ignore($id, 'id_petugas'),
                ],
                'farhan_nama_petugas' => 'required|string|max:255',
                'farhan_password' => 'nullable|string|min:6',
                'farhan_telp' => 'required|string|max:15',
                // 'farhan_level' => 'required|in:admin,staff', // or adjust to valid levels
            ],
            [
                'farhan_username.unique' => 'Username sudah terdaftar',
                'farhan_nama_petugas.required' => 'Nama petugas wajib diisi',
                'farhan_password.min' => 'Password minimal 6 karakter',
                'farhan_telp.required' => 'Nomor telepon wajib diisi',
                // 'farhan_level.required' => 'Level wajib dipilih',
            ]
        );
        if (!empty($request->farhan_password)) {
            $farhan_data['password'] = Hash::make($request->farhan_password);
        }
        // Data yang akan diupdate
        $farhan_data = [
            'nama_petugas' => $request->farhan_nama_petugas,
            'username' => $request->farhan_username,
            'password' => $request->farhan_password ? Hash::make($request->farhan_password) : null, // Update password only if provided
            'telp' => $request->farhan_telp,
            // 'level' => $request->farhan_level,
        ];

        // Update data petugas
        Petugas::where('id_petugas', $id)->update(array_filter($farhan_data)); // Filter null values for password

        activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan pengeditan data petugas');
        Session::flash('success', 'Berhasil mengedit data petugas.');
        return redirect()->route('Data_Petugas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $farhan_id)
    {
        Petugas::where('id_petugas', $farhan_id)->delete();
        activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan penghapusan data petugas');
        Session::flash('success', 'Berhasil menghapus data petugas.');
        return redirect()->to('Data_Petugas');
    }
}
