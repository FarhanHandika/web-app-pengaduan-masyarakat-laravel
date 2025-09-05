<?php

namespace App\Http\Controllers;

use App\Charts\DataChart;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\DB;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class AdminController extends Controller
{
    public function index()
    {
        $farhan['farhanproses'] = Pengaduan::where('status', 'proses')->count();
        $farhan['farhan0'] = Pengaduan::where('status', '0')->count();
        $farhan['farhanselesai'] = Pengaduan::where('status', 'selesai')->count();
        return view('admin.dashboard', $farhan);
    }

    public function grafikPengaduan()
    {
        // Query menggunakan Eloquent untuk grafik pengaduan per bulan
        $data = Pengaduan::selectRaw(
                'MONTH(tgl_pengaduan) as bulan,
                 YEAR(tgl_pengaduan) as tahun,
                 SUM(CASE WHEN status = "0" THEN 1 ELSE 0 END) as belum_diproses,
                 SUM(CASE WHEN status = "proses" THEN 1 ELSE 0 END) as proses,
                 SUM(CASE WHEN status = "selesai" THEN 1 ELSE 0 END) as selesai'
            )
            ->groupByRaw('YEAR(tgl_pengaduan), MONTH(tgl_pengaduan)')
            ->get();

        return view('admin.dashboard', compact('data'));

    }
}
