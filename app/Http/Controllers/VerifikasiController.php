<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    return redirect()->route('verifikasi.verifikasi')->with('success', 'Data berhasil dihapus.');

    }
}
