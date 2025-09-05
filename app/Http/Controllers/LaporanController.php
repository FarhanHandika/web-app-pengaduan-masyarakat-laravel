<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\Snappy\Facades\SnappyPdf;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request )
    {
        // $farhan_data = Pengaduan::with('showMasyarakat')->findOrFail($id);
        $farhan_pengaduan = collect(); // Awalnya data kosong

        // Periksa jika ada parameter filter
        if ($request->has('farhan_start_date') || $request->has('farhan_end_date') || $request->has('farhan_status')) {
            $query = \App\Models\Pengaduan::query();

            // Filter berdasarkan tanggal mulai dan selesai
            if ($request->filled('farhan_start_date') && $request->filled('farhan_end_date')) {
                $query->whereBetween('tgl_pengaduan', [$request->farhan_start_date, $request->farhan_end_date]);
            }

            // Filter berdasarkan status (abaikan jika status kosong atau "Semua")
            if ($request->filled('farhan_status') && !in_array("", $request->farhan_status)) {
                $query->whereIn('status', $request->farhan_status);
            }

            $farhan_pengaduan = $query->get();
        }

        return view('Laporan.Laporan', compact('farhan_pengaduan'));
    }

    public function generatePdf(Request $request)
    {
        $farhan_query = Pengaduan::query();

        if ($request->filled('farhan_start_date') && $request->filled('farhan_end_date')) {
            $startDate = \Carbon\Carbon::parse($request->farhan_start_date)->format('Y-m-d');
            $endDate = \Carbon\Carbon::parse($request->farhan_end_date)->format('Y-m-d');
            $farhan_query->whereBetween('tgl_pengaduan', [$startDate, $endDate]);
        }

       // Filter status
         if ($request->filled('farhan_status') && !in_array('', $request->farhan_status)) {
             $farhan_query->whereIn('status', $request->farhan_status);
         }

         // Ambil data pengaduan
         $farhan_pengaduan = $farhan_query->get();

         // Generate PDF
         $farhan_pdf = SnappyPdf::loadView('laporan.pdf', compact('farhan_pengaduan', 'startDate', 'endDate'));

         activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . ' telah melakukan pencetakan laporan');
         return $farhan_pdf->download('laporan_pengaduan.pdf');
    }

//     public function printById($id)
// {
//     // Ambil data pengaduan berdasarkan ID
//     $farhan_data = Pengaduan::with('showMasyarakat')->findOrFail($id);
//     $farhan_pdf_name = "Pengaduan_{$farhan_data->id_pengaduan}_{$farhan_data->showMasyarakat->nama}.pdf";
//     $farhan_pdf = SnappyPdf::loadView('laporan.SingleLaporan', compact('farhan_data'));
//     activity()->causedBy(Auth::guard('petugas')->user())->log(Auth::guard('petugas')->user()->nama_petugas . ' dengan hak akses sebagai ' . Auth::guard('petugas')->user()->level . " telah mencetak Laporan dengan id pengaduan {$id} ");
//     // Load tampilan khusus untuk print
//     return $farhan_pdf->download($farhan_pdf_name);
// }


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
    public function destroy(string $id)
    {
        //
    }
}
