<?php

namespace App\Http\Controllers;

use App\Models\Login;
use App\Models\Petugas;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Auth.login');
    }

    public function aksi(Request $request)
    {
        // Menyiapkan kredensial login
        $credentials = [
            'username' => $request->farhan_username,
            'password' => $request->farhan_password,
        ];

        // Cek login sebagai masyarakat
        if (Auth::guard('masyarakat')->attempt($credentials)) {
            return redirect()->to('/masyarakat'); // Redirect ke halaman masyarakat
        }

        // Cek login sebagai petugas
        if (Auth::guard('petugas')->attempt($credentials)) {
            activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan login');
            $user = Auth::guard('petugas')->user(); // Ambil data pengguna yang sedang login

            // Redirect berdasarkan level
            if ($user->level === 'admin') {
                return redirect('/admin'); // Redirect ke halaman admin
            } elseif ($user->level === 'petugas') {
                return redirect('/petugas'); // Redirect ke halaman petugas
            }
        }

        // Jika login gagal
        return redirect()->back()->withErrors(['login' => 'Username atau password salah.']);
    }

    public function logout(Request $request)
    {
        $guard = Auth::guard('masyarakat')->check() ? 'masyarakat' : 'petugas';
        activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan logout');
        Auth::guard($guard)->logout();
        return redirect('/login');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Auth.register');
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
            'farhan_username.unique' => 'username sudah terdaftar',
            'farhan_password.required' => 'password isi terlebih dahulu',
        ]);
        $farhan_data = [
            'nik' => $request->farhan_nik,
            'nama' => $request->farhan_nama,
            'telp' => $request->farhan_kontak,
            'username' => $request->farhan_username,
            'password' => Hash::make($request->farhan_password)
        ];
        Masyarakat::create($farhan_data);
        return redirect()->to('register');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
