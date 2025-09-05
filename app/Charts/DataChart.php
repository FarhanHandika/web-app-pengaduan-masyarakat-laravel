<?php

namespace App\Charts;

use App\Models\Pengaduan;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class DataChart
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(): \ArielMejiaDev\LarapexCharts\PieChart
    {
        $currentDate = date('Y-m-d');
        $totalDays = date('t', strtotime($currentDate)); // Jumlah hari dalam bulan ini

        $daysInMonth = [];
        $dataValues = [];

        $dayNames = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        for ($i = 1; $i <= $totalDays; $i++) {
            $date = date('Y-m-' . str_pad($i, 2, '0', STR_PAD_LEFT), strtotime($currentDate));
            $dayOfWeek = date('l', strtotime($date));

            // Hitung jumlah laporan per hari
            $totalReports = Pengaduan::where('tgl_pengaduan', $date)->sum('status');
            $daysInMonth[] = $dayNames[$dayOfWeek];
            $dataValues[] = $totalReports;
        }

        return $this->chart->pieChart()
            ->setTitle('Data Harian Pengaduan Masuk')
            ->setSubtitle('Pengaduan berdasarkan tanggal dalam bulan ini')
            ->setLabels($daysInMonth)
            ->setDataset($dataValues)
            ->setHeight(300);
    }
}
