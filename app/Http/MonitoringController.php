
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index()
    {
        $aktivitas = [
            [
                'nama' => 'Pemeriksaan Sistem',
                'tanggal' => '22-12-2026',
                'status' => 'Selesai'
            ],
            [
                'nama' => 'Monitoring Server',
                'tanggal' => '22-12-2026',
                'status' => 'Proses'
            ],
            [
                'nama' => 'Pengecekan Database',
                'tanggal' => '22-12-2026',
                'status' => 'Menunggu'
            ],
        ];

        return view('monitoring.index', compact('aktivitas'));
    }
}
